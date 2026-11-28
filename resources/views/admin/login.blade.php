<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('admin.login.title') }} — {{ config('brand.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-primary-deep px-4 py-10 text-ink antialiased">
    <div class="w-full max-w-md rounded-[2rem] border border-line/70 bg-shell p-8 shadow-lift">
        <a href="{{ route('home') }}" class="inline-block">
            <x-wordmark class="h-10" />
        </a>

        <h1 class="mt-8 font-display text-2xl text-ink">{{ __('admin.login.title') }}</h1>
        <p class="mt-2 text-sm text-warm-gray">{{ __('admin.login.subtitle') }}</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.login.email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('email') border-accent-dark @enderror" />
                @error('email') <p class="mt-1 text-xs text-accent-dark">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-ink">{{ __('admin.login.password') }}</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-xl border border-line bg-cream px-4 py-3 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" />
            </div>

            <label class="flex items-center gap-2 text-sm text-warm-gray">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-line text-primary focus:ring-primary/30" />
                {{ __('admin.login.remember') }}
            </label>

            <button type="submit" class="w-full rounded-xl bg-primary px-4 py-3 text-sm font-medium text-cream transition-colors hover:bg-primary-dark">
                {{ __('admin.login.submit') }}
            </button>
        </form>

        <p class="mt-6 rounded-xl bg-sand px-4 py-3 text-xs text-warm-gray">
            {{ __('admin.login.demo') }}
        </p>
    </div>
</body>
</html>
