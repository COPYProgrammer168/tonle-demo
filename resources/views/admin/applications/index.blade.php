@extends('layouts.admin')

@section('title', __('admin.applications.title'))

@section('content')
    <div>
        <h1 class="font-display text-3xl text-ink">{{ __('admin.applications.title') }}</h1>
        <p class="mt-1 text-sm text-warm-gray">{{ __('site.careers.filters.results', ['count' => $applications->total()]) }}</p>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-line/70 bg-shell shadow-soft">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-sand/60 text-xs uppercase tracking-wider text-warm-gray">
                    <tr>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.applications.applicant') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.applications.role') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.applications.applied') }}</th>
                        <th class="px-5 py-3 font-semibold">{{ __('admin.applications.status') }}</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('admin.applications.cv') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($applications as $application)
                        <tr class="align-top hover:bg-cream/60">
                            <td class="px-5 py-4">
                                <p class="font-medium text-ink">{{ $application->name }}</p>
                                <p class="text-xs text-warm-gray">{{ $application->email }} · {{ $application->phone }}</p>
                                @if ($application->cover_note)
                                    <p class="mt-2 max-w-xs text-xs text-warm-gray">{{ \Illuminate\Support\Str::limit($application->cover_note, 120) }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-warm-gray">
                                {{ $application->job?->title ?? '—' }}
                            </td>
                            <td class="px-5 py-4 text-warm-gray">{{ $application->created_at?->format('Y-m-d') }}</td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('admin.applications.status', $application) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="rounded-lg border border-line bg-cream px-2.5 py-1.5 text-xs focus:border-primary focus:outline-none">
                                        @foreach (App\Models\JobApplication::STATUSES as $status)
                                            <option value="{{ $status }}" @selected($application->status === $status)>{{ __('admin.applications.'.$status) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg border border-line px-2.5 py-1.5 text-xs font-medium text-primary hover:bg-primary-soft">{{ __('admin.actions.save') }}</button>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if ($application->cv_path)
                                    <a href="{{ route('admin.applications.cv', $application) }}" class="text-xs font-semibold text-primary hover:text-primary-light">
                                        {{ __('admin.applications.cv') }}
                                    </a>
                                @else
                                    <span class="text-xs text-warm-gray">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-warm-gray">{{ __('admin.applications.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $applications->links() }}</div>
@endsection
