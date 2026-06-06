@extends('layouts.site')

@section('title', 'Blogs')
@section('meta_description', 'Read Elfino\'s Christian blogs on Bid for a Bun, Miracles of Jesus, and Sermons.')

@section('content')
    <section class="site-container py-16">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="site-heading text-rose-600">All Blogs</h1>
            <p class="site-subheading mx-auto mt-4">Stories of faith, flour, and gentle wonder.</p>
        </div>

        <div class="mt-10 flex flex-wrap justify-center gap-2">
            <a
                href="{{ route('blogs.index') }}"
                class="theme-badge {{ $activeTheme === null ? 'bg-rose-500 text-white' : 'bg-white text-muted border border-rose-100' }}"
            >
                All
            </a>
            @foreach ($themes as $theme)
                <a
                    href="{{ route('blogs.theme', $theme->value) }}"
                    class="theme-badge {{ $activeTheme === $theme ? $theme->accentClass().' ring-2 ring-rose-300' : 'bg-white text-muted border border-rose-100' }}"
                >
                    {{ $theme->label() }}
                </a>
            @endforeach
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($blogs as $blog)
                @include('site.partials.blog-card', ['blog' => $blog])
            @empty
                <p class="col-span-full py-12 text-center text-muted">No posts found in this theme yet.</p>
            @endforelse
        </div>

        @if ($blogs->hasPages())
            <div class="mt-12">
                {{ $blogs->links() }}
            </div>
        @endif
    </section>
@endsection
