<?php

namespace App\Queries\Messages;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GetLinkPreviewQuery
{
    public static function execute(array $params = []): array
    {
        $url = trim($params['url'] ?? '');
        if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            return [
                'success' => false,
                'message' => 'Invalid URL provided',
            ];
        }

        $cacheKey = 'link_preview:' . md5($url);

        return Cache::remember($cacheKey, 86400, function () use ($url) {
            return self::fetchMetadata($url);
        });
    }

    private static function fetchMetadata(string $url): array
    {
        $parsed = parse_url($url);
        $host = $parsed['host'] ?? '';
        $domain = preg_replace('/^www\./', '', $host);

        // 1. Check if YouTube
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/|youtube\.com\/shorts\/)([^"&?\/\s]{11})/i', $url, $ytMatches)) {
            $videoId = $ytMatches[1];
            $thumbnail = "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg";
            $title = 'YouTube Video';
            $description = 'YouTube';

            try {
                $oembedUrl = 'https://www.youtube.com/oembed?url=' . urlencode($url) . '&format=json';
                $response = Http::timeout(3)->get($oembedUrl);
                if ($response->successful()) {
                    $json = $response->json();
                    $title = $json['title'] ?? $title;
                    $description = $json['author_name'] ?? $description;
                    if (!empty($json['thumbnail_url'])) {
                        $thumbnail = $json['thumbnail_url'];
                    }
                }
            } catch (\Throwable $e) {
                // Keep default thumbnail
            }

            return [
                'success' => true,
                'data' => [
                    'url' => $url,
                    'domain' => 'youtube.com',
                    'title' => html_entity_decode($title, ENT_QUOTES, 'UTF-8'),
                    'description' => html_entity_decode($description, ENT_QUOTES, 'UTF-8'),
                    'image' => $thumbnail,
                    'favicon' => 'https://www.youtube.com/favicon.ico',
                    'media_type' => 'youtube',
                    'youtube_id' => $videoId,
                ],
            ];
        }

        // 2. Generic Website Link Preview (OpenGraph & Meta Tags)
        try {
            // Only public http(s) pages are fetched: an internal address, a non-web scheme or a
            // redirect into one yields the plain fallback card, never a request from this server.
            $html = self::fetchPublicPage($url);
            if ($html === null || $html === '') {
                return self::fallbackMetadata($url, $domain, $host);
            }

            // Extract Title
            $title = '';
            if (preg_match('/<meta[^>]+property=["\']og:title["\'][^>]+content=["\'](.*?)["\']/i', $html, $m)) {
                $title = $m[1];
            } elseif (preg_match('/<meta[^>]+name=["\']twitter:title["\'][^>]+content=["\'](.*?)["\']/i', $html, $m)) {
                $title = $m[1];
            } elseif (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m)) {
                $title = $m[1];
            }

            // Extract Description
            $description = '';
            if (preg_match('/<meta[^>]+property=["\']og:description["\'][^>]+content=["\'](.*?)["\']/i', $html, $m)) {
                $description = $m[1];
            } elseif (preg_match('/<meta[^>]+name=["\']twitter:description["\'][^>]+content=["\'](.*?)["\']/i', $html, $m)) {
                $description = $m[1];
            } elseif (preg_match('/<meta[^>]+name=["\']description["\'][^>]+content=["\'](.*?)["\']/i', $html, $m)) {
                $description = $m[1];
            }

            // Extract Image
            $image = '';
            if (preg_match('/<meta[^>]+property=["\']og:image["\'][^>]+content=["\'](.*?)["\']/i', $html, $m)) {
                $image = $m[1];
            } elseif (preg_match('/<meta[^>]+name=["\']twitter:image["\'][^>]+content=["\'](.*?)["\']/i', $html, $m)) {
                $image = $m[1];
            }

            // Extract Favicon
            $favicon = '';
            if (preg_match('/<link[^>]+rel=["\'](?:shortcut icon|icon)["\'][^>]+href=["\'](.*?)["\']/i', $html, $m)) {
                $favicon = $m[1];
            }

            // Resolve relative URLs for image and favicon
            $scheme = $parsed['scheme'] ?? 'https';
            $baseUrl = $scheme . '://' . $host;

            if (!empty($image) && !preg_match('/^https?:\/\//i', $image)) {
                $image = self::resolveRelativeUrl($baseUrl, $image);
            }
            if (!empty($favicon) && !preg_match('/^https?:\/\//i', $favicon)) {
                $favicon = self::resolveRelativeUrl($baseUrl, $favicon);
            }
            if (empty($favicon)) {
                $favicon = "https://www.google.com/s2/favicons?domain={$host}&sz=128";
            }
            if (empty($image)) {
                $image = $favicon;
            }

            $title = trim(html_entity_decode($title, ENT_QUOTES, 'UTF-8'));
            $description = trim(html_entity_decode($description, ENT_QUOTES, 'UTF-8'));

            return [
                'success' => true,
                'data' => [
                    'url' => $url,
                    'domain' => $domain,
                    'title' => $title ?: $domain,
                    'description' => $description,
                    'image' => $image,
                    'favicon' => $favicon,
                    'media_type' => 'website',
                ],
            ];
        } catch (\Throwable $e) {
            return self::fallbackMetadata($url, $domain, $host);
        }
    }

    /** Most of a page read for a preview; the head carrying the meta tags is far smaller. */
    private const MAX_BODY_BYTES = 1048576;

    /** Redirect hops followed; every hop is validated like the first request. */
    private const MAX_REDIRECTS = 3;

    /**
     * Fetch a page body from a public address only, or null when the URL is not allowed or the
     * request does not succeed. Redirects are followed by hand so each target is re-validated, the
     * connection is pinned to the validated IP (no second DNS lookup to rebind), and the body read
     * is capped.
     */
    private static function fetchPublicPage(string $url): ?string
    {
        for ($hop = 0; $hop <= self::MAX_REDIRECTS; $hop++) {
            $ip = self::publicIpFor($url);
            if ($ip === null) {
                return null;
            }

            $parts = parse_url($url);
            $host = trim((string) $parts['host'], '[]');
            $port = $parts['port'] ?? (strtolower($parts['scheme']) === 'http' ? 80 : 443);
            $pinned = str_contains($ip, ':') ? "[{$ip}]" : $ip;

            $response = Http::timeout(4)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 (compatible; ViberPreview/1.0)',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                ])
                ->withOptions([
                    'allow_redirects' => false,
                    'stream' => true,
                    'curl' => [CURLOPT_RESOLVE => ["{$host}:{$port}:{$pinned}"]],
                ])
                ->get($url);

            if ($response->redirect()) {
                $location = trim((string) $response->header('Location'));
                if ($location === '') {
                    return null;
                }
                $url = self::absoluteLocation($url, $location);
                continue;
            }

            if (!$response->successful()) {
                return null;
            }

            return (string) $response->toPsrResponse()->getBody()->read(self::MAX_BODY_BYTES);
        }

        return null;
    }

    /**
     * The IP to connect to for a URL, or null unless the URL is plain http(s) without credentials
     * and every address its host resolves to is public (not private, loopback, link-local,
     * shared or otherwise reserved).
     */
    private static function publicIpFor(string $url): ?string
    {
        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = trim((string) ($parts['host'] ?? ''), '[]');

        if (!in_array($scheme, ['http', 'https'], true) || $host === '' || isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $ips = [$host];
        } else {
            $ips = gethostbynamel($host) ?: [];
            foreach (@dns_get_record($host, DNS_AAAA) ?: [] as $record) {
                if (!empty($record['ipv6'])) {
                    $ips[] = $record['ipv6'];
                }
            }
        }

        if (!$ips) {
            return null;
        }

        foreach ($ips as $ip) {
            if (!self::isPublicIp($ip)) {
                return null;
            }
        }

        foreach ($ips as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                return $ip;
            }
        }

        return $ips[0];
    }

    private static function isPublicIp(string $ip): bool
    {
        // An IPv4 address written as IPv6 (::ffff:10.0.0.1) is judged as the IPv4 address.
        if (preg_match('/^::ffff:(\d{1,3}(?:\.\d{1,3}){3})$/i', $ip, $mapped)) {
            $ip = $mapped[1];
        }

        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return false;
        }

        // Shared address space (100.64.0.0/10) is neither "private" nor "reserved" to PHP.
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $long = ip2long($ip);
            if ($long !== false && $long >= ip2long('100.64.0.0') && $long <= ip2long('100.127.255.255')) {
                return false;
            }
        }

        return true;
    }

    /** Resolve a Location header against the URL that returned it. */
    private static function absoluteLocation(string $baseUrl, string $location): string
    {
        if (preg_match('/^[a-z][a-z0-9+.\-]*:/i', $location)) {
            return $location;
        }

        $parts = parse_url($baseUrl);
        $origin = $parts['scheme'] . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');

        if (str_starts_with($location, '//')) {
            return $parts['scheme'] . ':' . $location;
        }
        if (str_starts_with($location, '/')) {
            return $origin . $location;
        }

        $dir = rtrim(dirname($parts['path'] ?? '/'), '/');

        return $origin . $dir . '/' . $location;
    }

    private static function fallbackMetadata(string $url, string $domain, string $host): array
    {
        $favicon = "https://www.google.com/s2/favicons?domain={$host}&sz=128";
        return [
            'success' => true,
            'data' => [
                'url' => $url,
                'domain' => $domain,
                'title' => $domain,
                'description' => $url,
                'image' => $favicon,
                'favicon' => $favicon,
                'media_type' => 'website',
            ],
        ];
    }

    private static function resolveRelativeUrl(string $baseUrl, string $relUrl): string
    {
        if (str_starts_with($relUrl, '//')) {
            return 'https:' . $relUrl;
        }
        if (str_starts_with($relUrl, '/')) {
            return rtrim($baseUrl, '/') . $relUrl;
        }
        return rtrim($baseUrl, '/') . '/' . $relUrl;
    }
}
