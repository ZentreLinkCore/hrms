<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Queries\Messages\GetPinnedMessagesQuery;
use App\Queries\Messages\GetThreadRepliesQuery;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * A thread returns its newest 500 replies and the pinned list its newest 100 pins. `has_more` said whether
 * older ones were cut off, but it was computed as `count > 500` on a list already limited to 500: a thread
 * with 501 replies returned 500 and `has_more = false`, and the oldest reply was unreachable without any
 * signal. The limit is now one past the bound, so the flag is true exactly when something was left out.
 */
class ThreadRepliesHasMoreTest extends MessagesFeatureTestCase
{
    private Account $viewer;
    private Account $author;
    private Conversation $room;

    protected function setUp(): void
    {
        parent::setUp();

        $this->viewer = $this->makeAccount();
        $this->author = $this->makeAccount();
        $this->room = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'long-threads'], [$this->viewer->id, $this->author->id]);
    }

    /** @return array<int, int> ids of $count rows inserted in one go, oldest first */
    private function seedRows(int $count, array $extra = []): array
    {
        $rows = [];
        for ($i = 1; $i <= $count; $i++) {
            $rows[] = $extra + [
                'conversation_id' => $this->room->id,
                'sender_id'       => $this->author->id,
                'text'            => "row {$i}",
                'created_at'      => now(),
                'updated_at'      => now(),
            ];
        }
        $ids = [];
        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('messages')->insert($chunk);
        }

        return DB::table('messages')->where('conversation_id', $this->room->id)->where('text', 'like', 'row %')->orderBy('id')->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    private function replies(int $count): array
    {
        $root = $this->makeMessage($this->room, $this->author, 'thread root');
        $ids = $this->seedRows($count, ['reply_to_id' => $root->id]);
        $this->actingAs($this->viewer, 'sanctum');

        return [$root, $ids, GetThreadRepliesQuery::execute(['conversation_id' => $this->room->id, 'root_id' => $root->id])];
    }

    #[Test]
    public function a_thread_with_501_replies_returns_the_newest_500_and_says_there_are_more(): void
    {
        [$root, $ids, $result] = $this->replies(501);

        $returned = array_column($result['replies'], 'id');
        $this->assertCount(500, $returned);
        $this->assertTrue($result['has_more'], '501 replies returned 500 and has_more = false');
        $this->assertSame(array_slice($ids, 1), $returned, 'the newest 500 replies, oldest first');
        $this->assertNotContains($ids[0], $returned);
        $this->assertSame(501, $result['root']['threadCount']);
    }

    #[Test]
    public function a_thread_with_exactly_500_replies_has_nothing_more(): void
    {
        [, $ids, $result] = $this->replies(500);

        $this->assertCount(500, $result['replies']);
        $this->assertFalse($result['has_more']);
        $this->assertSame($ids, array_column($result['replies'], 'id'));
    }

    #[Test]
    public function a_short_thread_has_nothing_more(): void
    {
        [, , $result] = $this->replies(3);

        $this->assertCount(3, $result['replies']);
        $this->assertFalse($result['has_more']);
    }

    #[Test]
    public function more_than_500_replies_across_two_levels_still_say_there_are_more(): void
    {
        $root = $this->makeMessage($this->room, $this->author, 'thread root');
        $firstLevel = $this->seedRows(300, ['reply_to_id' => $root->id]);
        DB::table('messages')->insert(array_map(fn ($i) => [
            'conversation_id' => $this->room->id, 'sender_id' => $this->author->id, 'text' => "second {$i}",
            'reply_to_id' => $firstLevel[0], 'created_at' => now(), 'updated_at' => now(),
        ], range(1, 250)));
        $this->actingAs($this->viewer, 'sanctum');

        $result = GetThreadRepliesQuery::execute(['conversation_id' => $this->room->id, 'root_id' => $root->id]);

        $this->assertCount(500, $result['replies']);
        $this->assertTrue($result['has_more']);
    }

    #[Test]
    public function the_pinned_list_says_when_more_than_100_pins_were_cut_off(): void
    {
        $pin = ['is_pinned' => true, 'pinned_at' => now(), 'pinned_by' => $this->author->id];
        $this->seedRows(101, $pin);
        $this->actingAs($this->viewer, 'sanctum');

        $page = GetPinnedMessagesQuery::page(['conversation_id' => $this->room->id]);

        $this->assertCount(100, $page['messages']);
        $this->assertTrue($page['has_more']);
        // execute() keeps returning the plain list the endpoint already sends.
        $this->assertCount(100, GetPinnedMessagesQuery::execute(['conversation_id' => $this->room->id]));
    }

    #[Test]
    public function exactly_100_pins_have_nothing_more(): void
    {
        $this->seedRows(100, ['is_pinned' => true, 'pinned_at' => now(), 'pinned_by' => $this->author->id]);
        $this->actingAs($this->viewer, 'sanctum');

        $page = GetPinnedMessagesQuery::page(['conversation_id' => $this->room->id]);

        $this->assertCount(100, $page['messages']);
        $this->assertFalse($page['has_more']);
    }

    #[Test]
    public function a_conversation_the_viewer_cannot_see_has_no_pins_and_nothing_more(): void
    {
        $private = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'private-pins'], [$this->author->id]);
        DB::table('messages')->insert(['conversation_id' => $private->id, 'sender_id' => $this->author->id, 'text' => 'secret pin', 'is_pinned' => true, 'pinned_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
        $this->actingAs($this->viewer, 'sanctum');

        $this->assertSame(['messages' => [], 'has_more' => false], GetPinnedMessagesQuery::page(['conversation_id' => $private->id]));
        $this->assertSame([], GetPinnedMessagesQuery::execute(['conversation_id' => $private->id]));
    }
}
