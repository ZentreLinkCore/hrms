<?php

namespace Tests\Feature\Messages;

use App\Models\Conversation;
use Database\Seeders\ConversationSeeder;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * The default channels are seeded by `ConversationSeeder` on a fresh database and flagged by the
 * `is_system` migration on a database that already had them. Both must end in the same state, and
 * re-seeding must never overwrite what an admin edited.
 *
 * Spec AC-67 / AC-73: only General (`is_system`) is joined implicitly by an active account. A
 * company announcement is a normal, non-system conversation: reading it never creates a member row.
 */
class ConversationSeederTest extends MessagesFeatureTestCase
{
    private const MIGRATION = 'database/migrations/alters/messages/2026_09_29_000001_add_is_system_to_conversations_table.php';

    private function general(): Conversation
    {
        return Conversation::where('name', 'General')->where('type', 'channel')->firstOrFail();
    }

    private function announcements(): Conversation
    {
        return Conversation::where('name', 'Company Announcements')->where('type', 'announcement')->firstOrFail();
    }

    /** @return array<string, bool> is_system of the two default conversations, by name */
    private function systemFlags(): array
    {
        return [
            'General'               => (bool) $this->general()->is_system,
            'Company Announcements' => (bool) $this->announcements()->is_system,
        ];
    }

    private function read($user, Conversation $conversation)
    {
        return $this->actingAs($user, 'sanctum')->postJson("/api/employee/messages/conversations/{$conversation->id}/read");
    }

    #[Test]
    public function the_seeder_flags_general_as_a_system_channel_and_the_announcements_as_a_normal_one(): void
    {
        $this->seed(ConversationSeeder::class);

        $this->assertSame(['General' => true, 'Company Announcements' => false], $this->systemFlags());
    }

    #[Test]
    public function seeding_twice_keeps_one_row_each_and_does_not_reset_what_an_admin_edited(): void
    {
        $admin = $this->makeAccount();
        $this->seed(ConversationSeeder::class);

        $this->general()->update([
            'description' => 'Edited by HR',
            'is_archived' => true,
            'status'      => 0,
            'created_by'  => $admin->id,
            'is_system'   => false,
        ]);
        $this->announcements()->update([
            'description' => 'Announcements edited by HR',
            'is_archived' => true,
            'status'      => 0,
            'created_by'  => $admin->id,
            'is_system'   => true,
        ]);

        $this->seed(ConversationSeeder::class);

        $this->assertSame(1, Conversation::where('name', 'General')->where('type', 'channel')->count());
        $this->assertSame(1, Conversation::where('name', 'Company Announcements')->where('type', 'announcement')->count());

        $general = $this->general();
        $this->assertSame('Edited by HR', $general->description);
        $this->assertTrue($general->is_archived);
        $this->assertSame(0, (int) $general->status);
        $this->assertSame($admin->id, (int) $general->created_by);
        $this->assertFalse($general->is_system);

        $announcements = $this->announcements();
        $this->assertSame('Announcements edited by HR', $announcements->description);
        $this->assertTrue($announcements->is_archived);
        $this->assertSame(0, (int) $announcements->status);
        $this->assertSame($admin->id, (int) $announcements->created_by);
        $this->assertTrue($announcements->is_system);
    }

    #[Test]
    public function a_seeded_database_and_a_migrated_database_flag_the_same_conversations(): void
    {
        // Seeded: a fresh database.
        $this->seed(ConversationSeeder::class);
        $seeded = $this->systemFlags();

        // Migrated: a database that had both conversations before the column existed (every row
        // starts at false), plus a user-made channel that happens to be called "general".
        $owner = $this->makeAccount();
        Conversation::query()->update(['is_system' => false]);
        $userMade = Conversation::create(['name' => 'general', 'type' => 'channel', 'created_by' => $owner->id, 'is_system' => false]);

        $migration = require base_path(self::MIGRATION);
        $migration->up();

        $this->assertSame($seeded, $this->systemFlags(), 'The migration back-fill and the seeder disagree.');
        $this->assertFalse((bool) $userMade->fresh()->is_system, 'A channel a user created is never a system channel.');
    }

    #[Test]
    public function reading_the_seeded_announcements_stores_nothing_for_a_non_member_while_general_adds_the_row(): void
    {
        $this->seed(ConversationSeeder::class);
        $announcements = $this->announcements();
        $general = $this->general();
        $sender = $this->makeAccount();
        $reader = $this->makeAccount(['status' => 1]);
        $this->makeMessage($announcements, $sender, 'Holiday on Monday');
        $this->makeMessage($announcements, $sender, 'Payroll moves to Friday');
        $this->makeMessage($general, $sender, 'Hello everyone');

        // AC-67: an announcement is not a system conversation, so a read never makes the caller a member.
        $this->read($reader, $announcements)
            ->assertOk()
            ->assertJson(['success' => true, 'unread_count' => 0, 'read_id' => 0, 'last_read_id' => 0, 'remaining_unread' => 0]);
        $this->assertSame(0, $this->memberRowCount($announcements, $reader));

        // General is the one conversation an active account joins by reading.
        $this->read($reader, $general)->assertOk();
        $this->assertSame(1, $this->memberRowCount($general, $reader));
        $this->assertSame(
            (int) DB::table('messages')->where('conversation_id', $general->id)->max('id'),
            $this->lastReadOf($general, $reader)
        );
    }
}
