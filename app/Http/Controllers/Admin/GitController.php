<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\GitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GitController extends Controller
{
    public function __construct(private GitService $git)
    {
    }

    public function index(): View
    {
        $status = $this->git->status();
        $settings = SiteSetting::current();
        $hasToken = ! empty($settings->git_token);
        $remoteUrl = $settings->git_remote_url ?: ($status['remote'] ?? '');

        return view('admin.git.index', compact('status', 'hasToken', 'remoteUrl'));
    }

    public function saveToken(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'git_token' => ['nullable', 'string', 'max:500'],
            'git_remote_url' => ['nullable', 'url:https,http', 'max:500'],
            'clear_token' => ['nullable', 'boolean'],
        ]);

        $settings = SiteSetting::current();

        if ($request->boolean('clear_token')) {
            $settings->git_token = null;
        } elseif (! empty($validated['git_token'])) {
            $settings->git_token = trim($validated['git_token']);
        }

        if (! empty($validated['git_remote_url'])) {
            $remoteUrl = trim($validated['git_remote_url']);
            $settings->git_remote_url = $remoteUrl;
            $remoteRes = $this->git->setRemoteUrl($remoteUrl);
            if (! $remoteRes['ok']) {
                return redirect()
                    ->route('admin.git.index')
                    ->with('error', $remoteRes['message']);
            }
        }

        $settings->save();

        return redirect()
            ->route('admin.git.index')
            ->with('status', 'Git credentials saved securely in database.');
    }

    public function test(): RedirectResponse
    {
        $result = $this->git->testConnection();

        return redirect()
            ->route('admin.git.index')
            ->with($result['ok'] ? 'status' : 'error', $result['message'])
            ->with('git_output', $result['output']);
    }

    public function push(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'commit_message' => ['required', 'string', 'max:200'],
            'action' => ['nullable', 'in:commit_push,commit_only'],
        ]);

        $push = ($validated['action'] ?? 'commit_push') === 'commit_push';
        $result = $this->git->commitAndPush($validated['commit_message'], $push);

        if (! $result['ok']) {
            return redirect()
                ->route('admin.git.index')
                ->with('error', $result['message'])
                ->with('git_output', $result['output']);
        }

        return redirect()
            ->route('admin.git.index')
            ->with('status', $result['message'])
            ->with('git_output', $result['output']);
    }

    public function pull(): RedirectResponse
    {
        $result = $this->git->pull();

        if (! $result['ok']) {
            return redirect()
                ->route('admin.git.index')
                ->with('error', $result['message'])
                ->with('git_output', $result['output']);
        }

        return redirect()
            ->route('admin.git.index')
            ->with('status', $result['message'])
            ->with('git_output', $result['output']);
    }
}
