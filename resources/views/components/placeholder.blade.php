@props([
    'variant' => 'default',
    'label' => null,
    'ratio' => 'aspect-[4/3]',
    'class' => '',
])

@php
    $gradients = [
        'homes' => 'bg-gradient-to-br from-primary-soft via-cream to-accent-soft',
        'construction' => 'bg-gradient-to-br from-primary via-primary-dark to-primary-deep',
        'investment' => 'bg-gradient-to-br from-accent via-accent-dark to-[#b9655a]',
        'project' => 'bg-gradient-to-br from-sand via-cream to-primary-soft',
        'csr' => 'bg-gradient-to-br from-primary-soft via-cream to-sand',
        'news' => 'bg-gradient-to-br from-sand via-shell to-accent-soft',
        'careers' => 'bg-gradient-to-br from-primary-soft via-shell to-sand',
        'contact' => 'bg-gradient-to-br from-accent-soft via-cream to-primary-soft',
        'default' => 'bg-gradient-to-br from-sand via-cream to-primary-soft',
    ];

    $gradient = $gradients[$variant] ?? $gradients['default'];
    $isDark = in_array($variant, ['construction', 'investment'], true);
    $ink = $isDark ? 'text-cream' : 'text-primary';
@endphp

<div {{ $attributes->merge(['class' => "relative overflow-hidden {$ratio} {$gradient} {$class}"]) }}>
    <svg class="absolute inset-0 h-full w-full {{ $ink }} opacity-[0.16]"
         viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice"
         fill="none" aria-hidden="true">
        @if ($variant === 'construction')
            <g stroke="currentColor" stroke-width="1.2">
                <path d="M0 60h400M0 120h400M0 180h400M0 240h400M80 0v300M160 0v300M240 0v300M320 0v300"/>
                <path d="M300 40v220M300 40h-90M300 70h-60M210 40v30"/>
            </g>
        @elseif ($variant === 'investment')
            <g fill="currentColor">
                <rect x="55" y="195" width="42" height="75" rx="3"/>
                <rect x="115" y="155" width="42" height="115" rx="3"/>
                <rect x="175" y="110" width="42" height="160" rx="3"/>
                <rect x="235" y="165" width="42" height="105" rx="3"/>
                <rect x="295" y="130" width="42" height="140" rx="3"/>
            </g>
        @else
            <g stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M200 40C120 100 130 200 200 260C270 200 280 100 200 40Z"/>
                <path d="M200 40v220"/>
                <path d="M200 120c-30-10-55-30-70-55"/>
                <path d="M200 170c30-10 55-30 70-55"/>
                <path d="M200 215c-30-10-55-30-70-55"/>
            </g>
        @endif
    </svg>

    @if ($label)
        <span class="absolute bottom-4 left-4 rounded-full bg-shell/90 px-3 py-1 text-xs font-medium text-ink shadow-soft backdrop-blur">
            {{ $label }}
        </span>
    @endif
</div>
