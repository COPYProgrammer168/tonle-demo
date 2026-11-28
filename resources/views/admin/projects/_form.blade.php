@php $project = $project ?? null; @endphp

@php
    $field = 'w-full rounded-xl border border-line bg-cream px-4 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    $area = $field.' min-h-[110px]';
@endphp

<div>
    <label for="name_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.name_en') }}</label>
    <input id="name_en" name="name_en" type="text" value="{{ old('name_en', $project->name_en ?? '') }}" class="{{ $field }} @error('name_en') border-accent-dark @enderror" />
    @error('name_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="name_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.name_km') }}</label>
    <input id="name_km" name="name_km" type="text" value="{{ old('name_km', $project->name_km ?? '') }}" class="{{ $field }} @error('name_km') border-accent-dark @enderror" />
    @error('name_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="slug" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.slug') }}</label>
    <input id="slug" name="slug" type="text" value="{{ old('slug', $project->slug ?? '') }}" class="{{ $field }} @error('slug') border-accent-dark @enderror" />
    @error('slug') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="type" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.type') }}</label>
    <select id="type" name="type" class="{{ $field }} @error('type') border-accent-dark @enderror">
        @foreach (array_keys(__('site.projects.types')) as $type)
            <option value="{{ $type }}" @selected(old('type', $project->type ?? 'borey') === $type)>{{ __('site.projects.types.'.$type) }}</option>
        @endforeach
    </select>
    @error('type') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="status" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.status') }}</label>
    <select id="status" name="status" class="{{ $field }} @error('status') border-accent-dark @enderror">
        @foreach (['completed', 'under_construction', 'planned'] as $status)
            <option value="{{ $status }}" @selected(old('status', $project->status ?? 'planned') === $status)>{{ __('site.common.'.$status) }}</option>
        @endforeach
    </select>
    @error('status') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="location_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.location_en') }}</label>
    <input id="location_en" name="location_en" type="text" value="{{ old('location_en', $project->location_en ?? '') }}" class="{{ $field }} @error('location_en') border-accent-dark @enderror" />
    @error('location_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="location_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.location_km') }}</label>
    <input id="location_km" name="location_km" type="text" value="{{ old('location_km', $project->location_km ?? '') }}" class="{{ $field }} @error('location_km') border-accent-dark @enderror" />
    @error('location_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="description_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.description_en') }}</label>
    <textarea id="description_en" name="description_en" class="{{ $area }} @error('description_en') border-accent-dark @enderror">{{ old('description_en', $project->description_en ?? '') }}</textarea>
    @error('description_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="description_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.description_km') }}</label>
    <textarea id="description_km" name="description_km" class="{{ $area }} @error('description_km') border-accent-dark @enderror">{{ old('description_km', $project->description_km ?? '') }}</textarea>
    @error('description_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.image_upload') }}</label>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
        <div class="shrink-0 overflow-hidden rounded-xl border border-line bg-sand">
            <img id="image-preview"
                 src="{{ isset($project) && $project->image ? asset($project->image) : '' }}"
                 alt=""
                 @class(['h-32 w-48 object-cover', 'hidden' => ! isset($project) || ! $project->image]) />
            <div id="image-empty" @class(['flex h-32 w-48 items-center justify-center text-xs text-warm-gray', 'hidden' => isset($project) && $project->image])>
                {{ __('admin.pages.no_image') }}
            </div>
        </div>

        <div class="flex-1 space-y-3">
            <input id="image_file" name="image_file" type="file" accept="image/*"
                   onchange="var p=document.getElementById('image-preview');var e=document.getElementById('image-empty');if(this.files&&this.files[0]){p.src=URL.createObjectURL(this.files[0]);p.classList.remove('hidden');if(e){e.classList.add('hidden');}}"
                   class="block w-full rounded-xl border border-line bg-cream px-4 py-2.5 text-sm text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-cream focus:outline-none @error('image_file') border-accent-dark @enderror" />
            @error('image_file') <p class="text-xs text-accent-dark">{{ $message }}</p> @enderror

            <div>
                <label for="image" class="mb-1.5 block text-xs font-medium text-warm-gray">{{ __('admin.fields.image_path') }}</label>
                <input id="image" name="image" type="text" value="{{ old('image', $project->image ?? '') }}" placeholder="images/project-lotus-bay.jpg" class="{{ $field }} @error('image') border-accent-dark @enderror" />
                @error('image') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</div>

<div class="sm:col-span-2">
    <label for="gallery" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.gallery') }}</label>
    <input id="gallery" name="gallery" type="text" value="{{ old('gallery', isset($project) ? implode(',', $project->gallery ?? []) : 'images/gallery-1.jpg,images/gallery-2.jpg,images/gallery-3.jpg') }}" class="{{ $field }} @error('gallery') border-accent-dark @enderror" />
    @error('gallery') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>