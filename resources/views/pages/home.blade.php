@php
    // Responsive sources live beside the originals in public/images.
    $heroImages = [
        ['file' => 'hero-1', 'width' => 1600, 'height' => 1067],
        ['file' => 'hero-2', 'width' => 1600, 'height' => 1088],
        ['file' => 'hero-3', 'width' => 1600, 'height' => 1067],
    ];
    $heroWidths = [640, 960, 1280, 1600];

    // Slide copy lives in lang/{en,km}/site.php so both languages stay in sync.
    $slides = __('site.home.slides');

    $projects = \App\Models\Project::query()->latest()->take(6)->get();
    $news = \App\Models\News::query()->published()->latest('published_at')->take(6)->get();
    $subsidiaries = config('brand.subsidiaries');
@endphp

@extends('layouts.app')

@section('title', __('site.nav.home'))
@section('description', __('site.seo.home.description'))

@section('content')
    {{-- Hero: full-screen three-slide carousel. No dots, counters or timer. --}}
    <section data-hero
             role="region"
             aria-roledescription="carousel"
             aria-label="{{ __('site.home.hero_label') }}"
             tabindex="0"
             class="hero-screen relative isolate w-full overflow-hidden bg-primary-deep text-cream">

        {{-- Slides. Each image is stacked; GSAP wipes one over the next. --}}
        <div class="absolute inset-0">
            @foreach ($slides as $index => $slide)
                @php
                    $heroImage = $heroImages[$index];
                    $href = str_starts_with($slide['href'], 'projects?')
                        ? route('projects').'?'.substr($slide['href'], strlen('projects?'))
                        : route($slide['href']);

                    $srcset = fn (string $format) => collect($heroWidths)
                        ->map(fn (int $width) => asset("images/{$heroImage['file']}-{$width}.{$format}").' '.$width.'w')
                        ->implode(', ');
                @endphp

                <div data-hero-slide
                     class="absolute inset-0"
                     role="group"
                     aria-roledescription="slide"
                     aria-label="{{ $index + 1 }} / {{ count($slides) }}"
                     aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                     style="z-index: {{ $index === 0 ? 2 : 1 }}"
                     @if ($index > 0) inert @endif>

                    {{-- Image wrapper is slightly oversized so the scroll and
                         pointer parallax never expose an edge. --}}
                    <div data-hero-parallax class="absolute inset-x-0 -top-[8%] h-[116%]">
                        <picture class="block h-full w-full">
                            <source type="image/avif" srcset="{{ $srcset('avif') }}" sizes="100vw" />
                            <source type="image/webp" srcset="{{ $srcset('webp') }}" sizes="100vw" />
                            <img data-hero-media
                                 data-hero-image
                                 src="{{ asset("images/{$heroImage['file']}-1600.jpg") }}"
                                 srcset="{{ $srcset('jpg') }}"
                                 sizes="100vw"
                                 alt="{{ $slide['alt'] }}"
                                 width="{{ $heroImage['width'] }}"
                                 height="{{ $heroImage['height'] }}"
                                 loading="eager"
                                 fetchpriority="{{ $index === 0 ? 'high' : 'low' }}"
                                 decoding="async"
                                 @if ($index > 0) style="clip-path: inset(0 0 0 100%)" @endif
                                 class="h-full w-full object-cover" />
                        </picture>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ONE overlay above every slide (never inside a slide, so it cannot
             cross-fade or flicker) plus a static film-grain tile above it.
             Theme-independent; every alpha is a CSS variable in app.css. --}}
        <div class="hero-overlay pointer-events-none absolute inset-0 z-[4]" aria-hidden="true"></div>
        <div class="hero-grain pointer-events-none absolute inset-0 z-[5]" aria-hidden="true"></div>

        {{-- Copy, centred both axes, one block per slide. The grid stacks every
             slide in one cell so switching never changes the block height. --}}
        <div class="absolute inset-0 z-10 flex min-h-svh items-center justify-center pb-[max(4.5rem,env(safe-area-inset-bottom))] pt-[calc(5.5rem+env(safe-area-inset-top))] text-left">
            <x-container class="relative w-full">
                <div class="relative grid max-w-[820px]">
                    @foreach ($slides as $index => $slide)
                        @php
                            $href = str_starts_with($slide['href'], 'projects?')
                                ? route('projects').'?'.substr($slide['href'], strlen('projects?'))
                                : route($slide['href']);

                            // Tint only the final phrase of the headline.
                            $title = $slide['title'];
                            $cut = mb_strrpos($title, ' ');
                            $titleLead = $cut === false ? '' : mb_substr($title, 0, $cut + 1);
                            $titleAccent = $cut === false ? $title : mb_substr($title, $cut + 1);
                        @endphp

                        <div data-hero-copy
                             class="col-start-1 row-start-1 self-center {{ $index === 0 ? '' : 'invisible' }}"
                             aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                            <div data-hero-copy-inner class="will-change-transform">

                                <div class="overflow-hidden pb-[0.24em]">
                                    <p data-hero-line
                                       style="transform: translateY(115%); opacity: 0;"
                                       class="hero-eyebrow">
                                        <span class="hero-eyebrow-line" aria-hidden="true"></span>
                                        <span class="hero-eyebrow-dot" aria-hidden="true"></span>
                                        <span>{{ $slide['eyebrow'] }}</span>
                                    </p>
                                </div>

                                <div class="hero-headline-wrap mt-4 overflow-hidden pb-[0.34em]">
                                    <h1 data-hero-line
                                        style="transform: translateY(115%); opacity: 0;"
                                        class="hero-headline break-words">
                                        {{ $titleLead }}<span class="hero-headline-accent">{{ $titleAccent }}</span>
                                    </h1>
                                </div>

                                <div class="mt-8 overflow-hidden pb-[0.32em]">
                                    <div data-hero-line style="transform: translateY(115%); opacity: 0;">
                                        <a href="{{ $href }}" class="hero-cta" data-hero-cta>
                                            <span class="hero-cta-pill">
                                                <span>{{ $slide['cta'] }}</span>
                                                <span class="hero-cta-badge" aria-hidden="true">
                                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none">
                                                        <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-container>
        </div>

        {{-- Scroll cue (hidden on mobile and after the first scroll). --}}
        <div class="hero-scroll-cue z-20" aria-hidden="true"></div>

        {{-- Slide controls: counter + progress (left) and prev/next (right). --}}
        @if (config('hero.show_controls'))
            <div class="absolute inset-x-0 bottom-0 z-20 pb-[max(1.25rem,env(safe-area-inset-bottom))]">
                <x-container class="flex items-end justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="hero-counter" data-hero-counter>{{ sprintf('%02d / %02d', 1, count($slides)) }}</span>
                        <span class="hero-progress-track" aria-hidden="true">
                            <span class="hero-progress-bar" data-hero-progress></span>
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" class="hero-arrow-btn" data-hero-prev aria-label="{{ __('site.actions.previous') }}">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M16 10H5m0 0 4-4m-4 4 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button type="button" class="hero-arrow-btn" data-hero-next aria-label="{{ __('site.actions.next') }}">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </x-container>
            </div>
        @endif
    </section>

    {{-- Our businesses --}}
    <section class="py-20">
        <x-container>
            <x-section-heading
                :eyebrow="__('site.nav.businesses')"
                :title="__('site.home.businesses_title')"
                :intro="__('site.home.businesses_intro')"
                data-reveal />

            <div class="mt-12 grid gap-6 md:grid-cols-3" data-stagger>
                @foreach ($subsidiaries as $subsidiary)
                    @php $key = $subsidiary['key']; @endphp
                    <a href="{{ route('businesses') }}"
                       class="group relative block aspect-[3/4] overflow-hidden rounded-[2rem] shadow-soft">
                        <x-media :src="'images/business-'.$key.'.jpg'" :variant="$key" :alt="$subsidiary['name']" ratio="h-full" class="card-media h-full w-full" />
                        <div class="absolute inset-0 bg-gradient-to-t from-primary-deep/90 via-primary-deep/25 to-transparent" aria-hidden="true"></div>

                        <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-6">
                            <h3 class="card-title font-display text-2xl text-cream">{{ $subsidiary['name'] }}</h3>
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-cream/15 text-cream transition-colors group-hover:bg-accent group-hover:text-primary-deep">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </x-container>
    </section>

    {{-- Marquee --}}
    <section class="marquee overflow-hidden border-y border-cream/10 bg-primary-deep py-5" aria-label="{{ __('site.nav.projects') }}">
        <div class="marquee-track flex w-max items-center">
            @foreach ([0, 1] as $copy)
                <div class="flex shrink-0 items-center" @if ($copy) aria-hidden="true" @endif>
                    @foreach ($projects as $project)
                        <span class="flex items-center gap-6 whitespace-nowrap px-6 text-xs font-semibold uppercase tracking-[0.24em] text-cream/75">
                            {{ $project->name }}
                            <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                            {{ $project->location }}
                            <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                        </span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>

    {{-- Featured projects: pinned horizontal showcase --}}
    <section data-pin-scroll class="relative overflow-hidden py-20">
        <x-container data-pin-container>
            <x-section-heading
                :eyebrow="__('site.nav.projects')"
                :title="__('site.home.projects_title')"
                :intro="__('site.home.projects_intro')"
                data-reveal />

            <div data-pin-track data-stagger
                 class="pin-track no-scrollbar mt-10 flex snap-x snap-mandatory gap-6 overflow-x-auto pb-4 lg:w-max lg:overflow-visible">
                @foreach ($projects as $project)
                    <article class="w-[82vw] shrink-0 snap-start sm:w-[55vw] lg:w-[38vw] xl:w-[32vw]">
                        <div class="group relative overflow-hidden rounded-[2rem]">
                            <x-media :src="$project->image" variant="project" :alt="$project->name" ratio="aspect-[4/3]" class="card-media" />
                            <div class="card-overlay absolute inset-0 bg-gradient-to-t from-primary-deep/70 via-primary-deep/10 to-transparent" aria-hidden="true"></div>
                        </div>

                        <div class="mt-4 flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-display text-xl text-ink">{{ $project->name }}</h3>
                                <p class="mt-1 text-sm text-warm-gray">{{ $project->location }}</p>
                            </div>

                            <a href="{{ route('projects.show', $project) }}"
                               class="mt-1 inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-primary transition-colors hover:text-primary-light">
                                {{ __('site.home.view') }}
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </x-container>
    </section>

    {{-- News carousel --}}
    <section class="border-t border-line/70 bg-shell py-20">
        <x-container>
            <div x-data="newsCarousel">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <x-section-heading
                        :eyebrow="__('site.news.eyebrow')"
                        :title="__('site.home.news_title')"
                        :intro="__('site.home.news_intro')"
                        data-reveal />

                    <div class="flex shrink-0 items-center gap-2">
                        <button type="button"
                                @click="step(-1)"
                                :disabled="! canPrev"
                                aria-label="{{ __('site.actions.previous') }}"
                                class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-line text-primary transition-colors hover:border-accent hover:bg-accent hover:text-primary-deep disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:border-line disabled:hover:bg-transparent disabled:hover:text-primary">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M16 10H5m0 0 4-4m-4 4 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <button type="button"
                                @click="step(1)"
                                :disabled="! canNext"
                                aria-label="{{ __('site.actions.next') }}"
                                class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-line text-primary transition-colors hover:border-accent hover:bg-accent hover:text-primary-deep disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:border-line disabled:hover:bg-transparent disabled:hover:text-primary">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div x-ref="track"
                     data-stagger
                     @pointerdown="onPointerDown($event)"
                     @pointermove="onPointerMove($event)"
                     @pointerup="onPointerUp()"
                     @pointerleave="onPointerUp()"
                     @click.capture="onClickCapture($event)"
                     class="no-scrollbar mt-12 flex cursor-grab select-none snap-x snap-mandatory gap-6 overflow-x-auto pb-2 active:cursor-grabbing">
                    @foreach ($news as $article)
                        <div class="w-[78%] shrink-0 snap-start sm:w-[46%] lg:w-[24%]">
                            <x-news-card :article="$article" />
                        </div>
                    @endforeach
                </div>
            </div>
        </x-container>
    </section>
@endsection
