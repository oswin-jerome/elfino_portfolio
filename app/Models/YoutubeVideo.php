<?php

namespace App\Models;

use App\Support\Youtube;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class YoutubeVideo extends Model
{
    protected $fillable = [
        'title',
        'youtube_url',
        'description',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function youtubeId(): ?string
    {
        return Youtube::extractId($this->youtube_url);
    }

    public function embedUrl(): ?string
    {
        return Youtube::embedUrl($this->youtube_url);
    }

    public function thumbnailUrl(): ?string
    {
        return Youtube::thumbnailUrl($this->youtube_url);
    }

    public function watchUrl(): ?string
    {
        return Youtube::watchUrl($this->youtube_url);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('created_at');
    }
}
