<!DOCTYPE html>
<html lang="ru" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'Система управления библиотечным фондом: каталог книг, читатели, выдачи и бронирование.')">

    {{-- @yield substitutes a per-page <title>; the second argument is the default --}}
    <title>@yield('title', 'Библиотека') — LibrarySystem</title>

    {{-- Vite injects the compiled CSS + JS with cache-busting hashes --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Page-specific <head> additions (e.g. extra meta) --}}
    @stack('head')
</head>
<body class="min-h-screen flex flex-col text-on-surface">

    {{-- Accessibility: lets keyboard users jump straight to content --}}
    <a href="#main"
       class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:top-3 focus:left-3 focus:rounded-full focus:bg-primary focus:px-4 focus:py-2 focus:text-on-primary">
        Перейти к содержимому
    </a>

    {{-- Shared site header + navigation --}}
    @include('partials.header')

    {{-- Main content area. Each page fills @section('content') --}}
    <main id="main" class="flex-1 w-full">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </div>
    </main>

    {{-- Shared site footer --}}
    @include('partials.footer')

    {{-- Page-specific scripts pushed via @push('scripts') --}}
    @stack('scripts')
</body>
</html>
