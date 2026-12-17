<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\RawPageController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SitemapController;
use App\Http\Controllers\Frontend\RawPageViewController;
use App\Models\Menu;
use App\Services\SeoService;
use App\Services\SitemapService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

// Frontend Homepage (Database-driven Menus + SEO)
Route::get('/', function (SeoService $seoService) {
    $seo = $seoService->findForUrl('/');

    $headerMenu = Menu::with(['rootItems' => function ($q): void {
        $q->where('is_active', true)->with(['activeChildren']);
    }])
        ->where('location', 'header')
        ->where('is_active', true)
        ->first();

    $footerMenu = Menu::with(['rootItems' => function ($q): void {
        $q->where('is_active', true);
    }])
        ->where('location', 'footer')
        ->where('is_active', true)
        ->first();

    return view('home', compact('seo', 'headerMenu', 'footerMenu'));
})->name('home');

// Public Physical XML Sitemap
Route::get('/sitemap.xml', function (SitemapService $sitemap) {
    $stats = $sitemap->stats();
    $path = $sitemap->xmlPath();

    if (! $stats['enabled'] || ! File::exists($path)) {
        abort(404);
    }

    return response(File::get($path), 200, [
        'Content-Type' => 'application/xml; charset=UTF-8',
    ]);
})->name('sitemap.public');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // 1. Raw HTML Pages (Filesystem)
        Route::get('/raw-pages', [RawPageController::class, 'index'])->name('raw-pages.index');
        Route::get('/raw-pages/create', [RawPageController::class, 'create'])->name('raw-pages.create');
        Route::post('/raw-pages', [RawPageController::class, 'store'])->name('raw-pages.store');
        Route::get('/raw-pages/{slug}/edit', [RawPageController::class, 'edit'])->name('raw-pages.edit');
        Route::put('/raw-pages/{slug}', [RawPageController::class, 'update'])->name('raw-pages.update');
        Route::get('/raw-pages/{slug}/preview', [RawPageController::class, 'preview'])->name('raw-pages.preview');
        Route::delete('/raw-pages/{slug}', [RawPageController::class, 'destroy'])->name('raw-pages.destroy');

        // 2. Menu Management (Database)
        Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
        Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
        Route::get('/menus/{menu}/edit', [MenuController::class, 'edit'])->name('menus.edit');
        Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
        Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
        Route::post('/menus/{menu}/items', [MenuController::class, 'storeItem'])->name('menus.items.store');
        Route::put('/menus/{menu}/items/{item}', [MenuController::class, 'updateItem'])->name('menus.items.update');
        Route::delete('/menus/{menu}/items/{item}', [MenuController::class, 'destroyItem'])->name('menus.items.destroy');
        Route::post('/menus/{menu}/reorder', [MenuController::class, 'reorderItems'])->name('menus.items.reorder');

        // 3. SEO Management (Database)
        Route::get('/seo', [SeoController::class, 'index'])->name('seo.index');
        Route::get('/seo/create', [SeoController::class, 'create'])->name('seo.create');
        Route::post('/seo', [SeoController::class, 'store'])->name('seo.store');
        Route::get('/seo/{seo}/edit', [SeoController::class, 'edit'])->name('seo.edit');
        Route::put('/seo/{seo}', [SeoController::class, 'update'])->name('seo.update');
        Route::delete('/seo/{seo}', [SeoController::class, 'destroy'])->name('seo.destroy');

        // 4. XML Sitemap Management (Filesystem)
        Route::get('/sitemap', [SitemapController::class, 'index'])->name('sitemap.index');
        Route::post('/sitemap/config', [SitemapController::class, 'saveConfig'])->name('sitemap.config');
        Route::post('/sitemap/generate', [SitemapController::class, 'generate'])->name('sitemap.generate');
    });
});

// Published Raw HTML Pages Catch-All (Clean URLs like /about-us, /services, /privacy-policy)
Route::get('/{slug}', [RawPageViewController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('raw-pages.public');
