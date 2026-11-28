@php $news = $news ?? null; @endphp

@php
    $field = 'w-full rounded-xl border border-line bg-cream px-4 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    $area = $field.' min-h-[140px]';
@endphp

<div>
    <label for="title_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.title_en') }}</label>
    <input id="title_en" name="title_en" type="text" value="{{ old('title_en', $news->title_en ?? '') }}" class="{{ $field }} @error('title_en') border-accent-dark @enderror" />
    @error('title_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="title_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.title_km') }}</label>
    <input id="title_km" name="title_km" type="text" value="{{ old('title_km', $news->title_km ?? '') }}" class="{{ $field }} @error('title_km') border-accent-dark @enderror" />
    @error('title_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="slug" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.slug') }}</label>
    <input id="slug" name="slug" type="text" value="{{ old('slug', $news->slug ?? '') }}" class="{{ $field }} @error('slug') border-accent-dark @enderror" />
    @error('slug') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="category_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.category_en') }}</label>
    <input id="category_en" name="category_en" type="text" value="{{ old('category_en', $news->category_en ?? '') }}" class="{{ $field }} @error('category_en') border-accent-dark @enderror" />
    @error('category_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div>
    <label for="category_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.category_km') }}</label>
    <input id="category_km" name="category_km" type="text" value="{{ old('category_km', $news->category_km ?? '') }}" class="{{ $field }} @error('category_km') border-accent-dark @enderror" />
    @error('category_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.image_upload') }}</label>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
        <div class="shrink-0 overflow-hidden rounded-xl border border-line bg-sand">
            <img id="image-preview"
                 src="{{ isset($news) && $news->image ? asset($news->image) : '' }}"
                 alt=""
                 @class(['h-32 w-48 object-cover', 'hidden' => ! isset($news) || ! $news->image]) />
            <div id="image-empty" @class(['flex h-32 w-48 items-center justify-center text-xs text-warm-gray', 'hidden' => isset($news) && $news->image])>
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
                <input id="image" name="image" type="text" value="{{ old('image', $news->image ?? '') }}" placeholder="images/news-1.jpg" class="{{ $field }} @error('image') border-accent-dark @enderror" />
                @error('image') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</div>

<div class="sm:col-span-2">
    <label for="published_at" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.published_at') }}</label>
    <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $news?->published_at?->format('Y-m-d\TH:i') ?? '') }}" class="{{ $field }} @error('published_at') border-accent-dark @enderror" />
    @error('published_at') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="body_en" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.body_en') }}</label>
    <textarea id="body_en" name="body_en" class="{{ $area }} @error('body_en') border-accent-dark @enderror">{{ old('body_en', $news->body_en ?? '') }}</textarea>
    @error('body_en') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>

<div class="sm:col-span-2">
    <label for="body_km" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.fields.body_km') }}</label>
    <textarea id="body_km" name="body_km" class="{{ $area }} @error('body_km') border-accent-dark @enderror">{{ old('body_km', $news->body_km ?? '') }}</textarea>
    @error('body_km') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
</div>