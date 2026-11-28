@props([
    'job',
    'id' => null,
    'class' => '',
])

@php
    $id = $id ?? 'apply-'.$job->id;
    $field = 'w-full rounded-xl border border-line bg-cream px-4 py-3 text-base text-ink placeholder:text-warm-gray-light focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 sm:text-sm';
@endphp

<form method="POST"
      action="{{ route('careers.applications.store', $job) }}"
      enctype="multipart/form-data"
      class="grid gap-5 sm:grid-cols-2 {{ $class }}">
    @csrf

    {{-- Role is fixed by the page/modal; no user-selectable role. --}}
    <input type="hidden" name="job_id" value="{{ $job->id }}">
    <input type="hidden" name="role" value="{{ $job->title }}">

    @if (session('success'))
        <div class="sm:col-span-2 rounded-xl border border-primary/20 bg-primary-soft px-4 py-3 text-sm text-primary">
            {{ session('success') }}
        </div>
    @endif

    <div>
        <label for="{{ $id }}-name" class="mb-2 block text-sm font-medium text-ink">{{ __('site.careers.apply.name') }}</label>
        <input id="{{ $id }}-name" name="name" type="text" value="{{ old('name') }}" class="{{ $field }} @error('name') border-accent-dark @enderror" />
        @error('name') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="{{ $id }}-email" class="mb-2 block text-sm font-medium text-ink">{{ __('site.careers.apply.email') }}</label>
        <input id="{{ $id }}-email" name="email" type="email" value="{{ old('email') }}" class="{{ $field }} @error('email') border-accent-dark @enderror" />
        @error('email') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="{{ $id }}-phone" class="mb-2 block text-sm font-medium text-ink">{{ __('site.careers.apply.phone') }}</label>
        <input id="{{ $id }}-phone" name="phone" type="tel" value="{{ old('phone') }}" class="{{ $field }} @error('phone') border-accent-dark @enderror" />
        @error('phone') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="{{ $id }}-cv" class="mb-2 block text-sm font-medium text-ink">{{ __('site.careers.apply.cv') }}</label>
        <input id="{{ $id }}-cv" name="cv" type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
               class="w-full rounded-xl border border-line bg-cream px-4 py-2.5 text-base text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-cream sm:text-sm @error('cv') border-accent-dark @enderror" />
        @error('cv') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="{{ $id }}-cover" class="mb-2 block text-sm font-medium text-ink">{{ __('site.careers.apply.cover_note') }}</label>
        <textarea id="{{ $id }}-cover" name="cover_note" rows="4" class="{{ $field }} @error('cover_note') border-accent-dark @enderror">{{ old('cover_note') }}</textarea>
        @error('cover_note') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <x-button type="submit" icon="arrow" class="w-full">
            {{ __('site.careers.apply.submit') }}
        </x-button>
    </div>
</form>