<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class SearchMessagesSyntaxTest extends TestCase
{
    /**
     * Helper mimicking the syntax extraction in SearchMessagesQuery
     */
    private function parseSyntax(string $rawQuery, string $explicitChannel = '', array $params = []): array
    {
        $channelParam = trim($explicitChannel ?: ($params['channel'] ?? $params['channel_name'] ?? $params['user'] ?? $params['colleague'] ?? ''));
        $isDirectSyntax = false;
        if ($channelParam !== '') {
            if (str_starts_with($channelParam, '@') || isset($params['user']) || isset($params['colleague'])) {
                $isDirectSyntax = true;
            }
            $channelParam = ltrim($channelParam, '#@');
        }

        $queryStr = trim($rawQuery);

        $hasFile = !empty($params['has_file']) || !empty($params['has_files']) || !empty($params['attachment']);
        $isPinned = !empty($params['is_pinned']) || !empty($params['pinned']);
        $filterDays = isset($params['days']) && is_numeric($params['days']) ? (int)$params['days'] : null;
        $fromParam = trim((string)($params['from'] ?? ''));

        if (preg_match('/\bhas:(file|attachment|files|attachments)\b/iu', $queryStr)) {
            $hasFile = true;
            $queryStr = trim(preg_replace('/\bhas:(file|attachment|files|attachments)\b/iu', '', $queryStr));
        }

        if (preg_match('/\b(is:pinned|has:pin)\b/iu', $queryStr)) {
            $isPinned = true;
            $queryStr = trim(preg_replace('/\b(is:pinned|has:pin)\b/iu', '', $queryStr));
        }

        if (preg_match('/\bduring:(\d+)d\b/iu', $queryStr, $dMatches)) {
            $filterDays = (int)$dMatches[1];
            $queryStr = trim(preg_replace('/\bduring:(\d+)d\b/iu', '', $queryStr));
        }

        if ($fromParam === '' && preg_match('/\bfrom:(@?[^\s]+)/iu', $queryStr, $fMatches)) {
            $fromParam = ltrim($fMatches[1], '@');
            $queryStr = trim(preg_replace('/\bfrom:(@?[^\s]+)/iu', '', $queryStr));
        }

        if ($channelParam === '' && preg_match('/\bin:([#]?[^\s]+)/iu', $queryStr, $inMatches)) {
            $isDirectSyntax = false;
            $channelParam = ltrim($inMatches[1], '#');
            $queryStr = trim(preg_replace('/\bin:([#]?[^\s]+)/iu', '', $queryStr));
        }

        if ($channelParam === '' && preg_match('/\bwith:(@?[^\s]+)/iu', $queryStr, $withMatches)) {
            $isDirectSyntax = true;
            $channelParam = ltrim($withMatches[1], '@');
            $queryStr = trim(preg_replace('/\bwith:(@?[^\s]+)/iu', '', $queryStr));
        }

        if ($channelParam === '' && preg_match('/^([#@])([^\s]+)\s*(.*)$/u', $queryStr, $matches)) {
            $isDirectSyntax = ($matches[1] === '@');
            $channelParam = $matches[2];
            $queryStr = trim($matches[3]);
        }

        return [
            'target'      => $channelParam,
            'is_direct'   => $isDirectSyntax,
            'from'        => $fromParam,
            'has_file'    => $hasFile,
            'is_pinned'   => $isPinned,
            'days'        => $filterDays,
            'query'       => $queryStr,
        ];
    }

    public function test_extracts_channel_and_search_text(): void
    {
        $res = $this->parseSyntax('#General leave request');
        $this->assertSame('General', $res['target']);
        $this->assertFalse($res['is_direct']);
        $this->assertSame('leave request', $res['query']);
    }

    public function test_extracts_channel_without_search_text(): void
    {
        $res = $this->parseSyntax('#General');
        $this->assertSame('General', $res['target']);
        $this->assertFalse($res['is_direct']);
        $this->assertSame('', $res['query']);
    }

    public function test_extracts_in_channel_modifier(): void
    {
        $res = $this->parseSyntax('in:#General leave request');
        $this->assertSame('General', $res['target']);
        $this->assertFalse($res['is_direct']);
        $this->assertSame('leave request', $res['query']);
    }

    public function test_extracts_with_colleague_modifier(): void
    {
        $res = $this->parseSyntax('with:@Maria-Santos invoice copy');
        $this->assertSame('Maria-Santos', $res['target']);
        $this->assertTrue($res['is_direct']);
        $this->assertSame('invoice copy', $res['query']);
    }

    public function test_extracts_from_sender_modifier(): void
    {
        $res = $this->parseSyntax('from:@Maria approval notice');
        $this->assertSame('Maria', $res['from']);
        $this->assertSame('approval notice', $res['query']);
    }

    public function test_extracts_has_file_modifier(): void
    {
        $res = $this->parseSyntax('has:file certificate');
        $this->assertTrue($res['has_file']);
        $this->assertSame('certificate', $res['query']);
    }

    public function test_extracts_is_pinned_modifier(): void
    {
        $res = $this->parseSyntax('is:pinned important rules');
        $this->assertTrue($res['is_pinned']);
        $this->assertSame('important rules', $res['query']);
    }

    public function test_extracts_during_days_modifier(): void
    {
        $res = $this->parseSyntax('during:7d schedule');
        $this->assertSame(7, $res['days']);
        $this->assertSame('schedule', $res['query']);
    }

    public function test_combines_slack_modifiers_cleanly(): void
    {
        $res = $this->parseSyntax('in:#General from:@Maria has:file is:pinned during:7d quarterly memo');
        $this->assertSame('General', $res['target']);
        $this->assertSame('Maria', $res['from']);
        $this->assertTrue($res['has_file']);
        $this->assertTrue($res['is_pinned']);
        $this->assertSame(7, $res['days']);
        $this->assertSame('quarterly memo', $res['query']);
    }

    public function test_leaves_unscoped_query_untouched(): void
    {
        $res = $this->parseSyntax('leave request');
        $this->assertSame('', $res['target']);
        $this->assertFalse($res['is_direct']);
        $this->assertSame('leave request', $res['query']);
    }
}
