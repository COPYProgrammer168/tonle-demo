@extends('layouts.app')

@section('title', __('site.nav.careers'))
@section('description', __('site.seo.careers.description'))

@section('content')
    <x-page-hero
        page="careers"
        :eyebrow="__('site.careers.eyebrow')"
        :title="__('site.careers.title')"
        :intro="__('site.careers.intro')" />

    <section class="py-12 lg:py-16">
        <x-container>
            <form method="GET" action="{{ route('careers') }}" data-reveal
                  class="rounded-2xl border border-line/70 bg-shell p-5 shadow-soft sm:p-6">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto] lg:items-end">
                    <div>
                        <label for="department" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-warm-gray">
{{ __('site.careers.filters.submit') }}
                        </label>
                        <select id="department" name="department"
                                class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">{{ __('site.careers.filters.all_departments') }}</option>
                            @foreach (array_keys(__('site.careers.departments')) as $department)
                                <option value="{{ $department }}" @selected(($filters['department'] ?? null) === $department)>
                                    {{ __('site.careers.departments.'.$department) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="location" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-warm-gray">
                            {{ __('site.careers.filters.location') }}
                        </label>
                        <select id="location" name="location"
                                class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">{{ __('site.careers.filters.all_locations') }}</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location }}" @selected(($filters['location'] ?? null) === $location)>
                                    {{ $location }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                            class="inline-flex h-[46px] items-center justify-center rounded-xl bg-primary px-6 text-sm font-medium text-cream transition-colors hover:bg-primary-dark">
                        {{ __('site.careers.filters.department') }}
                    </button>
                </div>

                @if (array_filter($filters))
                    <div class="mt-4">
                        <a href="{{ route('careers') }}" class="text-sm font-medium text-primary underline-offset-4 hover:underline">
                            {{ __('site.careers.filters.clear') }}
                        </a>
                    </div>
                @endif
            </form>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                @php
                    $jobsMap = $jobs->map(fn ($job) => [
                        'id' => $job->id,
                        'slug' => $job->slug,
                        'title' => $job->title,
                        'location' => $job->location,
                        'department' => __('site.careers.departments.'.$job->department),
                    ])->keyBy('slug');
                @endphp
                <script type="application/json" id="careers-jobs">@json($jobsMap)</script>
                @forelse ($jobs as $job)
                    <article data-reveal
                             class="group flex flex-col rounded-2xl border border-line/70 bg-shell p-6 shadow-soft transition duration-300 hover:-translate-y-1 hover:shadow-lift">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="rounded-full bg-primary-soft px-2.5 py-1 font-semibold uppercase tracking-wider text-primary">
                                {{ __('site.careers.departments.'.$job->department) }}
                            </span>
                            <span class="rounded-full bg-sand px-2.5 py-1 font-medium text-warm-gray">
                                {{ __('site.careers.types.'.$job->type) }}
                            </span>
                        </div>

                        <h2 class="mt-4 font-display text-xl text-ink">
                            <a href="{{ route('careers.show', $job) }}" class="transition-colors hover:text-primary">
                                {{ $job->title }}
                            </a>
                        </h2>

                        <p class="mt-1 flex items-center gap-1.5 text-sm text-warm-gray">
                            <svg class="h-4 w-4 text-accent-dark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z" stroke="currentColor" stroke-width="1.6"/>
                                <circle cx="12" cy="10" r="2.4" stroke="currentColor" stroke-width="1.6"/>
                            </svg>
                            {{ $job->location }}
                        </p>

                        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-warm-gray">
                            {{ \Illuminate\Support\Str::limit($job->description, 150) }}
                        </p>

                        <div class="mt-auto flex flex-wrap items-center justify-between gap-3 pt-5">
                            <a href="{{ route('careers.show', $job) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary">
                                {{ __('site.actions.learn_more') }}
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>

                            <button type="button"
                                    data-job-id="{{ $job->id }}"
                                    data-job-slug="{{ $job->slug }}"
                                    data-job-title="{{ $job->title }}"
                                    data-job-location="{{ $job->location }}"
                                    data-job-department="{{ __('site.careers.departments.'.$job->department) }}"
                                    onclick="window.openApplyModal({ id: this.dataset.jobId, slug: this.dataset.jobSlug, title: this.dataset.jobTitle, location: this.dataset.jobLocation, department: this.dataset.jobDepartment })"
                                    class="inline-flex items-center justify-center rounded-full bg-primary px-4 py-2 text-xs font-semibold text-cream transition-colors hover:bg-primary-dark">
                                {{ __('site.careers.apply.open') }}
                            </button>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-line bg-shell px-6 py-16 text-center">
                        <p class="font-display text-xl text-ink">{{ __('site.careers.filters.empty') }}</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $jobs->links() }}
            </div>
        </x-container>
    </section>
@endsection
