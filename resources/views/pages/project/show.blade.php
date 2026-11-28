@php
    $gallery = $project->gallery ?: [$project->image ?: 'project'];
    $statusStyles = [
        'completed' => 'bg-primary-soft text-primary',
        'under_construction' => 'bg-accent-soft text-accent-dark',
        'planned' => 'bg-sand text-warm-gray',
    ];
    $field = 'w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm text-ink placeholder:text-warm-gray-light focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
@endphp

@extends('layouts.app')

@section('title', $project->name)
@section('description', __('site.seo.project.description', [
    'name' => $project->name,
    'type' => __('site.projects.types.'.$project->type),
    'location' => $project->location,
]))
@section('og:type', 'article')

@section('content')
    <section class="border-b border-line/70 bg-shell">
        <x-container class="py-10 lg:py-14">
            <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 text-sm font-medium text-primary transition-colors hover:text-primary-light">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M16 10H5m0 0 4-4m-4 4 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                {{ __('site.projects.detail.back') }}
            </a>

            <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div data-reveal>
                    <div class="flex flex-wrap items-center gap-3">
                        <span @class(['rounded-full px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wider', $statusStyles[$project->status] ?? $statusStyles['planned']])>
                            {{ __('site.common.'.$project->status) }}
                        </span>
                        <span class="text-xs font-medium uppercase tracking-widest text-warm-gray-light">
                            {{ __('site.projects.types.'.$project->type) }}
                        </span>
                    </div>
                    <h1 class="mt-4 text-balance font-display text-4xl leading-tight text-ink sm:text-5xl">
                        {{ $project->name }}
                    </h1>
                    <p class="mt-3 flex items-center gap-2 text-warm-gray">
                        <svg class="h-4 w-4 text-accent-dark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z" stroke="currentColor" stroke-width="1.6"/>
                            <circle cx="12" cy="10" r="2.4" stroke="currentColor" stroke-width="1.6"/>
                        </svg>
                        {{ $project->location }}
                    </p>
                </div>
            </div>
        </x-container>
    </section>

    <section class="py-12 lg:py-16">
        <x-container class="grid gap-10 lg:grid-cols-[1.45fr_0.55fr] lg:items-start lg:gap-12">
            {{-- Gallery + description --}}
            <div>
                <div x-data="{ active: 0 }" data-reveal>
                    <div class="overflow-hidden rounded-[2rem] border border-line/70 bg-shell shadow-lift">
                        @foreach ($gallery as $index => $variant)
                            <div x-show="active === {{ $index }}" x-cloak>
                                <x-media :src="$variant" :variant="$variant" :alt="$project->name.' — '.($index + 1)" ratio="aspect-[16/10]" />
                            </div>
                        @endforeach
                    </div>

                    @if (count($gallery) > 1)
                        <div class="mt-4 grid grid-cols-4 gap-3 sm:grid-cols-5">
                            @foreach ($gallery as $index => $variant)
                                <button type="button"
                                        @click="active = {{ $index }}"
                                        :class="active === {{ $index }} ? 'ring-2 ring-primary' : 'ring-1 ring-line hover:ring-primary/50'"
                                        class="overflow-hidden rounded-xl transition"
                                        aria-label="{{ __('site.projects.detail.gallery').' '.($index + 1) }}">
                                    <x-media :src="$variant" :variant="$variant" :alt="$project->name.' — '.($index + 1)" ratio="aspect-[4/3]" />
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mt-10" data-reveal>
                    <h2 class="font-display text-2xl text-ink sm:text-3xl">{{ $project->name }}</h2>
                    <p class="mt-4 whitespace-pre-line text-pretty leading-relaxed text-warm-gray">
                        {{ $project->description }}
                    </p>
                </div>
            </div>

            {{-- Key facts + inquiry --}}
            <aside class="rounded-[2rem] border border-line/70 bg-shell p-6 shadow-soft lg:sticky lg:top-28" data-reveal>
                <h2 class="font-display text-xl text-ink">{{ __('site.projects.detail.key_facts') }}</h2>

                <dl class="mt-5 space-y-4 text-sm">
                    <div class="flex items-center justify-between gap-4 border-b border-line/70 pb-3">
                        <dt class="text-warm-gray">{{ __('site.common.type') }}</dt>
                        <dd class="font-medium text-ink">{{ __('site.projects.types.'.$project->type) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-line/70 pb-3">
                        <dt class="text-warm-gray">{{ __('site.common.location') }}</dt>
                        <dd class="font-medium text-ink">{{ $project->location }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-warm-gray">{{ __('site.common.status') }}</dt>
                        <dd @class(['rounded-full px-2.5 py-1 text-xs font-semibold', $statusStyles[$project->status] ?? $statusStyles['planned']])>
                            {{ __('site.common.'.$project->status) }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-6 border-t border-line/70 pt-6">
                    <h3 class="font-display text-lg text-ink">{{ __('site.projects.detail.inquiry_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-warm-gray">{{ __('site.projects.detail.inquiry_text') }}</p>

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-4 space-y-3">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $project->id }}">
                        <input type="hidden" name="interest" value="project">

                        <div class="absolute -left-[9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                            <label for="website">{{ __('site.contact.form.website') }}</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <div>
                            <label for="name" class="mb-1.5 block text-xs font-medium text-ink">{{ __('site.contact.form.name') }}</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" class="{{ $field }}" />
                            @error('name') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-xs font-medium text-ink">{{ __('site.contact.form.email') }}</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" class="{{ $field }}" />
                            @error('email') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="message" class="mb-1.5 block text-xs font-medium text-ink">{{ __('site.contact.form.message') }}</label>
                            <textarea id="message" name="message" rows="4" class="{{ $field }}">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
                        </div>

                        <x-button type="submit" class="w-full">
                            {{ __('site.actions.send_message') }}
                        </x-button>

                        @if (session('success'))
                            <p class="rounded-xl border border-primary/20 bg-primary-soft px-3 py-2 text-xs text-primary">
                                {{ session('success') }}
                            </p>
                        @endif
                    </form>
                </div>
            </aside>
        </x-container>
    </section>

    @if ($related->isNotEmpty())
        <section class="border-t border-line/70 bg-shell py-16">
            <x-container>
                <x-section-heading :eyebrow="__('site.nav.projects')" :title="__('site.projects.detail.related')" data-reveal />

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <a href="{{ route('projects.show', $item) }}"
                           data-reveal
                           class="group overflow-hidden rounded-2xl border border-line/70 bg-cream shadow-soft transition duration-300 hover:-translate-y-1 hover:shadow-lift">
                            <x-media :src="$item->image" variant="project" :alt="$item->name" ratio="aspect-[4/3]" class="card-media" />
                            <div class="p-5">
                                <p class="text-xs font-medium uppercase tracking-widest text-warm-gray-light">{{ __('site.projects.types.'.$item->type) }}</p>
                                <h3 class="mt-1.5 font-display text-lg text-ink">{{ $item->name }}</h3>
                                <p class="mt-1 text-sm text-warm-gray">{{ $item->location }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </x-container>
        </section>
    @endif
@endsection
