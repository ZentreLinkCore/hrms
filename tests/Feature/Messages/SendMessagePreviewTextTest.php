<?php

namespace Tests\Feature\Messages;

use App\Events\Messages\UnreadCountUpdated;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Test;

/**
 * The one-line preview a send pushes to the conversation list is the message text without its
 * Markdown code fences (the same cleaning the list query applies).
 */
class SendMessagePreviewTextTest extends MessagesFeatureTestCase
{
    #[Test]
    public function the_pushed_preview_drops_code_fences_and_joins_lines(): void
    {
        $sender = $this->makeAccount();
        $reader = $this->makeAccount();
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'Dev'], [$sender->id, $reader->id]);

        $previews = new \ArrayObject();
        Event::listen(UnreadCountUpdated::class, function (UnreadCountUpdated $event) use ($previews) {
            $previews[$event->userId] = $event->lastMessage;
        });

        $this->actingAs($sender, 'sanctum')->postJson(
            "/api/employee/messages/conversations/{$channel->id}/messages",
            ['text' => "```js\nconst x = 1;\nrun(x);\n```"]
        )->assertOk();

        $this->assertSame('const x = 1; run(x);', $previews[$reader->id] ?? null);
    }
}
