@php
    $location = config('brand.location');
    $locale = app()->getLocale();
    $address = $locale === 'km' ? $location['address_km'] : $location['address_en'];
    $hours = $locale === 'km' ? $location['hours_km'] : $location['hours_en'];

    $explore = [
        ['label' => __('site.nav.about'), 'route' => 'about'],
        ['label' => __('site.nav.businesses'), 'route' => 'businesses'],
        ['label' => __('site.nav.projects'), 'route' => 'projects'],
        ['label' => __('site.nav.csr'), 'route' => 'csr'],
        ['label' => __('site.nav.news'), 'route' => 'news'],
        ['label' => __('site.nav.careers'), 'route' => 'careers'],
    ];

    $socials = collect(config('brand.social'))
        ->filter(fn ($social) => in_array($social['key'], ['facebook', 'youtube', 'linkedin'], true))
        ->map(fn ($social) => ['label' => $social['label'], 'url' => $social['url']])
        ->push(['label' => 'Telegram', 'url' => config('brand.contact.telegram')]);

    $newsletterI18n = [
        'success' => __('site.footer.newsletter.success'),
        'error' => __('site.footer.newsletter.error'),
        'network' => __('site.footer.newsletter.network'),
    ];
@endphp

<footer class="relative overflow-clip bg-primary-deep text-cream">
    {{-- White leaf watermark, bottom-right, partly cropped --}}
    <div class="leaf-watermark pointer-events-none absolute -bottom-12 -right-12 z-0 rotate-[-15deg]" aria-hidden="true">
        <svg data-parallax="0.09"
             class="h-full w-full text-white/[0.07] motion-reduce:transform-none"
             viewBox="0 0 44 48" fill="none">
            <use href="#leaf-shape" fill="currentColor"/>
        </svg>
    </div>

    {{-- Body --}}
    <div class="relative z-10 pt-12 sm:pt-20">
        <x-container class="grid grid-cols-2 gap-10 pb-16 lg:grid-cols-12 lg:gap-8" data-stagger>
            <div class="col-span-2 lg:col-span-4">
                <a href="{{ route('home') }}" aria-label="{{ config('brand.name') }} — {{ __('site.nav.home') }}">
                    <x-wordmark variant="footer" class="h-12 sm:h-14" />
                </a>
                <p class="mt-5 max-w-xs text-pretty text-sm leading-relaxed text-cream/90">
                    {{ __('site.footer.statement') }}
                </p>
            </div>

            <nav class="lg:col-span-2 lg:col-start-6" aria-label="{{ __('site.footer.explore') }}">
                <h3 class="footer-title font-sub text-xs font-semibold uppercase tracking-[0.22em] text-accent-light">
                    {{ __('site.footer.explore') }}
                </h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @foreach ($explore as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="link-underline text-cream/90 transition-colors hover:text-cream">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <nav class="lg:col-span-2" aria-label="{{ __('site.footer.company') }}">
                <h3 class="footer-title font-sub text-xs font-semibold uppercase tracking-[0.22em] text-accent-light">
                    {{ __('site.footer.company') }}
                </h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('contact') }}" class="link-underline text-cream/90 transition-colors hover:text-cream">{{ __('site.nav.contact') }}</a></li>
                    <li><a href="{{ route('privacy') }}" class="link-underline text-cream/90 transition-colors hover:text-cream">{{ __('site.footer.privacy') }}</a></li>
                    <li><a href="{{ route('terms') }}" class="link-underline text-cream/90 transition-colors hover:text-cream">{{ __('site.footer.terms') }}</a></li>
                </ul>
            </nav>

            <div class="col-span-2 lg:col-span-3 lg:col-start-10">
                <div class="rounded-2xl bg-primary-dark p-5">
                    <h3 class="footer-title font-sub text-xs font-semibold uppercase tracking-[0.22em] text-accent-light">
                        {{ __('site.footer.visit') }}
                    </h3>
                    <address class="mt-3 space-y-2 text-sm not-italic text-cream/90">
                        <p class="text-pretty">{{ $address }}</p>
                        <p>{{ $hours }}</p>
                        <p>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('brand.contact.phone')) }}" class="link-underline transition-colors hover:text-accent-light text-cream/90">{{ config('brand.contact.phone') }}</a>
                        </p>
                        <p>
                            <a href="mailto:{{ config('brand.contact.email') }}" class="link-underline break-all transition-colors hover:text-accent-light text-cream/90">{{ config('brand.contact.email') }}</a>
                        </p>
                    </address>
                    <a href="{{ $location['maps_url'] }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-cream/90 transition-colors hover:text-cream">
                        {{ __('site.footer.maps') }}
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>
        </x-container>
    </div>

    {{-- Bottom bar --}}
    <div class="relative z-10 border-t border-cream/15">
        <x-container class="flex flex-col gap-4 py-6 text-xs text-cream/90 sm:flex-row sm:items-start sm:justify-between">
            <div class="space-y-1">
                <p>&copy; {{ date('Y') }} {{ config('brand.name') }}</p>
                <p class="max-w-md text-pretty">{{ __('site.footer.demo') }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                @foreach ($socials as $social)
                    <a href="{{ $social['url'] }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="link-underline inline-flex items-center gap-1 transition-colors hover:text-accent-light text-cream/90">
                        {{ $social['label'] }}
                        <span aria-hidden="true">↗</span>
                    </a>
                @endforeach
            </div>
        </x-container>
    </div>

    {{-- Fixed back-to-top with scroll progress ring --}}
    <div x-data="backToTop">
        <button type="button"
                x-show="show"
                x-cloak
                x-transition.opacity.duration.200ms
                @click="toTop()"
                aria-label="{{ __('site.footer.back_to_top') }}"
                class="fixed bottom-6 right-6 z-40 inline-flex h-11 w-11 items-center justify-center rounded-full border border-cream/20 bg-primary-deep/90 text-cream shadow-soft backdrop-blur transition-colors hover:bg-primary-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-light">
            <svg class="absolute inset-0 h-full w-full -rotate-90" viewBox="0 0 44 44" aria-hidden="true">
                <circle cx="22" cy="22" r="20" fill="none" stroke="currentColor" stroke-width="2" class="text-cream/20" />
                <circle cx="22" cy="22"
                        r="20"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        class="text-accent"
                        :stroke-dasharray="circumference"
                        :stroke-dashoffset="circumference * (1 - progress)" />
            </svg>
            <svg class="relative h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M10 15V5m0 0-4 4m4-4 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
</footer>