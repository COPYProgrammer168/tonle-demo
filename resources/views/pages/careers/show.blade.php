@extends('layouts.app')

@section('title', $job->title)
@section('description', __('site.seo.career.description', ['role' => $job->title]))

@section('content')
    <section class="border-b border-line/70 bg-shell">
        <x-container class="py-10 lg:py-14">
            <a href="{{ route('careers') }}" class="inline-flex items-center gap-2 text-sm font-medium text-primary transition-colors hover:text-primary-light">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M16 10H5m0 0 4-4m-4 4 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                {{ __('site.careers.detail.back') }}
            </a>

            <div class="mt-6 max-w-3xl" data-reveal>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="rounded-full bg-primary-soft px-2.5 py-1 font-semibold uppercase tracking-wider text-primary">
                        {{ __('site.careers.departments.'.$job->department) }}
                    </span>
                    <span class="rounded-full bg-sand px-2.5 py-1 font-medium text-warm-gray">
                        {{ __('site.careers.types.'.$job->type) }}
                    </span>
                </div>

                <h1 class="mt-4 text-balance font-display text-4xl leading-tight text-ink sm:text-5xl">
                    {{ $job->title }}
                </h1>

                <p class="mt-3 flex items-center gap-2 text-warm-gray">
                    <svg class="h-4 w-4 text-accent-dark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z" stroke="currentColor" stroke-width="1.6"/>
                        <circle cx="12" cy="10" r="2.4" stroke="currentColor" stroke-width="1.6"/>
                    </svg>
                    {{ $job->location }}
                </p>
            </div>
        </x-container>
    </section>

    <section class="py-12 lg:py-16">
        <x-container class="grid gap-10 lg:grid-cols-[1.4fr_0.6fr] lg:items-start lg:gap-12">
            <div class="space-y-10" data-reveal>
                <div>
                    <h2 class="font-display text-2xl text-ink">{{ __('site.careers.detail.about') }}</h2>
                    <p class="mt-3 whitespace-pre-line text-pretty leading-relaxed text-warm-gray">{{ $job->description }}</p>
                </div>

                <div>
                    <h2 class="font-display text-2xl text-ink">{{ __('site.careers.detail.responsibilities') }}</h2>
                    <p class="mt-3 whitespace-pre-line leading-relaxed text-warm-gray">{{ $job->responsibilities }}</p>
                </div>

                <div>
                    <h2 class="font-display text-2xl text-ink">{{ __('site.careers.detail.requirements') }}</h2>
                    <p class="mt-3 whitespace-pre-line leading-relaxed text-warm-gray">{{ $job->requirements }}</p>
                </div>
            </div>

            <aside class="rounded-[2rem] border border-line/70 bg-shell p-6 shadow-soft lg:sticky lg:top-28" data-reveal>
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-primary-light">{{ __('site.nav.careers') }}</p>
                <p class="mt-2 font-display text-xl text-ink">{{ $job->title }}</p>
                <p class="mt-1 text-sm text-warm-gray">{{ $job->location }} · {{ __('site.careers.types.'.$job->type) }}</p>

                <button type="button"
                        data-job-id="{{ $job->id }}"
                        data-job-slug="{{ $job->slug }}"
                        data-job-title="{{ $job->title }}"
                        data-job-location="{{ $job->location }}"
                        data-job-department="{{ __('site.careers.departments.'.$job->department) }}"
                        onclick="window.openApplyModal({ id: this.dataset.jobId, slug: this.dataset.jobSlug, title: this.dataset.jobTitle, location: this.dataset.jobLocation, department: this.dataset.jobDepartment })"
                        class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-medium text-cream transition-colors hover:bg-primary-dark">
                    {{ __('site.careers.detail.apply') }}
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </aside>
        </x-container>
    </section>
@endsection
