@extends('layouts.app')

@section('title', __('site.errors.404.title'))
@section('description', __('site.errors.404.body'))
@section('robots', 'noindex, follow')

@section('content')
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-accent-soft/60 blur-3xl" aria-hidden="true"></div>
        <x-container class="relative flex min-h-[60vh] flex-col items-center justify-center py-20 text-center">
            <p class="font-display text-7xl leading-none text-primary/15 sm:text-8xl">404</p>
            <h1 class="mt-4 text-balance font-display text-3xl text-ink sm:text-4xl">{{ __('site.errors.404.title') }}</h1>
            <p class="mt-3 max-w-md text-pretty text-warm-gray">{{ __('site.errors.404.body') }}</p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <x-button href="{{ route('home') }}" icon="arrow">
                    {{ __('site.errors.back') }}
                </x-button>
                <x-button href="{{ route('projects') }}" variant="outline">
                    {{ __('site.nav.projects') }}
                </x-button>
            </div>
        </x-container>
    </section>
@endsection
