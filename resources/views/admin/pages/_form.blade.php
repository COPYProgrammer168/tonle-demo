@php $section = $section ?? null; @endphp

@php
    $field = 'w-full rounded-xl border border-line bg-cream px-4 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    $area = $field.' min-h-[90px]';
    $pageLabels = [
        'about' => __('site.nav.about'),
        'businesses' => __('site.nav.businesses'),
        'projects' => __('site.nav.projects'),
        'csr' => __('site.nav.csr'),
        'news' => __('site.nav.news'),
        'careers' => __('site.nav.careers'),
        'contact' => __('site.nav.contact'),
        'privacy' => __('site.legal.privacy.title'),
        'terms' => __('site.legal.terms.title'),
    ];
@endphp

<div>
    <label for="page" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.page') }}</label>
    <select id="page" name="page" class="{{ $field }} @error('page') border-accent-dark @enderror">
        @foreach ($pageLabels as $value => $label)
            <option value="{{ $value }}" @selected(old('page', $section->page ?? 'about') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('page') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="section" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.section') }}</label>
    <select id="section" name="section" class="{{ $field }} @error('section') border-accent-dark @enderror">
        @foreach (['hero', 'story', 'feature'] as $value)
            <option value="{{ $value }}" @selected(old('section', $section->section ?? 'hero') === $value)>{{ __('admin.pages.sections.'.$value) }}</option>
        @endforeach
    </select>
    @error('section') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="title_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.title_en') }}</label>
    <input id="title_en" name="title_en" type="text" value="{{ old('title_en', $section->title_en ?? '') }}" class="{{ $field }} @error('title_en') border-accent-dark @enderror" />
    @error('title_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="title_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.title_km') }}</label>
    <input id="title_km" name="title_km" type="text" value="{{ old('title_km', $section->title_km ?? '') }}" class="{{ $field }} @error('title_km') border-accent-dark @enderror" />
    @error('title_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="subtitle_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.subtitle_en') }}</label>
    <textarea id="subtitle_en" name="subtitle_en" class="{{ $area }} @error('subtitle_en') border-accent-dark @enderror">{{ old('subtitle_en', $section->subtitle_en ?? '') }}</textarea>
    @error('subtitle_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="subtitle_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.subtitle_km') }}</label>
    <textarea id="subtitle_km" name="subtitle_km" class="{{ $area }} @error('subtitle_km') border-accent-dark @enderror">{{ old('subtitle_km', $section->subtitle_km ?? '') }}</textarea>
    @error('subtitle_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.image_upload') }}</label>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
        <div class="shrink-0 overflow-hidden rounded-xl border border-line bg-sand">
            <img id="image-preview"
                 src="{{ $section?->image_url ?? '' }}"
                 alt=""
                 @class(['h-32 w-48 object-cover', 'hidden' => ! $section?->image]) />
            <div id="image-empty" @class(['flex h-32 w-48 items-center justify-center text-xs text-warm-gray', 'hidden' => $section?->image])>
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
                <input id="image" name="image" type="text" value="{{ old('image', $section->image ?? '') }}" placeholder="images/page-about.jpg" class="{{ $field }} @error('image') border-accent-dark @enderror" />
                @error('image') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</div>

<div>
    <label for="sort_order" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.sort_order') }}</label>
    <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $section->sort_order ?? 0) }}" class="{{ $field }} @error('sort_order') border-accent-dark @enderror" />
    @error('sort_order') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="flex items-end">
    <label class="inline-flex items-center gap-2.5 rounded-xl border border-line bg-cream px-4 py-2.5 text-sm text-ink">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $section->is_active ?? true)) class="h-4 w-4 rounded border-line text-primary focus:ring-primary/30" />
        {{ __('admin.fields.is_active') }}
    </label>
</div>
