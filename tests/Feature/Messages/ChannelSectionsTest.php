<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * Sidebar sections ("channel sections") are personal: each endpoint reads and writes only the caller's own,
 * and saving a NEW section under a name the caller already uses is refused instead of replacing that
 * section's channels.
 */
class ChannelSectionsTest extends MessagesFeatureTestCase
{
    private const URL = '/api/employee/messages/channel-sections';

    private Account $ann;
    private Account $bob;
    private Conversation $a;
    private Conversation $b;
    private Conversation $c;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ann = $this->makeAccount();
        $this->bob = $this->makeAccount();
        $this->a = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'a']);
        $this->b = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'b']);
        $this->c = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'c']);
    }

    private function save(Account $as, array $payload)
    {
        return $this->actingAs($as, 'sanctum')->postJson(self::URL, $payload);
    }

    /** @return array<int, array> the sections the account's own GET returns */
    private function sectionsOf(Account $account): array
    {
        return $this->actingAs($account, 'sanctum')->getJson(self::URL)->assertOk()->json('data');
    }

    /** @return array<int, int> active conversation ids of a section row */
    private function itemsOf(int|string $sectionId): array
    {
        return DB::table('channel_section_items')
            ->where('channel_section_id', $sectionId)
            ->where('status', 1)
            ->orderBy('sort_order')
            ->pluck('conversation_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    private function sectionCount(Account $account, string $name): int
    {
        return DB::table('channel_sections')->where('account_id', $account->id)->where('name', $name)->where('status', 1)->count();
    }

    #[Test]
    public function a_new_section_is_created_with_its_channels(): void
    {
        $response = $this->save($this->ann, ['name' => 'Ops', 'icon' => 'folder', 'conversation_ids' => [$this->a->id, $this->b->id]]);

        $response->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.name', 'Ops');
        $this->assertSame([$this->a->id, $this->b->id], $response->json('data.conversation_ids'));
        $this->assertSame([$this->a->id, $this->b->id], $this->itemsOf($response->json('data.id')));
    }

    #[Test]
    public function a_new_section_with_a_name_already_in_use_is_refused_and_leaves_the_existing_one_alone(): void
    {
        $first = $this->save($this->ann, ['name' => 'Ops', 'conversation_ids' => [$this->a->id, $this->b->id]])->assertOk();
        $sectionId = $first->json('data.id');

        $this->save($this->ann, ['name' => 'Ops', 'conversation_ids' => [$this->c->id]])
            ->assertStatus(409)
            ->assertJson(['success' => false]);
        $this->save($this->ann, ['name' => 'ops', 'conversation_ids' => [$this->c->id]])->assertStatus(409);

        $this->assertSame(1, $this->sectionCount($this->ann, 'Ops'), 'no second section appeared');
        $this->assertSame([$this->a->id, $this->b->id], $this->itemsOf($sectionId), 'the channels of the existing section were not replaced');
        $this->assertSame(0, DB::table('channel_section_items')->where('conversation_id', $this->c->id)->count());
    }

    #[Test]
    public function an_existing_section_is_updated_by_its_id_and_renamed_by_its_original_name(): void
    {
        $created = $this->save($this->ann, ['name' => 'Ops', 'conversation_ids' => [$this->a->id]])->assertOk();
        $sectionId = $created->json('data.id');

        $this->save($this->ann, ['id' => $sectionId, 'name' => 'Ops', 'conversation_ids' => [$this->a->id, $this->b->id]])
            ->assertOk()
            ->assertJsonPath('data.id', $sectionId);
        $this->assertSame([$this->a->id, $this->b->id], $this->itemsOf($sectionId));

        $this->save($this->ann, ['name' => 'Operations', 'original_name' => 'Ops', 'conversation_ids' => [$this->b->id]])
            ->assertOk()
            ->assertJsonPath('data.id', $sectionId)
            ->assertJsonPath('data.name', 'Operations');
        $this->assertSame([$this->b->id], $this->itemsOf($sectionId));
        $this->assertSame(1, DB::table('channel_sections')->where('account_id', $this->ann->id)->count());
    }

    #[Test]
    public function two_people_can_use_the_same_section_name(): void
    {
        $this->save($this->ann, ['name' => 'Ops', 'conversation_ids' => [$this->a->id]])->assertOk();

        $this->save($this->bob, ['name' => 'Ops', 'conversation_ids' => [$this->b->id]])->assertOk();

        $this->assertSame(1, $this->sectionCount($this->ann, 'Ops'));
        $this->assertSame(1, $this->sectionCount($this->bob, 'Ops'));
    }

    #[Test]
    public function saving_with_someone_elses_section_id_never_touches_their_section(): void
    {
        $annSection = $this->save($this->ann, ['name' => 'Ann private', 'conversation_ids' => [$this->a->id]])->assertOk()->json('data.id');

        $response = $this->save($this->bob, ['id' => $annSection, 'name' => 'Hijacked', 'conversation_ids' => [$this->b->id]])->assertOk();

        $this->assertNotSame($annSection, $response->json('data.id'), 'Bob got a section of his own');
        $this->assertSame('Ann private', DB::table('channel_sections')->where('id', $annSection)->value('name'));
        $this->assertSame([$this->a->id], $this->itemsOf($annSection));
        $this->assertSame((int) $this->bob->id, (int) DB::table('channel_sections')->where('id', $response->json('data.id'))->value('account_id'));
    }

    #[Test]
    public function deleting_someone_elses_section_by_id_or_name_deletes_nothing_of_theirs(): void
    {
        $annSection = $this->save($this->ann, ['name' => 'Ann private', 'conversation_ids' => [$this->a->id]])->assertOk()->json('data.id');

        $this->actingAs($this->bob, 'sanctum')->deleteJson(self::URL . "/{$annSection}")->assertOk();
        $this->actingAs($this->bob, 'sanctum')->postJson(self::URL . '/delete', ['name' => 'Ann private'])->assertOk();
        $this->actingAs($this->bob, 'sanctum')->postJson(self::URL . '/delete', ['id' => $annSection])->assertOk();

        $this->assertTrue(DB::table('channel_sections')->where('id', $annSection)->exists());
        $this->assertSame([$this->a->id], $this->itemsOf($annSection));

        $this->actingAs($this->ann, 'sanctum')->deleteJson(self::URL . "/{$annSection}")->assertOk();
        $this->assertFalse(DB::table('channel_sections')->where('id', $annSection)->exists(), 'the owner can delete it');
    }

    #[Test]
    public function moving_a_channel_into_someone_elses_section_changes_nothing_of_theirs(): void
    {
        $annSection = $this->save($this->ann, ['name' => 'Ann private', 'conversation_ids' => [$this->a->id]])->assertOk()->json('data.id');

        $this->actingAs($this->bob, 'sanctum')
            ->postJson(self::URL . '/move', ['conversation_id' => $this->b->id, 'section_id' => $annSection])
            ->assertOk();
        $this->actingAs($this->bob, 'sanctum')
            ->postJson(self::URL . '/move', ['conversation_id' => $this->b->id, 'section_id' => 'Ann private'])
            ->assertOk();

        $this->assertSame([$this->a->id], $this->itemsOf($annSection), 'Bob\'s channel did not land in Ann\'s section');
    }

    #[Test]
    public function the_list_holds_only_the_callers_own_sections(): void
    {
        $this->save($this->ann, ['name' => 'Ann only', 'conversation_ids' => [$this->a->id]])->assertOk();
        $this->save($this->bob, ['name' => 'Bob only', 'conversation_ids' => [$this->b->id]])->assertOk();

        $this->assertSame(['Ann only'], array_column($this->sectionsOf($this->ann), 'name'));
        $this->assertSame(['Bob only'], array_column($this->sectionsOf($this->bob), 'name'));
    }

    #[Test]
    public function an_empty_name_is_still_refused(): void
    {
        $response = $this->save($this->ann, ['name' => '   ', 'conversation_ids' => [$this->a->id]]);

        $response->assertJson(['success' => false, 'message' => 'Section name cannot be empty']);
        $this->assertGreaterThanOrEqual(400, $response->getStatusCode());
        $this->assertSame(0, DB::table('channel_sections')->where('account_id', $this->ann->id)->count());
    }
}
