<?php

namespace Tests\Feature\Messages;

use App\Models\Conversation;
use PHPUnit\Framework\Attributes\Test;

/**
 * Master had no `is_system` flag: its default channels were created once, without a creator, by
 * `GetConversationsQuery::initializeDefaultConversations` (General came with this branch's seeder).
 * The clients now rely on `is_system` alone, so the migration that adds the flag must also flag those
 * legacy channels, found by name, type and "no creator" and never by id, and must leave every
 * channel a user made alone, whatever it is called.
 *
 * A company announcement is not a system conversation (spec AC-67 / AC-73), so it stays unflagged.
 */
class SystemChannelBackfillMigrationTest extends MessagesFeatureTestCase
{
    private const MIGRATION = 'database/migrations/alters/messages/2026_09_29_000001_add_is_system_to_conversations_table.php';

    private const LEGACY_CHANNELS = [
        'General',
        'HR Department Support',
        'Timekeeping & Attendance',
        'Payroll & Benefits Support',
        'Management Board Discussions',
    ];

    /** The migration's data step on a database where the column was just added (every row false). */
    private function runBackfill(): void
    {
        $migration = require base_path(self::MIGRATION);
        $migration->up();
    }

    private function legacy(string $name, string $type = 'channel', array $extra = []): Conversation
    {
        return Conversation::create($extra + ['name' => $name, 'type' => $type, 'created_by' => null, 'is_system' => false]);
    }

    private function flag(Conversation $conversation): bool
    {
        return (bool) $conversation->fresh()->is_system;
    }

    #[Test]
    public function the_legacy_default_channels_are_flagged_and_nothing_else_is(): void
    {
        $owner = $this->makeAccount();

        $legacy = [];
        foreach (self::LEGACY_CHANNELS as $name) {
            $legacy[$name] = $this->legacy($name);
        }
        $announcements = $this->legacy('Company Announcements', 'announcement');
        $manager = $this->legacy('Management Board Discussions', 'channel', ['role' => 'manager', 'name' => 'Management Board Discussions ']);

        // Same names, but a user made them: never system channels.
        $userMade = [];
        foreach (['general', 'HR Department Support', 'Payroll & Benefits Support'] as $name) {
            $userMade[] = $this->legacy($name, 'channel', ['created_by' => $owner->id]);
        }
        // Not a legacy default: no creator, but not one of the master channels, and a direct message.
        $other = $this->legacy('Random');
        $dm = $this->legacy('General', 'dm');

        $this->runBackfill();

        foreach ($legacy as $name => $conversation) {
            $this->assertTrue($this->flag($conversation), "legacy channel {$name}");
        }
        $this->assertTrue($this->flag($manager), 'a legacy name with stray spaces and the manager role');
        $this->assertFalse($this->flag($announcements), 'a company announcement is not a system conversation (AC-67)');
        foreach ($userMade as $conversation) {
            $this->assertFalse($this->flag($conversation), "user-made channel {$conversation->name}");
        }
        $this->assertFalse($this->flag($other), 'a channel with no creator that master never seeded');
        $this->assertFalse($this->flag($dm), 'a direct message called General');

        // Running it again changes nothing.
        $this->runBackfill();
        $this->assertTrue($this->flag($legacy['HR Department Support']));
        $this->assertFalse($this->flag($userMade[1]));
    }
}
