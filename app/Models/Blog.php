<?php

namespace App\Models;

use App\Enums\BlogTheme;
use App\Support\RichText;
use App\Support\Youtube;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'theme',
        'excerpt',
        'content',
        'youtube_url',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'theme' => BlogTheme::class,
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Blog $blog): void {
            if ($blog->isDirty('title') && blank($blog->slug)) {
                $blog->slug = Str::slug($blog->title);
            }

            if ($blog->is_published && $blog->published_at === null) {
                $blog->published_at = now();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function youtubeEmbedUrl(): ?string
    {
        return Youtube::embedUrl($this->youtube_url);
    }

    public function youtubeThumbnailUrl(): ?string
    {
        return Youtube::thumbnailUrl($this->youtube_url);
    }

    public function renderedContent(): string
    {
        return RichText::toHtml($this->content);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeForTheme(Builder $query, BlogTheme $theme): Builder
    {
        return $query->where('theme', $theme->value);
    }
}
