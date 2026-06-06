<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BlogTheme;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogRequest;
use App\Http\Requests\Admin\UpdateBlogRequest;
use App\Models\Blog;
use App\Support\RichText;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/blogs/index', [
            'blogs' => Blog::query()
                ->latest()
                ->get(['id', 'title', 'slug', 'theme', 'is_published', 'published_at', 'created_at']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/blogs/form', [
            'blog' => null,
            'themes' => $this->themeOptions(),
        ]);
    }

    public function store(StoreBlogRequest $request): RedirectResponse
    {
        Blog::query()->create($this->blogAttributes($request->validated()));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Blog post created.']);

        return redirect()->route('admin.blogs.index');
    }

    public function edit(Blog $blog): Response
    {
        return Inertia::render('admin/blogs/form', [
            'blog' => $blog,
            'themes' => $this->themeOptions(),
        ]);
    }

    public function update(UpdateBlogRequest $request, Blog $blog): RedirectResponse
    {
        $blog->update($this->blogAttributes($request->validated(), $blog));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Blog post updated.']);

        return redirect()->route('admin.blogs.index');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $blog->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Blog post deleted.']);

        return redirect()->route('admin.blogs.index');
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function themeOptions(): array
    {
        return collect(BlogTheme::all())
            ->map(fn (BlogTheme $theme) => [
                'value' => $theme->value,
                'label' => $theme->label(),
            ])
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function blogAttributes(array $validated, ?Blog $existing = null): array
    {
        $slug = $validated['slug'] ?? Str::slug($validated['title']);

        if ($existing !== null && $slug === $existing->slug) {
            // keep slug
        } elseif (Blog::query()->where('slug', $slug)->when($existing, fn ($q) => $q->whereKeyNot($existing->id))->exists()) {
            $slug = Str::slug($validated['title']).'-'.Str::random(4);
        }

        return [
            'title' => $validated['title'],
            'slug' => $slug,
            'theme' => $validated['theme'],
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => RichText::sanitize($validated['content']),
            'youtube_url' => $validated['youtube_url'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
            'published_at' => ($validated['is_published'] ?? false)
                ? ($validated['published_at'] ?? $existing?->published_at ?? now())
                : null,
        ];
    }
}
