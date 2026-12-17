@extends('admin.layouts.app')

@section('title', 'CMS Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">CMS Dashboard</h1>
      <p class="text-secondary mb-0 small">Manage file-based Raw HTML pages, database menus, SEO metadata, and XML sitemap.</p>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card h-100 border shadow-sm rounded-3">
        <div class="card-body">
          <div class="text-uppercase text-muted fw-bold small">Raw HTML Pages</div>
          <div class="display-6 fw-bold my-2 font-heading">{{ $stats['raw_pages_total'] }}</div>
          <div class="text-secondary small">{{ $stats['raw_pages_published'] }} published · Filesystem</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card h-100 border shadow-sm rounded-3">
        <div class="card-body">
          <div class="text-uppercase text-muted fw-bold small">Menus &amp; Items</div>
          <div class="display-6 fw-bold my-2 font-heading">{{ $stats['menus_total'] }}</div>
          <div class="text-secondary small">{{ $stats['menu_items_total'] }} total items · Database</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card h-100 border shadow-sm rounded-3">
        <div class="card-body">
          <div class="text-uppercase text-muted fw-bold small">SEO Records</div>
          <div class="display-6 fw-bold my-2 font-heading">{{ $stats['seo_total'] }}</div>
          <div class="text-secondary small">Per-URL meta &amp; scripts · Database</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card h-100 border shadow-sm rounded-3">
        <div class="card-body">
          <div class="text-uppercase text-muted fw-bold small">XML Sitemap</div>
          <div class="display-6 fw-bold my-2 font-heading">{{ $stats['sitemap_exists'] ? 'Active' : 'Missing' }}</div>
          <div class="text-secondary small">{{ $stats['sitemap_urls'] }} URLs · Physical XML</div>
        </div>
      </div>
    </div>
  </div>

  <div class="card border shadow-sm rounded-3">
    <div class="card-header bg-white py-3">
      <h2 class="h6 fw-bold mb-0">Quick Module Access</h2>
    </div>
    <div class="card-body">
      <div class="row g-2">
        <div class="col-12 col-sm-6 col-lg-3">
          <a href="{{ route('admin.raw-pages.create') }}" class="btn btn-outline-secondary w-100">+ Create Raw HTML Page</a>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
          <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary w-100">Manage Menus</a>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
          <a href="{{ route('admin.seo.create') }}" class="btn btn-outline-secondary w-100">+ Add SEO Configuration</a>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
          <a href="{{ route('admin.sitemap.index') }}" class="btn btn-cms-primary w-100">Manage XML Sitemap</a>
        </div>
      </div>
    </div>
  </div>
@endsection
