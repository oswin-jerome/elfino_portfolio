<?php

namespace App\Support;

class RichText
{
    private const ALLOWED_TAGS = '<p><br><strong><b><em><i><u><h2><h3><ul><ol><li><a><blockquote>';

    public static function sanitize(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $clean = strip_tags($html, self::ALLOWED_TAGS);
        $clean = preg_replace('/\s(on\w+|style|class)=("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        $clean = preg_replace('/href=(["\'])(javascript:|data:)[^"\']*\1/i', 'href=$1#$1', $clean) ?? $clean;

        return trim($clean);
    }

    public static function isEmpty(?string $html): bool
    {
        return trim(strip_tags($html ?? '')) === '';
    }

    public static function toHtml(?string $content): string
    {
        if ($content === null || trim($content) === '') {
            return '';
        }

        if (preg_match('/<[a-z][\s\S]*>/i', $content)) {
            return self::sanitize($content);
        }

        $paragraphs = preg_split('/\n\s*\n/', trim($content)) ?: [];

        return collect($paragraphs)
            ->filter(fn (string $paragraph) => filled(trim($paragraph)))
            ->map(function (string $paragraph): string {
                $escaped = e(trim($paragraph));

                return '<p>'.nl2br($escaped).'</p>';
            })
            ->implode('');
    }
}
