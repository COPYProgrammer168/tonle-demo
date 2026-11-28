@props([
    'variant' => 'dark',
    'class' => '',
])

<svg {{ $attributes->merge(['class' => "h-11 w-auto {$class}"]) }}
     viewBox="0 0 244 48" role="img" aria-label="{{ config('brand.name') }}">
    <defs>
        <linearGradient id="logo-gradient_{{ $variant }}" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" stop-color="#f2bdb3"/>
            <stop offset="50%" stop-color="#e8998d"/>
            <stop offset="100%" stop-color="#a9503f"/>
        </linearGradient>
    </defs>
    <path d="M22 4C10.5 11.5 7 21 22 41C37 21 33.5 11.5 22 4Z" fill="url(#logo-gradient_{{ $variant }})"/>
    <text x="50" y="25" style="fill: var(--wm-text, currentColor)" font-family="Playfair Display, Noto Serif Khmer, Georgia, serif"
          font-size="21" font-weight="600" letter-spacing="-0.2">Tonle Verde</text>
    <text x="51" y="39" style="fill: var(--wm-group, currentColor); opacity: var(--wm-group-opacity, 0.65)" font-family="Inter, sans-serif"
          font-size="8" font-weight="600" letter-spacing="4.5">GROUP</text>
</svg>