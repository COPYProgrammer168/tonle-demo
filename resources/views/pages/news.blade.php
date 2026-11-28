@php use Carbon\Carbon; @endphp

@extends('layouts.app')

@section('title', __('site.nav.news'))
@section('description', __('site.seo.news.description'))

@section('content')
    <x-page-hero
        page="news"
        :eyebrow="__('site.news.eyebrow')"
        :title="__('site.news.title')"
        :intro="__('site.news.intro')" />

    <section class="py-14 lg:py-20">
        <x-container>
            <div class="grid gap-6 md:grid-cols-2" data-stagger>
                @forelse ($news as $article)
                    <x-news-card :article="$article" />
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-line bg-shell px-6 py-16 text-center">
                        <p class="font-display text-xl text-ink">{{ __('site.projects.filters.empty') }}</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $news->links() }}
            </div>
        </x-container>
    </section>
@endsection
