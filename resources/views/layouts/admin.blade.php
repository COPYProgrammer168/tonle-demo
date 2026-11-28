@php
    $nav = [
        ['label' => __('admin.nav.dashboard'), 'route' => 'admin.dashboard', 'icon' => 'grid'],
        ['label' => __('admin.nav.jobs'), 'route' => 'admin.jobs.index', 'icon' => 'briefcase'],
        ['label' => __('admin.nav.projects'), 'route' => 'admin.projects.index', 'icon' => 'building'],
        ['label' => __('admin.nav.news'), 'route' => 'admin.news.index', 'icon' => 'news'],
        ['label' => __('admin.nav.pages'), 'route' => 'admin.pages.index', 'icon' => 'layout'],
        ['label' => __('admin.nav.applications'), 'route' => 'admin.applications.index', 'icon' => 'inbox'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('admin.nav.admin')) — {{ config('brand.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/js/app.js'])
</head>
    <body class="min-h-screen bg-cream text-ink antialiased">
    <div class="lg:flex">
        {{-- Sidebar --}}
        <aside class="hidden w-64 shrink-0 border-r border-line bg-primary-deep px-5 py-6 text-cream lg:flex lg:h-screen lg:flex-col lg:sticky lg:top-0">
            <a href="{{ route('admin.dashboard') }}" class="block">
                <x-wordmark variant="light" class="h-9" />
            </a>

            <nav class="mt-8 flex-1 space-y-1">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       @class([
                           'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                           'bg-cream/10 text-cream' => request()->routeIs($item['route'].'*') || request()->routeIs($item['route']),
                           'text-cream/65 hover:bg-cream/5 hover:text-cream' => ! (request()->routeIs($item['route'].'*') || request()->routeIs($item['route'])),
                       ])>
                        <span class="text-accent">@include('admin.partials.icon', ['name' => $item['icon']])</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-6 border-t border-cream/10 pt-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-cream/65 transition-colors hover:text-cream">
                    <span class="text-accent">@include('admin.partials.icon', ['name' => 'external'])</span>
                    {{ __('admin.nav.view_site') }}
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-left text-sm text-cream/65 transition-colors hover:text-cream">
                        <span class="text-accent">@include('admin.partials.icon', ['name' => 'logout'])</span>
                        {{ __('admin.nav.logout') }}
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main --}}
        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 border-b border-line bg-cream/90 backdrop-blur lg:hidden">
                <div class="flex items-center justify-between gap-4 px-4 py-3">
                    <a href="{{ route('admin.dashboard') }}">
                        <x-wordmark class="h-8" />
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-medium text-warm-gray">{{ __('admin.nav.logout') }}</button>
                    </form>
                </div>
                <nav class="no-scrollbar flex gap-1 overflow-x-auto px-3 pb-2">
                    @foreach ($nav as $item)
                        <a href="{{ route($item['route']) }}"
                           @class([
                               'whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-medium',
                               'bg-primary text-cream' => request()->routeIs($item['route'].'*') || request()->routeIs($item['route']),
                               'text-warm-gray' => ! (request()->routeIs($item['route'].'*') || request()->routeIs($item['route'])),
                           ])>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </header>

            <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-primary/20 bg-primary-soft px-4 py-3 text-sm text-primary">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>