@props(['name' => 'trust', 'class' => 'h-6 w-6'])

@php
    $icons = [
        'trust' => '<path d="M12 3 5 6v5.2c0 4.3 2.9 8.2 7 9.5 4.1-1.3 7-5.2 7-9.5V6l-7-3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m9 12 2.2 2.2L15.5 10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'craft' => '<circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.6"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="12" cy="12" r="1.1" fill="currentColor"/>',
        'community' => '<circle cx="9" cy="9" r="3" stroke="currentColor" stroke-width="1.6"/><path d="M3.5 19c.6-3.1 2.8-5 5.5-5s4.9 1.9 5.5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M15.5 6.2a2.8 2.8 0 0 1 0 5.6M17 14.2c2 .5 3.3 2.2 3.7 4.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>',
        'sustainability' => '<path d="M12 21c0-6 3-10 8-11-1 6-4 9-8 11Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M12 21C8 17 6 13 6 8c4 1 6 4 6 8" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M12 21v-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>',
    ];
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" aria-hidden="true">
    {!! $icons[$name] ?? $icons['trust'] !!}
</svg>