<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreYoutubeVideoRequest;
use App\Http\Requests\Admin\UpdateYoutubeVideoRequest;
use App\Models\YoutubeVideo;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class YoutubeVideoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/youtube-videos/index', [
            'videos' => YoutubeVideo::query()->ordered()->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/youtube-videos/form', [
            'video' => null,
        ]);
    }

    public function store(StoreYoutubeVideoRequest $request): RedirectResponse
    {
        YoutubeVideo::query()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'YouTube video added.']);

        return redirect()->route('admin.youtube-videos.index');
    }

    public function edit(YoutubeVideo $youtubeVideo): Response
    {
        return Inertia::render('admin/youtube-videos/form', [
            'video' => $youtubeVideo,
        ]);
    }

    public function update(UpdateYoutubeVideoRequest $request, YoutubeVideo $youtubeVideo): RedirectResponse
    {
        $youtubeVideo->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'YouTube video updated.']);

        return redirect()->route('admin.youtube-videos.index');
    }

    public function destroy(YoutubeVideo $youtubeVideo): RedirectResponse
    {
        $youtubeVideo->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'YouTube video deleted.']);

        return redirect()->route('admin.youtube-videos.index');
    }
}
