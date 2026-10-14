<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Queries\Messages\GetMessagesQuery;
use App\Queries\Messages\GetPinnedMessagesQuery;
use App\Queries\Messages\GetThreadRepliesQuery;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * A reply points at its parent by `reply_to_id`. The send path now refuses a parent in another
 * conversation, but rows stored before that check (and rows written by hand) may point anywhere, and the
 * read side loaded the parent and counted replies by id alone:
 *
 *  - Carol's row in her own room whose `reply_to_id` named a message of a private channel she is not in
 *    showed her that message's text and author as `replyTo`;
 *  - a member of the secret channel saw `threadCount`, `threadLastReplyUser` and `threadParticipants`
 *    counted from Carol's row on the secret message.
 *
 * Both directions must stay closed whatever the stored `reply_to_id` is.
 */
class LegacyReplyScopeTest extends MessagesFeatureTestCase
{
    private const SECRET_TEXT = 'salary of Dave is 90k';

    private Account $alice;
    private Account $carol;
    private Account $dave;
    private Conversation $secretRoom;
    private Conversation $carolRoom;
    private int $secretMessageId;
    private int $crossReplyId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->alice = $this->makeAccount(['fname' => 'Alice', 'lname' => 'Alpha']);
        $this->carol = $this->makeAccount(['fname' => 'Carol', 'lname' => 'Gamma']);
        $this->dave = $this->makeAccount(['fname' => 'Dave', 'lname' => 'Delta']);

        $this->secretRoom = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'secret-room'], [$this->alice->id, $this->dave->id]);
        $this->carolRoom = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'carol-room'], [$this->carol->id]);

        $this->secretMessageId = $this->makeMessage($this->secretRoom, $this->alice, self::SECRET_TEXT)->id;
        // Written straight into the table: the handler would refuse this parent.
        $this->crossReplyId = $this->insertRow($this->carolRoom, $this->carol, 'my own message', [
            'reply_to_id' => $this->secretMessageId,
            'is_thread_broadcast' => true,
        ]);
    }

    private function insertRow(Conversation $room, Account $sender, string $text, array $extra = []): int
    {
        return (int) DB::table('messages')->insertGetId($extra + [
            'conversation_id' => $room->id,
            'sender_id'       => $sender->id,
            'text'            => $text,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);
    }

    private function listAs(Account $viewer, Conversation $room): array
    {
        $this->actingAs($viewer, 'sanctum');

        return collect(GetMessagesQuery::execute(['conversation_id' => $room->id])['messages'])->keyBy('id')->all();
    }

    #[Test]
    public function a_parent_in_another_conversation_is_not_shown_to_the_reader_of_the_reply(): void
    {
        $row = $this->listAs($this->carol, $this->carolRoom)[$this->crossReplyId];

        $this->assertNull($row['replyTo'], 'replyTo carried the text and sender of a message Carol cannot read');
        $this->assertNull($row['replyToIsRoot']);
        $this->assertStringNotContainsString(self::SECRET_TEXT, json_encode($row));
        $this->assertStringNotContainsString('Alice Alpha', json_encode($row));
    }

    #[Test]
    public function a_reply_in_another_conversation_is_not_counted_on_the_secret_message(): void
    {
        $secret = $this->listAs($this->alice, $this->secretRoom)[$this->secretMessageId];

        $this->assertSame(0, $secret['threadCount']);
        $this->assertNull($secret['threadLastReplyUser']);
        $this->assertNull($secret['threadLastReplyAt']);
        $this->assertSame([], $secret['threadParticipants']);
        $this->assertStringNotContainsString('Carol', json_encode($secret));
    }

    #[Test]
    public function the_thread_view_of_a_row_with_a_foreign_parent_shows_no_parent(): void
    {
        $this->actingAs($this->carol, 'sanctum');

        $result = GetThreadRepliesQuery::execute(['conversation_id' => $this->carolRoom->id, 'root_id' => $this->crossReplyId]);

        $this->assertSame($this->crossReplyId, $result['root']['id']);
        $this->assertNull($result['root']['replyTo']);
        $this->assertStringNotContainsString(self::SECRET_TEXT, json_encode($result));
    }

    #[Test]
    public function the_secret_threads_own_replies_ignore_a_reply_counted_from_another_room(): void
    {
        $sameRoomReply = $this->insertRow($this->secretRoom, $this->dave, 'agreed', ['reply_to_id' => $this->secretMessageId]);
        $this->actingAs($this->alice, 'sanctum');

        $result = GetThreadRepliesQuery::execute(['conversation_id' => $this->secretRoom->id, 'root_id' => $this->secretMessageId]);

        $this->assertSame([$sameRoomReply], array_column($result['replies'], 'id'));
        $this->assertSame(1, $result['root']['threadCount'], 'only the reply of the same conversation counts');
        $this->assertSame('Dave Delta', $result['root']['threadLastReplyUser']);
    }

    #[Test]
    public function a_pinned_row_with_a_foreign_parent_shows_no_parent(): void
    {
        DB::table('messages')->where('id', $this->crossReplyId)->update(['is_pinned' => true, 'pinned_at' => now(), 'pinned_by' => $this->carol->id]);
        $this->actingAs($this->carol, 'sanctum');

        $pinned = GetPinnedMessagesQuery::execute(['conversation_id' => $this->carolRoom->id]);

        $this->assertCount(1, $pinned);
        $this->assertNull($pinned[0]['replyTo']);
        $this->assertStringNotContainsString(self::SECRET_TEXT, json_encode($pinned));
    }

    #[Test]
    public function a_reply_to_a_message_of_the_same_conversation_still_quotes_its_parent(): void
    {
        $quoted = $this->insertRow($this->carolRoom, $this->carol, 'quoted text');
        $reply = $this->insertRow($this->carolRoom, $this->carol, 'the answer', ['reply_to_id' => $quoted, 'is_thread_broadcast' => true]);

        $row = $this->listAs($this->carol, $this->carolRoom)[$reply];

        $this->assertSame($quoted, $row['replyTo']['id']);
        $this->assertSame('quoted text', $row['replyTo']['text']);
        $this->assertSame('You', $row['replyTo']['sender']);
        $this->assertTrue($row['replyToIsRoot']);
    }
}
