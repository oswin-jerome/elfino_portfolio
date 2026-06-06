<article class="site-card flex h-full flex-col">
    <div class="flex flex-1 flex-col p-6">
        <span class="theme-badge {{ $blog->theme->accentClass() }} mb-3 w-fit">
            {{ $blog->theme->label() }}
        </span>

        <h3 class="font-[family-name:var(--font-display)] text-2xl leading-snug text-ink">
            <a href="{{ route('blogs.show', $blog) }}" class="hover:text-rose-600">
                {{ $blog->title }}
            </a>
        </h3>

        @if ($blog->excerpt)
            <p class="mt-3 line-clamp-3 flex-1 text-sm leading-relaxed text-muted">
                {{ $blog->excerpt }}
            </p>
        @endif

        <div class="mt-5 flex items-center justify-between gap-3 text-xs text-muted">
            <time datetime="{{ $blog->published_at?->toDateString() }}">
                {{ $blog->published_at?->format('M j, Y') }}
            </time>

            @if ($blog->youtube_url)
                <span class="inline-flex items-center gap-1 text-rose-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"/>
                    </svg>
                    Video
                </span>
            @endif
        </div>
    </div>
</article>
