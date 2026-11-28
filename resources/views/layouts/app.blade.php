@php
    $locale = app()->getLocale();
    $alternateBase = request()->url();
    $locales = config('locales.available', []);
    $ogImage = asset('og-image.svg');
    $forcePreloader = request()->query('preloader') === '1';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f5f52">
    <meta name="referrer" content="strict-origin-when-cross-origin">

    <title>@yield('title', config('brand.name')) — {{ config('brand.name') }}</title>
    <meta name="description" content="@yield('description', __('site.seo.home.description'))">
    <meta name="robots" content="@yield('robots', 'index, follow')">

    <link rel="canonical" href="{{ $alternateBase }}">
    @foreach ($locales as $code => $localeConfig)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ $alternateBase.'?lang='.$code }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $alternateBase }}">

    {{-- Open Graph --}}
    <meta property="og:site_name" content="{{ config('brand.name') }}">
    <meta property="og:type" content="@yield('og:type', 'website')">
    <meta property="og:title" content="@yield('title', config('brand.name'))">
    <meta property="og:description" content="@yield('og:description', __('site.seo.home.description'))">
    <meta property="og:url" content="{{ $alternateBase }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ config('brand.name') }}">
    <meta property="og:locale" content="{{ $locale === 'km' ? 'km_KH' : 'en_US' }}">

    {{-- Twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', config('brand.name'))">
    <meta name="twitter:description" content="@yield('og:description', __('site.seo.home.description'))">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    @vite(['resources/js/app.js'])

    <script>
        (() => {
            document.documentElement.classList.add('js');

            try {
                const force = {{ $forcePreloader ? 'true' : 'false' }};

                if (force) {
                    window.sessionStorage.removeItem('tv_preloader_seen');
                }

                const seen = force ? null : window.sessionStorage.getItem('tv_preloader_seen');
                document.documentElement.classList.add(seen ? 'preloader-skip' : 'preloader-active');
            } catch {
                document.documentElement.classList.add('preloader-active');
            }
        })();
    </script>

    <style>
        .preloader-skip [data-preloader]{display:none!important}
        .preloader-active [data-navbar]{opacity:0}
        [data-leaf-fill],[data-leaf-vein],[data-preloader-word],[data-preloader-group]{opacity:0}
        [data-leaf-outline]{stroke-dasharray:500;stroke-dashoffset:500}
    </style>

    <noscript>
        <style>
            [data-reveal],[data-reveal-stagger] > *,[data-stagger] > *{opacity:1!important;transform:none!important;}
            [data-hero-line]{opacity:1!important;transform:none!important;}
            [data-preloader]{display:none!important;}
            [data-scroll-progress]{display:none!important;}
            .preloader-active [data-navbar]{opacity:1!important;}
        </style>
    </noscript>
</head>
    <body class="min-h-screen bg-cream text-ink antialiased">
    <div data-scroll-progress aria-hidden="true"></div>
    {{-- Leaf shape, defined once and reused by the wordmark and footer watermark --}}
    <svg class="absolute h-0 w-0 overflow-hidden" aria-hidden="true" focusable="false">
        <symbol id="leaf-shape" viewBox="0 0 44 48">
            <path d="M22 4C10.5 11.5 7 21 22 41C37 21 33.5 11.5 22 4Z"/>
            <path d="M22 11v24" stroke="var(--color-primary-deep)" stroke-width="1.5" stroke-linecap="round" opacity="0.45"/>
        </symbol>
    </svg>
    @include('partials.preloader')

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-primary focus:px-5 focus:py-3 focus:text-sm focus:font-medium focus:text-cream">
        {{ __('site.header.skip') }}
    </a>

    <x-header />

    <main id="main" @class(['pt-24' => ! request()->routeIs('home')])>
        @yield('content')
    </main>

    <x-footer />

    <x-apply-modal />

    {{-- @if (request()->routeIs('home'))
        <a href="{{ url('/?preloader=1') }}"
           class="replay-link fixed bottom-4 left-4 z-40 rounded-full border border-line bg-shell/90 px-3 py-2 font-sub text-xs font-medium text-primary shadow-soft backdrop-blur transition-colors hover:bg-primary hover:text-cream">
            {{ __('site.footer.replay') }}
        </a>
    @endif --}}
</body>
</html>