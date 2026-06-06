<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\InstagramPost;
use App\Models\YoutubeVideo;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/dashboard', [
            'stats' => [
                'blogs' => Blog::query()->count(),
                'publishedBlogs' => Blog::query()->where('is_published', true)->count(),
                'videos' => YoutubeVideo::query()->count(),
                'instagramPosts' => InstagramPost::query()->count(),
            ],
            'recentBlogs' => Blog::query()
                ->latest()
                ->limit(5)
                ->get(['id', 'title', 'theme', 'is_published', 'published_at', 'created_at']),
        ]);
    }
}
