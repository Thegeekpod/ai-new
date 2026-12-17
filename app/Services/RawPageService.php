<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use RuntimeException;

class RawPageService
{
    private const RESERVED_SLUGS = [
        'admin',
        'api',
        'up',
        'login',
        'logout',
        'sitemap',
        'robots',
        'storage',
        'css',
        'js',
        'raw-pages',
    ];

    public function directory(): string
    {
        $dir = resource_path('views/raw-pages');
        if (! File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        return $dir;
    }

    private function metaPath(): string
    {
        return storage_path('app/raw-pages-meta.json');
    }

    /**
     * @return array<string, array{title: string, status: string, updated_at?: string}>
     */
    private function readMeta(): array
    {
        $path = $this->metaPath();
        if (! File::exists($path)) {
            return [];
        }

        $decoded = json_decode(File::get($path), true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param  array<string, array{title: string, status: string, updated_at?: string}>  $meta
     */
    private function writeMeta(array $meta): void
    {
        $path = $this->metaPath();
        $dir = dirname($path);
        if (! File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $json = json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $this->atomicWrite($path, $json !== false ? $json : '{}');
    }

    public function normalizeSlug(string $input): string
    {
        $slug = trim($input);
        $slug = trim($slug, '/');
        $slug = preg_replace('/\.html$/i', '', $slug) ?? $slug;
        $slug = strtolower($slug);

        return $slug;
    }

    public function isValidSlug(string $slug): bool
    {
        if ($slug === '' || in_array($slug, self::RESERVED_SLUGS, true)) {
            return false;
        }

        return (bool) preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug);
    }

    public function safeFilePath(string $slug): string
    {
        if (! $this->isValidSlug($slug)) {
            throw new RuntimeException('Invalid page slug.');
        }

        $dir = realpath($this->directory());
        if ($dir === false) {
            throw new RuntimeException('Raw pages directory is unavailable.');
        }

        $fileName = basename($slug).'.html';
        $fullPath = $dir.DIRECTORY_SEPARATOR.$fileName;

        // Ensure path stays strictly inside resources/views/raw-pages
        if (dirname($fullPath) !== $dir) {
            throw new RuntimeException('Invalid file path.');
        }

        return $fullPath;
    }

    /**
     * @return array<int, array{slug: string, title: string, url: string, file_name: string, file_size: int, last_modified: int, status: string}>
     */
    public function all(string $search = ''): array
    {
        $dir = $this->directory();
        $meta = $this->readMeta();
        $files = File::glob($dir.DIRECTORY_SEPARATOR.'*.html') ?: [];
        $items = [];

        foreach ($files as $file) {
            $slug = pathinfo($file, PATHINFO_FILENAME);
            if (! $this->isValidSlug($slug)) {
                continue;
            }

            $entryMeta = $meta[$slug] ?? [];
            $title = $entryMeta['title'] ?? ucwords(str_replace('-', ' ', $slug));
            $status = ($entryMeta['status'] ?? 'published') === 'draft' ? 'draft' : 'published';

            if ($search !== '') {
                $needle = mb_strtolower($search);
                $haystack = mb_strtolower($title.' '.$slug.' /'.$slug);
                if (! str_contains($haystack, $needle)) {
                    continue;
                }
            }

            $items[] = [
                'slug' => $slug,
                'title' => $title,
                'url' => '/'.$slug,
                'file_name' => basename($file),
                'file_size' => File::size($file),
                'last_modified' => File::lastModified($file),
                'status' => $status,
            ];
        }

        usort($items, fn (array $a, array $b): int => $b['last_modified'] <=> $a['last_modified']);

        return $items;
    }

    /**
     * @return array{slug: string, title: string, url: string, file_name: string, status: string, html: string, last_modified: int}|null
     */
    public function find(string $slug): ?array
    {
        $slug = $this->normalizeSlug($slug);
        if (! $this->isValidSlug($slug)) {
            return null;
        }

        $path = $this->safeFilePath($slug);
        if (! File::exists($path)) {
            return null;
        }

        $meta = $this->readMeta();
        $entryMeta = $meta[$slug] ?? [];

        return [
            'slug' => $slug,
            'title' => $entryMeta['title'] ?? ucwords(str_replace('-', ' ', $slug)),
            'url' => '/'.$slug,
            'file_name' => basename($path),
            'status' => ($entryMeta['status'] ?? 'published') === 'draft' ? 'draft' : 'published',
            'html' => File::get($path),
            'last_modified' => File::lastModified($path),
        ];
    }

    public function exists(string $slug): bool
    {
        $slug = $this->normalizeSlug($slug);
        if (! $this->isValidSlug($slug)) {
            return false;
        }

        return File::exists($this->safeFilePath($slug));
    }

    public function create(string $title, string $slug, string $html, string $status): void
    {
        $slug = $this->normalizeSlug($slug);
        $path = $this->safeFilePath($slug);

        if (File::exists($path)) {
            throw new RuntimeException("A page with URL '/{$slug}' already exists.");
        }

        $this->atomicWrite($path, $html);

        $meta = $this->readMeta();
        $meta[$slug] = [
            'title' => $title,
            'status' => $status === 'draft' ? 'draft' : 'published',
            'updated_at' => now()->toIso8601String(),
        ];
        $this->writeMeta($meta);
    }

    public function update(string $existingSlug, string $title, string $newSlug, string $html, string $status): string
    {
        $existingSlug = $this->normalizeSlug($existingSlug);
        $newSlug = $this->normalizeSlug($newSlug);

        $oldPath = $this->safeFilePath($existingSlug);
        if (! File::exists($oldPath)) {
            throw new RuntimeException('Original HTML file not found.');
        }

        $targetPath = $this->safeFilePath($newSlug);
        if ($newSlug !== $existingSlug && File::exists($targetPath)) {
            throw new RuntimeException("A page with URL '/{$newSlug}' already exists.");
        }

        $this->atomicWrite($targetPath, $html);

        if ($newSlug !== $existingSlug && File::exists($oldPath)) {
            File::delete($oldPath);
        }

        $meta = $this->readMeta();
        if ($newSlug !== $existingSlug) {
            unset($meta[$existingSlug]);
        }
        $meta[$newSlug] = [
            'title' => $title,
            'status' => $status === 'draft' ? 'draft' : 'published',
            'updated_at' => now()->toIso8601String(),
        ];
        $this->writeMeta($meta);

        return $newSlug;
    }

    public function delete(string $slug): void
    {
        $slug = $this->normalizeSlug($slug);
        $path = $this->safeFilePath($slug);

        if (File::exists($path)) {
            File::delete($path);
        }

        $meta = $this->readMeta();
        unset($meta[$slug]);
        $this->writeMeta($meta);
    }

    private function atomicWrite(string $path, string $contents): void
    {
        $dir = dirname($path);
        $tmp = tempnam($dir, 'cms_');
        if ($tmp === false) {
            throw new RuntimeException('Unable to allocate temporary file for writing.');
        }

        if (file_put_contents($tmp, $contents, LOCK_EX) === false) {
            @unlink($tmp);
            throw new RuntimeException('Failed to write file contents.');
        }

        @chmod($tmp, 0644);
        if (! @rename($tmp, $path)) {
            @unlink($tmp);
            throw new RuntimeException('Failed to finalize file write.');
        }
    }
}
