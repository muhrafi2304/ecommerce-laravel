<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo-meta />

    <script>
        (function() {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = stored || (prefersDark ? 'dark' : 'light');
            document.documentElement.className = theme;
        })();
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@400;600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#003ec7',
                        secondary: '#bc000a',
                        error: '#ba1a1a',
                    },
                    fontFamily: {
                        sans: ['Figtree', 'Inter', 'sans-serif'],
                    },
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

    @stack('styles')
</head>
<body class="bg-[#141316] text-[#e5e2e1] min-h-screen">
    <x-navbar />
    <x-toast />
    <main class="min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            @yield('content')
        </div>
    </main>
    <x-footer />
    @stack('scripts')
</body>
</html>