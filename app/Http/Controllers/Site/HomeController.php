<?php

namespace App\Http\Controllers\Site;

use App\Enums\BlogTheme;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\InstagramPost;
use App\Models\YoutubeVideo;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('site.home', [
            'themes' => BlogTheme::all(),
            'latestBlogs' => Blog::query()
                ->published()
                ->latest('published_at')
                ->limit(6)
                ->get(),
            'featuredByTheme' => collect(BlogTheme::all())->mapWithKeys(
                fn (BlogTheme $theme) => [
                    $theme->value => Blog::query()
                        ->published()
                        ->forTheme($theme)
                        ->latest('published_at')
                        ->first(),
                ],
            ),
            'videos' => YoutubeVideo::query()->published()->ordered()->limit(3)->get(),
            'instagramPosts' => InstagramPost::query()->published()->ordered()->limit(6)->get(),
        ]);
    }
}
