<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\File;
use RuntimeException;

class SitemapService
{
    public const CHANGEFREQS = [
        'always',
        'hourly',
        'daily',
        'weekly',
        'monthly',
        'yearly',
        'never',
    ];

    public function __construct(private readonly RawPageService $rawPages) {}

    public function xmlPath(): string
    {
        return public_path('sitemap.xml');
    }

    private function configPath(): string
    {
        return storage_path('app/sitemap-config.json');
    }

    /**
     * @return array{enabled: bool, urls: array<string, array{included: bool, priority: string, changefreq: string}>}
     */
    public function getConfig(): array
    {
        $path = $this->configPath();
        if (! File::exists($path)) {
            return ['enabled' => true, 'urls' => []];
        }

        $decoded = json_decode(File::get($path), true);
        if (! is_array($decoded)) {
            return ['enabled' => true, 'urls' => []];
        }

        return [
            'enabled' => (bool) ($decoded['enabled'] ?? true),
            'urls' => is_array($decoded['urls'] ?? null) ? $decoded['urls'] : [],
        ];
    }

    /**
     * @param  array{enabled: bool, urls: array<string, array{included: bool, priority: string, changefreq: string}>}  $config
     */
    public function saveConfig(array $config): void
    {
        $path = $this->configPath();
        $dir = dirname($path);
        if (! File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $json = json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $this->atomicWrite($path, $json !== false ? $json : '{}');
    }

    /**
     * Collect all eligible URLs (homepage + published Raw HTML pages), deduplicated.
     *
     * @return array<int, array{url: string, label: string, lastmod: string, included: bool, priority: string, changefreq: string}>
     */
    public function collectCandidateUrls(): array
    {
        $config = $this->getConfig();
        $overrides = $config['urls'];

        $candidates = [
            '/' => [
                'url' => '/',
                'label' => 'Homepage',
                'lastmod' => now()->toDateString(),
            ],
        ];

        $defaultHomeSlug = SiteSetting::current()->default_home_slug ?: 'home';

        foreach ($this->rawPages->all() as $page) {
            if ($page['status'] !== 'published') {
                continue;
            }
            if ($page['slug'] === $defaultHomeSlug) {
                continue;
            }
            $url = $page['url'];
            if (! isset($candidates[$url])) {
                $candidates[$url] = [
                    'url' => $url,
                    'label' => $page['title'],
                    'lastmod' => date('Y-m-d', $page['last_modified']),
                ];
            }
        }

        $result = [];
        foreach ($candidates as $url => $item) {
            $ov = $overrides[$url] ?? [];
            $defaultPriority = $url === '/' ? '1.0' : '0.8';
            $defaultFreq = $url === '/' ? 'weekly' : 'monthly';

            $result[] = [
                'url' => $url,
                'label' => $item['label'],
                'lastmod' => $item['lastmod'],
                'included' => (bool) ($ov['included'] ?? true),
                'priority' => (string) ($ov['priority'] ?? $defaultPriority),
                'changefreq' => in_array($ov['changefreq'] ?? '', self::CHANGEFREQS, true)
                    ? $ov['changefreq']
                    : $defaultFreq,
            ];
        }

        return $result;
    }

    /**
     * @return array{exists: bool, url_count: int, last_generated: int|null, enabled: bool}
     */
    public function stats(): array
    {
        $path = $this->xmlPath();
        $config = $this->getConfig();

        if (! File::exists($path)) {
            return [
                'exists' => false,
                'url_count' => 0,
                'last_generated' => null,
                'enabled' => $config['enabled'],
            ];
        }

        $content = File::get($path);
        $count = 0;
        if ($content !== '') {
            $xml = @simplexml_load_string($content);
            if ($xml !== false && isset($xml->url)) {
                $count = count($xml->url);
            }
        }

        return [
            'exists' => true,
            'url_count' => $count,
            'last_generated' => File::lastModified($path),
            'enabled' => $config['enabled'],
        ];
    }

    public function generate(): int
    {
        $config = $this->getConfig();
        if (! $config['enabled']) {
            throw new RuntimeException('Sitemap generation is currently disabled in configuration.');
        }

        $baseUrl = rtrim(config('app.url', 'https://ai-consultant.agency'), '/');
        $candidates = $this->collectCandidateUrls();

        $seen = [];
        $urls = [];

        foreach ($candidates as $item) {
            if (! $item['included']) {
                continue;
            }
            $loc = $baseUrl.($item['url'] === '/' ? '/' : $item['url']);
            if (isset($seen[$loc])) {
                continue;
            }
            $seen[$loc] = true;
            $urls[] = [
                'loc' => $loc,
                'lastmod' => $item['lastmod'],
                'changefreq' => $item['changefreq'],
                'priority' => $item['priority'],
            ];
        }

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $u) {
            $lines[] = '  <url>';
            $lines[] = '    <loc>'.htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>';
            $lines[] = '    <lastmod>'.$u['lastmod'].'</lastmod>';
            $lines[] = '    <changefreq>'.$u['changefreq'].'</changefreq>';
            $lines[] = '    <priority>'.$u['priority'].'</priority>';
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';
        $xmlContent = implode("\n", $lines)."\n";

        $this->atomicWrite($this->xmlPath(), $xmlContent);

        return count($urls);
    }

    private function atomicWrite(string $path, string $contents): void
    {
        $dir = dirname($path);
        $tmp = tempnam($dir, 'smap_');
        if ($tmp === false) {
            throw new RuntimeException('Unable to allocate temporary file for sitemap.');
        }

        if (file_put_contents($tmp, $contents, LOCK_EX) === false) {
            @unlink($tmp);
            throw new RuntimeException('Failed to write sitemap XML.');
        }

        @chmod($tmp, 0644);
        if (! @rename($tmp, $path)) {
            @unlink($tmp);
            throw new RuntimeException('Failed to finalize sitemap.xml.');
        }
    }
}
