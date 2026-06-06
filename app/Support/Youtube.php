<?php

namespace App\Support;

class Youtube
{
    public static function extractId(?string $url): ?string
    {
        if ($url === null || $url === '') {
            return null;
        }

        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
            return $url;
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public static function embedUrl(?string $url): ?string
    {
        $id = self::extractId($url);

        return $id ? "https://www.youtube.com/embed/{$id}" : null;
    }

    public static function thumbnailUrl(?string $url): ?string
    {
        $id = self::extractId($url);

        return $id ? "https://img.youtube.com/vi/{$id}/hqdefault.jpg" : null;
    }

    public static function watchUrl(?string $url): ?string
    {
        $id = self::extractId($url);

        return $id ? "https://www.youtube.com/watch?v={$id}" : null;
    }
}
