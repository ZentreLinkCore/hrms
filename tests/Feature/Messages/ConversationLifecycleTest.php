<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * A conversation's life from the API: created (a channel with its people, or a direct message), archived,
 * dropped with everything that hangs off it, and its member list read.
 */
class ConversationLifecycleTest extends MessagesFeatureTestCase
{
    use CountsQueries;

    private const BASE = '/api/employee/messages/conversations';

    private Account $ann;
    private Account $bob;
    private Account $carol;

    protected function setUp(): void
    {
        parent::setUp();

        // Keep every conversation id of these tests well above the small ids the default channels use.
        DB::table('conversations')->insert(['id' => 5000, 'name' => 'filler', 'type' => 'channel', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('conversations')->where('id', 5000)->delete();

        $this->ann = $this->makeAccount(['fname' => 'Ann', 'lname' => 'Aaa']);
        $this->bob = $this->makeAccount(['fname' => 'Bob', 'lname' => 'Bbb']);
        $this->carol = $this->makeAccount(['fname' => 'Carol', 'lname' => 'Ccc']);
    }

    private function conversationCount(): int
    {
        return Conversation::count();
    }

    // ───────────────────────────── POST /conversations ─────────────────────────────

    #[Test]
    public function creating_a_channel_writes_the_channel_its_members_and_its_creation_events_together(): void
    {
        $response = $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE, [
            'type'          => 'channel',
            'name'          => '  Project Falcon ',
            'description'   => 'Launch work',
            'recipient_ids' => [$this->bob->id, $this->carol->id],
            'admin_ids'     => [$this->bob->id],
        ]);

        $response->assertOk()->assertJson([
            'success' => true,
            'data'    => [
                'name'               => 'Project Falcon',
                'type'               => 'channel',
                'isDefault'          => false,
                'created_by'         => $this->ann->id,
                'isPrivate'          => false,
                'description'        => 'Launch work',
                'isAdmin'            => true,
                'isCurrentUserAdmin' => true,
            ],
        ]);
        $id = $response->json('data.id');
        $this->assertEqualsCanonicalizing([$this->ann->id, $this->bob->id, $this->carol->id], $response->json('data.memberIds'));
        $this->assertEqualsCanonicalizing([$this->ann->id, $this->bob->id], $response->json('data.adminIds'));

        $channel = Conversation::findOrFail($id);
        $this->assertSame('channel', $channel->type);
        $this->assertSame($this->ann->id, (int) $channel->created_by);
        $this->assertFalse((bool) $channel->is_system);
        $this->assertSame(
            [$this->ann->id => 1, $this->bob->id => 1, $this->carol->id => 0],
            DB::table('conversation_members')->where('conversation_id', $id)->pluck('is_admin', 'account_id')->map(fn ($v) => (int) $v)->all()
        );

        $events = DB::table('messages')->where('conversation_id', $id)->whereNotNull('system_event')->orderBy('id')->pluck('system_event')->map(fn ($e) => json_decode($e, true)['event_type'])->all();
        $this->assertSame(['channel_created', 'member_added'], $events);
        $this->assertSame($response->json('data.lastMessage'), DB::table('messages')->where('conversation_id', $id)->orderByDesc('id')->value('text'));
    }

    #[Test]
    public function a_private_channel_can_be_created_and_gets_the_private_label(): void
    {
        $this->actingAs($this->ann, 'sanctum')
            ->postJson(self::BASE, ['type' => 'channel', 'name' => 'Skunkworks', 'is_private' => true])
            ->assertOk()
            ->assertJson(['data' => ['isPrivate' => true, 'jobTitle' => 'Private Channel']]);

        $this->assertTrue((bool) Conversation::where('name', 'Skunkworks')->value('is_private'));
    }

    #[Test]
    public function a_failure_while_creating_a_channel_leaves_no_channel_and_no_members_behind(): void
    {
        // The channel row is inserted first and the members after it, inside one transaction.
        Conversation::created(function () {
            throw new \RuntimeException('simulated failure after the channel row was written');
        });
        $before = $this->conversationCount();

        $this->actingAs($this->ann, 'sanctum')
            ->postJson(self::BASE, ['type' => 'channel', 'name' => 'Ghost channel', 'recipient_ids' => [$this->bob->id]])
            ->assertStatus(500);

        $this->assertSame($before, $this->conversationCount());
        $this->assertSame(0, Conversation::where('name', 'Ghost channel')->count());
        $this->assertSame(0, DB::table('conversation_members')->where('account_id', $this->bob->id)->count());
        $this->assertSame(0, DB::table('messages')->whereNotNull('system_event')->count());
    }

    #[Test]
    public function a_direct_message_with_yourself_is_refused_with_a_422_and_writes_nothing(): void
    {
        $before = $this->conversationCount();

        foreach ([['recipient_id' => $this->ann->id], ['type' => 'direct', 'recipient_id' => $this->ann->id]] as $payload) {
            $this->actingAs($this->ann, 'sanctum')
                ->postJson(self::BASE, $payload)
                ->assertStatus(422)
                ->assertExactJson(['success' => false, 'message' => 'You cannot start a direct message with yourself.']);
        }

        $this->assertSame($before, $this->conversationCount());
        $this->assertSame(0, DB::table('conversation_members')->where('account_id', $this->ann->id)->count());
    }

    #[Test]
    public function a_direct_message_is_created_once_and_found_again(): void
    {
        $first = $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE, ['recipient_id' => $this->bob->id]);

        $first->assertOk()->assertJson([
            'success' => true,
            'data'    => [
                'name'            => 'Bob Bbb',
                'type'            => 'dm',
                'other_user_id'   => $this->bob->id,
                'other_user_name' => 'Bob Bbb',
                'lastMessage'     => 'No messages yet',
            ],
        ]);
        $id = $first->json('data.id');
        $this->assertEqualsCanonicalizing([$this->ann->id, $this->bob->id], DB::table('conversation_members')->where('conversation_id', $id)->pluck('account_id')->map(fn ($v) => (int) $v)->all());
        $this->assertSame('dm', Conversation::find($id)->type);

        // Asking again, from either side, answers the same conversation.
        $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE, ['recipient_id' => $this->bob->id])->assertOk()->assertJsonPath('data.id', $id);
        $this->actingAs($this->bob, 'sanctum')->postJson(self::BASE, ['recipient_id' => $this->ann->id])->assertOk()->assertJsonPath('data.id', $id);
        $this->assertSame(1, Conversation::where('type', 'dm')->count());
    }

    #[Test]
    public function a_direct_message_needs_a_recipient_and_the_recipient_must_exist(): void
    {
        $before = $this->conversationCount();

        $this->actingAs($this->ann, 'sanctum')
            ->postJson(self::BASE, ['type' => 'dm'])
            ->assertStatus(400)
            ->assertExactJson(['success' => false, 'message' => 'Recipient ID is required']);

        $this->actingAs($this->ann, 'sanctum')
            ->postJson(self::BASE, ['recipient_id' => 987654])
            ->assertStatus(404)
            ->assertExactJson(['success' => false, 'message' => 'Recipient not found']);

        $this->assertSame($before, $this->conversationCount());
    }

    #[Test]
    public function creating_a_channel_validates_its_fields_and_the_people_named(): void
    {
        $before = $this->conversationCount();

        $this->actingAs($this->ann, 'sanctum')
            ->postJson(self::BASE, ['type' => 'channel', 'name' => str_repeat('n', 256)])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name']);

        $this->actingAs($this->ann, 'sanctum')
            ->postJson(self::BASE, ['type' => 'channel', 'name' => 'Falcon', 'recipient_ids' => [$this->bob->id, 987654]])
            ->assertStatus(422)
            ->assertJsonPath('errors.recipient_ids.0', 'Some of the selected people do not exist.');

        $this->assertSame($before, $this->conversationCount());
    }

    #[Test]
    public function the_default_channel_names_are_reserved_whatever_the_case_or_spacing(): void
    {
        $before = $this->conversationCount();

        foreach (['General', 'general', '  GENERAL  ', 'Company Announcements', 'company announcements', 'Company  Announcements'] as $name) {
            $this->actingAs($this->ann, 'sanctum')
                ->postJson(self::BASE, ['type' => 'channel', 'name' => $name])
                ->assertStatus(422)
                ->assertJsonValidationErrors(['name']);
        }

        $this->assertSame($before, $this->conversationCount(), 'no channel with a reserved name is written');
    }

    #[Test]
    public function a_name_that_only_resembles_a_reserved_one_is_accepted(): void
    {
        foreach (['General Chat', 'Generally', 'Company News'] as $name) {
            $this->actingAs($this->ann, 'sanctum')
                ->postJson(self::BASE, ['type' => 'channel', 'name' => $name])
                ->assertOk()
                ->assertJsonPath('data.name', $name);
        }
    }

    #[Test]
    public function the_system_general_channel_is_not_affected_by_the_reserved_name_rule(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'type' => 'channel', 'is_system' => true]);
        $admin = $this->makeAccount(['role_access' => 1]);

        // An administrator may still edit the system channel; its own name is not "taken".
        $this->actingAs($admin, 'sanctum')
            ->putJson(self::BASE . "/{$general->id}", ['name' => 'General', 'description' => 'Company-wide'])
            ->assertOk()
            ->assertJsonPath('data.description', 'Company-wide');
    }

    #[Test]
    public function a_channel_cannot_be_renamed_to_a_reserved_name(): void
    {
        $channel = $this->makeConversation(['name' => 'Project Falcon', 'type' => 'channel', 'created_by' => $this->ann->id], [$this->ann->id]);

        $this->actingAs($this->ann, 'sanctum')
            ->putJson(self::BASE . "/{$channel->id}", ['name' => 'general'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name']);

        $this->assertSame('Project Falcon', Conversation::find($channel->id)->name);
    }

    #[Test]
    public function the_responses_make_no_claim_that_anyone_is_online(): void
    {
        $channel = $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE, ['type' => 'channel', 'name' => 'Falcon', 'recipient_ids' => [$this->bob->id]]);
        $dm = $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE, ['recipient_id' => $this->carol->id]);
        $recipients = $this->actingAs($this->ann, 'sanctum')->getJson('/api/employee/messages/recipients');
        $members = $this->actingAs($this->ann, 'sanctum')->getJson(self::BASE . '/' . $channel->json('data.id') . '/members');

        $this->assertArrayNotHasKey('online', $channel->json('data'));
        $this->assertArrayNotHasKey('online', $dm->json('data'));

        $colleagues = collect($recipients->json('data'))->reject(fn ($r) => $r['isChannel'] ?? false);
        $this->assertGreaterThanOrEqual(2, $colleagues->count());
        foreach ($colleagues as $colleague) {
            $this->assertArrayNotHasKey('online', $colleague);
        }

        $listed = $members->json('data.members');
        $this->assertCount(2, $listed);
        foreach ($listed as $member) {
            $this->assertArrayNotHasKey('online', $member);
        }
    }

    // ───────────────────────────── POST /conversations/{id}/archive ─────────────────────────────

    #[Test]
    public function either_person_of_a_direct_message_can_archive_and_unarchive_it_but_a_stranger_cannot(): void
    {
        $dm = $this->makeConversation(['name' => 'dm', 'type' => 'dm', 'is_private' => true, 'created_by' => $this->ann->id], [$this->ann->id, $this->bob->id]);

        $this->actingAs($this->bob, 'sanctum')->postJson(self::BASE . "/{$dm->id}/archive")
            ->assertOk()
            ->assertJson(['success' => true, 'message' => 'Conversation has been archived.', 'is_archived' => true, 'data' => ['id' => $dm->id, 'isArchived' => true]]);
        $this->assertTrue((bool) Conversation::find($dm->id)->is_archived);

        $this->actingAs($this->carol, 'sanctum')->postJson(self::BASE . "/{$dm->id}/archive")
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => 'Permission denied.']);
        $this->assertTrue((bool) Conversation::find($dm->id)->is_archived, 'a stranger changed nothing');

        $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE . "/{$dm->id}/archive")
            ->assertOk()
            ->assertJson(['message' => 'Conversation has been unarchived.', 'is_archived' => false]);
        $this->assertSame(0, DB::table('messages')->where('conversation_id', $dm->id)->count(), 'archiving a DM writes no event');
    }

    #[Test]
    public function only_the_lead_admin_can_archive_a_channel_and_each_change_is_recorded(): void
    {
        $channel = $this->makeConversation(['name' => 'Project Falcon', 'type' => 'channel', 'created_by' => $this->ann->id], [$this->ann->id, $this->bob->id]);
        DB::table('conversation_members')->where('conversation_id', $channel->id)->where('account_id', $this->bob->id)->update(['is_admin' => 1]);

        $this->actingAs($this->bob, 'sanctum')->postJson(self::BASE . "/{$channel->id}/archive")
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => 'Permission denied. Only the Lead Admin can archive or unarchive this channel.']);
        $this->assertFalse((bool) Conversation::find($channel->id)->is_archived);

        $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE . "/{$channel->id}/archive")
            ->assertOk()
            ->assertJson(['success' => true, 'message' => 'Channel #Project Falcon has been archived.', 'is_archived' => true]);
        $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE . "/{$channel->id}/archive")
            ->assertOk()
            ->assertJson(['message' => 'Channel #Project Falcon has been unarchived.', 'is_archived' => false]);

        $events = DB::table('messages')->where('conversation_id', $channel->id)->whereNotNull('system_event')->orderBy('id')->pluck('system_event')->map(fn ($e) => json_decode($e, true)['event_type'])->all();
        $this->assertSame(['channel_archived', 'channel_unarchived'], $events);
    }

    #[Test]
    public function a_default_company_channel_cannot_be_archived(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'type' => 'channel', 'is_system' => true]);
        $legacy = $this->makeConversation(['name' => 'Legacy default', 'type' => 'channel', 'created_by' => null]);

        foreach ([$general, $legacy] as $default) {
            $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE . "/{$default->id}/archive")
                ->assertStatus(400)
                ->assertExactJson(['success' => false, 'message' => 'Default company channels cannot be archived.']);
            $this->assertFalse((bool) Conversation::find($default->id)->is_archived);
        }

        $this->actingAs($this->ann, 'sanctum')->postJson(self::BASE . '/987654/archive')->assertStatus(404);
    }

    // ───────────────────────────── DELETE /conversations/{id} ─────────────────────────────

    /** A channel with messages, a reaction, an attachment and the rows that hang off the channel itself. */
    private function channelWithDependants(string $name): Conversation
    {
        $channel = $this->makeConversation(['name' => $name, 'type' => 'channel', 'created_by' => $this->ann->id], [$this->ann->id, $this->bob->id]);
        $first = $this->makeMessage($channel, $this->ann, 'first');
        $this->makeMessage($channel, $this->bob, 'second');
        DB::table('messages')->insert(['conversation_id' => $channel->id, 'sender_id' => $this->bob->id, 'text' => 'a reply', 'reply_to_id' => $first->id, 'created_at' => now(), 'updated_at' => now()]);

        DB::table('message_reactions')->insert(['message_id' => $first->id, 'account_id' => $this->bob->id, 'emoji' => '👍', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('message_attachments')->insert(['message_id' => $first->id, 'name' => 'plan.pdf', 'size' => '1 KB', 'type' => 'pdf', 'path' => "storage/messages/{$name}-plan.pdf", 'created_at' => now(), 'updated_at' => now()]);
        DB::table('channel_section_items')->insert(['channel_section_id' => 1, 'conversation_id' => $channel->id, 'sort_order' => 0, 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('channel_join_requests')->insert(['conversation_id' => $channel->id, 'account_id' => $this->carol->id, 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()]);
        DB::table('custom_mentions')->insert(['conversation_id' => $channel->id, 'name' => 'leads', 'user_ids' => json_encode([$this->ann->id]), 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);

        return $channel;
    }

    /** Row counts of everything that belongs to the channel. */
    private function dependantCounts(Conversation $channel): array
    {
        $messageIds = DB::table('messages')->where('conversation_id', $channel->id)->pluck('id');

        return [
            'conversation' => Conversation::whereKey($channel->id)->count(),
            'messages'     => $messageIds->count(),
            'members'      => DB::table('conversation_members')->where('conversation_id', $channel->id)->count(),
            'reactions'    => DB::table('message_reactions')->whereIn('message_id', $messageIds)->count(),
            'attachments'  => DB::table('message_attachments')->whereIn('message_id', $messageIds)->count(),
            'sections'     => DB::table('channel_section_items')->where('conversation_id', $channel->id)->count(),
            'requests'     => DB::table('channel_join_requests')->where('conversation_id', $channel->id)->count(),
            'mentions'     => DB::table('custom_mentions')->where('conversation_id', $channel->id)->count(),
        ];
    }

    #[Test]
    public function dropping_a_channel_removes_its_messages_reactions_attachments_and_everything_that_hangs_off_it(): void
    {
        $doomed = $this->channelWithDependants('Doomed');
        $kept = $this->channelWithDependants('Kept');
        $keptBefore = $this->dependantCounts($kept);
        $this->assertSame(['conversation' => 1, 'messages' => 3, 'members' => 2, 'reactions' => 1, 'attachments' => 1, 'sections' => 1, 'requests' => 1, 'mentions' => 1], $this->dependantCounts($doomed));

        $this->actingAs($this->ann, 'sanctum')->deleteJson(self::BASE . "/{$doomed->id}")
            ->assertOk()
            ->assertExactJson([
                'success'   => true,
                'message'   => 'Channel #Doomed and its messages have been dropped and removed from the database.',
                'droppedId' => $doomed->id,
            ]);

        $this->assertSame(['conversation' => 0, 'messages' => 0, 'members' => 0, 'reactions' => 0, 'attachments' => 0, 'sections' => 0, 'requests' => 0, 'mentions' => 0], $this->dependantCounts($doomed));
        $this->assertSame($keptBefore, $this->dependantCounts($kept), 'another channel is untouched');
    }

    #[Test]
    public function dropping_a_channel_does_not_look_up_the_schema_for_each_chunk_of_messages(): void
    {
        $channel = $this->channelWithDependants('Introspected');
        $rows = [];
        for ($i = 0; $i < 1100; $i++) {
            $rows[] = ['conversation_id' => $channel->id, 'sender_id' => $this->ann->id, 'text' => "m{$i}", 'created_at' => now(), 'updated_at' => now()];
        }
        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('messages')->insert($chunk);
        }

        $queries = $this->captureQueries(fn () => $this->actingAs($this->ann, 'sanctum')->deleteJson(self::BASE . "/{$channel->id}")->assertOk());

        $schemaLookups = array_values(array_filter($queries, fn (string $sql) => stripos($sql, 'information_schema') !== false));
        $this->assertSame([], $schemaLookups, 'the reaction and attachment tables are part of the schema: they are deleted from without asking whether they exist');
        $this->assertSame(0, DB::table('message_reactions')->count());
        $this->assertSame(0, DB::table('message_attachments')->count());
    }

    #[Test]
    public function a_channel_with_more_messages_than_one_chunk_is_dropped_completely(): void
    {
        $channel = $this->makeConversation(['name' => 'Long channel', 'type' => 'channel', 'created_by' => $this->ann->id], [$this->ann->id]);
        $rows = [];
        for ($i = 0; $i < 1100; $i++) {
            $rows[] = ['conversation_id' => $channel->id, 'sender_id' => $this->ann->id, 'text' => "m{$i}", 'created_at' => now(), 'updated_at' => now()];
        }
        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('messages')->insert($chunk);
        }

        $this->actingAs($this->ann, 'sanctum')->deleteJson(self::BASE . "/{$channel->id}")->assertOk();

        $this->assertSame(0, DB::table('messages')->where('conversation_id', $channel->id)->count());
        $this->assertFalse(Conversation::whereKey($channel->id)->exists());
    }

    #[Test]
    public function only_a_channel_admin_or_an_administrator_can_drop_a_channel_and_default_channels_never(): void
    {
        $channel = $this->channelWithDependants('Guarded');
        $before = $this->dependantCounts($channel);

        // A plain member, and a manager (role_access 2) who is not an admin of this channel.
        $manager = $this->makeAccount(['role_access' => 2]);
        foreach ([$this->bob, $manager] as $notAllowed) {
            $this->actingAs($notAllowed, 'sanctum')->deleteJson(self::BASE . "/{$channel->id}")
                ->assertStatus(403)
                ->assertExactJson(['success' => false, 'message' => 'Permission denied. Only a channel admin can drop this channel.']);
        }
        $this->assertSame($before, $this->dependantCounts($channel));

        $general = $this->makeConversation(['name' => 'General', 'type' => 'channel', 'is_system' => true]);
        $this->actingAs($this->makeAccount(['role_access' => 1]), 'sanctum')->deleteJson(self::BASE . "/{$general->id}")
            ->assertStatus(400)
            ->assertExactJson(['success' => false, 'message' => 'Default company channels cannot be dropped.']);
        $this->assertTrue(Conversation::whereKey($general->id)->exists());

        $this->actingAs($this->ann, 'sanctum')->deleteJson(self::BASE . '/987654')->assertStatus(404);

        // A co-admin and an administrator can.
        DB::table('conversation_members')->where('conversation_id', $channel->id)->where('account_id', $this->bob->id)->update(['is_admin' => 1]);
        $this->actingAs($this->bob, 'sanctum')->deleteJson(self::BASE . "/{$channel->id}")->assertOk();
        $this->assertSame(0, Conversation::whereKey($channel->id)->count());

        $other = $this->channelWithDependants('Second');
        $this->actingAs($this->makeAccount(['role_access' => 1]), 'sanctum')->deleteJson(self::BASE . "/{$other->id}")->assertOk();
        $this->assertSame(0, Conversation::whereKey($other->id)->count());
    }

    // ───────────────────────────── GET /conversations/{id}/members ─────────────────────────────

    private function channelWithFourMembers(): Conversation
    {
        $dave = $this->makeAccount(['fname' => 'Dave', 'lname' => 'Ddd']);
        $channel = $this->makeConversation(
            ['name' => 'Project Falcon', 'type' => 'channel', 'is_private' => false, 'created_by' => $this->ann->id],
            [$this->ann->id, $this->bob->id, $this->carol->id, $dave->id]
        );
        DB::table('conversation_members')->where('conversation_id', $channel->id)->where('account_id', $this->bob->id)->update(['is_admin' => 1]);

        return $channel;
    }

    #[Test]
    public function the_member_list_puts_the_caller_first_then_admins_then_the_rest_with_their_roles(): void
    {
        $channel = $this->channelWithFourMembers();

        $response = $this->actingAs($this->carol, 'sanctum')->getJson(self::BASE . "/{$channel->id}/members");

        $response->assertOk()->assertJson([
            'success' => true,
            'data'    => [
                'conversationId'     => $channel->id,
                'conversationName'   => 'Project Falcon',
                'conversationType'   => 'channel',
                'isCurrentUserAdmin' => false,
                'page'               => 1,
                'hasMore'            => false,
                'has_more'           => false,
                'totalMembers'       => 4,
            ],
        ]);

        $members = collect($response->json('data.members'));
        $this->assertSame([$this->carol->id, $this->ann->id, $this->bob->id], $members->take(3)->pluck('id')->all());
        $this->assertSame(
            ['Member', 'Lead Admin', 'Co-Admin', 'Member'],
            $members->pluck('role')->all()
        );
        $this->assertSame([true, false, false, false], $members->pluck('isCurrentUser')->all());
        $this->assertSame([false, true, true, false], $members->pluck('isAdmin')->all());
        $this->assertSame([false, true, false, false], $members->pluck('isCreator')->all());
        $this->assertSame([false, false, true, false], $members->pluck('isCoAdmin')->all());
    }

    #[Test]
    public function the_creator_and_a_co_admin_are_told_they_are_admins_and_the_list_pages(): void
    {
        $channel = $this->channelWithFourMembers();

        $this->actingAs($this->ann, 'sanctum')->getJson(self::BASE . "/{$channel->id}/members")->assertOk()->assertJsonPath('data.isCurrentUserAdmin', true);
        $this->actingAs($this->bob, 'sanctum')->getJson(self::BASE . "/{$channel->id}/members")->assertOk()->assertJsonPath('data.isCurrentUserAdmin', true);

        $page2 = $this->actingAs($this->ann, 'sanctum')->getJson(self::BASE . "/{$channel->id}/members?limit=3&page=2");
        $page2->assertOk()->assertJson(['data' => ['page' => 2, 'limit' => 3, 'hasMore' => false, 'totalMembers' => 4]]);
        $this->assertCount(1, $page2->json('data.members'));

        $page1 = $this->actingAs($this->ann, 'sanctum')->getJson(self::BASE . "/{$channel->id}/members?per_page=3");
        $this->assertCount(3, $page1->json('data.members'));
        $page1->assertJsonPath('data.hasMore', true);
    }

    #[Test]
    public function the_member_list_can_be_searched_by_name(): void
    {
        $channel = $this->channelWithFourMembers();

        $found = $this->actingAs($this->ann, 'sanctum')->getJson(self::BASE . "/{$channel->id}/members?search=Ccc");

        $found->assertOk()->assertJsonPath('data.totalMembers', 1);
        $this->assertSame([$this->carol->id], collect($found->json('data.members'))->pluck('id')->all());
    }

    #[Test]
    public function the_system_channel_answers_a_head_count_instead_of_a_member_list(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'type' => 'channel', 'is_private' => false, 'is_system' => true]);
        $this->makeAccount(['status' => 2]);

        $response = $this->actingAs($this->ann, 'sanctum')->getJson(self::BASE . "/{$general->id}/members");

        $response->assertOk()->assertJson([
            'success'      => true,
            'is_system'    => true,
            'member_count' => 3,
            'members'      => [],
            'data'         => ['isSystemChannel' => true, 'totalMembers' => 3, 'member_count' => 3, 'members' => [], 'isCurrentUserAdmin' => false],
            'message'      => 'General is a company-wide channel. All active employees have access.',
        ]);
    }

    #[Test]
    public function a_private_conversation_member_list_is_a_404_for_an_outsider(): void
    {
        $dm = $this->makeConversation(['name' => 'dm', 'type' => 'dm', 'is_private' => true], [$this->ann->id, $this->bob->id]);

        $this->actingAs($this->carol, 'sanctum')->getJson(self::BASE . "/{$dm->id}/members")
            ->assertStatus(404)
            ->assertExactJson(['success' => false, 'message' => 'Conversation not found']);
    }
}
