@extends('layouts.site')

@section('title', 'Instagram')
@section('meta_description', 'Browse Elfino\'s Instagram — faith, flowers, and everyday grace.')

@section('content')
    <section class="site-container py-16">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="site-heading text-rose-600">Instagram</h1>
            <p class="site-subheading mx-auto mt-4">Snapshots of soft mornings, church bells, and baked blessings.</p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <article class="site-card overflow-hidden">
                    <a href="{{ $post->post_url }}" target="_blank" rel="noopener noreferrer" class="block">
                        <img
                            src="{{ $post->image_url }}"
                            alt="{{ $post->caption ?? 'Instagram post' }}"
                            class="aspect-square w-full object-cover"
                            loading="lazy"
                        >
                        <div class="p-5">
                            @if ($post->caption)
                                <p class="text-sm leading-relaxed text-muted">{{ $post->caption }}</p>
                            @endif
                            <span class="mt-3 inline-flex text-sm font-semibold text-rose-600">View on Instagram →</span>
                        </div>
                    </a>
                </article>
            @empty
                <p class="col-span-full py-12 text-center text-muted">No Instagram posts yet.</p>
            @endforelse
        </div>
    </section>
@endsection
