<?php

namespace Tests\Feature\Messages;

use App\Queries\Messages\GetLinkPreviewQuery;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * The link-preview fetch is made by this server on behalf of any employee, so it must only ever
 * reach public web pages (SSRF guard), and a YouTube card must only come from a YouTube host.
 *
 * No database and no real network: `Http::fake` records what would have been sent, and every host
 * used is an IP literal or a name that cannot resolve.
 */
class LinkPreviewTest extends TestCase
{
    private const PUBLIC_IP = '93.184.216.34';

    /** A refused URL answers the plain fallback card (the host as title, the URL as description). */
    private function assertFallbackCard(array $result, string $url): void
    {
        $this->assertTrue($result['success']);
        $this->assertSame($url, $result['data']['url']);
        $this->assertSame($url, $result['data']['description'], 'only the fallback card repeats the URL as its description');
        $this->assertSame('website', $result['data']['media_type']);
    }

    public static function addressesThatMustNeverBeFetched(): array
    {
        return [
            'private 10/8'                       => ['http://10.0.0.5/admin'],
            'private 192.168/16'                 => ['http://192.168.1.10/'],
            'private 172.16/12'                  => ['http://172.16.0.1/'],
            'loopback address'                   => ['http://127.0.0.1:8080/'],
            'loopback name'                      => ['http://localhost/'],
            'IPv6 loopback'                      => ['http://[::1]/'],
            'IPv4-mapped IPv6 private'           => ['http://[::ffff:10.0.0.1]/'],
            'IPv4-mapped IPv6 loopback'          => ['http://[::ffff:127.0.0.1]/'],
            'shared address space 100.64/10'     => ['http://100.64.0.1/'],
            'link-local cloud metadata'          => ['http://169.254.169.254/latest/meta-data/'],
            'unspecified address'                => ['http://0.0.0.0/'],
            'credentials in the URL'             => ['http://user:pass@' . self::PUBLIC_IP . '/'],
            'user name only in the URL'          => ['http://admin@' . self::PUBLIC_IP . '/'],
            'ftp scheme'                         => ['ftp://' . self::PUBLIC_IP . '/file'],
            'decimal-written loopback'           => ['http://2130706433/'],
            'hex-written loopback'               => ['http://0x7f.0.0.1/'],
            'octal-written loopback'             => ['http://017700000001/'],
            'a host name that does not resolve'  => ['http://no-such-host.invalid/'],
        ];
    }

    #[DataProvider('addressesThatMustNeverBeFetched')]
    public function test_a_url_that_does_not_lead_to_a_public_web_page_is_never_requested(string $url): void
    {
        Http::fake();

        $result = GetLinkPreviewQuery::execute(['url' => $url]);

        Http::assertNothingSent();
        $this->assertFallbackCard($result, $url);
    }

