<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\RawPageService;
use App\Services\SeoService;
use Illuminate\Http\Response;

class RawPageViewController extends Controller
{
    public function __construct(
        private readonly RawPageService $rawPages,
        private readonly SeoService $seoService,
    ) {}

    public function show(string $slug): Response
    {
        $page = $this->rawPages->find($slug);

        if ($page === null || $page['status'] !== 'published') {
            abort(404);
        }

        $html = $this->seoService->injectIntoRawHtml(
            $page['html'],
            '/'.$page['slug'],
            $page['title']
        );

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }
}
