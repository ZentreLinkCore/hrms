<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class SearchMessagesSyntaxTest extends TestCase
{
    /**
     * Helper mimicking the regex extraction in SearchMessagesQuery
     */
    private function parseChannelSyntax(string $rawQuery, string $explicitChannel = ''): array
    {
        $channelParam = trim($explicitChannel);
        if ($channelParam !== '') {
            $channelParam = ltrim($channelParam, '#');
        }

        $queryStr = trim($rawQuery);

        if ($channelParam === '' && preg_match('/^#([^\s]+)\s*(.*)$/u', $queryStr, $matches)) {
            $channelParam = $matches[1];
            $queryStr = trim($matches[2]);
        }

        return [
            'channel' => $channelParam,
            'query'   => $queryStr,
        ];
    }

    public function test_extracts_channel_and_search_text(): void
    {
        $res = $this->parseChannelSyntax('#General leave request');
        $this->assertSame('General', $res['channel']);
        $this->assertSame('leave request', $res['query']);
    }

    public function test_extracts_channel_without_search_text(): void
    {
        $res = $this->parseChannelSyntax('#General');
        $this->assertSame('General', $res['channel']);
        $this->assertSame('', $res['query']);
    }

    public function test_extracts_hyphenated_channel_name(): void
    {
        $res = $this->parseChannelSyntax('#Company-Announcements policy update');
        $this->assertSame('Company-Announcements', $res['channel']);
        $this->assertSame('policy update', $res['query']);
    }

    public function test_leaves_unscoped_query_untouched(): void
    {
        $res = $this->parseChannelSyntax('leave request');
        $this->assertSame('', $res['channel']);
        $this->assertSame('leave request', $res['query']);
    }

    public function test_explicit_channel_parameter_takes_precedence(): void
    {
        $res = $this->parseChannelSyntax('leave request', '#General');
        $this->assertSame('General', $res['channel']);
        $this->assertSame('leave request', $res['query']);
    }
}
