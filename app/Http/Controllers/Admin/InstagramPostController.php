<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreInstagramPostRequest;
use App\Http\Requests\Admin\UpdateInstagramPostRequest;
use App\Models\InstagramPost;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class InstagramPostController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/instagram-posts/index', [
            'posts' => InstagramPost::query()->ordered()->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/instagram-posts/form', [
            'post' => null,
        ]);
    }

    public function store(StoreInstagramPostRequest $request): RedirectResponse
    {
        InstagramPost::query()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Instagram post added.']);

        return redirect()->route('admin.instagram-posts.index');
    }

    public function edit(InstagramPost $instagramPost): Response
    {
        return Inertia::render('admin/instagram-posts/form', [
            'post' => $instagramPost,
        ]);
    }

    public function update(UpdateInstagramPostRequest $request, InstagramPost $instagramPost): RedirectResponse
    {
        $instagramPost->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Instagram post updated.']);

        return redirect()->route('admin.instagram-posts.index');
    }

    public function destroy(InstagramPost $instagramPost): RedirectResponse
    {
        $instagramPost->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Instagram post deleted.']);

        return redirect()->route('admin.instagram-posts.index');
    }
}
