@extends('admin.layouts.app')

@section('title', 'CMS Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
  <div class="page-header">
    <div>
      <h1 class="page-title">CMS Dashboard</h1>
      <p class="page-subtitle">Manage file-based Raw HTML pages, database menus, SEO metadata, and XML sitemap.</p>
    </div>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-label">Raw HTML Pages</div>
      <div class="stat-value">{{ $stats['raw_pages_total'] }}</div>
      <div class="stat-meta">{{ $stats['raw_pages_published'] }} published · Filesystem (`public/raw-pages/`)</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Menus &amp; Items</div>
      <div class="stat-value">{{ $stats['menus_total'] }}</div>
      <div class="stat-meta">{{ $stats['menu_items_total'] }} total items · Database</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">SEO Records</div>
      <div class="stat-value">{{ $stats['seo_total'] }}</div>
      <div class="stat-meta">Per-URL meta &amp; head scripts · Database</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">XML Sitemap</div>
      <div class="stat-value">{{ $stats['sitemap_exists'] ? 'Active' : 'Missing' }}</div>
      <div class="stat-meta">{{ $stats['sitemap_urls'] }} URLs · Physical `public/sitemap.xml`</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h2 style="font-size:1.1rem;">Quick Module Access</h2>
    </div>
    <div class="card-body" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem;">
      <a href="{{ route('admin.raw-pages.create') }}" class="btn btn-secondary">+ Create Raw HTML Page</a>
      <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">Manage Header &amp; Footer Menus</a>
      <a href="{{ route('admin.seo.create') }}" class="btn btn-secondary">+ Add SEO Configuration</a>
      <a href="{{ route('admin.sitemap.index') }}" class="btn btn-primary">Manage XML Sitemap</a>
    </div>
  </div>
@endsection
