@extends('layouts.site')

@section('title', 'Elfino — Faith, Grace & Gentle Living')
@section('meta_description', 'Welcome to Elfino\'s world — Christian blogs, YouTube devotionals, and Instagram moments filled with faith and feminine joy.')

@section('content')
    <section class="site-container py-16 sm:py-24">
        <div class="mx-auto max-w-3xl text-center">
            <p class="mb-4 text-sm font-semibold uppercase tracking-[0.25em] text-gold-600">✝ With Love & Grace</p>
            <h1 class="site-heading text-rose-600">Hello, I'm Elfino</h1>
            <p class="site-subheading mx-auto mt-5">
                I write about Jesus, gentle sermons, everyday miracles, and the joy of baking buns with friends.
                Pull up a chair — you're welcome here.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('blogs.index') }}" class="site-btn-primary">Read the Blogs</a>
                <a href="{{ route('videos.index') }}" class="site-btn-outline">Watch Videos</a>
            </div>
        </div>
    </section>

    <section class="border-y border-rose-100 bg-white/50 py-16">
        <div class="site-container">
            <div class="mb-10 text-center">
                <h2 class="site-heading text-3xl sm:text-4xl">Blog Themes</h2>
                <p class="site-subheading mx-auto mt-3">Three little gardens where my words bloom.</p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                @foreach ($themes as $theme)
                    @php($featured = $featuredByTheme[$theme->value] ?? null)
                    <a href="{{ route('blogs.theme', $theme->value) }}" class="site-card group block p-8">
                        <span class="theme-badge {{ $theme->accentClass() }}">{{ $theme->label() }}</span>
                        <h3 class="mt-4 font-[family-name:var(--font-display)] text-2xl group-hover:text-rose-600">
                            {{ $theme->label() }}
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-muted">{{ $theme->description() }}</p>
                        @if ($featured)
                            <p class="mt-5 text-xs font-medium text-rose-500">
                                Latest: {{ $featured->title }}
                            </p>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="site-container py-16">
        <div class="mb-10 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <h2 class="site-heading text-3xl sm:text-4xl">Latest Posts</h2>
                <p class="mt-2 text-muted">Fresh words from my heart to yours.</p>
            </div>
            <a href="{{ route('blogs.index') }}" class="site-btn-outline">View all</a>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($latestBlogs as $blog)
                @include('site.partials.blog-card', ['blog' => $blog])
            @empty
                <p class="col-span-full text-center text-muted">No blog posts yet. Check back soon!</p>
            @endforelse
        </div>
    </section>

    <section class="border-t border-rose-100 bg-gradient-to-b from-lilac-100/40 to-rose-50/40 py-16">
        <div class="site-container">
            <div class="mb-10 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <h2 class="site-heading text-3xl sm:text-4xl">YouTube</h2>
                    <p class="mt-2 text-muted">Devotionals, vlogs, and quiet Sunday moments.</p>
                </div>
                <a href="{{ route('videos.index') }}" class="site-btn-outline">All videos</a>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                @foreach ($videos as $video)
                    <article class="site-card overflow-hidden">
                        <a href="{{ $video->watchUrl() }}" target="_blank" rel="noopener noreferrer" class="block">
                            @if ($video->thumbnailUrl())
                                <img
                                    src="{{ $video->thumbnailUrl() }}"
                                    alt="{{ $video->title }}"
                                    class="aspect-video w-full object-cover"
                                    loading="lazy"
                                >
                            @endif
                            <div class="p-5">
                                <h3 class="font-[family-name:var(--font-display)] text-xl text-ink">{{ $video->title }}</h3>
                                @if ($video->description)
                                    <p class="mt-2 line-clamp-2 text-sm text-muted">{{ $video->description }}</p>
                                @endif
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="site-container py-16">
        <div class="mb-10 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <h2 class="site-heading text-3xl sm:text-4xl">Instagram</h2>
                <p class="mt-2 text-muted">Little glimpses of grace in everyday life.</p>
            </div>
            <a href="{{ route('instagram.index') }}" class="site-btn-outline">See more</a>
        </div>

        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
            @foreach ($instagramPosts as $post)
                <a
                    href="{{ $post->post_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="site-card group aspect-square overflow-hidden"
                >
                    <img
                        src="{{ $post->image_url }}"
                        alt="{{ $post->caption ?? 'Instagram post' }}"
                        class="size-full object-cover transition duration-300 group-hover:scale-105"
                        loading="lazy"
                    >
                </a>
            @endforeach
        </div>
    </section>
@endsection
