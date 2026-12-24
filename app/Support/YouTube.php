<?php

namespace App\Support;

final class YouTube
{
    public static function id(string $url): ?string
    {
        if (! filter_var($url, FILTER_VALIDATE_URL) || preg_match('/[<>"\\\\]/', $url)) {
            return null;
        }
        $parts = parse_url($url);
        if (($parts['scheme'] ?? null) !== 'https' || array_intersect(['user', 'pass', 'port'], array_keys($parts))) {
            return null;
        }
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        if ($host === 'youtu.be') {
            $id = substr($path, 1);
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            if ($path === '/watch') {
                parse_str($parts['query'] ?? '', $params);
                $id = $params['v'] ?? null;
            } elseif (str_starts_with($path, '/embed/')) {
                $id = substr($path, 7);
            } else {
                return null;
            }
        } else {
            return null;
        }

        return is_string($id) && preg_match('/\A[A-Za-z0-9_-]{11}\z/', $id) ? $id : null;
    }
}
