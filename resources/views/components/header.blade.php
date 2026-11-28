@php
    $navItems = [
        ['label' => __('site.nav.home'), 'route' => 'home'],
        ['label' => __('site.nav.about'), 'route' => 'about'],
        ['label' => __('site.nav.businesses'), 'route' => 'businesses'],
        ['label' => __('site.nav.projects'), 'route' => 'projects'],
        ['label' => __('site.nav.csr'), 'route' => 'csr'],
        ['label' => __('site.nav.news'), 'route' => 'news'],
        ['label' => __('site.nav.careers'), 'route' => 'careers'],
    ];

    $activeRoute = request()->route()?->getName();

    // The desktop bar omits Home (the logo links home) and Contact (the
    // "Contact us" button covers it) so all remaining labels fit on one line
    // at 1024px in both languages. The overlay still lists every page.
    $desktopNavItems = array_values(array_filter(
        $navItems,
        fn (array $item) => ! in_array($item['route'], ['home', 'contact'], true),
    ));

    $activeIndex = -1;

    foreach ($desktopNavItems as $index => $item) {
        if ($activeRoute === $item['route'] || request()->routeIs($item['route'].'.*')) {
            $activeIndex = $index;
        }
    }

    $isHome = request()->routeIs('home');
@endphp

<div x-data="floatingNav({{ $isHome ? 'true' : 'false' }}, {{ $activeIndex }})"
     x-effect="document.body.classList.toggle('overflow-hidden', menuOpen)"
     @keydown.escape.window="contactOpen = false"
     class="relative z-[70]">
    <header data-navbar
         :data-solid="solid ? 'true' : 'false'"
         :class="[
                navHidden && ! menuOpen ? '-translate-y-24 opacity-0 pointer-events-none' : 'translate-y-0 opacity-100',
                solid ? 'border-line/60 bg-cream/80 shadow-soft backdrop-blur-xl' : 'border-transparent bg-transparent shadow-none',
            ]"
         class="fixed top-3 left-1/2 z-50 flex w-[calc(100%-2rem)] max-w-[1280px] -translate-x-1/2 items-center justify-between gap-2 rounded-full border px-2.5 py-1.5 transition-all duration-300 sm:top-4 sm:px-3 sm:py-2 will-change-transform">

        <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ config('brand.name') }} — {{ __('site.nav.home') }}">
            <span x-show="! solid" class="wordmark-on-dark">
                <x-wordmark variant="light" class="h-8 xl:h-9" />
            </span>
            <span x-show="solid" x-cloak>
                <x-wordmark class="h-8 xl:h-9" />
            </span>
        </a>

        {{-- Desktop links --}}
        <nav x-ref="links"
             class="nav-desktop relative hidden items-center gap-1 lg:flex"
             aria-label="{{ __('site.header.menu') }}"
             @mouseleave="setIndicatorToActive()">
            <span x-ref="indicator"
                  aria-hidden="true"
                  class="pointer-events-none absolute inset-y-1 rounded-full transition-all duration-300 ease-out motion-reduce:transition-none"
                  :class="solid ? 'bg-primary-soft/80' : 'bg-cream/15'"
                  :style="'left:' + indicator.left + 'px;width:' + indicator.width + 'px'"></span>

            @foreach ($desktopNavItems as $index => $item)
                <a x-ref="link{{ $index }}"
                   href="{{ route($item['route']) }}"
                   @mouseenter="setIndicator($el)"
                   @focus="setIndicator($el)"
                   @if ($activeRoute === $item['route'] || request()->routeIs($item['route'].'.*')) aria-current="page" @endif
                   :class="[solid ? 'text-warm-gray hover:text-primary' : 'text-cream/80 hover:text-cream', activeIndex === {{ $index }} ? (solid ? 'text-primary' : 'text-cream') : '']"
                   class="relative z-10 whitespace-nowrap rounded-full px-4 py-2 font-sub text-[17px] font-medium transition-colors 2xl:text-[18px]">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex shrink-0 items-center gap-2">
            {{-- Language switcher: inline segmented toggle --}}
            <x-lang-toggle class="hidden sm:inline-flex" />

            {{-- Contact dropdown --}}
            <div class="relative hidden lg:block" @click.outside="contactOpen = false">
                <button type="button"
                        @click="contactOpen = ! contactOpen"
                        :aria-expanded="contactOpen"
                        aria-controls="contact-menu"
                        :class="solid ? 'bg-primary text-cream hover:bg-primary-dark' : 'bg-accent text-primary-deep hover:bg-accent-dark'"
                        class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 font-sub text-sm font-medium tracking-wide shadow-soft transition-colors duration-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-light">
                    {{ __('site.actions.contact_us') }}
                    <svg class="h-3.5 w-3.5 transition-transform duration-200 motion-reduce:transition-none" :class="contactOpen && 'rotate-180'" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m5 8 5 5 5-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <div x-show="contactOpen"
                     x-cloak
                     x-transition.origin.top.right
                     id="contact-menu"
                     class="absolute right-0 top-full z-50 mt-2 w-80 overflow-hidden rounded-2xl border border-line bg-shell p-2 text-ink shadow-lift">
                    <div class="space-y-1">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('brand.contact.phone')) }}"
                           @click="contactOpen = false"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors hover:bg-sand">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-soft text-primary">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[0.65rem] font-semibold uppercase tracking-widest text-warm-gray">{{ __('site.footer.phone') }}</span>
                                <span class="block truncate text-sm font-medium text-ink">{{ config('brand.contact.phone') }}</span>
                            </span>
                        </a>

                        <a href="mailto:{{ config('brand.contact.email') }}"
                           @click="contactOpen = false"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors hover:bg-sand">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-soft text-primary">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.6"/>
                                    <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[0.65rem] font-semibold uppercase tracking-widest text-warm-gray">{{ __('site.footer.email') }}</span>
                                <span class="block truncate text-sm font-medium text-ink">{{ config('brand.contact.email') }}</span>
                            </span>
                        </a>

                        <a href="{{ config('brand.contact.telegram') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           @click="contactOpen = false"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors hover:bg-sand">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-soft text-primary">
                                <x-social-icon name="telegram" class="h-4 w-4" />
                            </span>
                            <span class="min-w-0">
                                <span class="block text-[0.65rem] font-semibold uppercase tracking-widest text-warm-gray">Telegram</span>
                                <span class="block truncate text-sm font-medium text-ink">@tonleverde</span>
                            </span>
                        </a>
                    </div>

                    <div class="mt-2 border-t border-line/70 px-3 pb-1 pt-3">
                        <p class="text-[0.65rem] font-semibold uppercase tracking-widest text-warm-gray">{{ __('site.footer.follow') }}</p>
                        <div class="mt-2 flex items-center gap-2">
                            @foreach (config('brand.social') as $social)
                                <a href="{{ $social['url'] }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="{{ $social['label'] }}"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line text-primary transition-colors hover:border-accent hover:bg-accent hover:text-primary-deep">
                                    <x-social-icon :name="$social['key']" class="h-4 w-4" />
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mobile hamburger --}}
            <button type="button"
                    x-ref="hamburger"
                    @click="openMenu()"
                    :aria-expanded="menuOpen"
                    aria-controls="mobile-menu"
                    :aria-label="menuOpen ? '{{ __('site.header.close') }}' : '{{ __('site.header.menu') }}'"
                    :class="solid ? 'border-line text-primary hover:bg-primary-soft' : 'border-cream/30 text-cream hover:bg-cream/10'"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full border transition-colors sm:h-10 sm:w-10 lg:hidden">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
    </header>

    {{-- Fullscreen mobile menu --}}
    <div x-show="menuOpen"
         x-cloak
         x-transition.opacity.duration.200ms
         x-ref="overlay"
         id="mobile-menu"
         role="dialog"
         aria-modal="true"
         aria-label="{{ __('site.header.menu') }}"
         @keydown.escape="closeMenu()"
         @keydown.tab="trapTab($event)"
         class="fixed inset-0 z-[60] bg-primary-deep text-cream">
        <div class="flex h-full flex-col">
            <div class="flex items-center justify-between px-5 py-4">
                <x-wordmark variant="light" class="h-8" />

                <button type="button"
                        @click="closeMenu()"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-cream/25 text-cream transition-colors hover:bg-cream/10"
                        aria-label="{{ __('site.header.close') }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-6 py-2" aria-label="{{ __('site.header.menu') }}">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       @click="closeMenu()"
                       style="animation-delay: {{ $loop->index * 50 }}ms"
                       class="menu-link flex items-center justify-between gap-4 border-b border-cream/10 py-3.5 whitespace-nowrap font-sub text-[clamp(1.25rem,5vw,1.375rem)]">
                        <span>{{ $item['label'] }}</span>
                        <svg class="h-5 w-5 shrink-0 text-accent" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                @endforeach
            </nav>

            <div class="space-y-5 border-t border-cream/10 px-6 py-6">
                <x-lang-toggle theme="overlay" class="inline-flex" />

                <div class="space-y-2.5 text-sm text-cream/80">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('brand.contact.phone')) }}"
                       class="flex items-center gap-3 transition-colors hover:text-cream">
                        <svg class="h-4 w-4 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                        </svg>
                        <span>{{ config('brand.contact.phone') }}</span>
                    </a>
                    <a href="mailto:{{ config('brand.contact.email') }}"
                       class="flex items-center gap-3 transition-colors hover:text-cream">
                        <svg class="h-4 w-4 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.6"/>
                            <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                        </svg>
                        <span>{{ config('brand.contact.email') }}</span>
                    </a>
                    <a href="{{ config('brand.contact.telegram') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="flex items-center gap-3 transition-colors hover:text-cream">
                        <x-social-icon name="telegram" class="h-4 w-4 shrink-0 text-accent" />
                        <span>Telegram</span>
                    </a>
                </div>

                <div class="flex items-center gap-2">
                    @foreach (config('brand.social') as $social)
                        <a href="{{ $social['url'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="{{ $social['label'] }}"
                           class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-cream/20 text-cream/80 transition-colors hover:border-accent hover:bg-accent hover:text-primary-deep">
                            <x-social-icon :name="$social['key']" class="h-4 w-4" />
                        </a>
                    @endforeach
                </div>

                <p class="text-xs text-cream/60">{{ config('brand.headquarters') }}, {{ config('brand.country') }}</p>
            </div>
        </div>
    </div>
</div>
