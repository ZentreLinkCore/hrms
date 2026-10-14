<?php

namespace Tests\Unit;

use App\Queries\Messages\GetLinkPreviewQuery;
use App\Support\CappedResponseBody;
use Tests\TestCase;

/**
 * Code review finding #4: the link-preview fetch pinned its connection to the validated IP with
 * CURLOPT_RESOLVE, but also asked for `'stream' => true`, which makes Guzzle pick the PHP stream
 * handler. That handler ignores the `curl` options, so the pin was never applied (DNS rebinding was
 * possible) and the page read stopped after one 16 KB chunk.
 *
 * These tests pin down the options themselves; LinkPreviewPinnedFetchTest runs them against a real
 * server.
 */
class LinkPreviewRequestOptionsTest extends TestCase
{
    public function test_the_request_does_not_ask_for_the_php_stream_handler(): void
    {
        $options = GetLinkPreviewQuery::requestOptions('news.example', 443, '93.184.216.34');

        $this->assertArrayNotHasKey('stream', $options, '`stream` makes Guzzle skip cURL, so the pinned address is ignored.');
    }

    public function test_the_connection_is_pinned_to_the_validated_address(): void
    {
        $options = GetLinkPreviewQuery::requestOptions('news.example', 8443, '93.184.216.34');

        $this->assertSame(['news.example:8443:93.184.216.34'], $options['curl'][CURLOPT_RESOLVE]);
    }

    public function test_an_ipv6_address_is_pinned_in_brackets(): void
    {
        $options = GetLinkPreviewQuery::requestOptions('news.example', 443, '2606:2800:220:1:248:1893:25c8:1946');

        $this->assertSame(['news.example:443:[2606:2800:220:1:248:1893:25c8:1946]'], $options['curl'][CURLOPT_RESOLVE]);
    }

    public function test_curl_is_limited_to_http_and_https_and_redirects_are_left_to_the_caller(): void
    {
        $options = GetLinkPreviewQuery::requestOptions('news.example', 443, '93.184.216.34');

        $this->assertSame(CURLPROTO_HTTP | CURLPROTO_HTTPS, $options['curl'][CURLOPT_PROTOCOLS]);
        $this->assertFalse($options['allow_redirects'], 'every redirect target must be validated by hand');
    }

    public function test_the_body_sink_refuses_bytes_past_the_cap_so_curl_aborts_the_transfer(): void
    {
        $body = new CappedResponseBody(10);
        $options = GetLinkPreviewQuery::requestOptions('news.example', 443, '93.184.216.34', $body);

        $this->assertIsResource($options['sink']);
        $this->assertSame(6, fwrite($options['sink'], 'abcdef'));
        $this->assertFalse($body->isTruncated());

        // 10 more bytes offered, 4 fit: fewer bytes accepted than given is what makes cURL stop.
        $accepted = fwrite($options['sink'], 'ghijklmnop');

        $this->assertSame(4, $accepted);
        $this->assertTrue($body->isTruncated());
        $this->assertSame('abcdefghij', $body->contents());
    }

    public function test_a_body_that_fits_the_cap_exactly_is_kept_whole_and_not_flagged(): void
    {
        $body = new CappedResponseBody(10);

        $this->assertSame(10, $body->write('0123456789'));
        $this->assertFalse($body->isTruncated());
        $this->assertSame('0123456789', $body->contents());

        // Anything after that is refused.
        $this->assertSame(0, $body->write('x'));
        $this->assertTrue($body->isTruncated());
        $this->assertSame('0123456789', $body->contents());
    }

    public function test_the_default_cap_is_one_megabyte(): void
    {
        $options = GetLinkPreviewQuery::requestOptions('news.example', 443, '93.184.216.34');

        $accepted = fwrite($options['sink'], str_repeat('a', 1048576 + 500));
        rewind($options['sink']);

        $this->assertSame(1048576, $accepted);
        $this->assertSame(1048576, strlen(stream_get_contents($options['sink'])));
    }
}
