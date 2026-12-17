<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Process;

class GitService
{
    private function resolveToken(): string
    {
        try {
            $dbToken = (string) (SiteSetting::current()->git_token ?? '');
            if ($dbToken !== '') {
                return $dbToken;
            }
        } catch (\Throwable) {
            // Fallback if table isn't migrated yet
        }

        return (string) config('services.git.token', '');
    }

    private function runGit(array $args, int $timeout = 30)
    {
        $home = function_exists('posix_getpwuid') && function_exists('posix_geteuid')
            ? (posix_getpwuid(posix_geteuid())['dir'] ?? null)
            : null;
        $home = $home ?: (getenv('HOME') ?: '/Users/' . get_current_user());

        $authorName = auth()->user()?->name ?: config('app.name', 'AI Consultant CMS');
        $authorEmail = auth()->user()?->email ?: 'admin@ai-consultant.agency';

        $argsPrefix = [
            '/usr/bin/git',
            '-c', 'user.name=' . $authorName,
            '-c', 'user.email=' . $authorEmail,
        ];
        $token = $this->resolveToken();
        if ($token !== '') {
            $username = (string) config('services.git.username', 'x-access-token');
            $basic = base64_encode($username . ':' . $token);
            $argsPrefix[] = '-c';
            $argsPrefix[] = 'http.extraHeader=Authorization: Basic ' . $basic;
        }

        return Process::path(base_path())
            ->timeout($timeout)
            ->env([
                'HOME' => $home,
                'PATH' => '/usr/bin:/bin:/usr/local/bin:/opt/homebrew/bin',
                'GIT_TERMINAL_PROMPT' => '0',
            ])
            ->run(array_merge($argsPrefix, $args));
    }

    /**
     * Gather current repository status, changed files, and recent commits.
     *
     * @return array<string, mixed>
     */
    public function status(): array
    {
        $check = $this->runGit(['rev-parse', '--is-inside-work-tree']);
        if (! $check->successful() || trim($check->output()) !== 'true') {
            return [
                'is_repo' => false,
                'branch' => 'N/A',
                'remote' => 'N/A',
                'ahead' => 0,
                'behind' => 0,
                'changes' => [],
                'recent_commits' => [],
            ];
        }

        $branch = trim($this->runGit(['branch', '--show-current'])->output()) ?: 'HEAD';
        $remote = trim($this->runGit(['remote', 'get-url', 'origin'])->output()) ?: 'No origin configured';

        $ahead = 0;
        $behind = 0;
        $counts = $this->runGit(['rev-list', '--left-right', '--count', 'HEAD...@{u}']);
        if ($counts->successful()) {
            $parts = preg_split('/\s+/', trim($counts->output()));
            if (count($parts) === 2) {
                $ahead = (int) $parts[0];
                $behind = (int) $parts[1];
            }
        }

        $statusRes = $this->runGit(['status', '--porcelain']);
        $changes = [];
        if ($statusRes->successful()) {
            foreach (explode("\n", rtrim($statusRes->output(), "\r\n")) as $line) {
                if ($line === '') {
                    continue;
                }
                $code = trim(substr($line, 0, 2));
                $filePath = trim(substr($line, 3));
                $changes[] = [
                    'code' => $code,
                    'label' => $this->mapStatusLabel($code),
                    'badge' => $this->mapStatusBadge($code),
                    'path' => $filePath,
                ];
            }
        }

        $logRes = $this->runGit(['log', '-n', '8', '--pretty=format:%h|%s|%an|%ar']);
        $recentCommits = [];
        if ($logRes->successful()) {
            foreach (explode("\n", trim($logRes->output())) as $line) {
                if ($line === '') {
                    continue;
                }
                $parts = explode('|', $line, 4);
                if (count($parts) === 4) {
                    $recentCommits[] = [
                        'hash' => $parts[0],
                        'message' => $parts[1],
                        'author' => $parts[2],
                        'time' => $parts[3],
                    ];
                }
            }
        }

        return [
            'is_repo' => true,
            'branch' => $branch,
            'remote' => $remote,
            'ahead' => $ahead,
            'behind' => $behind,
            'changes' => $changes,
            'recent_commits' => $recentCommits,
        ];
    }

