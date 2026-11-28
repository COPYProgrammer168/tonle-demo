@extends('layouts.admin')

@section('title', __('admin.pages.edit'))

@section('content')
    <div class="flex items-center justify-between gap-4">
        <h1 class="font-display text-3xl text-ink">{{ __('admin.pages.edit') }}</h1>
        <a href="{{ route('admin.pages.index') }}" class="text-sm font-medium text-primary hover:text-primary-light">{{ __('admin.actions.back') }}</a>
    </div>

    <div class="mt-6 rounded-2xl border border-line/70 bg-shell p-6 shadow-soft">
        <form method="POST" action="{{ route('admin.pages.update', $section) }}" enctype="multipart/form-data" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @method('PUT')
            @include('admin.pages._form')

            <div class="sm:col-span-2 flex items-center gap-3">
                <button type="submit" class="rounded-xl bg-primary px-5 py-2.5 text-sm font-medium text-cream hover:bg-primary-dark">{{ __('admin.actions.save') }}</button>
                <a href="{{ route('admin.pages.index') }}" class="text-sm text-warm-gray hover:text-primary">{{ __('admin.actions.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