    public function test_a_redirect_into_a_private_address_is_not_followed(): void
    {
        Http::fake([
            self::PUBLIC_IP . '/*' => Http::response('', 302, ['Location' => 'http://10.0.0.5/secret']),
            '10.0.0.5/*'           => Http::response('<title>Internal</title>', 200),
        ]);
        $url = 'http://' . self::PUBLIC_IP . '/go';

        $result = GetLinkPreviewQuery::execute(['url' => $url]);

        Http::assertSentCount(1);
        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), '10.0.0.5'));
        $this->assertFallbackCard($result, $url);
        $this->assertNotSame('Internal', $result['data']['title']);
    }

    public function test_a_redirect_to_loopback_by_name_is_not_followed(): void
    {
        Http::fake([
            self::PUBLIC_IP . '/*' => Http::response('', 301, ['Location' => 'http://localhost:6379/']),
        ]);
        $url = 'http://' . self::PUBLIC_IP . '/old';

        $result = GetLinkPreviewQuery::execute(['url' => $url]);

        Http::assertSentCount(1);
        $this->assertFallbackCard($result, $url);
    }

    public function test_a_redirect_to_a_public_address_is_followed_and_its_page_is_used(): void
    {
        Http::fake([
            self::PUBLIC_IP . '/old'   => Http::response('', 302, ['Location' => '/new']),
            self::PUBLIC_IP . '/new'   => Http::response('<html><head><meta property="og:title" content="Moved page"></head></html>', 200),
        ]);

        $result = GetLinkPreviewQuery::execute(['url' => 'http://' . self::PUBLIC_IP . '/old']);

        Http::assertSentCount(2);
        $this->assertTrue($result['success']);
        $this->assertSame('Moved page', $result['data']['title']);
    }

    public function test_a_chain_of_redirects_stops_after_three_hops(): void
    {
        Http::fake([
            self::PUBLIC_IP . '/*' => Http::response('', 302, ['Location' => 'http://' . self::PUBLIC_IP . '/again']),
        ]);
        $url = 'http://' . self::PUBLIC_IP . '/loop';

        $result = GetLinkPreviewQuery::execute(['url' => $url]);

        Http::assertSentCount(4);
        $this->assertFallbackCard($result, $url);
    }

    public function test_a_public_page_is_fetched_and_its_open_graph_tags_are_read(): void
    {
        Http::fake([
            self::PUBLIC_IP . '/*' => Http::response(
                '<html><head><meta property="og:title" content="Quarterly report">'
                . '<meta property="og:description" content="All numbers">'
                . '<meta property="og:image" content="/cover.png"></head></html>',
                200
            ),
        ]);

        $result = GetLinkPreviewQuery::execute(['url' => 'http://' . self::PUBLIC_IP . '/report']);

        Http::assertSentCount(1);
        $this->assertSame('Quarterly report', $result['data']['title']);
        $this->assertSame('All numbers', $result['data']['description']);
        $this->assertSame('http://' . self::PUBLIC_IP . '/cover.png', $result['data']['image']);
        $this->assertSame('website', $result['data']['media_type']);
    }

    public function test_a_url_that_only_mentions_youtube_in_its_query_is_not_a_youtube_card(): void
    {
        Http::fake();
        $url = 'https://evil.example/?u=youtube.com/watch?v=dQw4w9WgXcQ';

        $result = GetLinkPreviewQuery::execute(['url' => $url]);

        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), 'youtube'));
        $this->assertTrue($result['success']);
        $this->assertSame('website', $result['data']['media_type']);
        $this->assertSame('evil.example', $result['data']['domain']);
        $this->assertArrayNotHasKey('youtube_id', $result['data']);
    }

    public function test_a_youtube_look_alike_host_is_not_a_youtube_card(): void
    {
        Http::fake();

        foreach (['https://youtube.com.evil.example/watch?v=dQw4w9WgXcQ', 'https://notyoutu.be/dQw4w9WgXcQ'] as $url) {
            $result = GetLinkPreviewQuery::execute(['url' => $url]);

            $this->assertSame('website', $result['data']['media_type'], $url);
        }
        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), 'oembed'));
    }

    public static function realYouTubeUrls(): array
    {
        return [
            'watch link'        => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'youtube.com'],
            'bare domain'       => ['https://youtube.com/watch?v=dQw4w9WgXcQ', 'youtube.com'],
            'mobile site'       => ['https://m.youtube.com/watch?v=dQw4w9WgXcQ', 'm.youtube.com'],
            'short link'        => ['https://youtu.be/dQw4w9WgXcQ', 'youtu.be'],
            'shorts'            => ['https://www.youtube.com/shorts/dQw4w9WgXcQ', 'youtube.com'],
        ];
    }

    #[DataProvider('realYouTubeUrls')]
    public function test_a_real_youtube_url_is_a_youtube_card_with_the_domain_of_its_host(string $url, string $expectedDomain): void
    {
        Http::fake([
            'www.youtube.com/oembed*' => Http::response(['title' => 'A video', 'author_name' => 'A channel', 'thumbnail_url' => 'https://i.ytimg.com/vi/x/hq.jpg']),
        ]);

        $result = GetLinkPreviewQuery::execute(['url' => $url]);

        $this->assertTrue($result['success']);
        $this->assertSame('youtube', $result['data']['media_type']);
        $this->assertSame('dQw4w9WgXcQ', $result['data']['youtube_id']);
        $this->assertSame($expectedDomain, $result['data']['domain']);
        $this->assertSame('A video', $result['data']['title']);
    }

    public function test_a_fallback_card_after_a_transient_failure_is_cached_for_minutes_only(): void
    {
        Http::fake([
            self::PUBLIC_IP . '/*' => Http::sequence()
                ->push('', 500)
                ->push('<html><head><meta property="og:title" content="Back online"></head></html>', 200),
        ]);
        $url = 'http://' . self::PUBLIC_IP . '/flaky';

        $first = GetLinkPreviewQuery::execute(['url' => $url]);
        $this->assertFallbackCard($first, $url);

        // Within the window the degraded card is served from the cache: no second request.
        $this->travel(2)->minutes();
        $this->assertFallbackCard(GetLinkPreviewQuery::execute(['url' => $url]), $url);
        Http::assertSentCount(1);

        // After 6 minutes the fetch is tried again and the real page replaces the fallback.
        $this->travel(4)->minutes();
        $retry = GetLinkPreviewQuery::execute(['url' => $url]);

        Http::assertSentCount(2);
        $this->assertSame('Back online', $retry['data']['title']);
    }

    public function test_a_real_preview_stays_cached_for_a_day(): void
    {
        Http::fake([
            self::PUBLIC_IP . '/*' => Http::response('<html><head><meta property="og:title" content="Stable page"></head></html>', 200),
        ]);
        $url = 'http://' . self::PUBLIC_IP . '/stable';

        $first = GetLinkPreviewQuery::execute(['url' => $url]);

        $this->travel(23)->hours();
        $cached = GetLinkPreviewQuery::execute(['url' => $url]);
        Http::assertSentCount(1);
        $this->assertSame($first, $cached);

        $this->travel(2)->hours();
        GetLinkPreviewQuery::execute(['url' => $url]);
        Http::assertSentCount(2);
    }

    public function test_a_blocked_address_card_is_also_cached_for_minutes_only(): void
    {
        Http::fake();
        $url = 'http://10.0.0.5/admin';

        $this->assertFallbackCard(GetLinkPreviewQuery::execute(['url' => $url]), $url);
        $this->travel(6)->minutes();

        // Expired from the cache after 6 minutes: the entry is rebuilt (still the fallback, nothing is sent).
        $this->assertFalse(\Illuminate\Support\Facades\Cache::has('link_preview:' . md5($url)));
        $this->assertFallbackCard(GetLinkPreviewQuery::execute(['url' => $url]), $url);
        Http::assertNothingSent();
    }

    public function test_a_url_that_is_not_a_url_is_rejected_without_a_request(): void
    {
        Http::fake();

        $result = GetLinkPreviewQuery::execute(['url' => 'not a url']);

        Http::assertNothingSent();
        $this->assertSame(['success' => false, 'message' => 'Invalid URL provided'], $result);
    }
}
