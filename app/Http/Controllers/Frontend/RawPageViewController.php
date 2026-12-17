<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\MenuService;
use App\Services\RawPageService;
use App\Services\SeoService;
use Illuminate\View\View;

class RawPageViewController extends Controller
{
    public function __construct(
        private readonly RawPageService $rawPages,
        private readonly SeoService $seoService,
        private readonly MenuService $menuService,
    ) {}

    public function show(string $slug): View
    {
        $page = $this->rawPages->find($slug);

        if ($page === null || $page['status'] !== 'published') {
            abort(404);
        }

        return $this->renderWithLayout($page);
    }

    /**
     * @param  array{slug: string, title: string, url: string, file_name: string, status: string, html: string, last_modified: int}  $page
     */
    public function renderWithLayout(array $page): View
    {
        $rawHtml = $page['html'];

        // Extract <style> and <link rel="stylesheet"> from raw page <head> if present
        $rawHeadAssets = '';
        if (preg_match('/<head\b[^>]*>(.*?)<\/head>/is', $rawHtml, $headMatch)) {
            preg_match_all('/<(?:style\b[^>]*>.*?<\/style>|link\b[^>]*rel=["\']stylesheet["\'][^>]*>)/is', $headMatch[1], $assetMatches);
            $rawHeadAssets = implode("\n  ", $assetMatches[0] ?? []);
        }

        // Extract <body> inner content if present, otherwise use entire raw HTML
        $rawBodyHtml = $rawHtml;
        if (preg_match('/<body\b[^>]*>(.*?)<\/body>/is', $rawHtml, $bodyMatch)) {
            $rawBodyHtml = $bodyMatch[1];
        }

        $seo = $this->seoService->findForUrl('/'.$page['slug']);
        $headerMenu = $this->menuService->getHeaderMenu();
        $footerMenu = $this->menuService->getFooterMenu();

        return view('frontend.raw-page', compact(
            'page',
            'rawHeadAssets',
            'rawBodyHtml',
            'seo',
            'headerMenu',
            'footerMenu',
        ));
    }
}
