<?php

namespace App\Support;

class PhotoUrl
{
    /** Turn a pasted share link into an address an <img> can load, or null if it is not an https link. */
    public static function from(?string $link): ?string
    {
        $link = trim((string) $link);

        if (! filter_var($link, FILTER_VALIDATE_URL) || parse_url($link, PHP_URL_SCHEME) !== 'https') {
            return null;
        }

        $host = strtolower((string) parse_url($link, PHP_URL_HOST));
        parse_str((string) parse_url($link, PHP_URL_QUERY), $query);

        if ($host === 'drive.google.com') {
            $id = preg_match('~/file/(?:u/\d+/)?d/([\w-]+)~', $link, $match) ? $match[1] : ($query['id'] ?? null);

            return is_string($id) && $id !== ''
                ? 'https://drive.google.com/thumbnail?'.http_build_query(['id' => $id, 'sz' => 'w1600'])
                : null;
        }

        if ($host === 'dropbox.com' || $host === 'www.dropbox.com') {
            unset($query['dl']);

            return 'https://www.dropbox.com'.parse_url($link, PHP_URL_PATH).'?'.http_build_query([...$query, 'raw' => 1]);
        }

        return $link;
    }
}
