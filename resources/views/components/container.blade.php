@props(['class' => ''])

<div {{ $attributes->merge(['class' => "shell {$class}"]) }}>
    {{ $slot }}
</div>