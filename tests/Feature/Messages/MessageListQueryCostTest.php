<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use App\Queries\Messages\GetMessagesQuery;
use Illuminate\Support\Facades\DB;

/**
 * Code review findings #11 and #12 on the message list endpoints.
 *
 * #11: the mentions of every message were re-resolved on every page load, twice per message, each
 *      time loading the conversation and all of its members: 36 queries for 5 messages and 116 for 25.
 * #12: the client chose `limit`, with no cap, and thread replies and pinned messages had no bound
 *      at all: `?limit=100000` on a 150-message channel returned all 150 messages and ran 616 queries.
 */
class MessageListQueryCostTest extends MessagesFeatureTestCase
{
    use CountsQueries;

    private function seedMessages(Conversation $conversation, Account $sender, int $count, string $text = 'Quarterly numbers look fine', array $extra = []): array
    {
        $rows = [];
        $now = now();
        for ($i = 1; $i <= $count; $i++) {
            $rows[] = $extra + [
                'conversation_id' => $conversation->id,
                'sender_id'       => $sender->id,
                'text'            => "{$text} {$i}",
                'created_at'      => $now,
                'updated_at'      => $now,
            ];
        }
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('messages')->insert($chunk);
        }

        return DB::table('messages')
            ->where('conversation_id', $conversation->id)
            ->orderBy('id')
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /** A channel with a sender, the viewer and a few more members, holding $messages plain messages. */
    private function channelWithMessages(int $messages, string $text = 'Quarterly numbers look fine'): array
    {
        $sender = $this->makeAccount();
        $viewer = $this->makeAccount();
        $extra = [$this->makeAccount(), $this->makeAccount()];
        $channel = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false],
            [$sender->id, $viewer->id, $extra[0]->id, $extra[1]->id]
        );
        $this->seedMessages($channel, $sender, $messages, $text);

        return [$channel, $viewer, $sender];
    }

    private function listUrl(Conversation $channel, string $query = ''): string
    {
        return "/api/employee/messages/conversations/{$channel->id}/messages" . $query;
    }

    // ── Finding #11 ───────────────────────────────────────────────────────────────

    public function test_finding_11_loading_plain_text_messages_costs_the_same_queries_for_5_and_25_messages(): void
    {
        [$smallChannel, $smallViewer] = $this->channelWithMessages(5);
        [$bigChannel, $bigViewer] = $this->channelWithMessages(25);

        $smallQueries = $this->captureQueries(function () use ($smallChannel, $smallViewer) {
            $this->actingAs($smallViewer, 'sanctum')->getJson($this->listUrl($smallChannel))
                ->assertOk()->assertJsonCount(5, 'data');
        });
        $bigQueries = $this->captureQueries(function () use ($bigChannel, $bigViewer) {
            $this->actingAs($bigViewer, 'sanctum')->getJson($this->listUrl($bigChannel))
                ->assertOk()->assertJsonCount(25, 'data');
        });

        $this->assertLessThanOrEqual(
            count($smallQueries) + 1,
            count($bigQueries),
            sprintf('%d queries for 5 messages but %d for 25: the cost grows with the number of messages.', count($smallQueries), count($bigQueries))
        );

        // The conversation and its members are read a fixed number of times for the whole page,
        // never once per message.
        $smallConversationReads = count($this->queriesOn($smallQueries, 'conversations'));
        $bigConversationReads = count($this->queriesOn($bigQueries, 'conversations'));
        $this->assertSame($smallConversationReads, $bigConversationReads, 'The `conversations` table is queried once per message.');
        $this->assertLessThanOrEqual(3, $bigConversationReads);

        $smallMemberReads = count($this->queriesOn($smallQueries, 'conversation_members'));
        $bigMemberReads = count($this->queriesOn($bigQueries, 'conversation_members'));
        $this->assertSame($smallMemberReads, $bigMemberReads, 'The `conversation_members` table is queried once per message.');
        $this->assertLessThanOrEqual(6, $bigMemberReads);
    }

    public function test_finding_11_text_with_no_mention_trigger_is_formatted_without_a_single_query(): void
    {
        $viewer = $this->makeAccount();
        $sender = $this->makeAccount();

        // None of these contains `@`, `#`, `://` or the 💬 marker, so nothing in them can be a
        // mention or a deep link and the mention resolver must not run (it loads the conversation
        // and every member before finding nothing).
        foreach (['Quarterly numbers look fine', 'Lunch at noon? 😀', 'see you at 10:30', 'a-b_c (d) [e] 100%', ''] as $text) {
            $message = new Message(['conversation_id' => 999999, 'sender_id' => $sender->id, 'text' => $text]);
            $message->id = 1;
            $message->created_at = now();
            $message->updated_at = $message->created_at;
            $message->setRelation('sender', $sender);
            $message->setRelation('reactions', collect());
            $message->setRelation('attachments', collect());
            $message->setRelation('parent', null);

            $formatted = null;
            $queries = $this->captureQueries(function () use ($message, $viewer, &$formatted) {
                $formatted = GetMessagesQuery::formatMessage($message, $viewer, 0);
            });

            $this->assertSame([], $queries, "Formatting the text `{$text}` ran queries: " . implode(' | ', $queries));
            $this->assertSame([], $formatted['mentions']);
            $this->assertFalse($formatted['isUserTargeted']);
        }
    }

    /**
     * The `://` and `#` triggers send a message to the mention resolver. Whatever it looks up for
     * the mention itself, it must not reload the conversation and all of its members for each
     * message: the page already holds the conversation and hands it over.
     *
     * @return array{0: array<int, string>, 1: array<int, string>} queries for 5 and for 25 messages
     */
    private function listQueriesFor(string $text): array
    {
        [$smallChannel, $smallViewer] = $this->channelWithMessages(5, $text);
        [$bigChannel, $bigViewer] = $this->channelWithMessages(25, $text);

        $small = $this->captureQueries(function () use ($smallChannel, $smallViewer) {
            $this->actingAs($smallViewer, 'sanctum')->getJson($this->listUrl($smallChannel))
                ->assertOk()->assertJsonCount(5, 'data');
        });
        $big = $this->captureQueries(function () use ($bigChannel, $bigViewer) {
            $this->actingAs($bigViewer, 'sanctum')->getJson($this->listUrl($bigChannel))
                ->assertOk()->assertJsonCount(25, 'data');
        });

        return [$small, $big];
    }

    /**
     * Queries whose own FROM clause is `accounts` or `conversation_members` (they read a conversation's
     * members), as opposed to a channel lookup that merely checks membership inside an EXISTS subquery
     * (`from conversations where exists (...)`): the select list may hold no parenthesis, so the match
     * cannot slip into a subquery.
     *
     * @param  array<int, string>  $queries
     * @return array<int, string>
     */
    private function memberLoads(array $queries): array
    {
        return array_values(array_filter(
            $queries,
            fn (string $sql) => (bool) preg_match('/^select\s+[^()]*?\sfrom\s+`(accounts|conversation_members)`/is', $sql)
        ));
    }

    public function test_finding_11_messages_with_a_link_do_not_reload_the_conversation_per_message(): void
    {
        [$small, $big] = $this->listQueriesFor('see https://example.test/page');

        $this->assertSame(
            count($this->queriesOn($small, 'conversations')),
            count($this->queriesOn($big, 'conversations')),
            'The conversation is reloaded for every message that contains `://`.'
        );
        $this->assertSame(
            count($this->memberLoads($small)),
            count($this->memberLoads($big)),
            'The conversation members are reloaded for every message that contains `://`.'
        );
        $this->assertLessThanOrEqual(count($small) + 1, count($big));
    }

    public function test_finding_11_messages_with_a_hash_do_not_reload_the_conversation_and_its_members_per_message(): void
    {
        [$small, $big] = $this->listQueriesFor('see #notes');

        // Looking the `#notes` channel up by name is a lookup of the mention itself; the reload of
        // the page's own conversation (`where conversations.id = ?`) and of its members must not repeat.
        $byId = fn (array $queries) => array_values(array_filter(
            $this->queriesOn($queries, 'conversations'),
            fn (string $sql) => str_contains($sql, '`conversations`.`id` = ?')
        ));
        $this->assertSame(
            count($byId($small)),
            count($byId($big)),
            'The conversation is reloaded by id for every message that contains `#`.'
        );
        $this->assertSame(
            count($this->memberLoads($small)),
            count($this->memberLoads($big)),
            'The conversation members are reloaded for every message that contains `#`.'
        );
    }

    // ── Finding #12 ───────────────────────────────────────────────────────────────

    public function test_finding_12_a_huge_client_limit_is_clamped_to_100_messages(): void
    {
        [$channel, $viewer] = $this->channelWithMessages(150);

        $response = $this->actingAs($viewer, 'sanctum')->getJson($this->listUrl($channel, '?limit=100000'));

        $response->assertOk();
        $this->assertCount(100, $response->json('data'), '`?limit=100000` on a 150-message channel must return exactly the 100-message maximum.');
        $this->assertSame(100, $response->json('pagination.per_page'));
        $this->assertTrue($response->json('has_more'), 'The 50 older messages must still be reachable.');

        // It is the newest 100: ids 51..150 of the channel's messages, oldest first.
        $ids = array_column($response->json('data'), 'id');
        $allIds = Message::where('conversation_id', $channel->id)->orderBy('id')->pluck('id')->all();
        $this->assertSame(array_slice($allIds, 50), $ids);

        // The older page is reached with before_id, and a huge limit there is clamped as well.
        $older = $this->actingAs($viewer, 'sanctum')->getJson($this->listUrl($channel, '?limit=100000&before_id=' . $ids[0]));
        $older->assertOk();
        $this->assertCount(50, $older->json('data'));
        $this->assertFalse($older->json('has_more'));
    }

    public function test_finding_12_the_query_cost_of_a_huge_limit_is_bounded_not_proportional_to_the_limit(): void
    {
        [$channel, $viewer] = $this->channelWithMessages(150);

        $normal = $this->captureQueries(function () use ($channel, $viewer) {
            $this->actingAs($viewer, 'sanctum')->getJson($this->listUrl($channel))->assertOk()->assertJsonCount(25, 'data');
        });
        $huge = $this->captureQueries(function () use ($channel, $viewer) {
            $this->actingAs($viewer, 'sanctum')->getJson($this->listUrl($channel, '?limit=100000'))->assertOk()->assertJsonCount(100, 'data');
        });

        // Reported: 616 queries for the 150 messages of this channel.
        $this->assertLessThanOrEqual(40, count($huge), sprintf('A 100-message page ran %d queries.', count($huge)));
        $this->assertLessThanOrEqual(
            count($normal) + 2,
            count($huge),
            sprintf('A 25-message page ran %d queries but a 100-message page ran %d: the cost grows per message.', count($normal), count($huge))
        );
    }

    public function test_finding_12_thread_replies_are_bounded_and_cost_a_constant_number_of_queries(): void
    {
        [$channel, $viewer, $sender] = $this->channelWithMessages(1);
        $root = Message::where('conversation_id', $channel->id)->firstOrFail();

        $small = $this->makeThread($channel, $sender, 30);
        $smallQueries = $this->captureQueries(function () use ($channel, $viewer, $small) {
            $this->actingAs($viewer, 'sanctum')
                ->getJson("/api/employee/messages/conversations/{$channel->id}/messages/{$small->id}/replies")
                ->assertOk()->assertJsonCount(30, 'data.replies');
        });

        $replyIds = $this->seedMessages($channel, $sender, 520, 'reply', ['reply_to_id' => $root->id]);

        $response = null;
        $bigQueries = $this->captureQueries(function () use ($channel, $viewer, $root, &$response) {
            $response = $this->actingAs($viewer, 'sanctum')
                ->getJson("/api/employee/messages/conversations/{$channel->id}/messages/{$root->id}/replies");
        });

        $response->assertOk();
        $returned = array_column($response->json('data.replies'), 'id');
        $this->assertLessThanOrEqual(500, count($returned), 'A thread with 520 replies returned more than the 500-reply bound.');
        $this->assertGreaterThan(0, count($returned));
        $this->assertContains(end($replyIds), $returned, 'The newest reply must be returned.');
        $this->assertNotContains($replyIds[0], $returned, 'The oldest reply is the one cut off by the bound.');

        $this->assertLessThanOrEqual(
            count($smallQueries) + 4,
            count($bigQueries),
            sprintf('A 30-reply thread ran %d queries but a 520-reply thread ran %d: the cost grows per reply.', count($smallQueries), count($bigQueries))
        );
    }

    public function test_finding_12_pinned_messages_are_bounded_and_cost_a_constant_number_of_queries(): void
    {
        [$smallChannel, $smallViewer, $smallSender] = $this->channelWithMessages(0);
        [$bigChannel, $bigViewer, $bigSender] = $this->channelWithMessages(0);

        $pin = ['is_pinned' => true, 'pinned_at' => now(), 'pinned_by' => $smallSender->id];
        $this->seedMessages($smallChannel, $smallSender, 10, 'pinned', $pin);
        $this->seedMessages($bigChannel, $bigSender, 130, 'pinned', $pin);

        $smallQueries = $this->captureQueries(function () use ($smallChannel, $smallViewer) {
            $this->actingAs($smallViewer, 'sanctum')
                ->getJson("/api/employee/messages/conversations/{$smallChannel->id}/pinned")
                ->assertOk()->assertJsonCount(10, 'data');
        });

        $response = null;
        $bigQueries = $this->captureQueries(function () use ($bigChannel, $bigViewer, &$response) {
            $response = $this->actingAs($bigViewer, 'sanctum')
                ->getJson("/api/employee/messages/conversations/{$bigChannel->id}/pinned");
        });

        $response->assertOk();
        $this->assertLessThanOrEqual(100, count($response->json('data')), '130 pinned messages were all returned.');
        $this->assertGreaterThan(0, count($response->json('data')));
        $this->assertLessThanOrEqual(
            count($smallQueries) + 2,
            count($bigQueries),
            sprintf('10 pinned messages ran %d queries but 130 ran %d.', count($smallQueries), count($bigQueries))
        );
    }

    private function makeThread(Conversation $channel, Account $sender, int $replies): Message
    {
        $root = $this->makeMessage($channel, $sender, 'thread root');
        $this->seedMessages($channel, $sender, $replies, 'small reply', ['reply_to_id' => $root->id]);

        return $root;
    }
}
