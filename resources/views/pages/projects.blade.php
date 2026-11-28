@extends('layouts.app')

@section('title', __('site.nav.projects'))
@section('description', __('site.seo.projects.description'))

@section('content')
    <x-page-hero
        page="projects"
        :eyebrow="__('site.projects.eyebrow')"
        :title="__('site.projects.title')"
        :intro="__('site.projects.intro')" />

    <section class="py-12 lg:py-16">
        <x-container>
            {{-- Filters --}}
            <form method="GET" action="{{ route('projects') }}" data-reveal
                  class="rounded-2xl border border-line/70 bg-shell p-5 shadow-soft sm:p-6">
                <div class="grid gap-4 lg:grid-cols-[1fr_1fr_1.5fr_auto] lg:items-end">
                    <div>
                        <label for="type" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-warm-gray">
                            {{ __('site.projects.filters.type') }}
                        </label>
                        <select id="type" name="type"
                                class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">{{ __('site.projects.filters.all_types') }}</option>
                            @foreach (array_keys(__('site.projects.types')) as $type)
                                <option value="{{ $type }}" @selected(($filters['type'] ?? null) === $type)>
                                    {{ __('site.projects.types.'.$type) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="status" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-warm-gray">
                            {{ __('site.projects.filters.status') }}
                        </label>
                        <select id="status" name="status"
                                class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">{{ __('site.projects.filters.all_statuses') }}</option>
                            @foreach (['completed', 'under_construction', 'planned'] as $status)
                                <option value="{{ $status }}" @selected(($filters['status'] ?? null) === $status)>
                                    {{ __('site.common.'.$status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="search" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-warm-gray">
                            {{ __('site.projects.filters.search') }}
                        </label>
                        <input id="search" name="search" type="search"
                               value="{{ $filters['search'] ?? '' }}"
                               placeholder="{{ __('site.projects.filters.search_placeholder') }}"
                               class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm text-ink placeholder:text-warm-gray-light focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" />
                    </div>

                    <button type="submit"
                            class="inline-flex h-[46px] items-center justify-center gap-2 rounded-xl bg-primary px-6 font-sub text-sm font-medium text-cream transition-colors hover:bg-primary-dark">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.7"/>
                            <path d="m16 16 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                        {{ __('site.projects.filters.search') }}
                    </button>
                </div>

                @if (array_filter($filters))
                    <div class="mt-4">
                        <a href="{{ route('projects') }}" class="text-sm font-medium text-primary underline-offset-4 hover:underline">
                            {{ __('site.projects.filters.clear') }}
                        </a>
                    </div>
                @endif
            </form>

            {{-- Results --}}
            <div class="mt-8">

            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($projects as $project)
                    <a href="{{ route('projects.show', $project) }}"
                       data-reveal
                       class="group flex flex-col overflow-hidden rounded-2xl border border-line/70 bg-shell shadow-soft transition duration-300 hover:-translate-y-1 hover:shadow-lift">
                        <div class="relative overflow-hidden">
                            <x-media :src="$project->image" variant="project" :alt="$project->name" ratio="aspect-[4/3]" class="card-media" />
                            <div class="card-overlay pointer-events-none absolute inset-0 bg-gradient-to-t from-primary-deep/70 via-primary-deep/10 to-transparent" aria-hidden="true"></div>
                            <span class="absolute right-4 top-4 rounded-full bg-shell/90 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wider text-primary backdrop-blur">
                                {{ __('site.common.'.$project->status) }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <p class="text-xs font-medium uppercase tracking-widest text-warm-gray-light">
                                {{ __('site.projects.types.'.$project->type) }}
                            </p>
                            <h2 class="card-title mt-2 font-display text-xl text-ink">{{ $project->name }}</h2>
                            <p class="mt-1 flex items-center gap-1.5 text-sm text-warm-gray">
                                <svg class="h-4 w-4 text-accent-dark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z" stroke="currentColor" stroke-width="1.6"/>
                                    <circle cx="12" cy="10" r="2.4" stroke="currentColor" stroke-width="1.6"/>
                                </svg>
                                {{ $project->location }}
                            </p>
                            <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-warm-gray">
                                {{ \Illuminate\Support\Str::limit($project->description, 130) }}
                            </p>

                            <span class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-semibold text-primary">
                                {{ __('site.projects.filters.view') }}
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-line bg-shell px-6 py-16 text-center">
                        <p class="font-display text-xl text-ink">{{ __('site.projects.filters.empty') }}</p>
                        <a href="{{ route('projects') }}" class="mt-4 inline-block text-sm font-medium text-primary underline-offset-4 hover:underline">
                            {{ __('site.projects.filters.clear') }}
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $projects->links() }}
            </div>
        </x-container>
    </section>
@endsection
