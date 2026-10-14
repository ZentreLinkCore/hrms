<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * The read-state endpoints of the messenger: mark everything read, the unread badge count, and the
 * thread replies endpoint's `has_more` flag.
 */
class ReadStateEndpointsTest extends MessagesFeatureTestCase
{
    private const BASE = '/api/employee/messages';

    private Account $sender;
    private Account $reader;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sender = $this->makeAccount();
        $this->reader = $this->makeAccount();
    }

    private function markAllRead(Account $as)
    {
        return $this->actingAs($as, 'sanctum')->postJson(self::BASE . '/mark-all-read');
    }

    private function unreadCount(Account $as)
    {
        return $this->actingAs($as, 'sanctum')->getJson(self::BASE . '/unread-count');
    }

    private function newestMessageId(Conversation $conversation): int
    {
        return (int) DB::table('messages')->where('conversation_id', $conversation->id)->max('id');
    }

    private function setLastRead(Conversation $conversation, Account $account, int $messageId): void
    {
        DB::table('conversation_members')
            ->where('conversation_id', $conversation->id)
            ->where('account_id', $account->id)
            ->update(['last_read_message_id' => $messageId]);
    }

    // ───────────────────────────── POST /mark-all-read ─────────────────────────────

    #[Test]
    public function mark_all_read_moves_every_joined_conversation_to_its_newest_message(): void
    {
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->sender->id, $this->reader->id]);
        $dm = $this->makeConversation(['type' => 'dm', 'is_private' => true], [$this->sender->id, $this->reader->id]);
        $this->makeMessage($channel, $this->sender, 'one');
        $this->makeMessage($channel, $this->sender, 'two');
        $this->makeMessage($dm, $this->sender, 'psst');

        $this->markAllRead($this->reader)
            ->assertOk()
            ->assertExactJson(['success' => true, 'message' => 'All conversations marked as read']);

        $this->assertSame($this->newestMessageId($channel), $this->lastReadOf($channel, $this->reader));
        $this->assertSame($this->newestMessageId($dm), $this->lastReadOf($dm, $this->reader));
        $this->assertNull($this->lastReadOf($channel, $this->sender), 'only the caller moves');
        $this->unreadCount($this->reader)->assertOk()->assertJson(['unread_count' => 0]);
    }

    #[Test]
    public function mark_all_read_never_moves_a_read_position_backward(): void
    {
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->sender->id, $this->reader->id]);
        $this->makeMessage($channel, $this->sender, 'one');
        $this->makeMessage($channel, $this->sender, 'two');
        $newest = $this->newestMessageId($channel);

        // Stored ahead of the newest message (a position moved by another device: the column only has to name an
        // existing message), and a second channel behind it.
        $elsewhere = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->sender->id]);
        $ahead = (int) $this->makeMessage($elsewhere, $this->sender, 'written later, somewhere else')->id;
        $this->assertGreaterThan($newest, $ahead);
        $this->setLastRead($channel, $this->reader, $ahead);
        $behind = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->sender->id, $this->reader->id]);
        $this->makeMessage($behind, $this->sender, 'x');
        $this->makeMessage($behind, $this->sender, 'y');
        $this->setLastRead($behind, $this->reader, $this->newestMessageId($behind) - 1);

        $this->markAllRead($this->reader)->assertOk();
        $this->assertSame($ahead, $this->lastReadOf($channel, $this->reader), 'a position ahead of the newest message stays where it is');
        $this->assertSame($this->newestMessageId($behind), $this->lastReadOf($behind, $this->reader), 'a position behind moves forward');

        // Repeating it changes nothing.
        $this->markAllRead($this->reader)->assertOk();
        $this->assertSame($ahead, $this->lastReadOf($channel, $this->reader));
    }

    #[Test]
    public function mark_all_read_does_not_make_the_caller_a_member_of_a_public_channel_or_touch_a_private_one(): void
    {
        $publicChannel = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->sender->id]);
        $privateChannel = $this->makeConversation(['type' => 'channel', 'is_private' => true], [$this->sender->id]);
        $this->makeMessage($publicChannel, $this->sender);
        $this->makeMessage($privateChannel, $this->sender);

        $this->markAllRead($this->reader)->assertOk();

        $this->assertSame(0, $this->memberRowCount($publicChannel, $this->reader), 'marking read must not bypass the channel join rule');
        $this->assertSame(0, $this->memberRowCount($privateChannel, $this->reader));
    }

    #[Test]
    public function mark_all_read_creates_the_read_row_of_the_system_channel_only_for_an_active_account(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'type' => 'channel', 'is_private' => false, 'is_system' => true]);
        $this->makeMessage($general, $this->sender, 'welcome');

        $this->markAllRead($this->reader)->assertOk();
        $this->assertSame($this->newestMessageId($general), $this->lastReadOf($general, $this->reader));

        $inactive = $this->makeAccount(['status' => 2]);
        $this->markAllRead($inactive)->assertOk();
        $this->assertSame(0, $this->memberRowCount($general, $inactive), 'an inactive account gets no membership row in the system channel');
    }

    // ───────────────────────────── GET /unread-count ─────────────────────────────

    #[Test]
    public function the_unread_count_adds_up_what_others_wrote_after_the_callers_read_position(): void
    {
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->sender->id, $this->reader->id]);
        $dm = $this->makeConversation(['type' => 'dm', 'is_private' => true], [$this->sender->id, $this->reader->id]);
        $this->makeMessage($channel, $this->sender, 'old');
        $this->setLastRead($channel, $this->reader, $this->newestMessageId($channel));
        $this->makeMessage($channel, $this->sender, 'new 1');
        $this->makeMessage($channel, $this->sender, 'new 2');
        $this->makeMessage($channel, $this->reader, 'my own message is never unread');
        $this->makeMessage($dm, $this->sender, 'dm 1');

        $this->unreadCount($this->reader)
            ->assertOk()
            ->assertExactJson(['success' => true, 'unread_count' => 3, 'data' => ['unread_count' => 3]]);

        // Reading a conversation moves its part of the count.
        $this->actingAs($this->reader, 'sanctum')->postJson(self::BASE . "/conversations/{$dm->id}/read")->assertOk();
        $this->unreadCount($this->reader)->assertOk()->assertJson(['unread_count' => 2]);
    }

    #[Test]
    public function the_unread_count_ignores_conversations_the_caller_has_not_joined_and_is_zero_for_a_newcomer(): void
    {
        $other = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->sender->id]);
        $privateDm = $this->makeConversation(['type' => 'dm', 'is_private' => true], [$this->sender->id]);
        $this->makeMessage($other, $this->sender);
        $this->makeMessage($privateDm, $this->sender);

        $this->unreadCount($this->reader)->assertOk()->assertExactJson(['success' => true, 'unread_count' => 0]);
    }

    #[Test]
    public function the_unread_count_includes_the_system_channel_and_announcements_without_a_membership_row(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'type' => 'channel', 'is_private' => false, 'is_system' => true]);
        $news = $this->makeConversation(['name' => 'Company news', 'type' => 'announcement', 'is_private' => false]);
        $this->makeMessage($general, $this->sender, 'welcome');
        $this->makeMessage($news, $this->sender, 'holiday');

        $this->unreadCount($this->reader)->assertOk()->assertJson(['unread_count' => 2]);
    }

    #[Test]
    public function the_unread_count_hides_manager_only_channels_from_a_regular_employee(): void
    {
        $managers = $this->makeConversation(['name' => 'Managers', 'type' => 'channel', 'is_private' => false, 'role' => 'manager'], [$this->sender->id, $this->reader->id]);
        $this->makeMessage($managers, $this->sender, 'budget');

        $this->unreadCount($this->reader)->assertOk()->assertJson(['unread_count' => 0]);

        $manager = $this->makeAccount(['role_access' => 2]);
        DB::table('conversation_members')->insert(['conversation_id' => $managers->id, 'account_id' => $manager->id, 'created_at' => now(), 'updated_at' => now()]);
        $this->unreadCount($manager)->assertOk()->assertJson(['unread_count' => 1]);
    }

    // ───────────────────────────── GET .../replies ─────────────────────────────

    /** A root message with $direct direct replies, the first of which has $nested replies of its own. */
    private function threadOf(Conversation $conversation, int $direct, int $nested = 0): int
    {
        $rootId = (int) DB::table('messages')->insertGetId([
            'conversation_id' => $conversation->id, 'sender_id' => $this->sender->id, 'text' => 'root',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $rows = [];
        for ($i = 1; $i <= $direct; $i++) {
            $rows[] = ['conversation_id' => $conversation->id, 'sender_id' => $this->sender->id, 'text' => "reply {$i}", 'reply_to_id' => $rootId, 'created_at' => now(), 'updated_at' => now()];
        }
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('messages')->insert($chunk);
        }

        if ($nested > 0) {
            $firstReplyId = (int) DB::table('messages')->where('reply_to_id', $rootId)->min('id');
            $rows = [];
            for ($i = 1; $i <= $nested; $i++) {
                $rows[] = ['conversation_id' => $conversation->id, 'sender_id' => $this->sender->id, 'text' => "nested {$i}", 'reply_to_id' => $firstReplyId, 'created_at' => now(), 'updated_at' => now()];
            }
            DB::table('messages')->insert($rows);
        }

        return $rootId;
    }

    #[Test]
    public function a_short_thread_reports_has_more_false_in_the_replies_response(): void
    {
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->sender->id, $this->reader->id]);
        $rootId = $this->threadOf($channel, 3);

        $response = $this->actingAs($this->reader, 'sanctum')->getJson(self::BASE . "/conversations/{$channel->id}/messages/{$rootId}/replies");

        $response->assertOk();
        $this->assertCount(3, $response->json('data.replies'));
        $this->assertArrayHasKey('has_more', $response->json('data'));
        $this->assertFalse($response->json('data.has_more'));
    }

    #[Test]
    public function a_thread_longer_than_the_replies_limit_reports_has_more_true(): void
    {
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->sender->id, $this->reader->id]);
        // 500 direct replies plus one nested reply: 501 messages hang off the root, one more than a page holds.
        $rootId = $this->threadOf($channel, 500, 1);

        $response = $this->actingAs($this->reader, 'sanctum')->getJson(self::BASE . "/conversations/{$channel->id}/messages/{$rootId}/replies");

        $response->assertOk();
        $this->assertTrue($response->json('data.has_more'), 'the response says there are older replies not returned');
    }

    // ───────────────────────────── GET .../pinned ─────────────────────────────

    private function pinMessages(Conversation $conversation, int $count): void
    {
        $rows = [];
        for ($i = 1; $i <= $count; $i++) {
            $rows[] = [
                'conversation_id' => $conversation->id, 'sender_id' => $this->sender->id, 'text' => "pinned {$i}",
                'is_pinned' => true, 'pinned_at' => now(), 'pinned_by' => $this->sender->id,
                'created_at' => now(), 'updated_at' => now(),
            ];
        }
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('messages')->insert($chunk);
        }
    }

    #[Test]
    public function the_pinned_list_says_whether_older_pins_were_left_out(): void
    {
        $few = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->sender->id, $this->reader->id]);
        $many = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->sender->id, $this->reader->id]);
        $this->pinMessages($few, 3);
        $this->pinMessages($many, 101);

        $short = $this->actingAs($this->reader, 'sanctum')->getJson(self::BASE . "/conversations/{$few->id}/pinned");
        $short->assertOk()->assertJsonCount(3, 'data');
        $this->assertArrayHasKey('has_more', $short->json());
        $this->assertFalse($short->json('has_more'));

        $long = $this->actingAs($this->reader, 'sanctum')->getJson(self::BASE . "/conversations/{$many->id}/pinned");
        $long->assertOk()->assertJsonCount(100, 'data');
        $this->assertTrue($long->json('has_more'), 'the 101st pin is not in the list, and the response says so');
    }
}
