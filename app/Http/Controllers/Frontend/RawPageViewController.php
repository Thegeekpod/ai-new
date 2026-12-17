<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\MenuService;
use App\Services\RawPageService;
use App\Services\SeoService;
use Illuminate\View\View;

class RawPageViewController extends Controller
{
    public function __construct(
        private RawPageService $rawPages,
        private SeoService $seoService,
        private MenuService $menuService
    ) {
    }

    public function showHome(): View
    {
        $siteSettings = SiteSetting::current();
        $slug = $siteSettings->default_home_slug ?: 'home';
        $page = $this->rawPages->find($slug);

        if (! $page || $page['status'] !== 'published') {
            $page = $this->rawPages->find('home');
        }

        if (! $page || $page['status'] !== 'published') {
            abort(404);
        }

        return $this->renderWithLayout($page, '/', $siteSettings);
    }

    public function show(string $slug): View
    {
        $page = $this->rawPages->find($slug);

        if (! $page || $page['status'] !== 'published') {
            abort(404);
        }

        return $this->renderWithLayout($page, '/' . ltrim($slug, '/'), SiteSetting::current());
    }

    /**
     * Render any Raw Page inside the shared frontend layout (Header + Footer + SEO + Global Settings).
     */
    public function renderWithLayout(array $page, ?string $seoUrl = null, ?SiteSetting $siteSettings = null): View
    {
        $siteSettings ??= SiteSetting::current();
        $seoUrl ??= '/' . ltrim($page['slug'], '/');
        $seo = $this->seoService->findForUrl($seoUrl);
        $headerMenu = $this->menuService->getHeaderMenu();
        $footerMenu = $this->menuService->getFooterMenu();

        $rawHtml = $page['html'];
        $rawHeadAssets = '';
        $rawBodyHtml = $rawHtml;

        if (preg_match('/<head\b[^>]*>(.*?)<\/head>/is', $rawHtml, $headMatch)) {
            if (preg_match_all('/<(?:style|link)\b[^>]*>.*?(?:<\/style>)?/is', $headMatch[1], $assetMatches)) {
                $rawHeadAssets = implode("\n", $assetMatches[0]);
            }
        }

        if (preg_match('/<body\b[^>]*>(.*?)<\/body>/is', $rawHtml, $bodyMatch)) {
            $rawBodyHtml = $bodyMatch[1];
        }

        $isHome = $seoUrl === '/';

        return view('frontend.raw-page', [
            'page' => $page,
            'seo' => $seo,
            'headerMenu' => $headerMenu,
            'footerMenu' => $footerMenu,
            'rawHeadAssets' => $rawHeadAssets,
            'rawBodyHtml' => $rawBodyHtml,
            'siteSettings' => $siteSettings,
            'isHome' => $isHome,
        ]);
    }
}
