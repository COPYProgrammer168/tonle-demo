@props([
    'theme' => 'nav',
    'class' => '',
])

@php
    $current = app()->getLocale();
    $isOverlay = $theme === 'overlay';
    $isKm = $current === 'km';
@endphp

<div class="inline-flex items-center gap-2 font-sub uppercase {{ $isOverlay ? 'text-lg' : 'text-sm' }} {{ $class }}"
     role="group"
     aria-label="{{ __('site.header.language') }}">
    <a href="{{ route('locale.switch', 'km') }}"
       lang="km"
       hreflang="km"
       @if ($isKm) aria-current="true" @endif
       class="inline-flex items-center justify-center p-0 leading-none transition-colors duration-200 {{ $isKm ? 'font-bold text-white cursor-default' : 'font-normal text-white/70 hover:text-white' }}">
        KM
    </a>

    <span class="inline-flex items-center justify-center p-0 m-0 leading-none text-white/60 opacity-60 select-none" aria-hidden="true">/</span>

    <a href="{{ route('locale.switch', 'en') }}"
       lang="en"
       hreflang="en"
       @if (! $isKm) aria-current="true" @endif
       class="inline-flex items-center justify-center p-0 leading-none transition-colors duration-200 {{ ! $isKm ? 'font-bold text-white cursor-default' : 'font-normal text-white/70 hover:text-white' }}">
        EN
    </a>
</div>
