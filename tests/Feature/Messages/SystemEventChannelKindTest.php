<?php

namespace Tests\Feature\Messages;

use App\Actions\Messages\RecordSystemEventAction;
use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * Which channels record membership events ("X joined #ops"): the system / default channels and the
 * announcement channel do not, every other channel does. The decision comes from the conversation's
 * is_system flag and its type, never from its id or its name.
 */
class SystemEventChannelKindTest extends MessagesFeatureTestCase
{
    private const MEMBERSHIP_EVENTS = ['member_added', 'member_joined', 'member_left', 'member_removed'];

    private Account $actor;
    private Account $target;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->makeAccount();
        $this->target = $this->makeAccount();
    }

    public static function membershipEvents(): array
    {
        return array_combine(self::MEMBERSHIP_EVENTS, array_map(fn ($e) => [$e], self::MEMBERSHIP_EVENTS));
    }

    private function record(Conversation $conversation, string $eventType)
    {
        return RecordSystemEventAction::execute([
            'conversation_id' => $conversation->id,
            'event_type'      => $eventType,
            'actor_id'        => $this->actor->id,
            'target_user_ids' => [$this->target->id],
            'metadata'        => ['old_name' => 'a', 'new_name' => 'b'],
        ]);
    }

    private function eventRows(Conversation $conversation): int
    {
        return Message::where('conversation_id', $conversation->id)->whereNotNull('system_event')->count();
    }

    #[Test]
    #[DataProvider('membershipEvents')]
    public function a_flagged_default_channel_records_no_membership_event(string $eventType): void
    {
        // A channel master created once, without a creator, as the keyed back-fill flags it.
        $general = $this->makeConversation(['name' => 'HR Department Support', 'type' => 'channel', 'is_private' => false, 'is_system' => true, 'created_by' => null]);

        $this->assertNull($this->record($general, $eventType));
        $this->assertSame(0, $this->eventRows($general));
    }

    #[Test]
    public function a_flagged_default_channel_still_records_its_other_events(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'type' => 'channel', 'is_private' => false, 'is_system' => true, 'created_by' => null]);

        $this->assertInstanceOf(Message::class, $this->record($general, 'channel_renamed'));
        $this->assertSame(1, $this->eventRows($general));
    }

    #[Test]
    #[DataProvider('membershipEvents')]
    public function a_user_created_channel_with_a_default_like_name_records_membership_events(string $eventType): void
    {
        $channel = $this->makeConversation(['name' => 'General', 'type' => 'channel', 'is_private' => false, 'is_system' => false, 'created_by' => $this->actor->id]);

        $this->assertInstanceOf(Message::class, $this->record($channel, $eventType));
        $this->assertSame(1, $this->eventRows($channel));
    }

    #[Test]
    #[DataProvider('membershipEvents')]
    public function a_user_created_channel_that_has_the_id_one_records_membership_events(string $eventType): void
    {
        // The id never identifies a system channel: on a database whose first channel is a user's own, it
        // is an ordinary channel.
        DB::table('conversations')->where('id', 1)->delete();
        DB::table('conversations')->insert([
            'id' => 1, 'name' => 'ops', 'type' => 'channel', 'is_private' => false, 'is_system' => false,
            'created_by' => $this->actor->id, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $channel = Conversation::findOrFail(1);

        $this->assertInstanceOf(Message::class, $this->record($channel, $eventType));
        $this->assertSame(1, $this->eventRows($channel));
    }

    #[Test]
    #[DataProvider('membershipEvents')]
    public function the_announcement_channel_records_no_membership_event_whether_or_not_it_is_flagged(string $eventType): void
    {
        foreach ([false, true] as $flagged) {
            $announcements = $this->makeConversation([
                'name' => 'Company Announcements', 'type' => 'announcement', 'is_private' => false,
                'is_system' => $flagged, 'created_by' => null,
            ]);

            $this->assertNull($this->record($announcements, $eventType), 'is_system = ' . var_export($flagged, true));
            $this->assertSame(0, $this->eventRows($announcements));
        }
    }

    #[Test]
    public function the_announcement_channel_still_records_its_other_events(): void
    {
        $announcements = $this->makeConversation([
            'name' => 'Company Announcements', 'type' => 'announcement', 'is_private' => false, 'is_system' => false, 'created_by' => null,
        ]);

        $this->assertInstanceOf(Message::class, $this->record($announcements, 'message_pinned'));
        $this->assertSame(1, $this->eventRows($announcements));
    }
}
