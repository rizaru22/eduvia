<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MaterialEmbedUrl
{
    public function normalize(array $data): array
    {
        if ($data['content_type'] === 'text') {
            $data['provider'] = null;
            $data['embed_url'] = null;
            return $data;
        }

        $parts = parse_url($data['embed_url']);
        if (($parts['scheme'] ?? '') !== 'https' || blank($parts['host'] ?? null)) {
            throw ValidationException::withMessages(['embed_url' => 'Gunakan tautan embed HTTPS yang valid.']);
        }

        $host = Str::lower($parts['host']);
        if ($data['provider'] === 'youtube') {
            $youtubeHosts = ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be', 'youtube-nocookie.com', 'www.youtube-nocookie.com'];
            if (! in_array($host, $youtubeHosts, true)) {
                throw ValidationException::withMessages(['embed_url' => 'Tautan video harus berasal dari YouTube.']);
            }

            parse_str($parts['query'] ?? '', $query);
            $segments = array_values(array_filter(explode('/', trim($parts['path'] ?? '', '/'))));
            $videoId = $host === 'youtu.be' ? ($segments[0] ?? '') : (($segments[0] ?? '') === 'embed' ? ($segments[1] ?? '') : ($query['v'] ?? ''));
            if (! preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
                throw ValidationException::withMessages(['embed_url' => 'Masukkan URL video YouTube biasa atau URL embed yang valid.']);
            }
            $data['embed_url'] = 'https://www.youtube-nocookie.com/embed/'.$videoId;
        } else {
            $allowedHosts = config('eduvia.h5p_embed_hosts', []);
            $allowed = collect($allowedHosts)->contains(fn (string $domain) => $host === $domain || Str::endsWith($host, '.'.$domain));
            if (! $allowed) {
                throw ValidationException::withMessages(['embed_url' => 'Host H5P belum diizinkan. Tambahkan domain embed melalui EDUVIA_H5P_EMBED_HOSTS di .env.']);
            }
        }

        return $data;
    }
}
