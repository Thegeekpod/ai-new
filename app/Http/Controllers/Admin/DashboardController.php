<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\SeoSetting;
use App\Services\RawPageService;
use App\Services\SitemapService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly RawPageService $rawPages,
        private readonly SitemapService $sitemap,
    ) {}

    public function index(): View
    {
        $allRaw = $this->rawPages->all();
        $publishedRaw = array_filter($allRaw, fn (array $p): bool => $p['status'] === 'published');
        $sitemapStats = $this->sitemap->stats();

        $stats = [
            'raw_pages_total' => count($allRaw),
            'raw_pages_published' => count($publishedRaw),
            'menus_total' => Menu::count(),
            'menu_items_total' => MenuItem::count(),
            'seo_total' => SeoSetting::count(),
            'sitemap_exists' => $sitemapStats['exists'],
            'sitemap_urls' => $sitemapStats['url_count'],
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
