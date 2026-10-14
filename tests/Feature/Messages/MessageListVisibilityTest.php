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
 * Who can read a conversation through the three list queries (GetMessagesQuery, GetThreadRepliesQuery,
 * GetPinnedMessagesQuery): the rule is `Conversation::visibleTo` for all of them, allowed and refused both ways.
 */
class MessageListVisibilityTest extends MessagesFeatureTestCase
{
    private Account $member;
    private Account $outsider;
    private Account $manager;
    private Account $dmPeer;
    private Conversation $private;
    private Conversation $public;
    private Conversation $dm;
    private Conversation $managerOnly;
    private Conversation $announcement;
    /** @var array<string, array{root: int, reply: int, pin: int}> */
    private array $rows = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->member = $this->makeAccount(['role_access' => 3]);
        $this->outsider = $this->makeAccount(['role_access' => 3]);
        $this->manager = $this->makeAccount(['role_access' => 2]);
        $this->dmPeer = $this->makeAccount(['role_access' => 3]);

        $this->private = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'inner-circle'], [$this->member->id]);
        $this->public = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'open-floor'], [$this->member->id]);
        $this->dm = $this->makeConversation(['type' => 'dm', 'is_private' => true, 'name' => 'dm'], [$this->member->id, $this->dmPeer->id]);
        $this->managerOnly = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'role' => 'manager', 'name' => 'managers-only'], [$this->member->id]);
        $this->announcement = $this->makeConversation(['type' => 'announcement', 'is_private' => false, 'name' => 'news'], [$this->member->id]);

        foreach (['private', 'public', 'dm', 'managerOnly', 'announcement'] as $name) {
            $room = $this->{$name};
            $root = $this->makeMessage($room, $this->member, "root of {$name}")->id;
            $reply = (int) DB::table('messages')->insertGetId([
                'conversation_id' => $room->id, 'sender_id' => $this->member->id, 'text' => "reply in {$name}",
                'reply_to_id' => $root, 'created_at' => now(), 'updated_at' => now(),
            ]);
            $pin = (int) DB::table('messages')->insertGetId([
                'conversation_id' => $room->id, 'sender_id' => $this->member->id, 'text' => "pin in {$name}",
                'is_pinned' => true, 'pinned_at' => now(), 'pinned_by' => $this->member->id, 'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->rows[$name] = ['root' => $root, 'reply' => $reply, 'pin' => $pin];
        }
    }

    private function texts(Account $as, string $room): array
    {
        $this->actingAs($as, 'sanctum');

        return array_column(GetMessagesQuery::execute(['conversation_id' => $this->{$room}->id])['messages'], 'text');
    }

    private function thread(Account $as, string $room): array
    {
        $this->actingAs($as, 'sanctum');

        return GetThreadRepliesQuery::execute(['conversation_id' => $this->{$room}->id, 'root_id' => $this->rows[$room]['root']]);
    }

    private function pins(Account $as, string $room): array
    {
        $this->actingAs($as, 'sanctum');

        return array_column(GetPinnedMessagesQuery::execute(['conversation_id' => $this->{$room}->id]), 'text');
    }

    #[Test]
    public function a_member_reads_the_messages_threads_and_pins_of_a_private_channel(): void
    {
        $this->assertSame(['root of private', 'pin in private'], $this->texts($this->member, 'private'));
        $this->assertSame(['reply in private'], array_column($this->thread($this->member, 'private')['replies'], 'text'));
        $this->assertSame(['pin in private'], $this->pins($this->member, 'private'));
    }

    #[Test]
    public function a_non_member_reads_nothing_of_a_private_channel_or_a_dm(): void
    {
        foreach (['private', 'dm'] as $room) {
            $this->assertSame([], $this->texts($this->outsider, $room), "{$room} messages");
            $this->assertNull($this->thread($this->outsider, $room)['root'], "{$room} thread");
            $this->assertSame([], $this->thread($this->outsider, $room)['replies']);
            $this->assertSame([], $this->pins($this->outsider, $room), "{$room} pins");
        }
        $this->assertSame(['root of dm', 'pin in dm'], $this->texts($this->dmPeer, 'dm'), 'the other member of the dm reads it');
    }

    #[Test]
    public function anyone_reads_a_public_channel_and_an_announcement_without_being_a_member(): void
    {
        foreach (['public', 'announcement'] as $room) {
            $this->assertSame(["root of {$room}", "pin in {$room}"], $this->texts($this->outsider, $room));
            $this->assertSame(["reply in {$room}"], array_column($this->thread($this->outsider, $room)['replies'], 'text'));
            $this->assertSame(["pin in {$room}"], $this->pins($this->outsider, $room));
        }
    }

    #[Test]
    public function a_manager_only_channel_is_hidden_from_employees_even_members_and_open_to_managers(): void
    {
        $this->assertSame([], $this->texts($this->member, 'managerOnly'), 'a member with role 3 reads a manager-only channel');
        $this->assertNull($this->thread($this->member, 'managerOnly')['root']);
        $this->assertSame([], $this->pins($this->member, 'managerOnly'));

        $this->assertSame(['root of managerOnly', 'pin in managerOnly'], $this->texts($this->manager, 'managerOnly'));
        $this->assertSame(['pin in managerOnly'], $this->pins($this->manager, 'managerOnly'));
    }

    #[Test]
    public function the_list_shows_roots_not_plain_thread_replies_but_a_broadcast_reply_appears_in_both(): void
    {
        $broadcast = (int) DB::table('messages')->insertGetId([
            'conversation_id' => $this->public->id, 'sender_id' => $this->member->id, 'text' => 'also in channel',
            'reply_to_id' => $this->rows['public']['root'], 'is_thread_broadcast' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $texts = $this->texts($this->outsider, 'public');

        $this->assertNotContains('reply in public', $texts);
        $this->assertContains('also in channel', $texts);
        $this->assertContains($broadcast, array_column($this->thread($this->outsider, 'public')['replies'], 'id'));
    }

    #[Test]
    public function deleted_messages_are_not_listed(): void
    {
        $flagged = $this->makeMessage($this->public, $this->member, 'flagged deleted');
        DB::table('messages')->where('id', $flagged->id)->update(['is_deleted' => true]);
        $this->makeMessage($this->public, $this->member, 'This message was deleted.');
        $this->makeMessage($this->public, $this->member, 'You deleted this message');

        $texts = $this->texts($this->member, 'public');

        $this->assertSame(['root of public', 'pin in public'], $texts);
    }

    #[Test]
    public function a_thread_of_another_conversation_is_not_reachable_through_this_one(): void
    {
        $this->actingAs($this->member, 'sanctum');

        $result = GetThreadRepliesQuery::execute(['conversation_id' => $this->public->id, 'root_id' => $this->rows['private']['root']]);

        $this->assertNull($result['root']);
        $this->assertSame([], $result['replies']);
    }

    #[Test]
    public function without_a_signed_in_user_every_list_is_empty(): void
    {
        $this->app['auth']->forgetGuards();

        $this->assertSame(['messages' => [], 'has_more' => false, 'max_other_read_id' => 0], GetMessagesQuery::execute(['conversation_id' => $this->public->id]));
        $this->assertSame(['root' => null, 'replies' => []], GetThreadRepliesQuery::execute(['conversation_id' => $this->public->id, 'root_id' => $this->rows['public']['root']]));
        $this->assertSame([], GetPinnedMessagesQuery::execute(['conversation_id' => $this->public->id]));
    }
}
