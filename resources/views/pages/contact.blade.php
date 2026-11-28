@php
    $location = config('brand.location');
    $locale = app()->getLocale();
    $address = $locale === 'km' ? $location['address_km'] : $location['address_en'];
    $hours = $locale === 'km' ? $location['hours_km'] : $location['hours_en'];
@endphp

@extends('layouts.app')

@section('title', __('site.nav.contact'))
@section('description', __('site.seo.contact.description'))

@section('content')
    <x-page-hero
        page="contact"
        :eyebrow="__('site.contact.eyebrow')"
        :title="__('site.contact.title')"
        :intro="__('site.contact.intro')" />

    <section class="py-14 lg:py-20">
        <x-container class="grid gap-6 sm:grid-cols-2">
            <div class="rounded-2xl border border-line/70 bg-shell p-6 shadow-soft" data-reveal>
                <h2 class="font-display text-xl text-ink">{{ __('site.footer.visit') }}</h2>
                <address class="mt-4 space-y-3 text-sm not-italic text-warm-gray">
                    <p class="text-pretty">{{ $address }}</p>
                    <p>{{ $hours }}</p>
                    <p>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('brand.contact.phone')) }}" class="link-underline hover:text-primary">{{ config('brand.contact.phone') }}</a>
                    </p>
                    <p>
                        <a href="mailto:{{ config('brand.contact.email') }}" class="link-underline break-all hover:text-primary">{{ config('brand.contact.email') }}</a>
                    </p>
                </address>
                <a href="{{ $location['maps_url'] }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-primary hover:text-primary-dark">
                    {{ __('site.footer.maps') }} <span aria-hidden="true">↗</span>
                </a>
            </div>

            <div class="rounded-2xl border border-line/70 bg-primary-soft p-6" data-reveal>
                <h2 class="font-display text-xl text-primary">{{ __('site.contact.title') }}</h2>
                <p class="mt-3 text-pretty text-sm leading-relaxed text-warm-gray">
                    {{ __('site.footer.statement') }}
                </p>
                <x-button href="{{ route('careers') }}" variant="primary" icon="arrow" class="mt-6">
                    {{ __('site.actions.view_careers') }}
                </x-button>
            </div>
        </x-container>
    </section>
@endsection