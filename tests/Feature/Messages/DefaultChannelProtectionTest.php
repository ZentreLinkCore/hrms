<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * The default company channels are told apart by the `is_system` flag alone, never by their id or their
 * name. On a database that predates the flag, the migration's back-fill flags the legacy default channels
 * (by type, name and "no creator"); a channel a user made is an ordinary channel whatever its id or name.
 */
class DefaultChannelProtectionTest extends MessagesFeatureTestCase
{
    private const BASE = '/api/employee/messages/conversations';
    private const MIGRATION = 'database/migrations/alters/messages/2026_09_29_000001_add_is_system_to_conversations_table.php';

    private Account $ann;   // an ordinary employee, creator of the user-made channels
    private Account $admin; // role_access 1

    protected function setUp(): void
    {
        parent::setUp();

        $this->ann = $this->makeAccount();
        $this->admin = $this->makeAccount(['role_access' => 1]);
    }

    /** A channel as a migrated legacy database has it before the back-fill: no creator, flag false. */
    private function legacyChannel(string $name, string $type = 'channel'): Conversation
    {
        return Conversation::create(['name' => $name, 'type' => $type, 'created_by' => null, 'is_system' => false]);
    }

    private function runBackfill(): void
    {
        $migration = require base_path(self::MIGRATION);
        $migration->up();
    }

    /** A channel a user made, optionally with a chosen id (the ids the old code treated as default channels). */
    private function userChannel(string $name, ?int $id = null): Conversation
    {
        if ($id === null) {
            return $this->makeConversation(['name' => $name, 'type' => 'channel', 'is_private' => false, 'created_by' => $this->ann->id], [$this->ann->id]);
        }

        DB::table('conversations')->insert([
            'id' => $id, 'name' => $name, 'type' => 'channel', 'is_private' => false, 'created_by' => $this->ann->id,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('conversation_members')->insert(['conversation_id' => $id, 'account_id' => $this->ann->id, 'created_at' => now(), 'updated_at' => now()]);

        return Conversation::findOrFail($id);
    }

    #[Test]
    public function a_back_filled_legacy_default_channel_is_refused_update_archive_and_drop(): void
    {
        $hr = $this->legacyChannel('HR Department Support');
        $this->runBackfill();
        $this->assertTrue((bool) $hr->fresh()->is_system, 'the back-fill flagged it');

        $this->actingAs($this->ann, 'sanctum')->putJson(self::BASE . "/{$hr->id}", ['description' => 'mine now'])
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => 'Default system channels can only be modified by system administrators.']);

        $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE . "/{$hr->id}/archive")
            ->assertStatus(400)
            ->assertExactJson(['success' => false, 'message' => 'Default company channels cannot be archived.']);

        $this->actingAs($this->admin, 'sanctum')->deleteJson(self::BASE . "/{$hr->id}")
            ->assertStatus(400)
            ->assertExactJson(['success' => false, 'message' => 'Default company channels cannot be dropped.']);

        $this->assertTrue(Conversation::whereKey($hr->id)->exists());
        $this->assertFalse((bool) $hr->fresh()->is_archived);

        // A system administrator may still edit its details, and the member list is the head count of a system channel.
        $this->actingAs($this->admin, 'sanctum')->putJson(self::BASE . "/{$hr->id}", ['description' => 'Official HR desk'])
            ->assertOk()
            ->assertJsonPath('data.description', 'Official HR desk');
        $this->actingAs($this->ann, 'sanctum')->getJson(self::BASE . "/{$hr->id}/members")
            ->assertOk()
            ->assertJsonPath('is_system', true)
            ->assertJsonPath('members', []);
    }

    #[Test]
    public function a_channel_a_user_made_is_ordinary_even_with_a_default_like_name(): void
    {
        $this->legacyChannel('General');
        $this->runBackfill();

        foreach (['General', 'HR Department Support', 'Payroll & Benefits Support'] as $name) {
            $channel = $this->userChannel($name);
            $this->assertFalse((bool) $channel->fresh()->is_system, "{$name}: made by a user, so not flagged");

            $this->actingAs($this->ann, 'sanctum')->putJson(self::BASE . "/{$channel->id}", ['description' => 'Our own channel'])
                ->assertOk()
                ->assertJsonPath('data.description', 'Our own channel');

            $members = $this->actingAs($this->ann, 'sanctum')->getJson(self::BASE . "/{$channel->id}/members")->assertOk();
            $this->assertArrayNotHasKey('is_system', $members->json(), "{$name}: it has a member list, not a head count");
            $members->assertJsonPath('data.isCurrentUserAdmin', true);

            $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE . "/{$channel->id}/archive")->assertOk()->assertJsonPath('is_archived', true);
            $this->actingAs($this->ann, 'sanctum')->deleteJson(self::BASE . "/{$channel->id}")->assertOk()->assertJsonPath('droppedId', $channel->id);
            $this->assertFalse(Conversation::whereKey($channel->id)->exists());
        }
    }

    #[Test]
    public function a_channel_a_user_made_is_ordinary_whatever_its_id(): void
    {
        // Ids 1 and 6 were the "default channel" ids of the old code: a user made these, so they are ordinary.
        $first = $this->userChannel('Falcon', 1);
        $sixth = $this->userChannel('Eagle', 6);

        $this->actingAs($this->ann, 'sanctum')->putJson(self::BASE . "/{$first->id}", ['description' => 'Launch work'])
            ->assertOk()
            ->assertJsonPath('data.description', 'Launch work');
        $this->actingAs($this->ann, 'sanctum')->getJson(self::BASE . "/{$first->id}/members")->assertOk()->assertJsonPath('data.isCurrentUserAdmin', true);

        $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE . "/{$sixth->id}/archive")->assertOk()->assertJsonPath('is_archived', true);
        $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE . "/{$sixth->id}/archive")->assertOk()->assertJsonPath('is_archived', false);

        $this->actingAs($this->ann, 'sanctum')->deleteJson(self::BASE . "/{$first->id}")->assertOk();
        $this->assertFalse(Conversation::whereKey($first->id)->exists());
    }

    #[Test]
    public function the_company_announcements_conversation_keeps_its_protection(): void
    {
        $news = $this->legacyChannel('Company Announcements', 'announcement');
        $this->runBackfill();
        $this->assertFalse((bool) $news->fresh()->is_system, 'an announcement is not a system conversation');

        // Channels only: the announcement can be neither edited nor dropped through the channel endpoints...
        $this->actingAs($this->admin, 'sanctum')->putJson(self::BASE . "/{$news->id}", ['name' => 'Renamed'])
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => 'This is only available for channels.']);
        $this->actingAs($this->admin, 'sanctum')->deleteJson(self::BASE . "/{$news->id}")
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => 'This is only available for channels.']);

        // ...and, with no creator, it cannot be archived.
        $this->actingAs($this->admin, 'sanctum')->postJson(self::BASE . "/{$news->id}/archive")
            ->assertStatus(400)
            ->assertExactJson(['success' => false, 'message' => 'Default company channels cannot be archived.']);

        $this->assertSame('Company Announcements', $news->fresh()->name);
        $this->assertFalse((bool) $news->fresh()->is_archived);
    }
}
