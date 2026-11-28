@extends('layouts.app')

@section('title', __('site.nav.csr'))
@section('description', __('site.seo.csr.description'))

@section('content')
    <x-page-hero
        page="csr"
        :eyebrow="__('site.csr.eyebrow')"
        :title="__('site.csr.title')"
        :intro="__('site.csr.intro')" />

    {{-- Pillars --}}
    <section class="py-16 lg:py-20">
        <x-container>
            <div class="grid gap-6 lg:grid-cols-3">
                @foreach (['education' => 'careers', 'environment' => 'csr', 'community' => 'homes'] as $pillarKey => $variant)
                    @php $pillar = __('site.csr.pillars.'.$pillarKey); @endphp
                    <x-card :padded="false" class="flex h-full flex-col overflow-hidden" data-reveal style="transition-delay: {{ $loop->index * 100 }}ms">
                        <x-media :src="'images/csr-'.$pillarKey.'.jpg'" :variant="$variant" :alt="$pillar['title']" ratio="aspect-[16/10]" />
                        <div class="flex flex-1 flex-col p-6">
                            <h2 class="font-display text-2xl text-ink">{{ $pillar['title'] }}</h2>
                            <p class="mt-2 text-sm font-medium text-accent-dark">{{ $pillar['body'] }}</p>
                            <p class="mt-4 text-sm leading-relaxed text-warm-gray">{{ $pillar['story'] }}</p>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </x-container>
    </section>

    {{-- CTA --}}
    <section class="pb-20">
        <x-container>
            <div data-reveal class="relative overflow-hidden rounded-[2rem] bg-primary px-8 py-12 text-cream sm:px-12">
                <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-accent/25 blur-3xl" aria-hidden="true"></div>
                <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div class="max-w-xl">
                        <h2 class="font-display text-2xl sm:text-3xl">{{ __('site.home.cta_title') }}</h2>
                        <p class="mt-2 text-sm text-cream/80">{{ __('site.home.cta_text') }}</p>
                    </div>
                    <x-button href="mailto:{{ config('brand.contact.email') }}" variant="accent" icon="arrow" class="shrink-0">
                        {{ __('site.actions.get_in_touch') }}
                    </x-button>
                </div>
            </div>
        </x-container>
    </section>
@endsection
