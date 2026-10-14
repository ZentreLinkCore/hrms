<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * Code review finding #8: adding members, removing them, changing roles and dropping a conversation only
 * checked "creator or co-admin", never the conversation type, so the creator of a direct message could add
 * a third person who then read the history, or drop the DM and delete both people's messages.
 */
class DmMembershipGuardTest extends MessagesFeatureTestCase
{
    private const BASE = '/api/employee/messages/conversations';
    private const CHANNELS_ONLY = 'This is only available for channels.';

    private Account $ann;   // creator of the DM
    private Account $bob;
    private Account $carol; // the third person who must not get in

    private Conversation $dm;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ann = $this->makeAccount();
        $this->bob = $this->makeAccount();
        $this->carol = $this->makeAccount();

        $this->dm = $this->makeConversation(['name' => 'dm-ann-bob', 'type' => 'dm', 'is_private' => true, 'created_by' => $this->ann->id], [$this->ann->id, $this->bob->id]);
        $this->makeMessage($this->dm, $this->ann, 'for Bob only');
        $this->makeMessage($this->dm, $this->bob, 'for Ann only');
    }

    private function refusedForChannelsOnly($response): void
    {
        $response->assertStatus(403)->assertExactJson(['success' => false, 'message' => self::CHANNELS_ONLY]);
    }

    private function assertDmUntouched(): void
    {
        $this->assertSame(2, DB::table('conversation_members')->where('conversation_id', $this->dm->id)->count(), 'the DM keeps exactly its two people');
        $this->assertSame(0, $this->memberRowCount($this->dm, $this->carol));
        $this->assertSame(2, DB::table('messages')->where('conversation_id', $this->dm->id)->count(), 'the DM history survives');
        $this->assertTrue(Conversation::whereKey($this->dm->id)->exists());
        $this->assertSame(0, (int) DB::table('conversation_members')->where('conversation_id', $this->dm->id)->where('is_admin', 1)->count());
    }

    #[Test]
    public function test_finding_8_the_dm_creator_cannot_add_a_third_person(): void
    {
        $response = $this->actingAs($this->ann, 'sanctum')
            ->postJson(self::BASE . "/{$this->dm->id}/members", ['member_ids' => [$this->carol->id]]);

        $this->refusedForChannelsOnly($response);
        $this->assertDmUntouched();

        // Carol still cannot read the history: the endpoint answers 404 for a conversation she may not see.
        $this->actingAs($this->carol, 'sanctum')
            ->getJson(self::BASE . "/{$this->dm->id}/messages")
            ->assertStatus(404)
            ->assertExactJson(['success' => false, 'message' => 'Conversation not found']);
    }

    #[Test]
    public function test_finding_8_the_dm_creator_cannot_remove_the_other_person_or_change_a_role(): void
    {
        $this->refusedForChannelsOnly(
            $this->actingAs($this->ann, 'sanctum')->deleteJson(self::BASE . "/{$this->dm->id}/members/{$this->bob->id}")
        );
        $this->refusedForChannelsOnly(
            $this->actingAs($this->ann, 'sanctum')->putJson(self::BASE . "/{$this->dm->id}/members/{$this->bob->id}/role", ['is_admin' => true])
        );
        $this->refusedForChannelsOnly(
            $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE . "/{$this->dm->id}/members/{$this->bob->id}/role", ['role' => 'admin'])
        );

        // The other person is no safer from the second participant.
        $this->refusedForChannelsOnly(
            $this->actingAs($this->bob, 'sanctum')->deleteJson(self::BASE . "/{$this->dm->id}/members/{$this->ann->id}")
        );

        $this->assertDmUntouched();
    }

    #[Test]
    public function test_finding_8_the_dm_creator_cannot_drop_the_dm_and_its_history_survives(): void
    {
        $response = $this->actingAs($this->ann, 'sanctum')->deleteJson(self::BASE . "/{$this->dm->id}");

        $this->refusedForChannelsOnly($response);
        $this->assertDmUntouched();

        // Bob can still read what was said.
        $history = $this->actingAs($this->bob, 'sanctum')->getJson(self::BASE . "/{$this->dm->id}/messages");
        $history->assertOk()->assertJson(['success' => true]);
        $this->assertSame(['for Bob only', 'for Ann only'], collect($history->json('data'))->pluck('text')->all());
    }

    #[Test]
    public function test_finding_8_an_announcement_refuses_member_and_drop_calls_too(): void
    {
        $announcement = $this->makeConversation(
            ['name' => 'Company news', 'type' => 'announcement', 'created_by' => $this->ann->id],
            [$this->ann->id, $this->bob->id]
        );
        $this->makeMessage($announcement, $this->ann, 'Holiday on Monday');

        $this->refusedForChannelsOnly(
            $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE . "/{$announcement->id}/members", ['member_ids' => [$this->carol->id]])
        );
        $this->refusedForChannelsOnly($this->actingAs($this->ann, 'sanctum')->deleteJson(self::BASE . "/{$announcement->id}"));

        $this->assertSame(0, $this->memberRowCount($announcement, $this->carol));
        $this->assertTrue(Conversation::whereKey($announcement->id)->exists());
        $this->assertSame(1, DB::table('messages')->where('conversation_id', $announcement->id)->count());
    }

    #[Test]
    public function test_finding_8_a_channel_creator_can_still_add_remove_promote_and_drop(): void
    {
        $channel = $this->makeConversation(
            ['name' => 'Project Falcon', 'type' => 'channel', 'is_private' => false, 'created_by' => $this->ann->id],
            [$this->ann->id, $this->bob->id]
        );
        $this->makeMessage($channel, $this->ann, 'kick-off');

        // Add.
        $this->actingAs($this->ann, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/members", ['member_ids' => [$this->carol->id]])
            ->assertOk()
            ->assertExactJson(['success' => true, 'message' => 'Members added successfully.']);
        $this->assertSame(1, $this->memberRowCount($channel, $this->carol));

        // Role change.
        $this->actingAs($this->ann, 'sanctum')
            ->putJson(self::BASE . "/{$channel->id}/members/{$this->bob->id}/role", ['is_admin' => true])
            ->assertOk()
            ->assertJson(['success' => true, 'data' => ['memberId' => $this->bob->id, 'isAdmin' => true, 'role' => 'Co-Admin']]);
        $this->assertSame(1, (int) DB::table('conversation_members')->where('conversation_id', $channel->id)->where('account_id', $this->bob->id)->value('is_admin'));

        // Remove.
        $this->actingAs($this->ann, 'sanctum')
            ->deleteJson(self::BASE . "/{$channel->id}/members/{$this->carol->id}")
            ->assertOk()
            ->assertJson(['success' => true, 'message' => 'Member removed successfully.', 'removedMemberId' => $this->carol->id]);
        $this->assertSame(0, $this->memberRowCount($channel, $this->carol));

        // Drop.
        $this->actingAs($this->ann, 'sanctum')
            ->deleteJson(self::BASE . "/{$channel->id}")
            ->assertOk()
            ->assertJson(['success' => true, 'droppedId' => $channel->id]);
        $this->assertFalse(Conversation::whereKey($channel->id)->exists());
        $this->assertSame(0, DB::table('messages')->where('conversation_id', $channel->id)->count());
        $this->assertSame(0, DB::table('conversation_members')->where('conversation_id', $channel->id)->count());
    }

    #[Test]
    public function test_finding_8_a_channel_still_refuses_a_non_admin(): void
    {
        $channel = $this->makeConversation(
            ['name' => 'Project Falcon', 'type' => 'channel', 'created_by' => $this->ann->id],
            [$this->ann->id, $this->bob->id]
        );

        $this->actingAs($this->bob, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/members", ['member_ids' => [$this->carol->id]])
            ->assertStatus(403)
            ->assertJson(['success' => false]);
        $this->actingAs($this->bob, 'sanctum')->deleteJson(self::BASE . "/{$channel->id}")->assertStatus(403);

        $this->assertSame(0, $this->memberRowCount($channel, $this->carol));
        $this->assertTrue(Conversation::whereKey($channel->id)->exists());
    }
}
