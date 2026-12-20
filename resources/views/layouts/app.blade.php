<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1e1b4b">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Training Institute Management System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-slate-800 antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-brand-950 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Skip to content
    </a>

    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
            <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-3 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:gap-6 lg:px-8 lg:py-4">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 rounded-xl outline-none transition focus-visible:ring-2 focus-visible:ring-brand-500/50 focus-visible:ring-offset-2">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-950 text-[11px] font-bold tracking-[0.16em] text-white shadow-sm ring-1 ring-inset ring-white/10">
                        TI
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="text-[15px] font-semibold tracking-tight text-slate-900">Training Institute</span>
                        <span class="mt-1.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Management System</span>
                    </span>
                </a>

                <x-navbar />
            </div>
        </header>

        <main id="main-content" class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
            @if (session('success'))
                <x-alert class="mb-6">{{ session('success') }}</x-alert>
            @endif

            @yield('content')
        </main>

        <x-footer />
    </div>

    @stack('scripts')
</body>
</html>