    /**
     * Stage all changes, commit if there are staged changes, and optionally push to origin.
     *
     * @return array{ok: bool, message: string, output: string}
     */
    public function commitAndPush(string $commitMessage, bool $push = true): array
    {
        $logs = [];

        $branch = trim($this->runGit(['branch', '--show-current'])->output()) ?: 'main';

        $addRes = $this->runGit(['add', '-A']);
        if (! $addRes->successful()) {
            return [
                'ok' => false,
                'message' => 'Failed to stage files.',
                'output' => trim($addRes->errorOutput() ?: $addRes->output()),
            ];
        }

        // Check if there is anything staged to commit
        $diffRes = $this->runGit(['diff', '--cached', '--quiet']);
        if (! $diffRes->successful()) {
            $commitRes = $this->runGit(['commit', '-m', $commitMessage]);
            $logs[] = trim($commitRes->output() . "\n" . $commitRes->errorOutput());

            if (! $commitRes->successful()) {
                return [
                    'ok' => false,
                    'message' => 'Git commit failed.',
                    'output' => implode("\n", array_filter($logs)),
                ];
            }
        } else {
            $logs[] = 'Working tree clean — nothing new to commit.';
        }

        if ($push) {
            $pushRes = $this->runGit(['push', 'origin', $branch], 60);
            $logs[] = trim($pushRes->output() . "\n" . $pushRes->errorOutput());

            if (! $pushRes->successful()) {
                return [
                    'ok' => false,
                    'message' => 'Git push failed. Check SSH/remote access.',
                    'output' => implode("\n", array_filter($logs)),
                ];
            }

            return [
                'ok' => true,
                'message' => "Changes committed and pushed to origin/{$branch} successfully.",
                'output' => implode("\n", array_filter($logs)),
            ];
        }

        return [
            'ok' => true,
            'message' => 'Changes committed locally.',
            'output' => implode("\n", array_filter($logs)),
        ];
    }

    /**
     * Pull latest changes from origin for current branch.
     *
     * @return array{ok: bool, message: string, output: string}
     */
    public function pull(): array
    {
        $branch = trim($this->runGit(['branch', '--show-current'])->output()) ?: 'main';
        $res = $this->runGit(['pull', 'origin', $branch], 60);
        $output = trim($res->output() . "\n" . $res->errorOutput());

        if (! $res->successful()) {
            return [
                'ok' => false,
                'message' => 'Git pull failed.',
                'output' => $output,
            ];
        }

        return [
            'ok' => true,
            'message' => "Pulled latest changes from origin/{$branch}.",
            'output' => $output,
        ];
    }

    /**
     * Update origin remote URL if provided.
     *
     * @return array{ok: bool, message: string}
     */
    public function setRemoteUrl(string $remoteUrl): array
    {
        $res = $this->runGit(['remote', 'set-url', 'origin', $remoteUrl]);
        if (! $res->successful()) {
            return [
                'ok' => false,
                'message' => trim($res->errorOutput() ?: 'Failed to update origin remote URL.'),
            ];
        }

        return [
            'ok' => true,
            'message' => 'Origin remote URL updated.',
        ];
    }

    /**
     * Test both read (ls-remote) and write (push --dry-run) access to origin.
     *
     * @return array{ok: bool, message: string, output: string}
     */
    public function testConnection(): array
    {
        $branch = trim($this->runGit(['branch', '--show-current'])->output()) ?: 'main';

        $readRes = $this->runGit(['ls-remote', 'origin', 'HEAD'], 30);
        if (! $readRes->successful()) {
            return [
                'ok' => false,
                'message' => 'Git read test failed. Check your token and repository URL.',
                'output' => trim($readRes->errorOutput() ?: $readRes->output()),
            ];
        }

        $pushRes = $this->runGit(['push', '--dry-run', 'origin', $branch], 30);
        $combinedOutput = trim(implode("\n", array_filter([
            'Read check (ls-remote HEAD): OK',
            trim($readRes->output()),
            'Write check (push --dry-run): ' . ($pushRes->successful() ? 'OK' : 'FAILED'),
            trim($pushRes->output() . "\n" . $pushRes->errorOutput()),
        ])));

        if (! $pushRes->successful()) {
            return [
                'ok' => false,
                'message' => 'Read succeeded, but Git push permission test failed (403/denied). Ensure Contents: Read and write is enabled.',
                'output' => $combinedOutput,
            ];
        }

        return [
            'ok' => true,
            'message' => "Git connection verified! Read & Write (push) access to origin/{$branch} is working.",
            'output' => $combinedOutput,
        ];
    }

    private function mapStatusLabel(string $code): string
    {
        return match (true) {
            str_contains($code, '?') => 'Untracked',
            str_contains($code, 'A') => 'Added',
            str_contains($code, 'D') => 'Deleted',
            str_contains($code, 'R') => 'Renamed',
            default => 'Modified',
        };
    }

    private function mapStatusBadge(string $code): string
    {
        return match (true) {
            str_contains($code, '?'), str_contains($code, 'A') => 'text-bg-success',
            str_contains($code, 'D') => 'text-bg-danger',
            str_contains($code, 'R') => 'text-bg-info',
            default => 'text-bg-warning',
        };
    }
}
