@extends('layouts.admin')

@section('title', __('admin.pages.title'))

@php
    $pageLabels = [
        'about' => __('site.nav.about'),
        'businesses' => __('site.nav.businesses'),
        'projects' => __('site.nav.projects'),
        'csr' => __('site.nav.csr'),
        'news' => __('site.nav.news'),
        'careers' => __('site.nav.careers'),
        'contact' => __('site.nav.contact'),
        'privacy' => __('site.legal.privacy.title'),
        'terms' => __('site.legal.terms.title'),
    ];
@endphp

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl text-ink">{{ __('admin.pages.title') }}</h1>
            <p class="mt-1 text-sm text-warm-gray">{{ __('admin.pages.intro') }}</p>
        </div>
        <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center justify-center rounded-xl bg-primary px-5 py-2.5 text-sm font-medium text-cream transition-colors hover:bg-primary-dark">
            {{ __('admin.pages.new') }}
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-line/70 bg-shell shadow-soft">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-sand/60 text-xs uppercase tracking-wider text-warm-gray">
                    <tr>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.fields.image') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.fields.page') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.fields.section') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.fields.title_en') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.fields.status') }}</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('admin.actions.edit') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($sections as $section)
                        <tr class="hover:bg-cream/60">
                            <td class="px-5 py-4">
                                @if ($section->image)
                                    <img src="{{ $section->image_url }}" alt="" class="h-12 w-20 rounded-lg object-cover" />
                                @else
                                    <span class="inline-flex h-12 w-20 items-center justify-center rounded-lg bg-sand text-[0.6rem] uppercase tracking-wider text-warm-gray">{{ __('admin.pages.no_image') }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-ink">{{ $pageLabels[$section->page] ?? $section->page }}</p>
                                <p class="text-xs text-warm-gray">{{ $section->page }}</p>
                            </td>
                            <td class="px-5 py-4 text-warm-gray">{{ __('admin.pages.sections.'.$section->section) }}</td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-ink">{{ $section->title_en ?: '—' }}</p>
                                <p class="text-xs text-warm-gray">{{ \Illuminate\Support\Str::limit($section->subtitle_en, 60) ?: '—' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-primary-soft text-primary' => $section->is_active,
                                    'bg-sand text-warm-gray' => ! $section->is_active,
                                ])>
                                    {{ $section->is_active ? __('admin.pages.active') : __('admin.pages.inactive') }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.pages.edit', $section) }}" class="rounded-lg border border-line px-3 py-1.5 text-xs font-medium text-primary hover:bg-primary-soft">{{ __('admin.actions.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.pages.destroy', $section) }}" onsubmit="return confirm('{{ __('admin.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-accent/40 px-3 py-1.5 text-xs font-medium text-accent-dark hover:bg-accent-soft">{{ __('admin.actions.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-warm-gray">{{ __('admin.pages.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $sections->links() }}</div>
@endsection
