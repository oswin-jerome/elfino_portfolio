@extends('layouts.site')

@section('title', $theme->label())
@section('meta_description', $theme->description())

@section('content')
    <section class="site-container py-16">
        <div class="mx-auto max-w-2xl text-center">
            <span class="theme-badge {{ $theme->accentClass() }}">{{ $theme->label() }}</span>
            <h1 class="site-heading mt-4 text-rose-600">{{ $theme->label() }}</h1>
            <p class="site-subheading mx-auto mt-4">{{ $theme->description() }}</p>
        </div>

        <div class="mt-10 flex flex-wrap justify-center gap-2">
            <a href="{{ route('blogs.index') }}" class="theme-badge bg-white text-muted border border-rose-100">All</a>
            @foreach ($themes as $item)
                <a
                    href="{{ route('blogs.theme', $item->value) }}"
                    class="theme-badge {{ $item === $theme ? $item->accentClass().' ring-2 ring-rose-300' : 'bg-white text-muted border border-rose-100' }}"
                >
                    {{ $item->label() }}
                </a>
            @endforeach
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($blogs as $blog)
                @include('site.partials.blog-card', ['blog' => $blog])
            @empty
                <p class="col-span-full py-12 text-center text-muted">No posts in this theme yet.</p>
            @endforelse
        </div>

        @if ($blogs->hasPages())
            <div class="mt-12">
                {{ $blogs->links() }}
            </div>
        @endif
    </section>
@endsection
