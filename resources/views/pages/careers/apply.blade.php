@extends('layouts.app')

@section('title', __('site.careers.apply.title', ['role' => $job->title]))
@section('description', __('site.seo.apply.description', ['role' => $job->title]))
@section('robots', 'noindex, follow')

@section('content')
    <section class="border-b border-line/70 bg-shell">
        <x-container class="py-10 lg:py-14">
            <a href="{{ route('careers.show', $job) }}" class="inline-flex items-center gap-2 text-sm font-medium text-primary transition-colors hover:text-primary-light">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M16 10H5m0 0 4-4m-4 4 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                {{ __('site.careers.apply.back') }}
            </a>

            <div class="mt-6 max-w-2xl" data-reveal>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-primary-light">{{ __('site.nav.careers') }}</p>
                <h1 class="mt-3 text-balance font-display text-3xl leading-tight text-ink sm:text-4xl">
                    {{ __('site.careers.apply.title', ['role' => $job->title]) }}
                </h1>
                <p class="mt-3 text-pretty text-warm-gray">{{ __('site.careers.apply.intro') }}</p>
            </div>
        </x-container>
    </section>

    <section class="py-12 lg:py-16">
        <x-container>
            <div class="max-w-2xl rounded-[2rem] border border-line/70 bg-shell p-6 shadow-soft sm:p-8" data-reveal>
                <x-apply-form :job="$job" id="apply-page" />
            </div>
        </x-container>
    </section>
@endsection
