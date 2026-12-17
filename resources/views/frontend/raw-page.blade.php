<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $seo?->meta_title ?: ($page['title'] . ' — AI Consultant') }}</title>
  @if($seo?->meta_description)
    <meta name="description" content="{{ $seo->meta_description }}">
  @endif

  @if(!empty($siteSettings?->favicon_path))
    <link rel="icon" href="{{ asset($siteSettings->favicon_path) }}">
  @endif

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
  <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
  <link rel="stylesheet" href="{{ asset('css/main.css') }}">

  <script type="importmap">
    {
      "imports": {
        "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js"
      }
    }
  </script>

  {!! $rawHeadAssets !!}
  @if(!empty($siteSettings?->global_head_scripts))
    {!! $siteSettings->global_head_scripts !!}
  @endif
  @if($seo?->other_scripts)
    {!! $seo->other_scripts !!}
  @endif
</head>
<body>
  @if(!empty($siteSettings?->global_body_scripts))
    {!! $siteSettings->global_body_scripts !!}
  @endif

  @include('frontend.partials.header')

  <main id="main-content" class="{{ !empty($isHome) ? '' : 'raw-page-main' }}">
    {!! $rawBodyHtml !!}
  </main>

  @include('frontend.partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
  <script type="module" src="{{ asset('js/main.js') }}"></script>

  @if(!empty($siteSettings?->global_footer_scripts))
    {!! $siteSettings->global_footer_scripts !!}
  @endif
</body>
</html>
