@extends('layouts.app')

@section('title', __('site.legal.privacy.title'))
@section('description', __('site.footer.demo'))

@section('content')
    <x-page-hero
        page="privacy"
        :eyebrow="__('site.legal.eyebrow')"
        :title="__('site.legal.privacy.title')" />

    <section class="py-14 lg:py-20">
        <x-container class="max-w-3xl">
            <div class="space-y-5 text-pretty leading-relaxed text-warm-gray" data-reveal>
                @foreach (preg_split('/\n\n/', __('site.legal.privacy.body')) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <x-button href="{{ route('home') }}" variant="outline" icon="arrow" class="mt-10">
                {{ __('site.actions.back_home') }}
            </x-button>
        </x-container>
    </section>
@endsection