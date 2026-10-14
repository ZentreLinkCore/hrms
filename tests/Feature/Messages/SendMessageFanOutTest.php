<?php

namespace Tests\Feature\Messages;

use App\Events\Messages\MessageSent;
use App\Events\Messages\UnreadCountUpdated;
use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

/**
 * Code review finding #10: a send used to fan out synchronously INSIDE the database transaction
 * (MessageSent, then one COUNT query and one UnreadCountUpdated per member). A later failure rolled
 * the row back after clients had already been shown the message, and the cost grew with the channel.
 *
 * The send must broadcast only after the commit, and compute every member's unread count in a
 * constant number of queries.
 */
class SendMessageFanOutTest extends MessagesFeatureTestCase
{
    use CountsQueries;

    private function send(Account $user, Conversation $channel, string $text = 'hello team')
    {
        return $this->actingAs($user, 'sanctum')->postJson(
            "/api/employee/messages/conversations/{$channel->id}/messages",
            ['text' => $text]
        );
    }

    /** @return array<int, Account> */
    private function makeMembers(int $count): array
    {
        $members = [];
        for ($i = 0; $i < $count; $i++) {
            $members[] = $this->makeAccount();
        }

        return $members;
    }

    public function test_finding_10_a_failure_after_the_insert_leaves_no_row_and_no_broadcast(): void
    {
        $sender = $this->makeAccount();
        $others = $this->makeMembers(2);
        $channel = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false],
            array_merge([$sender->id], array_map(fn ($a) => $a->id, $others))
        );

        $messageSent = [];
        $unreadUpdated = [];
        Event::listen(MessageSent::class, function (MessageSent $event) use (&$messageSent) {
            $messageSent[] = $event->message['id'] ?? null;
        });
        Event::listen(UnreadCountUpdated::class, function (UnreadCountUpdated $event) use (&$unreadUpdated) {
            $unreadUpdated[] = $event->userId;
        });

        // A later step of the send fails after the message row was inserted: the conversation's
        // `updated_at` touch is one of the writes that follow the insert (`saving`, not `updating`,
        // because a touch inside the same second changes nothing and fires no `updating`).
        Conversation::saving(function () {
            throw new \RuntimeException('injected failure after the insert');
        });

        $response = $this->send($sender, $channel);

        $this->assertGreaterThanOrEqual(400, $response->getStatusCode(), 'The failed send must not answer success.');
        $this->assertSame(
            0,
            Message::where('conversation_id', $channel->id)->count(),
            'The failed send must roll its message row back.'
        );
        $this->assertSame([], $messageSent, 'MessageSent was broadcast for a message that was rolled back (a ghost message).');
        $this->assertSame([], $unreadUpdated, 'UnreadCountUpdated was broadcast for a message that was rolled back.');
    }

    public function test_finding_10_a_successful_send_broadcasts_once_and_only_after_the_commit(): void
    {
        $sender = $this->makeAccount();
        $others = $this->makeMembers(3);
        $channel = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false],
            array_merge([$sender->id], array_map(fn ($a) => $a->id, $others))
        );

        // RefreshDatabase wraps the test in one transaction, so "committed" means the transaction
        // depth is back to what it was before the request.
        $baselineDepth = DB::transactionLevel();

        $messageSent = [];
        $unreadUpdated = [];
        Event::listen(MessageSent::class, function (MessageSent $event) use (&$messageSent) {
            $messageSent[] = [
                'depth'      => DB::transactionLevel(),
                'message_id' => $event->message['id'] ?? null,
                'row_exists' => Message::whereKey($event->message['id'] ?? 0)->exists(),
            ];
        });
        Event::listen(UnreadCountUpdated::class, function (UnreadCountUpdated $event) use (&$unreadUpdated) {
            $unreadUpdated[] = ['depth' => DB::transactionLevel(), 'user' => $event->userId];
        });

        $response = $this->send($sender, $channel);

        $response->assertOk()->assertJsonPath('success', true);
        $messageId = $response->json('data.id');
        $this->assertNotNull($messageId);

        $this->assertCount(1, $messageSent, 'MessageSent must be dispatched exactly once.');
        $this->assertSame($messageId, $messageSent[0]['message_id']);
        $this->assertTrue($messageSent[0]['row_exists']);
        $this->assertSame($baselineDepth, $messageSent[0]['depth'], 'MessageSent was dispatched inside the open send transaction, before the commit.');

        // The sender (their other devices) plus the three other members, once each.
        $this->assertCount(4, $unreadUpdated);
        foreach ($unreadUpdated as $event) {
            $this->assertSame($baselineDepth, $event['depth'], 'UnreadCountUpdated was dispatched before the commit.');
        }
        $this->assertEqualsCanonicalizing(
            array_merge([$sender->id], array_map(fn ($a) => $a->id, $others)),
            array_column($unreadUpdated, 'user')
        );
    }

    public function test_finding_10_unread_counts_cost_a_constant_number_of_queries_whatever_the_member_count(): void
    {
        // Frozen time: the conversation's `updated_at` touch runs its UPDATE only when the second has
        // changed since the row was created, which would make the two sends differ by one query.
        $this->freezeTime();

        $measure = function (int $memberCount) {
            $sender = $this->makeAccount();
            $others = $this->makeMembers($memberCount - 1);
            $channel = $this->makeConversation(
                ['type' => 'channel', 'is_private' => false],
                array_merge([$sender->id], array_map(fn ($a) => $a->id, $others))
            );

            $first = $this->makeMessage($channel, $sender, 'earlier one');
            $second = $this->makeMessage($channel, $sender, 'earlier two');

            // Members stand at different read positions: none, after the first, after the second.
            $expected = [];
            foreach ($others as $i => $member) {
                $position = [null, $first->id, $second->id][$i % 3];
                DB::table('conversation_members')
                    ->where('conversation_id', $channel->id)
                    ->where('account_id', $member->id)
                    ->update(['last_read_message_id' => $position]);
                // Unread = the earlier messages after their position, plus the one being sent now.
                $expected[$member->id] = [3, 2, 1][$i % 3];
            }

            $unread = [];
            Event::listen(UnreadCountUpdated::class, function (UnreadCountUpdated $event) use (&$unread) {
                $unread[$event->userId] = $event->unreadCount;
            });

            $queries = $this->captureQueries(function () use ($sender, $channel) {
                $this->send($sender, $channel)->assertOk();
            });

            return [$queries, $unread, $expected, $sender];
        };

        [$fewQueries, $fewUnread, $fewExpected, $fewSender] = $measure(3);
        [$manyQueries, $manyUnread, $manyExpected, $manySender] = $measure(30);

        // Every other member is told their own correct count; the sender's own event carries 0.
        unset($fewUnread[$fewSender->id], $manyUnread[$manySender->id]);
        $this->assertSame($fewExpected, $fewUnread);
        $this->assertSame($manyExpected, $manyUnread);
        $this->assertCount(29, $manyUnread);

        $this->assertSame(
            count($fewQueries),
            count($manyQueries),
            'A send runs ' . count($fewQueries) . ' queries with 3 members but ' . count($manyQueries)
            . ' with 30: the cost grows with the member count.'
        );
    }
}
