@php
    $loading = __('site.preloader.loading');
    $forcePreloader = request()->query('preloader') === '1';
@endphp

<div data-preloader
     data-force="{{ $forcePreloader ? '1' : '0' }}"
     role="status"
     aria-live="polite"
     class="preloader fixed inset-0 z-[100] overflow-hidden">
    <div class="preloader-panel-left absolute inset-y-0 left-0 w-1/2 bg-cream dark:bg-primary-deep" aria-hidden="true"></div>
    <div class="preloader-panel-right absolute inset-y-0 right-0 w-1/2 bg-cream dark:bg-primary-deep" aria-hidden="true"></div>

    <span class="sr-only">{{ $loading }}</span>

    <div class="relative z-10 flex h-full flex-col items-center justify-center px-6 text-primary-deep dark:text-cream">
        <svg viewBox="0 0 120 140" class="h-32 w-32 sm:h-36 sm:w-36" fill="none" aria-hidden="true">
            <path data-leaf-fill
                  d="M60 8C30 30 22 60 60 132C98 60 90 30 60 8Z"
                  fill="var(--color-accent)" />
            <path data-leaf-outline
                  d="M60 8C30 30 22 60 60 132C98 60 90 30 60 8Z"
                  stroke="currentColor"
                  stroke-width="2.4"
                  stroke-linecap="round"
                  stroke-linejoin="round" />
            <path data-leaf-vein d="M60 20v96" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" opacity="0.55" />
            <path data-leaf-vein d="M60 55c-12-4-22-12-28-22" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" opacity="0.55" />
            <path data-leaf-vein d="M60 80c12-4 22-12 28-22" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" opacity="0.55" />
            <path data-leaf-vein d="M60 105c-12-4-22-12-28-22" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" opacity="0.55" />
        </svg>

        <div data-preloader-word class="mt-8 text-center">
            <p class="font-display text-3xl leading-none sm:text-4xl">Tonle Verde</p>
            <p data-preloader-group class="mt-3 font-sub text-[0.65rem] font-semibold uppercase opacity-60">Group</p>
        </div>
    </div>

    <div class="absolute inset-x-0 bottom-8 z-10 px-6">
        <div class="mx-auto max-w-xs">
            <div class="h-px w-full bg-primary/15 dark:bg-cream/20">
                <div data-preloader-line class="h-px w-full origin-left scale-x-0 bg-accent"></div>
            </div>
            <div class="mt-2 flex items-center justify-between font-sub text-[0.6rem] uppercase tracking-[0.2em] text-primary-deep/60 dark:text-cream/60">
                <span>{{ config('brand.name') }}</span>
                <span data-preloader-percent>0%</span>
            </div>
        </div>
    </div>
</div>