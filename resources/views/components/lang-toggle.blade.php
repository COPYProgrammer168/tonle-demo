@props([
    'theme' => 'nav',
    'class' => '',
])

@php
    $locales = config('locales.available', []);
    $current = app()->getLocale();
    $isOverlay = $theme === 'overlay';

    // Explicit order: KM first, then EN. Both labels stay in Latin letters
    // ("KM", "EN") in every language so no Khmer font / letter-spacing
    // issues arise.
    $ordered = ['km', 'en'];

    // The overlay always sits on the dark green panel, so it is locked to the
    // on-dark palette. The navbar toggle follows the glass/solid state.
    $stateExpr = $isOverlay
        ? "'lang-on-dark'"
        : "solid ? 'lang-on-light' : 'lang-on-dark'";
@endphp

<div class="lang-toggle inline-flex items-center font-sub uppercase {{ $class }}"
     :class="{{ $stateExpr }}"
     data-lang-theme="{{ $isOverlay ? 'overlay' : 'nav' }}"
     role="group"
     aria-label="{{ __('site.header.language') }}">
    @foreach ($ordered as $index => $code)
        @if (! isset($locales[$code]))
            @continue
        @endif
        @php
            $locale = $locales[$code];
            $isActive = $current === $code;
            $label = strtoupper($code);
        @endphp

        @if ($index > 0)
            <span class="lang-sep" aria-hidden="true">/</span>
        @endif

        <a href="{{ route('locale.switch', $code) }}"
           lang="{{ $locale['html_lang'] }}"
           hreflang="{{ $locale['html_lang'] }}"
           data-label="{{ $label }}"
           @if ($isActive) aria-current="true" @endif
           class="lang-item{{ $isActive ? ' is-active' : '' }}">{{ $label }}</a>
    @endforeach
</div>