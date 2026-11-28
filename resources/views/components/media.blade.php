@props([
    'src' => null,
    'variant' => 'project',
    'alt' => '',
    'ratio' => 'aspect-[16/9]',
    'class' => '',
])

@php
    $isImage = $src && (
        \Illuminate\Support\Str::startsWith($src, ['http://', 'https://', '/', 'storage/'])
        || preg_match('/\.(jpe?g|png|webp|avif|gif|svg)$/i', $src)
    );

    $url = $isImage
        ? (\Illuminate\Support\Str::startsWith($src, ['http://', 'https://']) ? $src : asset(ltrim($src, '/')))
        : null;
@endphp

@if ($url)
    <div {{ $attributes->merge(['class' => "relative overflow-hidden {$ratio} {$class}"]) }} data-reveal-image>
        <img src="{{ $url }}"
             alt="{{ $alt }}"
             loading="lazy"
             decoding="async"
             width="1200"
             height="675"
             class="h-full w-full object-cover"
             onerror="this.classList.add('hidden');var f=this.parentElement.querySelector('[data-fallback]');if(f){f.classList.remove('hidden');}" />

        <div data-fallback class="hidden absolute inset-0">
            <x-placeholder :variant="$variant" ratio="h-full" />
        </div>
    </div>
@else
    <x-placeholder :variant="$variant" :ratio="$ratio" :class="$class" data-reveal-image />
@endif
