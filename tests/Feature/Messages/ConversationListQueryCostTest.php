<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Code review finding #13: the conversation list (the landing screen of the messenger) was an N+1
 * that also over-fetched. It hydrated every member of every visible public channel as a full
 * `Account` row, ran a view lookup and a cache lookup per conversation, and counted unread
 * messages for public channels the user had not joined only to throw the number away.
 * Reported: 23 queries for a 9-row list, 33 for 14, 53 for 24.
 */
class ConversationListQueryCostTest extends MessagesFeatureTestCase
{
    use CountsQueries;

    /**
     * A viewer who has joined $joined channels, can see (but has not joined) $unjoined public
     * channels, and has $dms direct messages. Every conversation holds two messages from other people.
     *
     * @return array{viewer: Account, joined: array<int, int>, unjoined: array<int, int>, dms: array<int, int>}
     */
    private function buildList(int $joined, int $unjoined, int $dms): array
    {
        $viewer = $this->makeAccount();
        $colleague = $this->makeAccount();
        $fillers = [$this->makeAccount(), $this->makeAccount(), $this->makeAccount()];
        $fillerIds = array_map(fn (Account $a) => $a->id, $fillers);

        $ids = ['viewer' => $viewer, 'joined' => [], 'unjoined' => [], 'dms' => []];

        for ($i = 0; $i < $joined; $i++) {
            $channel = $this->makeConversation(
                ['type' => 'channel', 'is_private' => false, 'created_by' => $colleague->id],
                array_merge([$viewer->id, $colleague->id], $fillerIds)
            );
            $this->makeMessage($channel, $colleague, "joined {$i} first");
            $this->makeMessage($channel, $colleague, "joined {$i} second");
            $ids['joined'][] = (int) $channel->id;
        }

        for ($i = 0; $i < $unjoined; $i++) {
            $channel = $this->makeConversation(
                ['type' => 'channel', 'is_private' => false, 'created_by' => $colleague->id],
                array_merge([$colleague->id], $fillerIds)
            );
            $this->makeMessage($channel, $colleague, "open {$i} first");
            $this->makeMessage($channel, $fillers[0], "open {$i} second");
            $ids['unjoined'][] = (int) $channel->id;
        }

        for ($i = 0; $i < $dms; $i++) {
            $partner = $this->makeAccount();
            $dm = $this->makeConversation(['type' => 'dm', 'name' => "dm-{$i}"], [$viewer->id, $partner->id]);
            $this->makeMessage($dm, $partner, "dm {$i} first");
            $this->makeMessage($dm, $partner, "dm {$i} second");
            $ids['dms'][] = (int) $dm->id;
        }

        return $ids;
    }

    /** Public channels are visible to everyone, so each size is measured on an otherwise empty messenger. */
    private function clearMessenger(): void
    {
        foreach (['message_attachments', 'message_reactions', 'messages', 'conversation_members', 'conversations'] as $table) {
            DB::table($table)->delete();
        }
        Cache::flush();
    }

    private function listConversations(array $built): array
    {
        $response = null;
        $log = $this->captureQueryLog(function () use ($built, &$response) {
            $response = $this->actingAs($built['viewer'], 'sanctum')->getJson('/api/employee/messages/conversations');
        });
        $response->assertOk();

        return [$response, $log, array_column($log, 'query')];
    }

    public function test_finding_13_the_query_count_does_not_grow_with_the_number_of_conversations(): void
    {
        $small = $this->buildList(3, 3, 3);   // 9 conversations
        [$smallResponse, , $smallQueries] = $this->listConversations($small);

        $this->clearMessenger();
        $big = $this->buildList(8, 8, 8);     // 24 conversations
        [$bigResponse, , $bigQueries] = $this->listConversations($big);

        $this->assertCount(9, $smallResponse->json('data'));
        $this->assertCount(24, $bigResponse->json('data'));

        // Reported: 23 queries for 9 conversations and 53 for 24 (about 2 more per conversation).
        $this->assertLessThanOrEqual(
            count($smallQueries) + 1,
            count($bigQueries),
            sprintf('%d queries for 9 conversations but %d for 24: the list runs queries per conversation.', count($smallQueries), count($bigQueries))
        );
        $this->assertLessThanOrEqual(20, count($bigQueries), 'The list needs a fixed, small number of queries.');
    }

    public function test_finding_13_the_query_count_stays_flat_with_the_database_cache_store_in_production(): void
    {
        // Production uses the `database` cache store (phpunit.xml forces `array`), where every
        // Cache::get / Cache::put is itself a query. A per-conversation cache lookup would then
        // add queries per row.
        config(['cache.default' => 'database']);
        Cache::forgetDriver('database');

        $small = $this->buildList(3, 3, 3);
        [, , $smallQueries] = $this->listConversations($small);

        $this->clearMessenger();
        $big = $this->buildList(8, 8, 8);
        [, , $bigQueries] = $this->listConversations($big);

        $this->assertLessThanOrEqual(
            count($smallQueries) + 1,
            count($bigQueries),
            sprintf('With the database cache store: %d queries for 9 conversations but %d for 24.', count($smallQueries), count($bigQueries))
        );
    }

