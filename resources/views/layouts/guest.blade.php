<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SneakerID') }}@yield('title', '')</title>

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

        html.dark, html.dark body,
        .dark body, .dark {
            background-color: #141316 !important;
            color: #e5e2e1 !important;
        }

        .dark .bg-surface { background-color: #141316 !important; }
        .dark .bg-surface-container-lowest { background-color: #121217 !important; }
        .dark .bg-surface-container { background-color: #211f26 !important; }
        .dark .text-on-surface { color: #e5e2e1 !important; }
        .dark .text-on-surface-variant { color: #cac5d5 !important; }
        .dark .text-primary { color: #b7c4ff !important; }
        .dark .border-outline { border-color: #9397a5 !important; }
        .dark .border-outline-variant { border-color: #44464f !important; }
        .dark input[type="text"],
        .dark input[type="email"],
        .dark input[type="password"] {
            background-color: #211f26 !important;
            border-color: #44464f !important;
            color: #e5e2e1 !important;
        }
        .dark input::placeholder { color: #cac5d5 !important; opacity: 0.5; }
    </style>

    @stack('styles')
</head>
<body class="bg-[#141316] text-[#e5e2e1] min-h-screen flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-sm">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="/" class="font-bold text-2xl text-[#e5e2e1]">SneakerID</a>
        </div>

        {{-- Auth Card --}}
        <div class="bg-[#121217] border border-[#44464f] rounded-xl p-6 md:p-8">
            @yield('content')
        </div>

        {{-- Footer --}}
        <div class="text-center mt-6">
            <p class="text-sm text-[#cac5d5]">
                @if (Route::has('register'))
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-[#b7c4ff] hover:text-[#dde1ff] font-medium">Create account</a>
                @endif
            </p>
        </div>
    </div>

    <x-dark-toggle />
    <x-toast />

    @stack('scripts')
</body>
</html>