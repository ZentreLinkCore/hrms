<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * Message search treats a channel as a system channel only when `conversations.is_system` says so, never
 * because it is called "General": a user-made channel with that name is an ordinary channel, a flagged
 * system channel keeps its rule (searchable by every active account, closed to a deactivated one).
 */
class SearchSystemChannelNameTest extends MessagesFeatureTestCase
{
    private const WORD = 'zeppelin';

    private Account $active;
    private Account $inactive;
    private Account $author;
    private Conversation $lookalike;
    private Conversation $system;

    protected function setUp(): void
    {
        parent::setUp();

        $this->active = $this->makeAccount(['status' => 1]);
        $this->inactive = $this->makeAccount(['status' => 0]);
        $this->author = $this->makeAccount(['status' => 1]);

        // A user-made PUBLIC channel that merely carries the name "General"; nobody but its author joined it.
        $this->lookalike = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'General', 'created_by' => $this->author->id],
            [$this->author->id]
        );
        $this->makeMessage($this->lookalike, $this->author, self::WORD . ' in the lookalike');

        // The real system channel, flagged, with no member rows.
        $this->system = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'Town Hall', 'is_system' => true],
            []
        );
        $this->makeMessage($this->system, $this->author, self::WORD . ' in the system channel');
    }

    private function texts(Account $viewer, string $extra = ''): array
    {
        $response = $this->actingAs($viewer, 'sanctum')->getJson('/api/employee/messages/search?q=' . self::WORD . $extra);
        $response->assertOk();
        $texts = array_column($response->json('messages'), 'text');
        sort($texts);

        return $texts;
    }

    #[Test]
    public function a_channel_called_general_that_is_not_flagged_is_not_searched_without_joining_it(): void
    {
        // The system channel is searchable by every active account; the lookalike only by its members.
        $this->assertSame([self::WORD . ' in the system channel'], $this->texts($this->active));
        $this->assertSame([self::WORD . ' in the lookalike', self::WORD . ' in the system channel'], $this->texts($this->author));
    }

    #[Test]
    public function a_deactivated_account_keeps_its_membership_search_in_a_channel_called_general_but_not_the_system_channel(): void
    {
        DB::table('conversation_members')->insert([
            ['conversation_id' => $this->lookalike->id, 'account_id' => $this->inactive->id, 'created_at' => now(), 'updated_at' => now()],
            ['conversation_id' => $this->system->id, 'account_id' => $this->inactive->id, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->assertSame([self::WORD . ' in the lookalike'], $this->texts($this->inactive));
    }

    #[Test]
    public function the_channel_filter_treats_a_channel_called_general_as_an_ordinary_public_channel(): void
    {
        // A deactivated account may open an ordinary public channel by name, but not the flagged system channel.
        $this->assertSame([self::WORD . ' in the lookalike'], $this->texts($this->inactive, '&channel=General'));
        $this->assertSame([self::WORD . ' in the lookalike'], $this->texts($this->inactive, '&conversation_id=' . $this->lookalike->id));
        $this->assertSame([], $this->texts($this->inactive, '&conversation_id=' . $this->system->id));

        // An active account opens both.
        $this->assertSame([self::WORD . ' in the lookalike'], $this->texts($this->active, '&channel=General'));
        $this->assertSame([self::WORD . ' in the system channel'], $this->texts($this->active, '&conversation_id=' . $this->system->id));
    }
}
