@props([
    'eyebrow' => null,
    'title' => null,
    'intro' => null,
    'align' => 'left',
    'tone' => 'dark',
    'class' => '',
])

@php
    $alignment = $align === 'center' ? 'text-center mx-auto max-w-2xl' : 'text-left';
    $eyebrowColor = $tone === 'light' ? 'text-accent-light' : 'text-primary-light';
    $titleColor = $tone === 'light' ? 'text-cream' : 'text-ink';
    $introColor = $tone === 'light' ? 'text-cream/80' : 'text-warm-gray';
@endphp

<div {{ $attributes->merge(['class' => "{$alignment} {$class}"]) }}>
    @if ($eyebrow)
        <p class="mb-4 flex items-center gap-3 font-sub text-xs font-semibold uppercase tracking-[0.24em] {{ $eyebrowColor }} {{ $align === 'center' ? 'justify-center' : '' }}">
            <span class="h-px w-8 bg-current opacity-60" aria-hidden="true"></span>
            {{ $eyebrow }}
        </p>
    @endif

    @if ($title)
        <h2 class="text-balance text-3xl leading-tight sm:text-4xl {{ $titleColor }}">{{ $title }}</h2>
    @endif

    @if ($intro)
        <p class="mt-5 text-pretty text-base leading-relaxed sm:text-lg {{ $introColor }}">{{ $intro }}</p>
    @endif
</div>
