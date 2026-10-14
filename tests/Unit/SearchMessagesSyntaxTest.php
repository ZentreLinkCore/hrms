<?php

namespace Tests\Unit;

use App\Actions\Messages\ParseSearchSyntaxAction;
use PHPUnit\Framework\TestCase;

class SearchMessagesSyntaxTest extends TestCase
{
    /**
     * Runs the real parser SearchMessagesQuery uses, with the query typed in the search box
     * and any explicit request params.
     */
    private function parseSyntax(string $rawQuery, string $explicitChannel = '', array $params = []): array
    {
        if ($explicitChannel !== '') {
            $params['channel'] = $explicitChannel;
        }

        $res = ParseSearchSyntaxAction::execute(['q' => $rawQuery] + $params);
        $res['target'] = $res['channel'];

        return $res;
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

    public function test_explicit_channel_param_wins_over_typed_modifier(): void
    {
        $res = $this->parseSyntax('in:#Random budget', '#General');
        $this->assertSame('General', $res['target']);
        $this->assertFalse($res['is_direct']);
        $this->assertSame('in:#Random budget', $res['query']);
    }

    public function test_explicit_user_param_is_a_direct_target(): void
    {
        $res = ParseSearchSyntaxAction::execute(['q' => 'invoice', 'user' => 'Maria-Santos']);
        $this->assertSame('Maria-Santos', $res['channel']);
        $this->assertTrue($res['is_direct']);
        $this->assertSame('invoice', $res['query']);
    }

    public function test_leading_at_mention_is_a_direct_target(): void
    {
        $res = $this->parseSyntax('@Maria-Santos leave request');
        $this->assertSame('Maria-Santos', $res['target']);
        $this->assertTrue($res['is_direct']);
        $this->assertSame('leave request', $res['query']);
    }

    public function test_explicit_sender_id_skips_the_typed_from_modifier(): void
    {
        $res = ParseSearchSyntaxAction::execute(['q' => 'from:@Maria memo', 'sender_id' => '42']);
        $this->assertSame(42, $res['from_sender_id']);
        $this->assertSame('', $res['from']);
        $this->assertSame('from:@Maria memo', $res['query']);
    }

    public function test_explicit_params_set_filters_without_modifiers(): void
    {
        $res = ParseSearchSyntaxAction::execute(['query' => 'schedule', 'has_file' => 1, 'pinned' => 1, 'days' => '30']);
        $this->assertTrue($res['has_file']);
        $this->assertTrue($res['is_pinned']);
        $this->assertSame(30, $res['days']);
        $this->assertSame('schedule', $res['query']);
    }
}