    public function test_finding_13_members_are_selected_by_the_four_columns_the_list_reads_not_as_full_account_rows(): void
    {
        $built = $this->buildList(3, 3, 3);
        [, $log, $queries] = $this->listConversations($built);

        $memberQueries = array_values(array_filter(
            $queries,
            fn (string $sql) => str_contains($sql, '`conversation_members`')
                && str_contains($sql, '`accounts`')
                && str_contains($sql, 'pivot_conversation_id')
        ));
        $this->assertNotEmpty($memberQueries, 'The members of the listed conversations are loaded with one query.');
        $this->assertCount(1, $memberQueries, 'The members of every listed conversation are loaded by a single query.');

        $memberSql = $memberQueries[0];
        $this->assertDoesNotMatchRegularExpression('/`accounts`\.\*/', $memberSql, 'Members are hydrated as full Account rows.');
        foreach (['id', 'fname', 'lname', 'pic'] as $column) {
            $this->assertStringContainsString("`accounts`.`{$column}`", $memberSql);
        }
        foreach (['password', 'email', 'empid', 'remember_token'] as $column) {
            $this->assertStringNotContainsString("`accounts`.`{$column}`", $memberSql, "The member query selects accounts.{$column}.");
        }

        // No other query hydrates whole account rows either (an EXISTS subquery is not a read).
        foreach ($queries as $sql) {
            $this->assertDoesNotMatchRegularExpression('/^select\s+(`accounts`\.)?\*\s+(,.+?)?from\s+`accounts`/i', $sql, "A query hydrates full account rows: {$sql}");
            $this->assertDoesNotMatchRegularExpression('/^select\s+`accounts`\.\*/i', $sql, "A query hydrates full account rows: {$sql}");
        }
    }

    public function test_finding_13_direct_message_partners_are_looked_up_with_one_query(): void
    {
        $small = $this->buildList(2, 2, 3);
        [, , $smallQueries] = $this->listConversations($small);

        $this->clearMessenger();
        $big = $this->buildList(2, 2, 12);
        [, , $bigQueries] = $this->listConversations($big);

        $smallLookups = count($this->queriesOn($smallQueries, 'vw_accounts_details'));
        $bigLookups = count($this->queriesOn($bigQueries, 'vw_accounts_details'));

        $this->assertSame(1, $smallLookups);
        $this->assertSame(1, $bigLookups, "12 direct messages ran {$bigLookups} account-detail lookups instead of one `whereIn`.");
    }

    public function test_finding_13_unread_counts_are_computed_only_for_joined_conversations(): void
    {
        $built = $this->buildList(4, 5, 3);
        [$response, $log] = $this->listConversations($built);

        $unreadQueries = array_values(array_filter(
            $log,
            fn (array $entry) => stripos($entry['query'], 'count(*) as cnt') !== false
                && str_contains($entry['query'], '`messages`')
                && stripos($entry['query'], 'group by `conversation_id`') !== false
        ));
        $this->assertCount(1, $unreadQueries, 'The unread counts come from a single grouped query.');

        $sql = $unreadQueries[0]['query'];
        $this->assertSame(1, preg_match('/`conversation_id` in \(([?,\s]+)\)/i', $sql, $in), "No conversation filter in: {$sql}");
        $inSlots = substr_count($in[1], '?');
        $joinedCount = count($built['joined']) + count($built['dms']);

        $this->assertSame(
            $joinedCount,
            $inSlots,
            "The unread count covers {$inSlots} conversations; the viewer belongs to {$joinedCount} (public channels they have not joined must be left out)."
        );

        preg_match_all('/when\s+(\d+)\s+then/i', $sql, $when);
        $thresholds = array_map('intval', $when[1]);
        sort($thresholds);
        $joinedIds = array_merge($built['joined'], $built['dms']);
        sort($joinedIds);
        $this->assertSame($joinedIds, $thresholds, 'Read positions are loaded only for the conversations the viewer belongs to.');

        // And the answer is still right: unread for joined conversations, none for the unjoined ones.
        $byId = collect($response->json('data'))->keyBy('id');
        foreach ($built['joined'] as $id) {
            $this->assertSame(2, $byId[$id]['unreadCount'], "Joined channel {$id}");
        }
        foreach ($built['dms'] as $id) {
            $this->assertSame(2, $byId[$id]['unreadCount'], "Direct message {$id}");
        }
        foreach ($built['unjoined'] as $id) {
            $this->assertSame(0, $byId[$id]['unreadCount'], "Unjoined channel {$id}");
            $this->assertFalse($byId[$id]['isMember']);
        }
    }

    public function test_finding_13_the_stored_read_positions_still_drive_the_unread_counts(): void
    {
        $built = $this->buildList(3, 0, 0);
        [$first, $second, $third] = $built['joined'];

        // Read nothing in the first, the first of two messages in the second, everything in the third.
        $secondMessages = DB::table('messages')->where('conversation_id', $second)->orderBy('id')->pluck('id')->all();
        $thirdMessages = DB::table('messages')->where('conversation_id', $third)->orderBy('id')->pluck('id')->all();
        DB::table('conversation_members')->where('account_id', $built['viewer']->id)->where('conversation_id', $second)
            ->update(['last_read_message_id' => $secondMessages[0]]);
        DB::table('conversation_members')->where('account_id', $built['viewer']->id)->where('conversation_id', $third)
            ->update(['last_read_message_id' => $thirdMessages[1]]);

        [$response] = $this->listConversations($built);
        $byId = collect($response->json('data'))->keyBy('id');

        $this->assertSame(2, $byId[$first]['unreadCount']);
        $this->assertSame(1, $byId[$second]['unreadCount']);
        $this->assertSame(0, $byId[$third]['unreadCount']);
        $this->assertFalse($byId[$third]['unread']);
    }
}
