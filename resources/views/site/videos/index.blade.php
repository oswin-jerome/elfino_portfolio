@extends('layouts.site')

@section('title', 'YouTube Videos')
@section('meta_description', 'Watch Elfino\'s YouTube devotionals, vlogs, and faith-filled moments.')

@section('content')
    <section class="site-container py-16">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="site-heading text-rose-600">YouTube</h1>
            <p class="site-subheading mx-auto mt-4">Devotionals, baking days, and Sunday reflections on video.</p>
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-2">
            @forelse ($videos as $video)
                <article class="site-card overflow-hidden">
                    @if ($video->embedUrl())
                        <div class="aspect-video">
                            <iframe
                                src="{{ $video->embedUrl() }}"
                                title="{{ $video->title }}"
                                class="size-full"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                loading="lazy"
                            ></iframe>
                        </div>
                    @endif
                    <div class="p-6">
                        <h2 class="font-[family-name:var(--font-display)] text-2xl text-ink">{{ $video->title }}</h2>
                        @if ($video->description)
                            <p class="mt-3 text-sm leading-relaxed text-muted">{{ $video->description }}</p>
                        @endif
                        @if ($video->watchUrl())
                            <a
                                href="{{ $video->watchUrl() }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-4 inline-flex text-sm font-semibold text-rose-600 hover:text-rose-700"
                            >
                                Watch on YouTube →
                            </a>
                        @endif
                    </div>
                </article>
            @empty
                <p class="col-span-full py-12 text-center text-muted">No videos yet. Stay tuned!</p>
            @endforelse
        </div>
    </section>
@endsection
