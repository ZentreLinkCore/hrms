<?php

namespace App\Support;

use GuzzleHttp\Psr7\StreamDecoratorTrait;
use GuzzleHttp\Psr7\StreamWrapper;
use GuzzleHttp\Psr7\Utils;
use Psr\Http\Message\StreamInterface;

/**
 * Where an HTTP response body is written to, accepting at most $maxBytes.
 *
 * Handed to the HTTP client as its `sink`: when a write would pass the cap only the bytes that still
 * fit are kept and fewer bytes than offered are reported as written, which is what makes cURL abort
 * the transfer. So a huge response stops being downloaded at the cap instead of being read to the end.
 */
final class CappedResponseBody implements StreamInterface
{
    use StreamDecoratorTrait;

    private StreamInterface $buffer;

    private bool $truncated = false;

    public function __construct(private readonly int $maxBytes)
    {
        $this->buffer = Utils::streamFor(fopen('php://temp', 'w+'));
    }

    protected function createStream(): StreamInterface
    {
        return $this->buffer;
    }

    /** @return int the number of bytes accepted: less than strlen($string) once the cap is reached */
    public function write($string): int
    {
        $room = max(0, $this->maxBytes - (int) $this->buffer->getSize());

        if (strlen($string) <= $room) {
            return $this->buffer->write($string);
        }

        $this->truncated = true;

        return $room > 0 ? $this->buffer->write(substr($string, 0, $room)) : 0;
    }

    /** Whether a write was refused (more bytes were offered than the cap allows). */
    public function isTruncated(): bool
    {
        return $this->truncated;
    }

    /** Everything accepted so far. */
    public function contents(): string
    {
        $this->buffer->rewind();
        $contents = $this->buffer->getContents();
        $this->buffer->seek(0, SEEK_END);

        return $contents;
    }

    /**
     * The same body as a PHP stream resource: the form the `sink` request option takes everywhere
     * (the real cURL handler and `Http::fake` alike). Writes through it reach write().
     *
     * @return resource
     */
    public function toResource()
    {
        return StreamWrapper::getResource($this);
    }
}
