@extends('layouts.app')

@section('title', $news->title)
@section('description', __('site.seo.news_detail.description', ['title' => $news->title]))
@section('og:type', 'article')

@section('content')
    <section class="border-b border-line/70 bg-shell">
        <x-container class="py-10 lg:py-14">
            <a href="{{ route('news') }}" class="inline-flex items-center gap-2 text-sm font-medium text-primary transition-colors hover:text-primary-light">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M16 10H5m0 0 4-4m-4 4 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                {{ __('site.news.detail.back') }}
            </a>

            <div class="mt-6 max-w-3xl" data-reveal>
                <time datetime="{{ $news->published_at?->toDateString() }}" class="text-xs font-semibold uppercase tracking-[0.22em] text-primary-light">
                    {{ __('site.news.detail.published') }} · {{ $news->published_at?->locale(app()->getLocale())->isoFormat('D MMM YYYY') }}
                </time>
                <h1 class="mt-4 text-balance font-display text-4xl leading-tight text-ink sm:text-5xl">
                    {{ $news->title }}
                </h1>
            </div>
        </x-container>
    </section>

    <section class="py-12 lg:py-16">
        <x-container>
            <div class="overflow-hidden rounded-[2rem] border border-line/70 shadow-lift" data-reveal>
                <x-media :src="$news->image ?: 'news'" variant="news" :alt="$news->title" ratio="aspect-[16/8]" />
            </div>

            <div class="mx-auto mt-10 max-w-3xl" data-reveal>
                <div class="text-pretty leading-relaxed text-ink/85 [&_p]:mt-4">
                    {!! nl2br(e($news->body)) !!}
                </div>

                <div class="mt-10 border-t border-line pt-6">
                    <a href="{{ route('news') }}" class="text-sm font-semibold text-primary transition-colors hover:text-primary-light">
                        {{ __('site.news.detail.back') }}
                    </a>
                </div>
            </div>
        </x-container>
    </section>

    @if ($latest->isNotEmpty())
        <section class="border-t border-line/70 bg-shell py-16">
            <x-container>
                <x-section-heading :eyebrow="__('site.news.eyebrow')" :title="__('site.home.news_title')" data-reveal />

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($latest as $item)
                        <a href="{{ route('news.show', $item) }}"
                           data-reveal
                           class="group overflow-hidden rounded-2xl border border-line/70 bg-cream shadow-soft transition duration-300 hover:-translate-y-1 hover:shadow-lift">
                            <x-media :src="$item->image ?: 'news'" variant="news" :alt="$item->title" ratio="aspect-[16/10]" class="card-media" />
                            <div class="p-5">
                                <time datetime="{{ $item->published_at?->toDateString() }}" class="text-xs font-medium uppercase tracking-widest text-warm-gray-light">
                                    {{ $item->published_at?->locale(app()->getLocale())->isoFormat('D MMM YYYY') }}
                                </time>
                                <h3 class="mt-2 font-display text-lg leading-snug text-ink">{{ $item->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </x-container>
        </section>
    @endif
@endsection
