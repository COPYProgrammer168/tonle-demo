@extends('layouts.admin')

@section('title', __('admin.projects.title'))

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl text-ink">{{ __('admin.projects.title') }}</h1>
            <p class="mt-1 text-sm text-warm-gray">{{ __('site.projects.filters.results', ['count' => $projects->total()]) }}</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center justify-center rounded-xl bg-primary px-5 py-2.5 text-sm font-medium text-cream transition-colors hover:bg-primary-dark">
            {{ __('admin.projects.new') }}
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-line/70 bg-shell shadow-soft">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-sand/60 text-xs uppercase tracking-wider text-warm-gray">
                    <tr>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.fields.name_en') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.fields.type') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.fields.status') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.fields.location_en') }}</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('admin.actions.edit') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($projects as $project)
                        <tr class="hover:bg-cream/60">
                            <td class="px-5 py-4">
                                <p class="font-medium text-ink">{{ $project->name_en }}</p>
                                <p class="text-xs text-warm-gray">{{ $project->slug }}</p>
                            </td>
                            <td class="px-5 py-4 text-warm-gray">{{ __('site.projects.types.'.$project->type) }}</td>
                            <td class="px-5 py-4 text-warm-gray">{{ __('site.common.'.$project->status) }}</td>
                            <td class="px-5 py-4 text-warm-gray">{{ $project->location_en }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="rounded-lg border border-line px-3 py-1.5 text-xs font-medium text-primary hover:bg-primary-soft">{{ __('admin.actions.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('{{ __('admin.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-accent/40 px-3 py-1.5 text-xs font-medium text-accent-dark hover:bg-accent-soft">{{ __('admin.actions.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-warm-gray">{{ __('admin.projects.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $projects->links() }}</div>
@endsection
