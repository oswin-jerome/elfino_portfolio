<?php

namespace App\Http\Controllers\Site;

use App\Enums\BlogTheme;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $blogs = Blog::query()
            ->published()
            ->when(
                $request->filled('theme'),
                fn ($query) => $query->where('theme', $request->string('theme')),
            )
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('site.blogs.index', [
            'blogs' => $blogs,
            'themes' => BlogTheme::all(),
            'activeTheme' => $request->filled('theme')
                ? BlogTheme::tryFrom($request->string('theme')->toString())
                : null,
        ]);
    }

    public function theme(string $theme): View
    {
        $blogTheme = BlogTheme::tryFrom($theme);

        abort_if($blogTheme === null, 404);

        $blogs = Blog::query()
            ->published()
            ->forTheme($blogTheme)
            ->latest('published_at')
            ->paginate(9);

        return view('site.blogs.theme', [
            'theme' => $blogTheme,
            'blogs' => $blogs,
            'themes' => BlogTheme::all(),
        ]);
    }

    public function show(Blog $blog): View
    {
        abort_unless(
            $blog->is_published && $blog->published_at?->isPast(),
            404,
        );

        $relatedBlogs = Blog::query()
            ->published()
            ->forTheme($blog->theme)
            ->whereKeyNot($blog->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('site.blogs.show', [
            'blog' => $blog,
            'relatedBlogs' => $relatedBlogs,
        ]);
    }
}
