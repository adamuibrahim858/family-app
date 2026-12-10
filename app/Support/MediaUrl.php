<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MediaUrl
{
    public static function toAbsolute(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }

        $trimmed = trim($path);
        if ($trimmed === '') {
            return null;
        }

        if (
            str_starts_with($trimmed, 'http://') ||
            str_starts_with($trimmed, 'https://') ||
            str_starts_with($trimmed, 'assets/')
        ) {
            return $trimmed;
        }

        $relativeUrl = str_starts_with($trimmed, '/')
            ? $trimmed
            : Storage::url($trimmed);

        if (str_starts_with($relativeUrl, 'http://') || str_starts_with($relativeUrl, 'https://')) {
            return $relativeUrl;
        }

        return url($relativeUrl);
    }

    /**
     * @param  array<int, mixed>|null  $paths
     * @return array<int, string>
     */
    public static function list(?array $paths): array
    {
        if (empty($paths)) {
            return [];
        }

        $resolved = [];
        foreach ($paths as $item) {
            if (!is_string($item)) {
                continue;
            }
            $url = self::toAbsolute($item);
            if ($url !== null && !in_array($url, $resolved, true)) {
                $resolved[] = $url;
            }
        }

        return $resolved;
    }
}
