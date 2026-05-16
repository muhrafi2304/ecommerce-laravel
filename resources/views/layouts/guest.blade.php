<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SneakerID') }}@yield('title', '')</title>

    <!-- Dark Mode Script - Must run before page render to prevent flash -->
    <script>
        (function() {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = stored || (prefersDark ? 'dark' : 'light');
            document.documentElement.className = theme;
        })();
    </script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Sora:wght@400;600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <!-- Tailwind CDN with inline config -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-surface-variant": "#434656",
                        "on-primary-fixed-variant": "#0038b6",
                        "on-tertiary-container": "#ffddd5",
                        "tertiary-container": "#bf3003",
                        "surface-container-low": "#f6f3f2",
                        "surface-container": "#f0edec",
                        "on-tertiary-fixed": "#3c0800",
                        "on-error": "#ffffff",
                        "primary-fixed": "#dde1ff",
                        "on-primary-container": "#dfe3ff",
                        "surface-tint": "#004ced",
                        "on-tertiary": "#ffffff",
                        "surface-container-high": "#ebe7e7",
                        "outline-variant": "#c3c5d9",
                        "tertiary": "#952200",
                        "on-secondary": "#ffffff",
                        "error": "#ba1a1a",
                        "on-surface": "#1c1b1b",
                        "outline": "#737688",
                        "primary-fixed-dim": "#b7c4ff",
                        "on-error-container": "#93000a",
                        "on-secondary-fixed": "#410001",
                        "on-background": "#1c1b1b",
                        "secondary": "#bc000a",
                        "on-primary-fixed": "#001452",
                        "inverse-primary": "#b7c4ff",
                        "surface-container-lowest": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-container-highest": "#e5e2e1",
                        "primary-container": "#0052ff",
                        "tertiary-fixed": "#ffdbd2",
                        "surface-bright": "#fcf8f8",
                        "secondary-container": "#e2241f",
                        "surface": "#fcf8f8",
                        "on-tertiary-fixed-variant": "#891e00",
                        "on-primary": "#ffffff",
                        "inverse-surface": "#313030",
                        "inverse-on-surface": "#f3f0ef",
                        "background": "#fcf8f8",
                        "surface-dim": "#dcd9d9",
                        "secondary-fixed": "#ffdad5",
                        "secondary-fixed-dim": "#ffb4aa",
                        "on-secondary-container": "#fffbff",
                        "tertiary-fixed-dim": "#ffb4a1",
                        "primary": "#003ec7",
                        "surface-variant": "#e5e2e1",
                        "on-secondary-fixed-variant": "#930005"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "container-max": "1440px",
                        "unit": "8px",
                        "margin-desktop": "64px",
                        "section-gap": "120px",
                        "gutter": "24px",
                        "margin-mobile": "20px"
                    },
                    fontFamily: {
                        "headline-xl-mobile": ["Sora"],
                        "body-lg": ["Inter"],
                        "label-caps": ["Inter"],
                        "headline-xl": ["Sora"],
                        "display-lg": ["Sora"],
                        "display-lg-mobile": ["Sora"],
                        "headline-md": ["Sora"],
                        "body-md": ["Inter"]
                    },
                    fontSize: {
                        "headline-xl-mobile": ["32px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "700"}],
                        "headline-xl": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "display-lg": ["64px", {"lineHeight": "1.1", "letterSpacing": "-0.04em", "fontWeight": "800"}],
                        "display-lg-mobile": ["40px", {"lineHeight": "1.1", "letterSpacing": "-0.03em", "fontWeight": "800"}],
                        "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    @stack('styles')
</head>
<body class="bg-background text-on-background font-body-md">
    <main class="min-h-screen flex items-center justify-center px-margin-mobile md:px-margin-desktop py-12">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="/" class="font-headline-xl text-headline-xl tracking-tighter text-on-surface dark:text-surface-bright">SneakerID</a>
            </div>
            <div class="bg-surface-container-lowest dark:bg-inverse-surface border border-outline-variant rounded-xl p-8">
                @yield('content')
            </div>
            <div class="text-center mt-8">
                <p class="text-on-surface-variant text-sm">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="text-primary hover:underline">Sign in</a>
                        @if (Route::has('register'))
                            <span class="mx-2">|</span>
                            <a href="{{ route('register') }}" class="text-primary hover:underline">Create account</a>
                        @endif
                    @endif
                </p>
            </div>
        </div>
    </main>

    <x-dark-toggle />
    <x-toast />

    @stack('scripts')
</body>
</html>
