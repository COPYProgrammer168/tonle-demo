@extends('layouts.app')

@section('title', __('site.nav.about'))
@section('description', __('site.seo.about.description'))

@section('content')
    {{-- Page hero --}}
    <x-page-hero
        page="about"
        :eyebrow="__('site.about.eyebrow')"
        :title="__('site.about.title')"
        :intro="__('site.about.intro')" />

    {{-- Story --}}
    <section class="py-20">
        <x-container class="grid gap-12 lg:grid-cols-2 lg:items-center lg:gap-16">
            <div class="relative order-2 lg:order-1" data-reveal>
                <x-media
                    :src="\App\Models\PageSection::query()->active()->onPage('about')->section('story')->orderBy('sort_order')->first()?->image ?: 'images/about-story.jpg'"
                    variant="homes"
                    :alt="__('site.about.story_title')"
                    ratio="aspect-[5/4]"
                    class="rounded-[2rem] shadow-lift" />
                <div class="absolute -bottom-5 right-6 hidden rounded-xl bg-accent px-5 py-4 text-primary-deep shadow-lift sm:block">
                    <p class="font-display text-2xl leading-none">{{ config('brand.founded') }}</p>
                    <p class="mt-1 text-[0.65rem] font-semibold uppercase tracking-[0.18em]">{{ __('site.common.founded') }}</p>
                </div>
            </div>

            <div class="order-1 lg:order-2" data-reveal style="transition-delay: 120ms">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-primary-light">{{ __('site.common.since') }} {{ config('brand.founded') }}</p>
                <h2 class="mt-4 text-balance font-display text-3xl leading-tight text-ink sm:text-4xl">
                    {{ __('site.about.story_title') }}
                </h2>
                <p class="mt-5 text-pretty leading-relaxed text-warm-gray">
                    {{ __('site.about.story_body') }}
                </p>

                <p class="mt-8 border-t border-line pt-6 text-sm text-warm-gray">
                    {{ __('site.common.since') }} {{ config('brand.founded') }} · {{ config('brand.headquarters') }}
                </p>
            </div>
        </x-container>
    </section>

    {{-- Timeline --}}
    <section class="border-y border-line/70 bg-shell py-20">
        <x-container>
            <x-section-heading
                :eyebrow="__('site.common.since').' '.config('brand.founded')"
                :title="__('site.about.timeline_title')"
                data-reveal />

            <ol class="mt-12" data-stagger>
                @foreach (__('site.about.timeline') as $year => $event)
                    <li class="grid gap-2 sm:grid-cols-[7rem_1fr] sm:gap-8">
                        <p class="font-display text-xl text-primary sm:text-2xl">
                            {{ $year === 'today' ? __('site.common.today') : $year }}
                        </p>
                        <div @class(['relative border-l border-line pl-6', 'pb-8' => ! $loop->last, 'pb-2' => $loop->last])>
                            <span class="absolute -left-[5px] top-2 h-2.5 w-2.5 rounded-full bg-accent ring-4 ring-shell" aria-hidden="true"></span>
                            <p class="text-pretty leading-relaxed text-warm-gray">{{ $event }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </x-container>
    </section>

    {{-- Vision & mission --}}
    <section class="py-20">
        <x-container>
            <x-section-heading
                :eyebrow="__('site.nav.about')"
                :title="__('site.about.vision_mission_title')"
                align="center"
                class="mx-auto"
                data-reveal />

            <div class="mt-12 grid gap-6 md:grid-cols-2">
                <x-card class="flex h-full flex-col" data-reveal>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-primary-soft text-primary">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6"/>
                        </svg>
                    </span>
                    <h3 class="mt-5 font-display text-xl text-ink">{{ __('site.about.vision.title') }}</h3>
                    <p class="mt-2 text-pretty leading-relaxed text-warm-gray">{{ __('site.about.vision.body') }}</p>
                </x-card>

                <x-card class="flex h-full flex-col" data-reveal style="transition-delay: 100ms">
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-accent-soft text-accent-dark">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.6"/>
                            <circle cx="12" cy="12" r="4.5" stroke="currentColor" stroke-width="1.6"/>
                            <circle cx="12" cy="12" r="1.2" fill="currentColor"/>
                        </svg>
                    </span>
                    <h3 class="mt-5 font-display text-xl text-ink">{{ __('site.about.mission.title') }}</h3>
                    <p class="mt-2 text-pretty leading-relaxed text-warm-gray">{{ __('site.about.mission.body') }}</p>
                </x-card>
            </div>
        </x-container>
    </section>

    {{-- Values --}}
    <section class="border-y border-line/70 bg-shell py-20">
        <x-container>
            <x-section-heading
                :eyebrow="__('site.nav.about')"
                :title="__('site.about.values_title')"
                align="center"
                class="mx-auto"
                data-reveal />

            <div class="mt-12 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                @foreach (['trust', 'craft', 'community', 'sustainability'] as $index => $valueKey)
                    <x-card class="flex h-full flex-col" data-reveal style="transition-delay: {{ $index * 90 }}ms">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-primary-soft text-primary">
                            <x-value-icon :name="$valueKey" />
                        </span>
                        <h3 class="mt-5 font-display text-xl text-ink">{{ __('site.values.'.$valueKey.'.title') }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-warm-gray">{{ __('site.values.'.$valueKey.'.body') }}</p>
                    </x-card>
                @endforeach
            </div>
        </x-container>
    </section>

    {{-- Leadership --}}
    <section class="py-20">
        <x-container>
            <x-section-heading
                :eyebrow="__('site.common.leadership')"
                :title="__('site.about.leadership.title')"
                :intro="__('site.about.leadership.intro')"
                data-reveal />

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (__('site.about.leadership.members') as $index => $member)
                    @php
                        $avatarTones = [
                            'bg-primary text-cream',
                            'bg-accent text-primary-deep',
                            'bg-primary-light text-cream',
                            'bg-accent-dark text-cream',
                        ];
                    @endphp
                    <x-card class="flex h-full flex-col items-center text-center" data-reveal style="transition-delay: {{ $index * 90 }}ms">
                        <span @class(['inline-flex h-20 w-20 items-center justify-center rounded-full font-display text-2xl shadow-soft', $avatarTones[$index % count($avatarTones)]])>
                            {{ $member['initials'] }}
                        </span>
                        <h3 class="mt-5 font-display text-lg text-ink">{{ $member['name'] }}</h3>
                        <p class="mt-1 text-sm text-warm-gray">{{ $member['role'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </x-container>
    </section>

    {{-- Awards --}}
    <section class="border-t border-line/70 bg-shell py-20">
        <x-container>
            <x-section-heading
                :eyebrow="__('site.common.awards')"
                :title="__('site.about.awards.title')"
                :intro="__('site.about.awards.intro')"
                data-reveal />

            <ul class="mt-10 divide-y divide-line overflow-hidden rounded-2xl border border-line/70 bg-cream shadow-soft">
                @foreach (__('site.about.awards.items') as $index => $award)
                    <li data-reveal style="transition-delay: {{ $index * 70 }}ms"
                        class="flex flex-col gap-2 p-6 sm:flex-row sm:items-center sm:gap-8">
                        <span class="inline-flex w-20 shrink-0 items-center justify-center rounded-full bg-primary-soft px-3 py-1.5 font-display text-base text-primary">
                            {{ $award['year'] }}
                        </span>
                        <div class="flex-1">
                            <p class="font-medium text-ink">{{ $award['title'] }}</p>
                            <p class="mt-0.5 text-sm text-warm-gray">{{ $award['org'] }}</p>
                        </div>
                        <svg class="hidden h-5 w-5 shrink-0 text-accent-dark sm:block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M8 4h8v5a4 4 0 0 1-8 0V4Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                            <path d="M8 5H5v2a3 3 0 0 0 3 3M16 5h3v2a3 3 0 0 1-3 3M12 13v4M9 20h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </li>
                @endforeach
            </ul>
        </x-container>
    </section>
@endsection
