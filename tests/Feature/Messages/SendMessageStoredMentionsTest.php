<?php

namespace Tests\Feature\Messages;

use App\Models\Message;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * `messages.mentions` distinguishes "resolved, nothing to link" (`[]`) from "never resolved" (`null`,
 * legacy rows): the list query re-resolves only the latter, so a message whose `@` matched nobody
 * (an e-mail address) must be stored as `[]`, or it costs extra queries on every page load.
 */
class SendMessageStoredMentionsTest extends MessagesFeatureTestCase
{
    #[Test]
    public function a_message_whose_at_sign_matches_nobody_stores_an_empty_list_not_null(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'Ops'], [$sender->id]);

        $response = $this->actingAs($sender, 'sanctum')->postJson(
            "/api/employee/messages/conversations/{$channel->id}/messages",
            ['text' => 'write to nobody-here@example.test please']
        )->assertOk();

        $id = $response->json('data.id');
        $this->assertSame('[]', DB::table('messages')->where('id', $id)->value('mentions'));
        $this->assertSame([], Message::find($id)->mentions);
    }

    #[Test]
    public function a_message_without_any_at_sign_also_stores_an_empty_list(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'Ops'], [$sender->id]);

        $id = $this->actingAs($sender, 'sanctum')->postJson(
            "/api/employee/messages/conversations/{$channel->id}/messages",
            ['text' => 'plain text']
        )->assertOk()->json('data.id');

        $this->assertSame([], Message::find($id)->mentions);
    }
}
