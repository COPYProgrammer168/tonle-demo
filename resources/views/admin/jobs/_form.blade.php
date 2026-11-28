@php $job = $job ?? null; @endphp

@php
    $field = 'w-full rounded-xl border border-line bg-cream px-4 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    $area = $field.' min-h-[110px]';
@endphp

<div>
    <label for="title_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.title_en') }}</label>
    <input id="title_en" name="title_en" type="text" value="{{ old('title_en', $job->title_en ?? '') }}" class="{{ $field }} @error('title_en') border-accent-dark @enderror" />
    @error('title_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="title_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.title_km') }}</label>
    <input id="title_km" name="title_km" type="text" value="{{ old('title_km', $job->title_km ?? '') }}" class="{{ $field }} @error('title_km') border-accent-dark @enderror" />
    @error('title_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="slug" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.slug') }}</label>
    <input id="slug" name="slug" type="text" value="{{ old('slug', $job->slug ?? '') }}" class="{{ $field }} @error('slug') border-accent-dark @enderror" />
    @error('slug') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="department" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.department') }}</label>
    <select id="department" name="department" class="{{ $field }} @error('department') border-accent-dark @enderror">
        @foreach (array_keys(__('site.careers.departments')) as $department)
            <option value="{{ $department }}" @selected(old('department', $job->department ?? 'it') === $department)>{{ __('site.careers.departments.'.$department) }}</option>
        @endforeach
    </select>
    @error('department') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="type" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.type') }}</label>
    <select id="type" name="type" class="{{ $field }} @error('type') border-accent-dark @enderror">
        @foreach (array_keys(__('site.careers.types')) as $type)
            <option value="{{ $type }}" @selected(old('type', $job->type ?? 'full_time') === $type)>{{ __('site.careers.types.'.$type) }}</option>
        @endforeach
    </select>
    @error('type') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="location_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.location_en') }}</label>
    <input id="location_en" name="location_en" type="text" value="{{ old('location_en', $job->location_en ?? '') }}" class="{{ $field }} @error('location_en') border-accent-dark @enderror" />
    @error('location_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="location_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.location_km') }}</label>
    <input id="location_km" name="location_km" type="text" value="{{ old('location_km', $job->location_km ?? '') }}" class="{{ $field }} @error('location_km') border-accent-dark @enderror" />
    @error('location_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="description_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.description_en') }}</label>
    <textarea id="description_en" name="description_en" class="{{ $area }} @error('description_en') border-accent-dark @enderror">{{ old('description_en', $job->description_en ?? '') }}</textarea>
    @error('description_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="description_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.description_km') }}</label>
    <textarea id="description_km" name="description_km" class="{{ $area }} @error('description_km') border-accent-dark @enderror">{{ old('description_km', $job->description_km ?? '') }}</textarea>
    @error('description_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="responsibilities_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.responsibilities_en') }}</label>
    <textarea id="responsibilities_en" name="responsibilities_en" class="{{ $area }} @error('responsibilities_en') border-accent-dark @enderror">{{ old('responsibilities_en', $job->responsibilities_en ?? '') }}</textarea>
    @error('responsibilities_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="responsibilities_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.responsibilities_km') }}</label>
    <textarea id="responsibilities_km" name="responsibilities_km" class="{{ $area }} @error('responsibilities_km') border-accent-dark @enderror">{{ old('responsibilities_km', $job->responsibilities_km ?? '') }}</textarea>
    @error('responsibilities_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="requirements_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.requirements_en') }}</label>
    <textarea id="requirements_en" name="requirements_en" class="{{ $area }} @error('requirements_en') border-accent-dark @enderror">{{ old('requirements_en', $job->requirements_en ?? '') }}</textarea>
    @error('requirements_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="requirements_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.requirements_km') }}</label>
    <textarea id="requirements_km" name="requirements_km" class="{{ $area }} @error('requirements_km') border-accent-dark @enderror">{{ old('requirements_km', $job->requirements_km ?? '') }}</textarea>
    @error('requirements_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>