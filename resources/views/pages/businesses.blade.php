@extends('layouts.app')

@section('title', __('site.nav.businesses'))
@section('description', __('site.seo.businesses.description'))

@section('content')
    <x-page-hero
        page="businesses"
        :eyebrow="__('site.businesses.eyebrow')"
        :title="__('site.businesses.title')"
        :intro="__('site.businesses.intro')" />

    <section class="py-16 lg:py-20">
        <x-container class="space-y-16 lg:space-y-24">
            @foreach (config('brand.subsidiaries') as $index => $subsidiary)
                @php $key = $subsidiary['key']; @endphp
                <article class="grid gap-10 lg:grid-cols-2 lg:items-center lg:gap-16">
                    <div @class(['relative', 'lg:order-2' => $index % 2 === 1]) data-reveal>
                        <x-media :src="'images/business-'.$key.'.jpg'" :variant="$key" :alt="$subsidiary['name']" ratio="aspect-[4/3]" class="rounded-[2rem] shadow-lift" />
                        <span class="absolute left-6 top-6 rounded-full bg-shell/90 px-4 py-1.5 text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-primary shadow-soft backdrop-blur">
                            {{ __('site.businesses.'.$key.'.sector') }}
                        </span>
                    </div>

                    <div @class(['lg:order-1' => $index % 2 === 1]) data-reveal style="transition-delay: 120ms">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-primary-light">
                            {{ __('site.nav.businesses') }}
                        </p>
                        <h2 class="mt-3 font-display text-3xl leading-tight text-ink sm:text-4xl">{{ $subsidiary['name'] }}</h2>
                        <p class="mt-2 font-sub text-base font-medium text-accent-dark">{{ __('site.businesses.'.$key.'.tagline') }}</p>
                        <p class="mt-5 text-pretty leading-relaxed text-warm-gray">{{ __('site.businesses.'.$key.'.body') }}</p>

                        <div class="mt-8">
                            <h3 class="text-xs font-semibold uppercase tracking-[0.22em] text-primary">
                                {{ __('site.common.services') }}
                            </h3>
                            <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                                @foreach (__('site.businesses.'.$key.'.services') as $service)
                                    <li class="flex items-start gap-2.5 text-sm text-ink/85">
                                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-primary-soft">
                                            <svg class="h-3 w-3 text-primary" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        <span>{{ $service }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-8">
                            <x-button href="mailto:{{ config('brand.contact.email') }}" variant="outline" icon="arrow">
                                {{ __('site.actions.get_in_touch') }}
                            </x-button>
                        </div>
                    </div>
                </article>
            @endforeach
        </x-container>
    </section>

    <section class="border-t border-line/70 bg-shell py-16">
        <x-container>
            <div data-reveal class="flex flex-col items-start gap-6 rounded-[2rem] bg-primary px-8 py-10 text-cream sm:flex-row sm:items-center sm:justify-between sm:px-12">
                <div>
                    <h2 class="font-display text-2xl sm:text-3xl">{{ __('site.home.cta_title') }}</h2>
                    <p class="mt-2 max-w-lg text-sm text-cream/80">{{ __('site.home.cta_text') }}</p>
                </div>
                <x-button href="mailto:{{ config('brand.contact.email') }}" variant="accent" icon="arrow" class="shrink-0">
                    {{ __('site.actions.get_in_touch') }}
                </x-button>
            </div>
        </x-container>
    </section>
@endsection
