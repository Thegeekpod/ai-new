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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
  @stack('styles')
</head>
<body>
  <div class="d-flex min-vh-100">
    <!-- Responsive Offcanvas Sidebar (Always visible on lg+, slide-in drawer on mobile/tablet) -->
    <aside class="offcanvas-lg offcanvas-start cms-sidebar flex-shrink-0" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
      <div class="offcanvas-header border-bottom">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark fw-bold font-heading" id="adminSidebarLabel">
          <span class="cms-brand-mark" aria-hidden="true">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L15.5 8.5L22 12L15.5 15.5L12 22L8.5 15.5L2 12L8.5 8.5L12 2Z"/></svg>
          </span>
          <span>AI Consultant CMS</span>
        </a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"></button>
      </div>

      <div class="offcanvas-body d-flex flex-column justify-content-between h-100 p-3">
        <div>
          <a href="{{ route('admin.dashboard') }}" class="d-none d-lg-flex align-items-center gap-2 text-decoration-none text-dark fw-bold font-heading pb-3 mb-3 border-bottom">
            <span class="cms-brand-mark" aria-hidden="true">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L15.5 8.5L22 12L15.5 15.5L12 22L8.5 15.5L2 12L8.5 8.5L12 2Z"/></svg>
            </span>
            <span>AI Consultant CMS</span>
          </a>

          <div class="text-uppercase text-muted fw-bold small px-2 mb-2">Overview</div>
          <nav class="d-flex flex-column gap-1 mb-4" aria-label="Admin Navigation">
            <a href="{{ route('admin.dashboard') }}" class="cms-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
              <i data-lucide="layout-dashboard"></i>
              <span>Dashboard</span>
            </a>

            <div class="text-uppercase text-muted fw-bold small px-2 mt-3 mb-1">CMS Modules</div>

            <a href="{{ route('admin.raw-pages.index') }}" class="cms-nav-link {{ request()->routeIs('admin.raw-pages.*') ? 'active' : '' }}">
              <i data-lucide="file-code-2"></i>
              <span>Raw Pages</span>
            </a>

            <a href="{{ route('admin.menus.index') }}" class="cms-nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
              <i data-lucide="list-tree"></i>
              <span>Menu Management</span>
            </a>

            <a href="{{ route('admin.seo.index') }}" class="cms-nav-link {{ request()->routeIs('admin.seo.*') ? 'active' : '' }}">
              <i data-lucide="search-check"></i>
              <span>SEO Management</span>
            </a>

            <a href="{{ route('admin.sitemap.index') }}" class="cms-nav-link {{ request()->routeIs('admin.sitemap.*') ? 'active' : '' }}">
              <i data-lucide="network"></i>
              <span>XML Sitemap</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="cms-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
              <i data-lucide="settings"></i>
              <span>Settings</span>
            </a>
            <a href="{{ route('admin.git.index') }}" class="cms-nav-link {{ request()->routeIs('admin.git.*') ? 'active' : '' }}">
              <i data-lucide="git-branch"></i>
              <span>Git Sync</span>
            </a>
          </nav>
        </div>

        <div class="border-top pt-3 d-flex flex-column gap-1">
          <a href="{{ url('/') }}" target="_blank" rel="noopener" class="cms-nav-link">
            <i data-lucide="external-link"></i>
            <span>View Website</span>
          </a>
          <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="cms-nav-link w-100 border-0 bg-transparent text-start">
              <i data-lucide="log-out"></i>
              <span>Sign Out</span>
            </button>
          </form>
        </div>
      </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-w-0">
      <header class="bg-white border-bottom px-3 px-md-4 py-3 d-flex align-items-center justify-content-between sticky-top">
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Toggle Menu">
            <i data-lucide="menu"></i>
          </button>
          <span class="text-secondary fw-semibold font-heading">@yield('breadcrumb', 'CMS')</span>
        </div>
        <span class="badge rounded-pill text-bg-light border text-primary px-3 py-2">{{ auth()->user()->name ?? 'Admin' }}</span>
      </header>

      <main class="container-fluid p-3 p-md-4 flex-grow-1">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
  <script>
    if (window.lucide) window.lucide.createIcons();
  </script>
  @stack('scripts')
</body>
</html>
