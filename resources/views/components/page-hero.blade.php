@props([
    'page',
    'eyebrow' => null,
    'title' => null,
    'intro' => null,
])

@php
    $section = \App\Models\PageSection::query()
        ->active()
        ->onPage($page)
        ->section('hero')
        ->orderBy('sort_order')
        ->first();

    $headingTitle = $section?->title ?: $title;
    $headingIntro = $section?->subtitle ?: $intro;
    $image = $section?->image_url;
@endphp

@if ($image)
    <section class="relative isolate overflow-hidden border-b border-line/70 bg-primary-deep">
        <img src="{{ $image }}"
             alt="{{ $headingTitle }}"
             class="absolute inset-0 h-full w-full object-cover"
             fetchpriority="high"
             decoding="async" />
        <div class="absolute inset-0 bg-gradient-to-r from-primary-deep/90 via-primary-deep/65 to-primary-deep/25" aria-hidden="true"></div>

        <x-container class="relative py-20 lg:py-28">
            @if ($eyebrow)
                <p class="flex items-center gap-3 font-sub text-xs font-semibold uppercase tracking-[0.24em] text-accent-light">
                    <span class="h-px w-8 bg-current opacity-60" aria-hidden="true"></span>
                    {{ $eyebrow }}
                </p>
            @endif

            <h1 class="mt-5 max-w-3xl text-balance font-display text-4xl leading-tight text-cream sm:text-5xl">
                {{ $headingTitle }}
            </h1>

            @if ($headingIntro)
                <p class="mt-5 max-w-2xl text-pretty text-base leading-relaxed text-cream/80 sm:text-lg">
                    {{ $headingIntro }}
                </p>
            @endif
        </x-container>
    </section>
@else
    <section class="relative overflow-hidden border-b border-line/70 bg-shell">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-primary-soft/70 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-32 bottom-0 h-72 w-72 rounded-full bg-accent-soft/60 blur-3xl" aria-hidden="true"></div>
        <x-container class="relative py-16 lg:py-20">
            <x-section-heading
                :eyebrow="$eyebrow"
                :title="$headingTitle"
                :intro="$headingIntro"
                class="max-w-3xl"
                data-reveal />
        </x-container>
    </section>
@endif
