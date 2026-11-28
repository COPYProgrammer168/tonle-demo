@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
    'class' => '',
])

@php
    $variants = [
        'primary' => 'bg-primary text-cream hover:bg-primary-dark shadow-soft',
        'accent' => 'bg-accent text-primary-deep hover:bg-accent-dark shadow-soft',
        'outline' => 'border border-primary/30 text-primary hover:bg-primary hover:text-cream',
        'light' => 'bg-cream text-primary hover:bg-white shadow-soft',
        'ghost' => 'text-primary hover:bg-primary-soft',
        'inverse' => 'border border-cream/40 text-cream hover:bg-cream hover:text-primary',
    ];

    $sizes = [
        'sm' => 'px-4 py-2 text-sm',
        'md' => 'px-6 py-3 text-sm',
        'lg' => 'px-8 py-3.5 text-base',
    ];

    $classes = 'inline-flex items-center justify-center gap-2 rounded-full font-sub font-medium tracking-wide transition-colors duration-200 disabled:cursor-not-allowed disabled:opacity-60 '.
        ($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']).' '.$class;

    $arrow = $icon === 'arrow';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
        @if ($arrow)
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
        @if ($arrow)
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        @endif
    </button>
@endif