<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Queries\Messages\GetMessagesQuery;
use App\Queries\Messages\GetPinnedMessagesQuery;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * The pinned list formatted every message with `maxOtherReadId = 0` and no thread statistics, so a pinned
 * message the viewer sent, that another member had read and that held a reply showed `read = false` and
 * `threadCount = 0` there, and `read = true`, `threadCount = 1` in the main list.
 */
class PinnedListFieldsTest extends MessagesFeatureTestCase
{
    private Account $sender;
    private Account $reader;
    private Conversation $room;
    private int $pinnedId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sender = $this->makeAccount();
        $this->reader = $this->makeAccount(['fname' => 'Rita', 'lname' => 'Reader']);
        $this->room = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'pin-room'], [$this->sender->id, $this->reader->id]);

        $pinned = $this->makeMessage($this->room, $this->sender, 'pinned announcement');
        DB::table('messages')->where('id', $pinned->id)->update(['is_pinned' => true, 'pinned_at' => now(), 'pinned_by' => $this->sender->id]);
        $this->pinnedId = $pinned->id;

        DB::table('messages')->insert([
            'conversation_id' => $this->room->id, 'sender_id' => $this->reader->id, 'text' => 'noted',
            'reply_to_id' => $this->pinnedId, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('conversation_members')
            ->where('conversation_id', $this->room->id)->where('account_id', $this->reader->id)
            ->update(['last_read_message_id' => $this->pinnedId]);
    }

    #[Test]
    public function a_pinned_message_shows_the_same_read_flag_and_reply_count_as_the_main_list(): void
    {
        $this->actingAs($this->sender, 'sanctum');

        $main = collect(GetMessagesQuery::execute(['conversation_id' => $this->room->id])['messages'])->firstWhere('id', $this->pinnedId);
        $pinned = collect(GetPinnedMessagesQuery::execute(['conversation_id' => $this->room->id]))->firstWhere('id', $this->pinnedId);

        $this->assertTrue($main['read']);
        $this->assertSame(1, $main['threadCount']);

        $this->assertTrue($pinned['read'], 'the pinned list reported a message another member read as unread');
        $this->assertSame(1, $pinned['threadCount'], 'the pinned list ignored the reply');
        $this->assertSame($main['threadLastReplyUser'], $pinned['threadLastReplyUser']);
        $this->assertSame('Rita Reader', $pinned['threadLastReplyUser']);
        $this->assertSame($main['threadParticipants'], $pinned['threadParticipants']);
    }

    #[Test]
    public function the_pinned_list_costs_a_fixed_number_of_queries_for_its_extra_fields(): void
    {
        $this->actingAs($this->sender, 'sanctum');
        foreach (range(1, 12) as $i) {
            DB::table('messages')->insert([
                'conversation_id' => $this->room->id, 'sender_id' => $this->sender->id, 'text' => "pin {$i}",
                'is_pinned' => true, 'pinned_at' => now(), 'pinned_by' => $this->sender->id,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        $list = GetPinnedMessagesQuery::execute(['conversation_id' => $this->room->id]);
        $queries = array_column(DB::getQueryLog(), 'query');
        DB::disableQueryLog();

        $this->assertCount(13, $list);
        $this->assertLessThanOrEqual(16, count($queries), 'The pinned list ran ' . count($queries) . " queries:\n" . implode("\n", $queries));
    }
}
