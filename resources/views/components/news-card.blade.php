@props([
    'article',
    'class' => '',
])

<article class="news-card group h-full {{ $class }}">
    <a href="{{ route('news.show', $article) }}"
       class="flex h-full flex-col overflow-hidden rounded-2xl bg-primary text-cream shadow-soft transition-shadow duration-300 hover:shadow-lift focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-light">
        <div class="relative overflow-hidden">
            <x-media :src="$article->image ?: 'news'" variant="news" :alt="$article->title" ratio="aspect-[4/3]" class="card-media" />
        </div>

        <div class="relative flex flex-1 flex-col p-5 transition-transform duration-300 group-hover:-translate-y-1.5">
            <div class="flex items-center justify-between gap-3">
                <span class="rounded-full bg-accent px-2.5 py-1 font-sub text-[0.65rem] font-semibold uppercase tracking-widest text-primary-deep">
                    {{ $article->category ?: __('site.news.eyebrow') }}
                </span>
                <time datetime="{{ $article->published_at?->toDateString() }}" class="shrink-0 text-[0.7rem] font-medium uppercase tracking-widest text-cream">
                    {{ $article->published_at?->locale(app()->getLocale())->isoFormat('D MMM YYYY') }}
                </time>
            </div>

            <h3 class="news-card-title mt-3 line-clamp-3 font-sub text-lg font-semibold leading-snug text-cream">
                {{ $article->title }}
            </h3>

            <svg class="mt-auto h-5 w-5 shrink-0 translate-x-2 self-end text-accent opacity-0 transition-all duration-300 group-hover:translate-x-0 group-hover:opacity-100 motion-reduce:transition-none"
                 viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M4 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </a>
</article>