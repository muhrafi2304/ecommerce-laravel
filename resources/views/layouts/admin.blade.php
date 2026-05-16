<!DOCTYPE html>
<html class="light" lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config("app.name", "SneakerID") }} - Admin @yield("title", "")</title>

    <script>
        (function() {
            const stored = localStorage.getItem("theme");
            const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;
            const theme = stored || (prefersDark ? "dark" : "light");
            document.documentElement.className = theme;
        })();
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Sora:wght@400;600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-surface-variant": "#434656",
                        "on-primary-fixed-variant": "#0038b6",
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
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                    spacing: { "container-max": "1440px", "unit": "8px", "margin-desktop": "64px", "section-gap": "120px", "gutter": "24px", "margin-mobile": "20px" },
                    fontFamily: { "headline-xl-mobile": ["Sora"], "body-lg": ["Inter"], "label-caps": ["Inter"], "headline-xl": ["Sora"], "display-lg": ["Sora"], "display-lg-mobile": ["Sora"], "headline-md": ["Sora"], "body-md": ["Inter"] },
                    fontSize: { "headline-xl-mobile": ["32px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}], "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}], "label-caps": ["12px", {"lineHeight": "1", "letterSpacing": "0.1em", "fontWeight": "700"}], "headline-xl": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}], "display-lg": ["64px", {"lineHeight": "1.1", "letterSpacing": "-0.04em", "fontWeight": "800"}], "display-lg-mobile": ["40px", {"lineHeight": "1.1", "letterSpacing": "-0.03em", "fontWeight": "800"}], "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}], "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}] }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24; vertical-align: middle; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ========================================
           BASE DARK MODE - Applied to html element
           ======================================== */
        html.dark {
            color-scheme: dark;
        }

        html.dark body,
        html.dark {
            background-color: #141316 !important;
            color: #e5e2e1 !important;
        }

        /* ========================================
           DARK MODE - Applied when .dark class exists
           ======================================== */
        .dark body,
        .dark {
            background-color: #141316 !important;
            color: #e5e2e1 !important;
        }

        /* Backgrounds */
        .dark .bg-background { background-color: #141316 !important; }
        .dark .bg-surface { background-color: #141316 !important; }
        .dark .bg-surface-container-lowest { background-color: #121217 !important; }
        .dark .bg-surface-container-low { background-color: #1c1b1f !important; }
        .dark .bg-surface-container { background-color: #211f26 !important; }
        .dark .bg-surface-container-high { background-color: #2b2930 !important; }
        .dark .bg-surface-container-highest { background-color: #36343b !important; }
        .dark .bg-surface-variant { background-color: #44464f !important; }

        /* Text */
        .dark .text-on-surface { color: #e5e2e1 !important; }
        .dark .text-on-surface-variant { color: #cac5d5 !important; }
        .dark .text-on-background { color: #e5e2e1 !important; }
        .dark .text-primary { color: #b7c4ff !important; }
        .dark .text-secondary { color: #ffb4aa !important; }
        .dark .text-error { color: #ffb4ab !important; }
        .dark .text-outline { color: #9397a5 !important; }

        /* Borders */
        .dark .border-outline { border-color: #9397a5 !important; }
        .dark .border-outline-variant { border-color: #44464f !important; }
        .dark .border-primary { border-color: #b7c4ff !important; }

        /* Buttons */
        .dark .bg-primary { background-color: #b7c4ff !important; }
        .dark .bg-secondary { background-color: #ffb4aa !important; }
        .dark .bg-inverse-surface { background-color: #e5e2e1 !important; }

        /* Inputs */
        .dark input[type="text"],
        .dark input[type="email"],
        .dark input[type="password"],
        .dark input[type="number"],
        .dark select,
        .dark textarea {
            background-color: #211f26 !important;
            border-color: #44464f !important;
            color: #e5e2e1 !important;
        }
        .dark input::placeholder { color: #cac5d5 !important; opacity: 0.5; }

        /* Focus states */
        .dark *:focus {
            outline: none;
        }
        .dark *:focus-visible {
            outline: 2px solid #b7c4ff;
            outline-offset: 2px;
        }
    </style>
    @stack("styles")
</head>
<body class="bg-background text-on-background font-body-md">
    <div class="flex min-h-screen">
        <x-sidebar />
        <div class="flex-1 ml-64">
            <main class="p-8">
                @yield("content")
            </main>
        </div>
    </div>
    @stack("scripts")
</body>
</html>
