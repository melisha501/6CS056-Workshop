<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Training Institute Management System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-50 text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-slate-900 no-underline">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-xs font-extrabold tracking-wide text-white">
                    TI
                </span>
                <span class="text-lg font-bold tracking-tight">Training Institute</span>
            </a>

            <x-navbar />
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        @if (session('success'))
            <x-alert class="mb-6">{{ session('success') }}</x-alert>
        @endif

        @yield('content')
    </main>

    <x-footer />
</body>
</html>
