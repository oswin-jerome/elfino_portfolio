<?php

use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InstagramPostController as AdminInstagramPostController;
use App\Http\Controllers\Admin\YoutubeVideoController as AdminYoutubeVideoController;
use App\Http\Controllers\Site\BlogController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\InstagramController;
use App\Http\Controllers\Site\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/theme/{theme}', [BlogController::class, 'theme'])->name('blogs.theme');
Route::get('/blog/{blog:slug}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::get('/instagram', [InstagramController::class, 'index'])->name('instagram.index');

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('blogs', AdminBlogController::class)->except(['show']);
    Route::resource('youtube-videos', AdminYoutubeVideoController::class)->except(['show']);
    Route::resource('instagram-posts', AdminInstagramPostController::class)->except(['show']);
});

Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
