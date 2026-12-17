<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Admin CMS') — AI Consultant</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
  @stack('styles')
</head>
<body>
  <div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar">
      <div>
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
          <span class="admin-brand-mark" aria-hidden="true">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L15.5 8.5L22 12L15.5 15.5L12 22L8.5 15.5L2 12L8.5 8.5L12 2Z"/></svg>
          </span>
          <span>AI Consultant CMS</span>
        </a>

        <div class="admin-nav-label">Overview</div>
        <nav class="admin-nav" aria-label="Admin Navigation">
          <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
            <i data-lucide="layout-dashboard"></i>
            <span>Dashboard</span>
          </a>

          <div class="admin-nav-label" style="margin-top:0.75rem;">CMS Modules</div>

          <a href="{{ route('admin.raw-pages.index') }}" class="admin-nav-link {{ request()->routeIs('admin.raw-pages.*') ? 'is-active' : '' }}">
            <i data-lucide="file-code-2"></i>
            <span>Raw Pages</span>
          </a>

          <a href="{{ route('admin.menus.index') }}" class="admin-nav-link {{ request()->routeIs('admin.menus.*') ? 'is-active' : '' }}">
            <i data-lucide="list-tree"></i>
            <span>Menu Management</span>
          </a>

          <a href="{{ route('admin.seo.index') }}" class="admin-nav-link {{ request()->routeIs('admin.seo.*') ? 'is-active' : '' }}">
            <i data-lucide="search-check"></i>
            <span>SEO Management</span>
          </a>

          <a href="{{ route('admin.sitemap.index') }}" class="admin-nav-link {{ request()->routeIs('admin.sitemap.*') ? 'is-active' : '' }}">
            <i data-lucide="network"></i>
            <span>XML Sitemap</span>
          </a>
        </nav>
      </div>

      <div class="admin-sidebar-footer">
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="admin-nav-link">
          <i data-lucide="external-link"></i>
          <span>View Website</span>
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="admin-nav-link" style="width:100%; text-align:left;">
            <i data-lucide="log-out"></i>
            <span>Sign Out</span>
          </button>
        </form>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <div class="admin-topbar-left">
          <button type="button" class="admin-mobile-btn" id="admin-sidebar-toggle" aria-label="Toggle Menu">
            <i data-lucide="menu"></i>
          </button>
          <span style="font-family:var(--font-heading); font-weight:600; color:var(--text-secondary);">@yield('breadcrumb', 'CMS')</span>
        </div>
        <div style="display:flex; align-items:center; gap:0.75rem; font-size:0.86rem;">
          <span class="badge badge-violet">{{ auth()->user()->name ?? 'Admin' }}</span>
        </div>
      </header>

      <main class="admin-content">
        @if(session('success'))
          <div class="alert alert-success" role="status">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Dismiss">✕</button>
          </div>
        @endif

        @if(session('error'))
          <div class="alert alert-error" role="alert">
            <span>{{ session('error') }}</span>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Dismiss">✕</button>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  <script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
  <script>
    if (window.lucide) window.lucide.createIcons();
    const sidebar = document.getElementById('admin-sidebar');
    const toggle = document.getElementById('admin-sidebar-toggle');
    toggle?.addEventListener('click', () => sidebar?.classList.toggle('is-open'));
  </script>
  @stack('scripts')
</body>
</html>
