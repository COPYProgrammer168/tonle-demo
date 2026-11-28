@props(['name' => 'facebook', 'class' => 'h-5 w-5'])

@php
    $paths = [
        'facebook' => '<path d="M13.5 21v-7h2.4l.4-2.9h-2.8V9.2c0-.8.2-1.4 1.4-1.4h1.5V5.1c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.8v2.3H8v2.9h2.5v7h3Z" fill="currentColor"/>',
        'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5" stroke="currentColor" stroke-width="1.7" fill="none"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.7" fill="none"/><circle cx="17.2" cy="6.9" r="1.1" fill="currentColor"/>',
        'linkedin' => '<rect x="3.5" y="3.5" width="17" height="17" rx="3" fill="currentColor"/><path d="M7.4 10.2v7M7.4 7.3v.1M11 17.2v-4.1c0-1.5.9-2.5 2.3-2.5s2.3 1 2.3 2.5v4.1" stroke="var(--color-primary-deep)" stroke-width="1.7" stroke-linecap="round" fill="none"/>',
        'youtube' => '<rect x="2.5" y="5.5" width="19" height="13" rx="4" fill="currentColor"/><path d="M10.2 9.4l4.6 2.6-4.6 2.6V9.4Z" fill="var(--color-primary-deep)"/>',
        'telegram' => '<path d="M21 4.3 2.9 11.2c-.9.3-.9 1.5.1 1.7l4.3 1.1 1.6 4.9c.3.8 1.3.9 1.8.3l2.3-2.6 4.4 3.2c.7.5 1.6.1 1.8-.7L22 5.4c.2-.9-.6-1.4-1-1.1ZM9.6 14.2l8.2-5.1-6.7 6.1-.3 3.1-1.2-4.1Z" fill="currentColor"/>',
    ];
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" aria-hidden="true">
    {!! $paths[$name] ?? $paths['facebook'] !!}
</svg>