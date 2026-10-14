<?php

namespace Tests\Feature\Messages;

use App\Models\Message;
use App\Queries\Messages\GetMessagesQuery;
use PHPUnit\Framework\Attributes\Test;

/**
 * `formatMessage` decides the "edited" flag. The branch `updated_at->diffInSeconds(created_at) > 1` could never be
 * true under Carbon 3 (a later `updated_at` returns a negative number) and was removed with an unused
 * `$minBeforeId` and `formatMessageTime`; the flag is the stored `is_edited` alone, as it always was in practice.
 */
class MessageEditedFlagTest extends MessagesFeatureTestCase
{
    private function format(array $attributes, ?\DateTimeInterface $updatedAt = null): array
    {
        $viewer = $this->makeAccount();
        $sender = $this->makeAccount();
        $message = new Message($attributes + ['conversation_id' => 999999, 'sender_id' => $sender->id, 'text' => 'hello']);
        $message->id = 1;
        $message->created_at = now()->subMinutes(10);
        $message->updated_at = $updatedAt ?? $message->created_at;
        $message->setRelation('sender', $sender);
        $message->setRelation('reactions', collect());
        $message->setRelation('attachments', collect());
        $message->setRelation('parent', null);

        return GetMessagesQuery::formatMessage($message, $viewer, 0);
    }

    #[Test]
    public function a_message_flagged_as_edited_is_edited(): void
    {
        $this->assertTrue($this->format(['is_edited' => true])['edited']);
    }

    #[Test]
    public function a_later_updated_at_alone_does_not_make_a_message_edited(): void
    {
        $this->assertFalse($this->format(['is_edited' => false], now()->subMinutes(5))['edited']);
        $this->assertFalse($this->format(['is_edited' => false])['edited']);
    }

    #[Test]
    public function a_deleted_message_is_never_edited(): void
    {
        $this->assertFalse($this->format(['is_edited' => true, 'is_deleted' => true])['edited']);
    }

    #[Test]
    public function the_unused_helpers_are_gone(): void
    {
        $this->assertFalse(method_exists(GetMessagesQuery::class, 'formatMessageTime'));
    }
}
