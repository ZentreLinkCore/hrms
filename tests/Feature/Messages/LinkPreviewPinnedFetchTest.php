<?php

namespace Tests\Feature\Messages;

use App\Queries\Messages\GetLinkPreviewQuery;
use Illuminate\Http\Client\ConnectionException;
use Tests\TestCase;

/**
 * Code review finding #4, executed: the pinned request is made for real against a local server.
 *
 * The public guard refuses loopback, so these tests call the pinned step directly. The server is
 * reached ONLY through `CURLOPT_RESOLVE` (the host name `pin-test.invalid` does not resolve): with
 * `'stream' => true` Guzzle used the PHP stream handler, which ignored the pin and failed with
 * "Connection refused for URI http://pin-test.invalid:...".
 */
class LinkPreviewPinnedFetchTest extends TestCase
{
    private const HOST = 'pin-test.invalid';

    /** @var resource|null */
    private static $server = null;
    private static int $port = 0;
    private static string $router = '';

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();

        $probe = stream_socket_server('tcp://127.0.0.1:0', $errno, $errstr);
        if ($probe === false) {
            self::markTestSkipped("No local port available for the test server: {$errstr}");
        }
        self::$port = (int) substr((string) strrchr((string) stream_socket_get_name($probe, false), ':'), 1);
        fclose($probe);

        self::$router = rtrim(sys_get_temp_dir(), '/') . '/link_preview_router_' . bin2hex(random_bytes(4)) . '.php';
        file_put_contents(self::$router, <<<'PHP'
<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
header('Content-Type: text/html; charset=utf-8');
if ($path === '/head') {
    // The og:title comes after about 20 KB of inline CSS and the page is about 52 KB long.
    echo '<html><head><style>' . str_repeat('a{color:red}', 1900) . '</style>'
        . '<meta property="og:title" content="Pinned Title"></head><body>' . str_repeat('x', 30000) . '</body></html>';
} elseif ($path === '/big') {
    echo str_repeat('B', 1500000);
} elseif ($path === '/redirect') {
    http_response_code(302);
    header('Location: /head');
    echo 'moved';
} elseif ($path === '/missing') {
    http_response_code(404);
    echo str_repeat('N', 1500000);
} else {
    echo 'ok';
}
PHP);

        self::$server = proc_open(
            [PHP_BINARY, '-S', '127.0.0.1:' . self::$port, self::$router],
            [0 => ['file', '/dev/null', 'r'], 1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
            $pipes
        );

        for ($i = 0; $i < 50; $i++) {
            $socket = @fsockopen('127.0.0.1', self::$port, $errno, $errstr, 0.2);
            if ($socket) {
                fclose($socket);

                return;
            }
            usleep(100000);
        }

        self::markTestSkipped('The local test server did not start.');
    }

    public static function tearDownAfterClass(): void
    {
        if (is_resource(self::$server)) {
            proc_terminate(self::$server);
            proc_close(self::$server);
        }
        if (self::$router !== '' && is_file(self::$router)) {
            @unlink(self::$router);
        }

        parent::tearDownAfterClass();
    }

    private function fetch(string $path): ?array
    {
        return GetLinkPreviewQuery::fetchPinned('http://' . self::HOST . ':' . self::$port . $path, self::HOST, self::$port, '127.0.0.1');
    }

    public function test_a_request_pinned_to_an_address_reaches_that_address_and_not_the_name(): void
    {
        $result = $this->fetch('/');

        $this->assertNotNull($result);
        $this->assertSame(200, $result['status']);
        $this->assertSame('ok', $result['body']);
    }

    public function test_a_page_is_read_in_full_so_tags_after_20kb_of_css_are_found(): void
    {
        $result = $this->fetch('/head');

        $this->assertSame(200, $result['status']);
        $this->assertGreaterThan(50000, strlen($result['body']), 'the read stopped after the first chunk');
        $this->assertStringContainsString('<meta property="og:title" content="Pinned Title">', $result['body']);
        $this->assertStringEndsWith('</body></html>', $result['body']);
    }

    public function test_a_body_over_the_cap_is_cut_at_exactly_one_megabyte(): void
    {
        $result = $this->fetch('/big');

        $this->assertSame(200, $result['status']);
        $this->assertSame(1048576, strlen($result['body']));
        $this->assertSame(str_repeat('B', 1048576), $result['body']);
    }

    public function test_a_redirect_is_reported_with_its_location_and_not_followed(): void
    {
        $result = $this->fetch('/redirect');

        $this->assertSame(302, $result['status']);
        $this->assertSame('/head', $result['location']);
    }

    public function test_an_oversized_error_page_reports_its_status(): void
    {
        $result = $this->fetch('/missing');

        $this->assertSame(404, $result['status']);
    }

    public function test_a_connection_failure_is_not_mistaken_for_a_truncated_page(): void
    {
        $this->expectException(ConnectionException::class);

        // Nothing listens on port 1.
        GetLinkPreviewQuery::fetchPinned('http://' . self::HOST . ':1/', self::HOST, 1, '127.0.0.1');
    }
}
