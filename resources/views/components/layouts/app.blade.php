<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'AdaptLearn' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
<div class="min-h-screen">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-blue-600 text-sm font-bold text-white shadow-sm">
                    A
                </div>
                <div>
                    <a href="{{ route('dashboard') }}" class="text-lg font-bold text-slate-900">
                        AdaptLearn
                    </a>
                    <p class="text-xs text-slate-500">AI-powered study coach</p>
                </div>
            </div>

            <nav class="flex items-center gap-3">
                <a
                    href="{{ route('dashboard') }}"
                    class="rounded-xl px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                >
                    Dashboard
                </a>

                <a
                    href="{{ route('study-sessions.create') }}"
                    class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
                >
                    New Session
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-8">
        {{ $slot }}
    </main>
</div>
</body>
</html>
