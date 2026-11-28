<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ __('site.errors.500.title') }} — {{ config('brand.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #faf7f1;
            color: #23241f;
            font-family: Inter, "Noto Sans Khmer", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .card {
            width: 100%;
            max-width: 34rem;
            padding: 40px;
            border: 1px solid #e4ddcf;
            border-radius: 2rem;
            background: #fffdf9;
            box-shadow: 0 24px 48px -16px rgba(15, 95, 82, .28);
            text-align: center;
        }
        .code {
            font-family: "Playfair Display", "Noto Serif Khmer", Georgia, serif;
            font-size: 72px;
            line-height: 1;
            color: rgba(15, 95, 82, .18);
            margin: 0;
        }
        h1 {
            font-family: "Playfair Display", "Noto Serif Khmer", Georgia, serif;
            font-size: 30px;
            line-height: 1.4;
            text-wrap: balance;
            color: #07332c;
            margin: 16px 0 0;
        }
        p { color: #6e6a61; line-height: 1.7; margin: 12px 0 0; }
        a {
            display: inline-block;
            margin-top: 24px;
            padding: 12px 24px;
            border-radius: 999px;
            background: #0f5f52;
            color: #faf7f1;
            text-decoration: none;
            font-weight: 500;
        }
        a:hover { background: #0a463c; }
        a:focus-visible { outline: 2px solid #177a6a; outline-offset: 3px; }
    </style>
</head>
<body>
    <div class="card">
        <p class="code">500</p>
        <h1>{{ __('site.errors.500.title') }}</h1>
        <p>{{ __('site.errors.500.body') }}</p>
        <a href="{{ url('/') }}">{{ __('site.errors.back') }}</a>
    </div>
</body>
</html>