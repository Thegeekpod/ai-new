<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SeoController extends Controller
{
    public function __construct(private readonly SeoService $seoService) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $records = SeoSetting::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('page_url', 'like', "%{$search}%")
                        ->orWhere('meta_title', 'like', "%{$search}%")
                        ->orWhere('meta_description', 'like', "%{$search}%");
                });
            })
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.seo.index', compact('records', 'search'));
    }

    public function create(): View
    {
        return view('admin.seo.form', [
            'mode' => 'create',
            'record' => new SeoSetting(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $normalizedUrl = $this->seoService->normalizeUrl((string) $request->input('page_url', ''));
        $request->merge(['page_url' => $normalizedUrl]);

        $data = $request->validate([
            'page_url' => [
                'required',
                'string',
                'max:255',
                'regex:/^\/[a-zA-Z0-9\-\/_]*$/',
                Rule::unique('seo_settings', 'page_url'),
            ],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'other_scripts' => ['nullable', 'string'],
        ], [
            'page_url.regex' => 'Page URL must start with "/" and contain only valid URL characters.',
        ]);

        SeoSetting::create($data);

        return redirect()
            ->route('admin.seo.index')
            ->with('success', "SEO settings for '{$data['page_url']}' created.");
    }

    public function edit(SeoSetting $seo): View
    {
        return view('admin.seo.form', [
            'mode' => 'edit',
            'record' => $seo,
        ]);
    }

    public function update(Request $request, SeoSetting $seo): RedirectResponse
    {
        $normalizedUrl = $this->seoService->normalizeUrl((string) $request->input('page_url', ''));
        $request->merge(['page_url' => $normalizedUrl]);

        $data = $request->validate([
            'page_url' => [
                'required',
                'string',
                'max:255',
                'regex:/^\/[a-zA-Z0-9\-\/_]*$/',
                Rule::unique('seo_settings', 'page_url')->ignore($seo->id),
            ],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'other_scripts' => ['nullable', 'string'],
        ], [
            'page_url.regex' => 'Page URL must start with "/" and contain only valid URL characters.',
        ]);

        $seo->update($data);

        return redirect()
            ->route('admin.seo.index')
            ->with('success', "SEO settings for '{$data['page_url']}' updated.");
    }

    public function destroy(SeoSetting $seo): RedirectResponse
    {
        $url = $seo->page_url;
        $seo->delete();

        return redirect()
            ->route('admin.seo.index')
            ->with('success', "SEO record for '{$url}' deleted.");
    }
}
