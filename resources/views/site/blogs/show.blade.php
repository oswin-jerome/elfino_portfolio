@extends('layouts.site')

@section('title', $blog->title)
@section('meta_description', $blog->excerpt ?? Str::limit(strip_tags($blog->content), 160))

@push('meta')
    @if ($blog->youtubeThumbnailUrl())
        <meta property="og:image" content="{{ $blog->youtubeThumbnailUrl() }}">
    @endif
    <meta property="og:type" content="article">
    <meta property="article:published_time" content="{{ $blog->published_at?->toIso8601String() }}">
@endpush

@section('content')
    <article class="site-container py-16">
        <header class="mx-auto max-w-3xl text-center">
            <span class="theme-badge {{ $blog->theme->accentClass() }}">{{ $blog->theme->label() }}</span>
            <h1 class="site-heading mt-4 text-rose-600">{{ $blog->title }}</h1>
            <p class="mt-4 text-sm text-muted">
                <time datetime="{{ $blog->published_at?->toDateString() }}">
                    Published {{ $blog->published_at?->format('F j, Y') }}
                </time>
            </p>
            @if ($blog->excerpt)
                <p class="site-subheading mx-auto mt-5">{{ $blog->excerpt }}</p>
            @endif
        </header>

        <div class="cross-divider max-w-3xl">
            <span aria-hidden="true">✝</span>
        </div>

        @if ($blog->youtubeEmbedUrl())
            <div class="mx-auto mb-10 max-w-3xl overflow-hidden rounded-2xl border border-rose-100 shadow-md">
                <div class="aspect-video">
                    <iframe
                        src="{{ $blog->youtubeEmbedUrl() }}"
                        title="{{ $blog->title }} — related video"
                        class="size-full"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        loading="lazy"
                    ></iframe>
                </div>
            </div>
        @endif

        <div class="prose-elfino mx-auto max-w-3xl">
            {!! $blog->renderedContent() !!}
        </div>

        @if ($relatedBlogs->isNotEmpty())
            <section class="mx-auto mt-16 max-w-5xl border-t border-rose-100 pt-12">
                <h2 class="font-[family-name:var(--font-display)] text-3xl text-center text-ink">More from {{ $blog->theme->label() }}</h2>
                <div class="mt-8 grid gap-6 sm:grid-cols-3">
                    @foreach ($relatedBlogs as $related)
                        @include('site.partials.blog-card', ['blog' => $related])
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
