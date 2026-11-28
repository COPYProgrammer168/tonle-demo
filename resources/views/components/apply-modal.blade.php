@php
    $i18n = [
        'name' => __('site.careers.apply.errors.name'),
        'email' => __('site.careers.apply.errors.email'),
        'phone' => __('site.careers.apply.errors.phone'),
        'cv' => __('site.careers.apply.errors.cv'),
        'cv_type' => __('site.careers.apply.errors.cv_type'),
        'cv_size' => __('site.careers.apply.errors.cv_size'),
        'network' => __('site.careers.apply.errors.network'),
    ];
@endphp

<div x-data="applyModal" x-cloak data-apply-modal>
    <script>window.__applyI18n = @json($i18n);</script>

    <div class="fixed inset-0 z-[80]" :class="open ? '' : 'pointer-events-none'">
            {{-- Backdrop --}}
            <div x-show="open"
                 x-cloak
                 x-transition.opacity.duration.200ms
                 @click="close()"
                 class="absolute inset-0 bg-[rgba(0,59,52,0.6)] backdrop-blur-sm motion-reduce:transition-none"></div>

            <div class="absolute inset-0 flex items-end justify-center sm:items-center sm:p-6">
                {{-- Panel --}}
                <div x-show="open"
                     x-cloak
                     x-ref="panel"
                     role="dialog"
                     aria-modal="true"
                     aria-labelledby="apply-modal-title"
                     data-lenis-prevent
                     @keydown.tab="trapFocus($event)"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
                     class="relative z-[90] flex max-h-[90svh] w-full flex-col overflow-y-auto rounded-t-[2rem] border border-line bg-shell p-6 pb-[max(1.5rem,env(safe-area-inset-bottom))] shadow-lift motion-reduce:transition-none sm:max-w-[640px] sm:rounded-[2rem] sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-primary-light">{{ __('site.nav.careers') }}</p>
                            <h2 id="apply-modal-title" class="mt-2 text-balance font-display text-2xl text-ink" x-text="job.title"></h2>
                            <p class="mt-1 text-sm text-warm-gray">
                                <span x-text="job.location"></span>
                                <template x-if="job.department">
                                    <span> · <span x-text="job.department"></span></span>
                                </template>
                            </p>
                        </div>
                        <button type="button"
                                @click="close()"
                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-line text-warm-gray transition-colors hover:bg-sand hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-light"
                                aria-label="{{ __('site.header.close') }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Success --}}
                    <div x-show="success"
                         x-cloak
                         class="flex flex-1 flex-col items-center justify-center py-10 text-center">
                        <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-primary-soft text-primary">
                            <svg class="h-8 w-8" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <p class="mt-5 font-display text-2xl text-ink">{{ __('site.careers.apply.success_title') }}</p>
                        <p class="mt-2 max-w-sm text-pretty text-sm text-warm-gray">{{ __('site.careers.apply.success_body') }}</p>
                    </div>

                    {{-- Form --}}
                    <form x-show="! success"
                          x-ref="form"
                          method="POST"
                          :action="job.slug ? '{{ url('/careers') }}/' + job.slug + '/applications' : ''"
                          enctype="multipart/form-data"
                          @submit="submit($event)"
                          class="mt-6 grid gap-5 sm:grid-cols-2">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="job_id" :value="job.id">
                        <input type="hidden" name="role" :value="job.title">

                        <p x-show="formError" x-cloak class="sm:col-span-2 rounded-xl border border-accent-dark/30 bg-accent-soft px-4 py-3 text-sm text-accent-dark" x-text="formError"></p>

                        <div>
                            <label for="apply-modal-name" class="mb-2 block text-sm font-medium text-ink">{{ __('site.careers.apply.name') }}</label>
                            <input x-ref="field-name" id="apply-modal-name" name="name" type="text" autocomplete="name"
                                   class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-base text-ink placeholder:text-warm-gray-light focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 sm:text-sm"
                                   :class="errors.name ? 'border-accent-dark' : ''">
                            <p x-show="errors.name" x-cloak class="mt-1 text-xs text-accent-dark" x-text="errors.name"></p>
                        </div>

                        <div>
                            <label for="apply-modal-email" class="mb-2 block text-sm font-medium text-ink">{{ __('site.careers.apply.email') }}</label>
                            <input x-ref="field-email" id="apply-modal-email" name="email" type="email" autocomplete="email"
                                   class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-base text-ink placeholder:text-warm-gray-light focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 sm:text-sm"
                                   :class="errors.email ? 'border-accent-dark' : ''">
                            <p x-show="errors.email" x-cloak class="mt-1 text-xs text-accent-dark" x-text="errors.email"></p>
                        </div>

                        <div>
                            <label for="apply-modal-phone" class="mb-2 block text-sm font-medium text-ink">{{ __('site.careers.apply.phone') }}</label>
                            <input x-ref="field-phone" id="apply-modal-phone" name="phone" type="tel" autocomplete="tel"
                                   class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-base text-ink placeholder:text-warm-gray-light focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 sm:text-sm"
                                   :class="errors.phone ? 'border-accent-dark' : ''">
                            <p x-show="errors.phone" x-cloak class="mt-1 text-xs text-accent-dark" x-text="errors.phone"></p>
                        </div>

                        <div>
                            <label for="apply-modal-cv" class="mb-2 block text-sm font-medium text-ink">{{ __('site.careers.apply.cv') }}</label>
                            <input x-ref="cv" id="apply-modal-cv" name="cv" type="file"
                                   accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                   @change="onFileChange($event)"
                                   class="w-full rounded-xl border border-line bg-cream px-4 py-2.5 text-base text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-cream sm:text-sm"
                                   :class="errors.cv ? 'border-accent-dark' : ''">
                            <div x-show="fileName" x-cloak class="mt-2 flex items-center gap-2 text-xs text-warm-gray">
                                <span class="min-w-0 flex-1 truncate" x-text="fileName"></span>
                                <button type="button" @click="removeFile()" class="shrink-0 font-semibold text-primary underline-offset-2 hover:underline">
                                    {{ __('site.careers.apply.remove') }}
                                </button>
                            </div>
                            <p x-show="errors.cv" x-cloak class="mt-1 text-xs text-accent-dark" x-text="errors.cv"></p>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="apply-modal-cover" class="mb-2 block text-sm font-medium text-ink">{{ __('site.careers.apply.cover_note') }}</label>
                            <textarea x-ref="field-cover_note" id="apply-modal-cover" name="cover_note" rows="4"
                                      class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-base text-ink placeholder:text-warm-gray-light focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 sm:text-sm"
                                      :class="errors.cover_note ? 'border-accent-dark' : ''"></textarea>
                            <p x-show="errors.cover_note" x-cloak class="mt-1 text-xs text-accent-dark" x-text="errors.cover_note"></p>
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit"
                                    :disabled="loading"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-medium text-cream transition-colors hover:bg-primary-dark disabled:cursor-not-allowed disabled:opacity-70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-light">
                                <span x-show="! loading">{{ __('site.careers.apply.submit') }}</span>
                                <span x-show="loading" x-cloak class="inline-flex items-center gap-2">
                                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                        <path d="M10 3a7 7 0 1 1-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                    {{ __('site.careers.apply.sending') }}
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</div>