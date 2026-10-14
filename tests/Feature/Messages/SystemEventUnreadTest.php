<?php

namespace Tests\Feature\Messages;

use App\Actions\Messages\CalculateMemberUnreadCountsAction;
use App\Actions\Messages\RecordSystemEventAction;
use App\Events\Messages\UnreadCountUpdated;
use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * The sidebar event a system event ("X was added to #ops") sends to each member.
 *
 *  - the unread count is the member's real count (the client treats it as absolute, so a hard-coded 1
 *    silently reset a member with 5 unread messages to 1);
 *  - a manager-only channel never sends it to a member who may not see the channel.
 */
class SystemEventUnreadTest extends MessagesFeatureTestCase
{
    use CountsQueries;

    private const BASE = '/api/employee/messages/conversations';

    /** @var array<int, UnreadCountUpdated> UnreadCountUpdated events by recipient */
    private array $unread = [];

    protected function setUp(): void
    {
        parent::setUp();

        Event::listen(UnreadCountUpdated::class, function (UnreadCountUpdated $event) {
            $this->unread[$event->userId] = $event;
        });
    }

    private function accountWithRole(int $roleAccess): Account
    {
        return $this->makeAccount(['role_access' => $roleAccess]);
    }

    #[Test]
    public function a_member_with_five_unread_messages_is_told_six_after_a_member_is_added(): void
    {
        $lead = $this->makeAccount();
        $busy = $this->makeAccount();      // never read anything: 5 unread
        $caughtUp = $this->makeAccount();  // has read everything
        $newcomer = $this->makeAccount();
        $channel = $this->makeConversation(
            ['name' => 'ops', 'type' => 'channel', 'is_private' => false, 'created_by' => $lead->id],
            [$lead->id, $busy->id, $caughtUp->id]
        );
        $last = null;
        for ($i = 1; $i <= 5; $i++) {
            $last = $this->makeMessage($channel, $lead, "update {$i}");
        }
        DB::table('conversation_members')->where('conversation_id', $channel->id)->where('account_id', $caughtUp->id)
            ->update(['last_read_message_id' => $last->id]);

        $this->actingAs($lead, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/members", ['member_ids' => [$newcomer->id]])
            ->assertOk();

        // The system event is the 6th message of the channel for Bob, the 1st for the member who had caught up.
        $this->assertSame(6, $this->unread[$busy->id]->unreadCount, 'the real count, not 1');
        $this->assertSame(1, $this->unread[$caughtUp->id]->unreadCount);

        // The actor reads their own event: nothing unread, shown as sent by them.
        $this->assertSame(0, $this->unread[$lead->id]->unreadCount);
        $this->assertTrue($this->unread[$lead->id]->lastMessageSent);
        $this->assertFalse($this->unread[$busy->id]->lastMessageSent);

        // The new member's count is the one the conversation list would show for them.
        $stored = CalculateMemberUnreadCountsAction::execute(['conversation_id' => $channel->id, 'account_ids' => [$newcomer->id]]);
        $this->assertSame($stored[$newcomer->id], $this->unread[$newcomer->id]->unreadCount);

        foreach ([$busy, $caughtUp, $lead] as $member) {
            $this->assertSame($channel->id, $this->unread[$member->id]->conversationId);
            $this->assertStringContainsString('added to #ops', $this->unread[$member->id]->lastMessage);
        }
    }

    #[Test]
    public function every_member_gets_their_own_count_for_any_event_type_from_one_grouped_query(): void
    {
        $lead = $this->makeAccount();
        $members = [];
        for ($i = 0; $i < 6; $i++) {
            $members[] = $this->makeAccount();
        }
        $channel = $this->makeConversation(
            ['name' => 'ops', 'type' => 'channel', 'is_private' => false, 'created_by' => $lead->id],
            array_merge([$lead->id], array_map(fn ($m) => $m->id, $members))
        );
        $messages = [];
        for ($i = 1; $i <= 4; $i++) {
            $messages[] = $this->makeMessage($channel, $lead, "note {$i}");
        }
        // member 0 read nothing, member 1 read two, member 2 read all four
        DB::table('conversation_members')->where('conversation_id', $channel->id)->where('account_id', $members[1]->id)
            ->update(['last_read_message_id' => $messages[1]->id]);
        DB::table('conversation_members')->where('conversation_id', $channel->id)->where('account_id', $members[2]->id)
            ->update(['last_read_message_id' => $messages[3]->id]);

        $queries = $this->captureQueries(function () use ($channel, $lead) {
            RecordSystemEventAction::execute([
                'conversation_id' => $channel->id,
                'event_type'      => 'channel_renamed',
                'actor_id'        => $lead->id,
                'metadata'        => ['old_name' => 'ops', 'new_name' => 'operations'],
            ]);
        });

        $this->assertSame(5, $this->unread[$members[0]->id]->unreadCount);
        $this->assertSame(3, $this->unread[$members[1]->id]->unreadCount);
        $this->assertSame(1, $this->unread[$members[2]->id]->unreadCount);
        $this->assertSame(5, $this->unread[$members[5]->id]->unreadCount);

        // One grouped read of the unread counts, however many members there are.
        $grouped = array_filter($queries, fn ($sql) => stripos($sql, 'COUNT(um.id)') !== false || stripos($sql, 'count(`um`.`id`)') !== false);
        $this->assertCount(1, $grouped, 'the unread counts come from a single grouped query');
    }

    #[Test]
    public function a_removed_member_is_told_about_the_event_with_nothing_unread(): void
    {
        $lead = $this->makeAccount();
        $removed = $this->makeAccount();
        $channel = $this->makeConversation(
            ['name' => 'ops', 'type' => 'channel', 'is_private' => false, 'created_by' => $lead->id],
            [$lead->id]
        );
        $this->makeMessage($channel, $lead, 'before');

        RecordSystemEventAction::execute([
            'conversation_id' => $channel->id,
            'event_type'      => 'member_removed',
            'actor_id'        => $lead->id,
            'target_user_ids' => [$removed->id],
        ]);

        $this->assertArrayHasKey($removed->id, $this->unread);
        $this->assertSame(0, $this->unread[$removed->id]->unreadCount, 'a person who is no longer a member has nothing unread');
    }

    // ───────────────────── a manager-only channel stays inside role_access 1, 2, 7 ─────────────────────

    #[Test]
    public function a_system_event_in_a_manager_only_channel_never_reaches_a_member_who_cannot_see_it(): void
    {
        $manager = $this->accountWithRole(2);
        $intruder = $this->accountWithRole(3); // a membership row that predates the visibility rule
        $channel = $this->makeConversation(
            ['name' => 'leadership', 'type' => 'channel', 'is_private' => false, 'role' => 'manager', 'created_by' => $manager->id],
            [$manager->id, $intruder->id]
        );
        $this->makeMessage($channel, $manager, 'Confidential: layoff list ready');

        $message = RecordSystemEventAction::execute([
            'conversation_id' => $channel->id,
            'event_type'      => 'channel_renamed',
            'actor_id'        => $manager->id,
            'metadata'        => ['old_name' => 'leadership', 'new_name' => 'leaders'],
        ]);

        $this->assertInstanceOf(Message::class, $message, 'the event itself is still recorded');
        $this->assertArrayNotHasKey($intruder->id, $this->unread, 'no UnreadCountUpdated for a member who may not see the channel');
        $this->assertArrayHasKey($manager->id, $this->unread);
    }

    public static function managerRoleAccess(): array
    {
        return ['manager (1)' => [1], 'role_access 2' => [2], 'role_access 7' => [7]];
    }

    #[Test]
    #[DataProvider('managerRoleAccess')]
    public function a_manager_hr_or_admin_member_of_a_manager_only_channel_still_gets_the_event(int $roleAccess): void
    {
        $actor = $this->accountWithRole(1);
        $reader = $this->accountWithRole($roleAccess);
        $channel = $this->makeConversation(
            ['name' => 'leadership', 'type' => 'channel', 'is_private' => false, 'role' => 'manager', 'created_by' => $actor->id],
            [$actor->id, $reader->id]
        );

        RecordSystemEventAction::execute([
            'conversation_id' => $channel->id,
            'event_type'      => 'channel_renamed',
            'actor_id'        => $actor->id,
            'metadata'        => ['old_name' => 'leadership', 'new_name' => 'leaders'],
        ]);

        $this->assertArrayHasKey($reader->id, $this->unread);
        $this->assertSame(1, $this->unread[$reader->id]->unreadCount);
    }

    #[Test]
    public function a_target_who_cannot_see_a_manager_only_channel_is_not_notified_either(): void
    {
        $manager = $this->accountWithRole(2);
        $employee = $this->accountWithRole(3);
        $channel = $this->makeConversation(
            ['name' => 'leadership', 'type' => 'channel', 'is_private' => false, 'role' => 'manager', 'created_by' => $manager->id],
            [$manager->id]
        );

        RecordSystemEventAction::execute([
            'conversation_id' => $channel->id,
            'event_type'      => 'member_added',
            'actor_id'        => $manager->id,
            'target_user_ids' => [$employee->id],
        ]);

        $this->assertArrayNotHasKey($employee->id, $this->unread);
    }

    #[Test]
    public function an_ordinary_channel_notifies_every_member_whatever_their_role_access(): void
    {
        $lead = $this->accountWithRole(3);
        $other = $this->accountWithRole(3);
        $channel = $this->makeConversation(
            ['name' => 'ops', 'type' => 'channel', 'is_private' => false, 'created_by' => $lead->id],
            [$lead->id, $other->id]
        );

        RecordSystemEventAction::execute([
            'conversation_id' => $channel->id,
            'event_type'      => 'channel_renamed',
            'actor_id'        => $lead->id,
            'metadata'        => ['old_name' => 'ops', 'new_name' => 'operations'],
        ]);

        $this->assertArrayHasKey($other->id, $this->unread);
        $this->assertArrayHasKey($lead->id, $this->unread);
    }
}
