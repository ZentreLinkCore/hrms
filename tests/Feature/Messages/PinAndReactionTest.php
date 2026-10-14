<?php

namespace Tests\Feature\Messages;

use App\Events\Messages\MessagePinUpdated;
use App\Events\Messages\MessageSent;
use App\Events\Messages\ReactionUpdated;
use App\Events\Messages\UnreadCountUpdated;
use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageReaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Test;

/**
 * Pinning and reacting: what is broadcast (and when), who may do it, and how the toggles behave when
 * they race.
 *
 *  - MessagePinUpdated goes to every subscriber, so it carries no viewer-formatted message: a payload
 *    built for the pinner showed Bob the pinner's message as "You";
 *  - the pin events leave only after the commit, like every other broadcast of the messaging module;
 *  - a reaction toggle locks the message row and absorbs a duplicate-key race instead of failing.
 */
class PinAndReactionTest extends MessagesFeatureTestCase
{
    private const BASE = '/api/employee/messages/conversations';

    private Account $alice;
    private Account $bob;
    private Conversation $channel;
    private Message $aliceMessage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->alice = $this->makeAccount();
        $this->bob = $this->makeAccount();
        $this->channel = $this->makeConversation(
            ['name' => 'ops', 'type' => 'channel', 'is_private' => false, 'created_by' => $this->alice->id],
            [$this->alice->id, $this->bob->id]
        );
        $this->aliceMessage = $this->makeMessage($this->channel, $this->alice, 'ship it on Friday');
    }

    private function pin(Account $as, Conversation $conversation, int $messageId)
    {
        return $this->actingAs($as, 'sanctum')->postJson(self::BASE . "/{$conversation->id}/messages/{$messageId}/pin");
    }

    private function react(Account $as, Conversation $conversation, int $messageId, string $emoji = '👍')
    {
        return $this->actingAs($as, 'sanctum')->postJson(
            self::BASE . "/{$conversation->id}/messages/{$messageId}/reactions",
            ['emoji' => $emoji]
        );
    }

    private function reactionRows(int $messageId): int
    {
        return DB::table('message_reactions')->where('message_id', $messageId)->count();
    }

    /** The queries a request ran, as raw SQL strings. */
    private function recordQueries(): \Closure
    {
        $queries = [];
        DB::listen(function ($query) use (&$queries) {
            $queries[] = $query->sql;
        });

        return function () use (&$queries) {
            return $queries;
        };
    }

    // ─────────────────────────────── pin payload ───────────────────────────────

    #[Test]
    public function the_pin_broadcast_carries_only_flags_and_the_pinner_never_a_formatted_message(): void
    {
        $payloads = [];
        Event::listen(MessagePinUpdated::class, function (MessagePinUpdated $event) use (&$payloads) {
            $payloads[] = $event->broadcastWith();
        });

        $this->pin($this->alice, $this->channel, $this->aliceMessage->id)->assertOk()->assertJsonPath('success', true);

        $this->assertCount(1, $payloads);
        $payload = $payloads[0];

        // The exact contract: the same payload is delivered to Bob and to Alice's other devices.
        $this->assertEqualsCanonicalizing(
            ['conversation_id', 'message_id', 'is_pinned', 'pinned_at', 'pinned_by'],
            array_keys($payload)
        );
        $this->assertSame((int) $this->channel->id, $payload['conversation_id']);
        $this->assertSame((int) $this->aliceMessage->id, $payload['message_id']);
        $this->assertTrue($payload['is_pinned']);
        $this->assertSame(
            $this->aliceMessage->fresh()->pinned_at->toIso8601String(),
            $payload['pinned_at']
        );
        $this->assertSame(
            ['id' => (int) $this->alice->id, 'name' => trim($this->alice->fname . ' ' . $this->alice->lname)],
            $payload['pinned_by']
        );

        // Nothing viewer-specific leaks into the shared payload.
        $json = json_encode($payload);
        $this->assertArrayNotHasKey('message', $payload);
        $this->assertArrayNotHasKey('isSent', $payload);
        $this->assertStringNotContainsString('"isSent"', $json);
        $this->assertStringNotContainsString('"You"', $json);
        $this->assertStringNotContainsString('ship it on Friday', $json);
    }

    #[Test]
    public function the_unpin_broadcast_clears_the_flags(): void
    {
        $this->pin($this->alice, $this->channel, $this->aliceMessage->id)->assertOk();

        $payloads = [];
        Event::listen(MessagePinUpdated::class, function (MessagePinUpdated $event) use (&$payloads) {
            $payloads[] = $event->broadcastWith();
        });

        $this->pin($this->bob, $this->channel, $this->aliceMessage->id)->assertOk();

        $this->assertCount(1, $payloads);
        $this->assertFalse($payloads[0]['is_pinned']);
        $this->assertNull($payloads[0]['pinned_at']);
        $this->assertNull($payloads[0]['pinned_by']);
        $this->assertArrayNotHasKey('message', $payloads[0]);
        $this->assertFalse((bool) $this->aliceMessage->fresh()->is_pinned);
    }

    #[Test]
    public function the_pinner_still_gets_their_own_formatted_message_in_the_response(): void
    {
        $this->pin($this->alice, $this->channel, $this->aliceMessage->id)
            ->assertOk()
            ->assertJsonPath('data.id', $this->aliceMessage->id)
            ->assertJsonPath('data.isPinned', true);
    }

    // ───────────────────────── pin: after the commit, locked ─────────────────────────

    #[Test]
    public function the_pin_broadcast_and_its_system_event_leave_only_after_the_commit(): void
    {
        $baseline = DB::transactionLevel();

        $seen = [];
        Event::listen(MessagePinUpdated::class, function () use (&$seen) {
            $seen[] = ['event' => 'MessagePinUpdated', 'depth' => DB::transactionLevel()];
        });
        Event::listen(MessageSent::class, function (MessageSent $event) use (&$seen) {
            $seen[] = ['event' => 'MessageSent', 'depth' => DB::transactionLevel(), 'row' => Message::whereKey($event->message['id'] ?? 0)->exists()];
        });
        Event::listen(UnreadCountUpdated::class, function () use (&$seen) {
            $seen[] = ['event' => 'UnreadCountUpdated', 'depth' => DB::transactionLevel()];
        });

        $this->pin($this->alice, $this->channel, $this->aliceMessage->id)->assertOk();

        $names = array_column($seen, 'event');
        $this->assertContains('MessagePinUpdated', $names);
        $this->assertContains('MessageSent', $names, 'the "pinned a message" system event is broadcast');
        foreach ($seen as $item) {
            $this->assertSame($baseline, $item['depth'], "{$item['event']} was dispatched inside the open pin transaction");
        }
    }

    #[Test]
    public function a_pin_that_fails_after_the_row_is_updated_broadcasts_nothing_and_changes_nothing(): void
    {
        $seen = [];
        Event::listen(MessagePinUpdated::class, function () use (&$seen) {
            $seen[] = 'MessagePinUpdated';
        });
        Event::listen(MessageSent::class, function () use (&$seen) {
            $seen[] = 'MessageSent';
        });

        // The write after the pin flag is the message save itself: fail it on the way out of the transaction.
        Message::saved(function (Message $message) {
            throw new \RuntimeException('injected failure inside the pin transaction');
        });

        $response = $this->pin($this->alice, $this->channel, $this->aliceMessage->id);

        $this->assertGreaterThanOrEqual(400, $response->getStatusCode());
        $this->assertSame([], $seen, 'nothing was broadcast for a pin that rolled back');
        $this->assertFalse((bool) DB::table('messages')->where('id', $this->aliceMessage->id)->value('is_pinned'));
    }

    #[Test]
    public function pinning_locks_the_message_row_for_the_whole_toggle(): void
    {
        $queries = $this->recordQueries();

        $this->pin($this->alice, $this->channel, $this->aliceMessage->id)->assertOk();

        $locking = array_filter($queries(), fn ($sql) => stripos($sql, 'from `messages`') !== false && stripos($sql, 'for update') !== false);
        $this->assertNotEmpty($locking, 'the message row is read with FOR UPDATE inside the transaction');
    }

    // ───────────────────────────── pin: who may ─────────────────────────────

    #[Test]
    public function an_unknown_message_or_a_deleted_one_cannot_be_pinned(): void
    {
        $this->pin($this->alice, $this->channel, 987654)->assertStatus(404)->assertJson(['message' => 'Message not found']);

        $this->aliceMessage->forceFill(['is_deleted' => true])->save();
        $this->pin($this->alice, $this->channel, $this->aliceMessage->id)->assertStatus(400);
        $this->assertFalse((bool) $this->aliceMessage->fresh()->is_pinned);
    }

    #[Test]
    public function someone_who_cannot_see_or_has_left_a_private_channel_cannot_pin(): void
    {
        $private = $this->makeConversation(
            ['name' => 'secret', 'type' => 'channel', 'is_private' => true, 'created_by' => $this->alice->id],
            [$this->alice->id, $this->bob->id]
        );
        $message = $this->makeMessage($private, $this->alice, 'confidential');
        $stranger = $this->makeAccount();

        $this->pin($stranger, $private, $message->id)->assertStatus(404)->assertJson(['message' => 'Conversation not found']);

        DB::table('conversation_members')->where('conversation_id', $private->id)->where('account_id', $this->bob->id)->delete();
        $this->pin($this->bob, $private, $message->id)->assertStatus(404);

        $this->assertFalse((bool) $message->fresh()->is_pinned);
        $this->assertSame(0, Message::where('conversation_id', $private->id)->whereNotNull('system_event')->count());
    }

    // ───────────────────────────── reactions ─────────────────────────────

    #[Test]
    public function a_reaction_toggles_on_and_off_and_is_broadcast_after_the_commit(): void
    {
        $baseline = DB::transactionLevel();
        $depths = [];
        Event::listen(ReactionUpdated::class, function () use (&$depths) {
            $depths[] = DB::transactionLevel();
        });

        $on = $this->react($this->bob, $this->channel, $this->aliceMessage->id);
        $on->assertOk()->assertJsonPath('success', true)->assertJsonPath('reactions.0.emoji', '👍')->assertJsonPath('reactions.0.count', 1);
        $this->assertSame(1, $this->reactionRows($this->aliceMessage->id));

        $off = $this->react($this->bob, $this->channel, $this->aliceMessage->id);
        $off->assertOk()->assertJsonPath('reactions', []);
        $this->assertSame(0, $this->reactionRows($this->aliceMessage->id));

        $this->assertSame([$baseline, $baseline], $depths);
    }

    #[Test]
    public function reacting_locks_the_message_row_and_an_unknown_message_answers_404(): void
    {
        $queries = $this->recordQueries();
        $this->react($this->bob, $this->channel, $this->aliceMessage->id)->assertOk();
        $locking = array_filter($queries(), fn ($sql) => stripos($sql, 'from `messages`') !== false && stripos($sql, 'for update') !== false);
        $this->assertNotEmpty($locking, 'the message row is read with FOR UPDATE inside the transaction');

        $this->react($this->bob, $this->channel, 987654)
            ->assertStatus(404)
            ->assertExactJson(['success' => false, 'message' => 'Message not found']);

        // A message that belongs to another conversation is not reachable through this one.
        $other = $this->makeConversation(['name' => 'other', 'type' => 'channel', 'is_private' => false], [$this->alice->id]);
        $foreign = $this->makeMessage($other, $this->alice, 'elsewhere');
        $this->react($this->bob, $this->channel, $foreign->id)->assertStatus(404)->assertJson(['message' => 'Message not found']);
        $this->assertSame(0, $this->reactionRows($foreign->id));
    }

    #[Test]
    public function a_duplicate_key_race_on_the_reaction_insert_is_absorbed(): void
    {
        $messageId = $this->aliceMessage->id;
        $bobId = $this->bob->id;

        // The other request wins the race: its row is there by the time this insert runs.
        MessageReaction::creating(function (MessageReaction $reaction) {
            DB::table('message_reactions')->insert([
                'message_id' => $reaction->message_id,
                'account_id' => $reaction->account_id,
                'emoji'      => $reaction->emoji,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        try {
            $response = $this->react($this->bob, $this->channel, $messageId);
        } finally {
            MessageReaction::flushEventListeners();
        }

        $response->assertOk()->assertJsonPath('success', true);
        $this->assertSame(
            1,
            DB::table('message_reactions')->where('message_id', $messageId)->where('account_id', $bobId)->count(),
            'one reaction row, not two and not an error'
        );
        $response->assertJsonPath('reactions.0.count', 1);
    }

    #[Test]
    public function someone_who_cannot_see_or_has_left_a_private_channel_cannot_react(): void
    {
        $private = $this->makeConversation(
            ['name' => 'secret', 'type' => 'channel', 'is_private' => true, 'created_by' => $this->alice->id],
            [$this->alice->id, $this->bob->id]
        );
        $message = $this->makeMessage($private, $this->alice, 'confidential');
        $stranger = $this->makeAccount();

        $this->react($stranger, $private, $message->id)->assertStatus(404)->assertJson(['message' => 'Conversation not found']);

        DB::table('conversation_members')->where('conversation_id', $private->id)->where('account_id', $this->bob->id)->delete();
        $this->react($this->bob, $private, $message->id)->assertStatus(404);

        $this->assertSame(0, $this->reactionRows($message->id));
    }

    #[Test]
    public function an_emoji_is_required(): void
    {
        $this->react($this->bob, $this->channel, $this->aliceMessage->id, '')->assertStatus(400);
        $this->assertSame(0, $this->reactionRows($this->aliceMessage->id));
    }
}
