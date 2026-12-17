<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SitemapService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class SitemapController extends Controller
{
    public function __construct(private readonly SitemapService $sitemap) {}

    public function index(): View
    {
        $stats = $this->sitemap->stats();
        $candidates = $this->sitemap->collectCandidateUrls();
        $changefreqs = SitemapService::CHANGEFREQS;

        return view('admin.sitemap.index', compact('stats', 'candidates', 'changefreqs'));
    }

    public function saveConfig(Request $request): RedirectResponse
    {
        $enabled = $request->boolean('enabled');
        $rows = $request->input('urls', []);
        $cleanUrls = [];

        if (is_array($rows)) {
            foreach ($rows as $url => $settings) {
                $priority = (float) ($settings['priority'] ?? 0.8);
                $priority = max(0.0, min(1.0, $priority));
                $freq = (string) ($settings['changefreq'] ?? 'weekly');
                if (! in_array($freq, SitemapService::CHANGEFREQS, true)) {
                    $freq = 'weekly';
                }

                $cleanUrls[(string) $url] = [
                    'included' => isset($settings['included']),
                    'priority' => number_format($priority, 1, '.', ''),
                    'changefreq' => $freq,
                ];
            }
        }

        $this->sitemap->saveConfig([
            'enabled' => $enabled,
            'urls' => $cleanUrls,
        ]);

        return back()->with('success', 'Sitemap configuration saved.');
    }

    public function generate(): RedirectResponse
    {
        try {
            $count = $this->sitemap->generate();
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Generated physical public/sitemap.xml with {$count} URL(s).");
    }
}
