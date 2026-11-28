@props([
    'class' => '',
    'hover' => true,
    'padded' => true,
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-line/70 bg-shell shadow-soft '.($padded ? 'p-6' : '').($hover ? ' transition duration-300 hover:-translate-y-1 hover:shadow-lift' : '')." {$class}"]) }}>
    {{ $slot }}
</div>