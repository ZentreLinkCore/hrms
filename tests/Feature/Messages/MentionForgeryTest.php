<?php

namespace Tests\Feature\Messages;

use App\Actions\Messages\ResolveMentionsAction;
use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * A `message_link` chip whose `message_id` matches no row kept the author, text, avatar and channel the
 * client put in the request: `{message_id: 999999, author_name: "CEO Carlos", message_text: "Everyone gets a
 * 100% bonus"}` was stored in `messages.mentions` and shown to every colleague as a quote of a message that
 * never existed. The chip keeps ids only; what it shows is read from the database at render time.
 */
class MentionForgeryTest extends MessagesFeatureTestCase
{
    private Account $sender;
    private Account $colleague;
    private Conversation $room;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sender = $this->makeAccount(['fname' => 'Sam', 'lname' => 'Sender']);
        $this->colleague = $this->makeAccount(['fname' => 'Cora', 'lname' => 'Colleague']);
        $this->room = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'general-m'], [$this->sender->id, $this->colleague->id]);
    }

    private function forged(array $overrides = []): array
    {
        return $overrides + [
            'type'            => 'message_link',
            'message_id'      => 999999,
            'conversation_id' => $this->room->id,
            'author_name'     => 'CEO Carlos',
            'message_text'    => 'Everyone gets a 100% bonus',
            'author_avatar'   => 'https://evil.test/ceo.png',
            'channel_name'    => 'general-m',
        ];
    }

    private function resolveAsSender(array $items): array
    {
        $this->actingAs($this->sender, 'sanctum');

        return ResolveMentionsAction::execute(['mentions' => $items, 'conversation_id' => $this->room->id]);
    }

    #[Test]
    public function a_link_to_a_message_that_does_not_exist_keeps_nothing_the_request_claimed(): void
    {
        $stored = $this->resolveAsSender([$this->forged()]);

        $this->assertCount(1, $stored);
        $this->assertSame('message_link', $stored[0]['type']);
        $this->assertSame(999999, $stored[0]['message_id']);
        $this->assertNull($stored[0]['author_name']);
        $this->assertNull($stored[0]['message_text']);
        $this->assertNull($stored[0]['author_avatar']);
        $this->assertNull($stored[0]['conversation_id']);
        $this->assertSame('', $stored[0]['channel_name']);
        $this->assertStringNotContainsString('CEO Carlos', json_encode($stored));
        $this->assertStringNotContainsString('100% bonus', json_encode($stored));
        $this->assertStringNotContainsString('evil.test', json_encode($stored));
    }

    #[Test]
    public function a_colleague_reading_the_forged_chip_sees_no_quote(): void
    {
        $stored = $this->resolveAsSender([$this->forged()]);

        $shown = ResolveMentionsAction::formatForViewer($stored, (int) $this->colleague->id);

        $this->assertNull($shown[0]['message_text']);
        $this->assertNull($shown[0]['author_name']);
        $this->assertNotSame('CEO Carlos in #general-m', $shown[0]['mention_text']);
        $this->assertStringNotContainsString('CEO Carlos', json_encode($shown));
    }

    #[Test]
    public function a_row_stored_with_forged_text_is_cleaned_when_it_is_shown(): void
    {
        // What the old code stored: the forged fields inside the mention of a row.
        $legacy = [$this->forged()];

        $shown = ResolveMentionsAction::formatForViewer($legacy, (int) $this->colleague->id);

        $this->assertNull($shown[0]['message_text']);
        $this->assertNull($shown[0]['author_name']);
        $this->assertNull($shown[0]['author_avatar']);
        $this->assertStringNotContainsString('CEO Carlos', json_encode($shown));
    }

    #[Test]
    public function a_link_to_a_real_message_shows_what_the_database_holds_not_what_the_request_claims(): void
    {
        $real = $this->makeMessage($this->room, $this->sender, 'the real words');

        $stored = $this->resolveAsSender([$this->forged(['message_id' => $real->id])]);

        $this->assertSame('the real words', $stored[0]['message_text']);
        $this->assertSame('Sam Sender', $stored[0]['author_name']);
        $this->assertNull($stored[0]['author_avatar'], 'the forged avatar URL was kept');
        $this->assertSame($this->room->id, $stored[0]['conversation_id']);
    }

    #[Test]
    public function a_link_with_no_message_id_never_keeps_a_claimed_message_text_or_avatar(): void
    {
        $stored = $this->resolveAsSender([$this->forged(['message_id' => null])]);

        $this->assertNull($stored[0]['message_text']);
        $this->assertNull($stored[0]['author_avatar']);
    }

    #[Test]
    public function a_hard_deleted_linked_message_stops_showing_its_copied_text(): void
    {
        $real = $this->makeMessage($this->room, $this->sender, 'to be erased');
        $stored = $this->resolveAsSender([$this->forged(['message_id' => $real->id])]);
        $this->assertSame('to be erased', $stored[0]['message_text']);

        DB::table('messages')->where('id', $real->id)->delete();
        $shown = ResolveMentionsAction::formatForViewer($stored, (int) $this->colleague->id);

        $this->assertNull($shown[0]['message_text']);
        $this->assertStringNotContainsString('to be erased', json_encode($shown));
    }
}
