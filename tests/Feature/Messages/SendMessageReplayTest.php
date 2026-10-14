<?php

namespace Tests\Feature\Messages;

use App\Models\Message;
use PHPUnit\Framework\Attributes\Test;

/**
 * A send retried with the same client_id returns the message that was already created. The mobile app
 * reuses the failed send's client_id, but a lost response is only reported after the 30 s request
 * timeout and the retry is a manual tap, so the protection has to outlast a couple of seconds.
 */
class SendMessageReplayTest extends MessagesFeatureTestCase
{
    private function send($sender, $channel, string $clientId, string $text = 'hello')
    {
        return $this->actingAs($sender, 'sanctum')->postJson(
            "/api/employee/messages/conversations/{$channel->id}/messages",
            ['text' => $text, 'client_id' => $clientId]
        );
    }

    private function channelFor(...$members)
    {
        return $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'Ops'],
            array_map(fn ($a) => $a->id, $members)
        );
    }

    #[Test]
    public function a_retry_after_a_lost_response_returns_the_original_message_not_a_duplicate(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->channelFor($sender);

        $first = $this->send($sender, $channel, 'tmp-1')->assertOk();

        // The response never reached the phone: it times out after 30 s and the user taps retry.
        $this->travel(45)->seconds();
        $retry = $this->send($sender, $channel, 'tmp-1')->assertOk();

        $this->assertSame($first->json('data.id'), $retry->json('data.id'));
        $this->assertSame(1, Message::where('conversation_id', $channel->id)->count(), 'the retry created a duplicate message');
    }

    #[Test]
    public function a_retry_several_minutes_later_still_returns_the_original_message(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->channelFor($sender);

        $first = $this->send($sender, $channel, 'tmp-2')->assertOk();

        $this->travel(5)->minutes();
        $retry = $this->send($sender, $channel, 'tmp-2')->assertOk();

        $this->assertSame($first->json('data.id'), $retry->json('data.id'));
        $this->assertSame(1, Message::where('conversation_id', $channel->id)->count());
    }

    #[Test]
    public function a_different_client_id_is_a_different_message(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->channelFor($sender);

        $first = $this->send($sender, $channel, 'tmp-a')->assertOk();
        $this->travel(45)->seconds();
        $second = $this->send($sender, $channel, 'tmp-b')->assertOk();

        $this->assertNotSame($first->json('data.id'), $second->json('data.id'));
        $this->assertSame(2, Message::where('conversation_id', $channel->id)->count());
    }

    #[Test]
    public function the_same_client_id_from_another_sender_or_conversation_is_not_a_replay(): void
    {
        $alice = $this->makeAccount();
        $bob = $this->makeAccount();
        $ops = $this->channelFor($alice, $bob);
        $other = $this->channelFor($alice, $bob);

        $first = $this->send($alice, $ops, 'tmp-same')->assertOk();
        $this->travel(45)->seconds();
        $byBob = $this->send($bob, $ops, 'tmp-same')->assertOk();
        $elsewhere = $this->send($alice, $other, 'tmp-same')->assertOk();

        $ids = [$first->json('data.id'), $byBob->json('data.id'), $elsewhere->json('data.id')];
        $this->assertCount(3, array_unique($ids), 'a client_id is only a replay for the same sender in the same conversation');
    }
}
