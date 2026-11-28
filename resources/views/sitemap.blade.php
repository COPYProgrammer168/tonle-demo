<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($urls as $url)
    <url>
        <loc>{{ $url['loc'] }}</loc>
        @foreach (config('locales.available') as $code => $locale)
            <xhtml:link rel="alternate" hreflang="{{ $code }}" href="{{ $url['loc'].'?lang='.$code }}" />
        @endforeach
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ $url['loc'] }}" />
        @isset($url['changefreq'])
            <changefreq>{{ $url['changefreq'] }}</changefreq>
        @endisset
        @isset($url['priority'])
            <priority>{{ $url['priority'] }}</priority>
        @endisset
    </url>
@endforeach
</urlset>