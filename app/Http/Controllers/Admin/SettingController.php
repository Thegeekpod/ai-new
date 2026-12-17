<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\RawPageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private RawPageService $rawPages)
    {
    }

    public function index(): View
    {
        $settings = SiteSetting::current();
        $robotsPath = public_path('robots.txt');
        $robotsContent = File::exists($robotsPath) ? File::get($robotsPath) : "User-agent: *\nDisallow:\n";
        $rawPages = collect($this->rawPages->all())
            ->filter(fn (array $page) => ($page['status'] ?? '') === 'published')
            ->values();

        return view('admin.settings.index', compact('settings', 'robotsContent', 'rawPages'));
    }

    public function update(Request $request): RedirectResponse
    {
        $publishedSlugs = collect($this->rawPages->all())
            ->filter(fn (array $page) => ($page['status'] ?? '') === 'published')
            ->pluck('slug')
            ->all();

        $validated = $request->validate([
            'default_home_slug' => ['required', 'string', 'max:190'],
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:ico,png,svg,webp', 'max:1024'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_favicon' => ['nullable', 'boolean'],
            'robots_txt' => ['nullable', 'string', 'max:50000'],
            'global_head_scripts' => ['nullable', 'string', 'max:100000'],
            'global_body_scripts' => ['nullable', 'string', 'max:100000'],
            'global_footer_scripts' => ['nullable', 'string', 'max:100000'],
        ]);

        if (! empty($publishedSlugs) && ! in_array($validated['default_home_slug'], $publishedSlugs, true)) {
            return back()
                ->withErrors(['default_home_slug' => 'Selected default home page must be a published Raw Page.'])
                ->withInput();
        }

        $settings = SiteSetting::current();
        $uploadDir = public_path('uploads/site');
        File::ensureDirectoryExists($uploadDir);

        // Handle Logo upload / removal
        if ($request->boolean('remove_logo')) {
            $this->deletePublicAsset($settings->logo_path);
            $settings->logo_path = null;
        }
        if ($request->hasFile('logo')) {
            $this->deletePublicAsset($settings->logo_path);
            $file = $request->file('logo');
            $filename = 'logo-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $settings->logo_path = 'uploads/site/' . $filename;
        }

        // Handle Favicon upload / removal
        if ($request->boolean('remove_favicon')) {
            $this->deletePublicAsset($settings->favicon_path);
            $settings->favicon_path = null;
        }
        if ($request->hasFile('favicon')) {
            $this->deletePublicAsset($settings->favicon_path);
            $file = $request->file('favicon');
            $filename = 'favicon-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $settings->favicon_path = 'uploads/site/' . $filename;
        }

        $settings->default_home_slug = $validated['default_home_slug'];
        $settings->global_head_scripts = $validated['global_head_scripts'] ?? null;
        $settings->global_body_scripts = $validated['global_body_scripts'] ?? null;
        $settings->global_footer_scripts = $validated['global_footer_scripts'] ?? null;
        $settings->save();

        // Atomic write for physical public/robots.txt
        $robotsPath = public_path('robots.txt');
        $robotsTmp = $robotsPath . '.tmp.' . Str::random(6);
        $robotsText = str_replace("\r\n", "\n", (string) ($validated['robots_txt'] ?? ''));
        File::put($robotsTmp, $robotsText);
        @rename($robotsTmp, $robotsPath);

        return redirect()
            ->route('admin.settings.index')
            ->with('status', 'Site settings and robots.txt updated successfully.');
    }

    private function deletePublicAsset(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }
        $fullPath = public_path(ltrim($relativePath, '/'));
        if (str_starts_with(realpath(dirname($fullPath)) ?: '', realpath(public_path('uploads/site')) ?: '') && File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
