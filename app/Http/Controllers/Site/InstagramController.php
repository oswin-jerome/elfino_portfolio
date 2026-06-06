<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\InstagramPost;
use Illuminate\View\View;

class InstagramController extends Controller
{
    public function index(): View
    {
        return view('site.instagram.index', [
            'posts' => InstagramPost::query()->published()->ordered()->get(),
        ]);
    }
}
