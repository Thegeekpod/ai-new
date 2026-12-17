<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RawPageService;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Throwable;

class RawPageController extends Controller
{
    public function __construct(
        private readonly RawPageService $rawPages,
        private readonly SeoService $seoService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $all = $this->rawPages->all($search);
        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));
        $slice = array_slice($all, ($page - 1) * $perPage, $perPage);

        $pages = new LengthAwarePaginator(
            $slice,
            count($all),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.raw-pages.index', compact('pages', 'search'));
    }

    public function create(): View
    {
        $defaultHtml = "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n  <meta charset=\"UTF-8\">\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n  <title>New Page</title>\n</head>\n<body>\n  <main style=\"max-width:960px;margin:60px auto;padding:0 24px;font-family:Inter,sans-serif;\">\n    <h1>New Raw HTML Page</h1>\n    <p>Edit this HTML directly in the CMS editor.</p>\n  </main>\n</body>\n</html>";

        return view('admin.raw-pages.editor', [
            'mode' => 'create',
            'page' => [
                'title' => '',
                'slug' => '',
                'html' => $defaultHtml,
                'status' => 'published',
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:120'],
            'html' => ['required', 'string'],
            'status' => ['required', 'in:published,draft'],
        ]);

        $slug = $this->rawPages->normalizeSlug($data['slug']);
        if (! $this->rawPages->isValidSlug($slug)) {
            return back()->withInput()->withErrors([
                'slug' => 'Slug must contain only lowercase letters, numbers, and hyphens (and not a reserved route).',
            ]);
        }

        if ($this->rawPages->exists($slug)) {
            return back()->withInput()->withErrors([
                'slug' => "A Raw Page at '/{$slug}' already exists.",
            ]);
        }

        try {
            $this->rawPages->create($data['title'], $slug, $data['html'], $data['status']);
        } catch (Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.raw-pages.edit', $slug)
            ->with('success', "Raw HTML page '/{$slug}' created successfully.");
    }

    public function edit(string $slug): View
    {
        $page = $this->rawPages->find($slug);
        abort_if($page === null, 404);

        return view('admin.raw-pages.editor', [
            'mode' => 'edit',
            'page' => $page,
        ]);
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:120'],
            'html' => ['required', 'string'],
            'status' => ['required', 'in:published,draft'],
        ]);

        $newSlug = $this->rawPages->normalizeSlug($data['slug']);
        if (! $this->rawPages->isValidSlug($newSlug)) {
            return back()->withInput()->withErrors([
                'slug' => 'Slug must contain only lowercase letters, numbers, and hyphens (and not a reserved route).',
            ]);
        }

        try {
            $savedSlug = $this->rawPages->update($slug, $data['title'], $newSlug, $data['html'], $data['status']);
        } catch (Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.raw-pages.edit', $savedSlug)
            ->with('success', "Raw HTML page '/{$savedSlug}' saved to filesystem.");
    }

    public function preview(string $slug): Response
    {
        $page = $this->rawPages->find($slug);
        abort_if($page === null, 404);

        $html = $this->seoService->injectIntoRawHtml($page['html'], '/'.$page['slug'], $page['title']);

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    public function destroy(string $slug): RedirectResponse
    {
        try {
            $this->rawPages->delete($slug);
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.raw-pages.index')
            ->with('success', "Deleted '/{$slug}.html' from filesystem.");
    }
}
