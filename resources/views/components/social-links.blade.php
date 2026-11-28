@props([
    'wrapperClass' => 'flex flex-wrap items-center gap-x-4 gap-y-1',
    'linkClass' => 'link-underline inline-flex items-center gap-1 text-xs transition-colors hover:text-accent-light text-cream/90',
])

@php
    // Single source of truth for the social links (footer + hero).
    $socials = collect(config('brand.social'))
        ->filter(fn ($social) => in_array($social['key'], ['facebook', 'youtube', 'linkedin'], true))
        ->map(fn ($social) => ['label' => $social['label'], 'url' => $social['url']])
        ->push(['label' => 'Telegram', 'url' => config('brand.contact.telegram')]);
@endphp

<div {{ $attributes->merge(['class' => $wrapperClass]) }}>
    @foreach ($socials as $social)
        <a href="{{ $social['url'] }}"
           target="_blank"
           rel="noopener noreferrer"
           class="{{ $linkClass }}">
            {{ $social['label'] }}
            <span aria-hidden="true">↗</span>
        </a>
    @endforeach
</div>