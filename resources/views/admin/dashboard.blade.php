@extends('layouts.admin')

@section('title', __('admin.dashboard.title'))

@section('content')
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-primary-light">{{ config('brand.name') }}</p>
            <h1 class="mt-2 font-display text-3xl text-ink">{{ __('admin.dashboard.title') }}</h1>
            <p class="mt-1 text-sm text-warm-gray">{{ __('admin.dashboard.welcome') }}</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-medium text-primary hover:text-primary-light">{{ __('admin.nav.view_site') }}</a>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            'jobs' => __('admin.dashboard.jobs'),
            'projects' => __('admin.dashboard.projects'),
            'news' => __('admin.dashboard.news'),
            'applications' => __('admin.dashboard.applications'),
            'new_applications' => __('admin.dashboard.new_applications'),
        ] as $key => $label)
            <div class="rounded-2xl border border-line/70 bg-shell p-6 shadow-soft">
                <p class="text-xs font-semibold uppercase tracking-wider text-warm-gray">{{ $label }}</p>
                <p class="mt-3 font-display text-4xl text-ink">{{ $counts[$key] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.jobs.create') }}" class="rounded-2xl bg-primary px-5 py-4 text-sm font-medium text-cream transition-colors hover:bg-primary-dark">{{ __('admin.jobs.new') }}</a>
        <a href="{{ route('admin.projects.create') }}" class="rounded-2xl bg-accent px-5 py-4 text-sm font-medium text-primary-deep transition-colors hover:bg-accent-dark">{{ __('admin.projects.new') }}</a>
        <a href="{{ route('admin.news.create') }}" class="rounded-2xl border border-line bg-shell px-5 py-4 text-sm font-medium text-primary transition-colors hover:bg-sand">{{ __('admin.news.new') }}</a>
        <a href="{{ route('admin.applications.index') }}" class="rounded-2xl border border-line bg-shell px-5 py-4 text-sm font-medium text-primary transition-colors hover:bg-sand">{{ __('admin.nav.applications') }}</a>
    </div>
@endsection
