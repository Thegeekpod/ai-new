<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta content="web_standard" name="shell-type"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? "AI Consultant Agency | India's Enterprise AI & Automation Partner" }}</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary-fixed-dim": "#c8bfff",
                        "inverse-on-surface": "#223144",
                        "secondary-fixed": "#8ef2ff",
                        "surface-tint": "#c8bfff",
                        "on-primary-container": "#fffcff",
                        "surface-dim": "#031426",
                        "inverse-primary": "#5c3ce7",
                        "error": "#ffb4ab",
                        "background": "#031426",
                        "primary-container": "#7357ff",
                        "on-tertiary": "#24304b",
                        "on-tertiary-fixed": "#0e1b35",
                        "on-tertiary-container": "#fefcff",
                        "secondary-container": "#00c3d4",
                        "surface-container": "#102033",
                        "on-secondary": "#00363c",
                        "on-primary": "#2d009d",
                        "tertiary": "#bac6e9",
                        "on-error-container": "#ffdad6",
                        "on-tertiary-fixed-variant": "#3b4663",
                        "surface-container-highest": "#263649",
                        "on-background": "#d3e4fd",
                        "surface-container-lowest": "#000f20",
                        "surface-bright": "#2b3a4e",
                        "tertiary-fixed-dim": "#bac6e9",
                        "error-container": "#93000a",
                        "on-surface": "#d3e4fd",
                        "outline-variant": "#484555",
                        "inverse-surface": "#d3e4fd",
                        "on-primary-fixed": "#1a0064",
                        "outline": "#928ea1",
                        "on-error": "#690005",
                        "surface-container-high": "#1b2b3e",
                        "secondary": "#45dff0",
                        "surface-variant": "#263649",
                        "on-secondary-fixed-variant": "#004f56",
                        "primary-fixed": "#e5deff",
                        "secondary-fixed-dim": "#3cd9ea",
                        "on-secondary-fixed": "#001f23",
                        "surface": "#031426",
                        "on-surface-variant": "#c9c4d8",
                        "on-primary-fixed-variant": "#4313d0",
                        "tertiary-fixed": "#d9e2ff",
                        "on-secondary-container": "#004b52",
                        "tertiary-container": "#687493",
                        "primary": "#c8bfff",
                        "surface-container-low": "#0c1c2e"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "space-lg": "1.5rem",
                        "space-xs": "0.25rem",
                        "space-md": "1rem",
                        "gutter-mobile": "1rem",
                        "margin": "2rem",
                        "space-sm": "0.5rem",
                        "space-xl": "2.5rem",
                        "margin-mobile": "1.25rem",
                        "gutter": "1.5rem"
                    },
                    "fontFamily": {
                        "code": ["Inter", "monospace"],
                        "display": ["Space Grotesk", "sans-serif"],
                        "headline-md": ["Space Grotesk", "sans-serif"],
                        "body-lg": ["Inter", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "display-mobile": ["Space Grotesk", "sans-serif"],
                        "label-lg": ["Space Grotesk", "sans-serif"],
                        "label-md": ["Space Grotesk", "sans-serif"],
                        "body-sm": ["Inter", "sans-serif"],
                        "headline-sm": ["Space Grotesk", "sans-serif"],
                        "headline-lg": ["Space Grotesk", "sans-serif"],
                        "headline-lg-mobile": ["Space Grotesk", "sans-serif"]
                    },
                    "fontSize": {
                        "code": ["13px", { "lineHeight": "18px", "fontWeight": "500" }],
                        "display": ["56px", { "lineHeight": "64px", "letterSpacing": "-0.03em", "fontWeight": "700" }],
                        "headline-md": ["28px", { "lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "display-mobile": ["36px", { "lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "label-lg": ["14px", { "lineHeight": "20px", "letterSpacing": "0.04em", "fontWeight": "600" }],
                        "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.06em", "fontWeight": "600" }],
                        "body-sm": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "headline-sm": ["20px", { "lineHeight": "28px", "letterSpacing": "0em", "fontWeight": "600" }],
                        "headline-lg": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-lg-mobile": ["28px", { "lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "700" }]
                    }
                }
            }
        };
    </script>

    <!-- Common CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="bg-surface font-body-md text-on-surface antialiased min-h-screen selection:bg-primary-container selection:text-on-primary-container flex flex-col">

    <!-- Reusable Site Header & Navigation -->
    <x-header :active="$active ?? ''" />

    <!-- Main Content Area -->
    <div class="flex-grow">
        @yield('content')
    </div>

    <!-- Reusable Site Footer -->
    <x-footer />

    <!-- Consultation Booking Modal -->
    <x-modal-consultation />

    <!-- Common Application JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
