<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\YoutubeVideo;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(): View
    {
        return view('site.videos.index', [
            'videos' => YoutubeVideo::query()->published()->ordered()->get(),
        ]);
    }
}
