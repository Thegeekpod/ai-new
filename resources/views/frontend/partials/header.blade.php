@php
  $isHome = request()->is('/');
  $resolveNavUrl = function (string $url) use ($isHome): string {
      if (! $isHome && str_starts_with($url, '#')) {
          return url('/').$url;
      }
      return $url;
  };
@endphp

<!-- =======================================================================
     GLOBAL HEADER & NAVIGATION
     ======================================================================= -->
<header class="site-header" id="site-header">
  <div class="container header-inner">
    <a href="{{ $isHome ? '#hero' : url('/') }}" class="brand-logo" aria-label="AI Consultant Home">
      @if(!empty($siteSettings?->logo_path))
        <img src="{{ asset($siteSettings->logo_path) }}" alt="AI Consultant" class="brand-logo-img">
      @else
        <span class="brand-mark" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2L15.5 8.5L22 12L15.5 15.5L12 22L8.5 15.5L2 12L8.5 8.5L12 2Z" />
          </svg>
        </span>
        <span>AI Consultant</span>
      @endif
    </a>

    <nav class="nav-desktop" aria-label="Primary Navigation">
      @if(isset($headerMenu) && $headerMenu->rootItems->isNotEmpty())
        @foreach($headerMenu->rootItems as $item)
          @if($item->activeChildren->isNotEmpty())
            <div class="nav-item" data-dropdown>
              <a href="{{ $resolveNavUrl($item->url) }}" target="{{ $item->target }}" class="nav-link" aria-expanded="false" aria-haspopup="true">
                {{ $item->label }}
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
              </a>
              <div class="nav-dropdown nav-mega" role="menu">
                <div class="mega-grid">
                  @foreach($item->activeChildren as $child)
                    <a href="{{ $resolveNavUrl($child->url) }}" target="{{ $child->target }}" class="mega-item" role="menuitem">
                      <span class="mega-icon {{ $loop->even ? 'mega-icon--cyan' : '' }}"><i data-lucide="arrow-up-right"></i></span>
                      <span><strong>{{ $child->label }}</strong></span>
                    </a>
                  @endforeach
                </div>
              </div>
            </div>
          @else
            <div class="nav-item">
              <a href="{{ $resolveNavUrl($item->url) }}" target="{{ $item->target }}" class="nav-link {{ ($isHome && $loop->first) ? 'is-active' : '' }}">{{ $item->label }}</a>
            </div>
          @endif
        @endforeach
      @else
        <div class="nav-item"><a href="{{ $resolveNavUrl('#hero') }}" class="nav-link {{ $isHome ? 'is-active' : '' }}" data-nav="hero">Home</a></div>
        <div class="nav-item"><a href="{{ $resolveNavUrl('#services') }}" class="nav-link" data-nav="services">Services</a></div>
        <div class="nav-item"><a href="{{ $resolveNavUrl('#solutions') }}" class="nav-link" data-nav="solutions">Solutions</a></div>
        <div class="nav-item"><a href="{{ $resolveNavUrl('#industries') }}" class="nav-link" data-nav="industries">Industries</a></div>
        <div class="nav-item"><a href="{{ $resolveNavUrl('#case-studies') }}" class="nav-link" data-nav="case-studies">Case Studies</a></div>
        <div class="nav-item"><a href="{{ $resolveNavUrl('#process') }}" class="nav-link" data-nav="process">About</a></div>
      @endif
    </nav>

    <div class="header-actions">
      <button type="button" class="btn btn--primary btn--sm" data-open-modal="consultation">
        Let's Talk
      </button>
      <button type="button" class="mobile-toggle" id="mobile-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Navigation Drawer -->
<div class="mobile-menu" id="mobile-menu" data-lenis-prevent aria-hidden="true">
  <nav aria-label="Mobile Navigation">
    <ul class="mobile-nav-list">
      @if(isset($headerMenu) && $headerMenu->rootItems->isNotEmpty())
        @foreach($headerMenu->rootItems as $item)
          @if($item->activeChildren->isNotEmpty())
            <li class="mobile-acc-item">
              <button type="button" class="mobile-nav-link mobile-acc-btn" aria-expanded="false">
                <span>{{ $item->label }}</span>
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
              </button>
              <div class="mobile-sublinks" hidden>
                @foreach($item->activeChildren as $child)
                  <a href="{{ $resolveNavUrl($child->url) }}" target="{{ $child->target }}">{{ $child->label }}</a>
                @endforeach
              </div>
            </li>
          @else
            <li><a href="{{ $resolveNavUrl($item->url) }}" target="{{ $item->target }}" class="mobile-nav-link">{{ $item->label }}</a></li>
          @endif
        @endforeach
      @else
        <li><a href="{{ $resolveNavUrl('#hero') }}" class="mobile-nav-link">Home</a></li>
        <li><a href="{{ $resolveNavUrl('#services') }}" class="mobile-nav-link">Services</a></li>
        <li><a href="{{ $resolveNavUrl('#solutions') }}" class="mobile-nav-link">Solutions</a></li>
        <li><a href="{{ $resolveNavUrl('#industries') }}" class="mobile-nav-link">Industries</a></li>
        <li><a href="{{ $resolveNavUrl('#case-studies') }}" class="mobile-nav-link">Case Studies</a></li>
        <li><a href="{{ $resolveNavUrl('#process') }}" class="mobile-nav-link">About</a></li>
      @endif
    </ul>
  </nav>
  <div class="mobile-menu-footer">
    <button type="button" class="btn btn--primary btn--full" data-open-modal="consultation">
      Let's Talk — Book Consultation
    </button>
  </div>
</div>
