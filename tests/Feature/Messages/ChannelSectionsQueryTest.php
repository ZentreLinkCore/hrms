<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\ChannelSection;
use App\Queries\Messages\GetChannelSectionsQuery;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * GetChannelSectionsQuery lists the caller's own sidebar sections, active ones only, with their active items
 * in order. It never returns another account's section.
 */
class ChannelSectionsQueryTest extends MessagesFeatureTestCase
{
    private function section(Account $owner, string $name, int $sort, int $status = 1): ChannelSection
    {
        return ChannelSection::create(['account_id' => $owner->id, 'name' => $name, 'icon' => 'folder', 'sort_order' => $sort, 'status' => $status]);
    }

    private function item(ChannelSection $section, int $conversationId, int $sort, int $status = 1): void
    {
        DB::table('channel_section_items')->insert([
            'channel_section_id' => $section->id, 'conversation_id' => $conversationId, 'sort_order' => $sort,
            'status' => $status, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    #[Test]
    public function the_caller_sees_only_their_own_active_sections_in_order_with_their_active_items(): void
    {
        $ann = $this->makeAccount();
        $bob = $this->makeAccount();
        $a = $this->makeConversation(['name' => 'a-room'], [$ann->id]);
        $b = $this->makeConversation(['name' => 'b-room'], [$ann->id]);
        $c = $this->makeConversation(['name' => 'c-room'], [$ann->id]);

        $second = $this->section($ann, 'Second', 2);
        $first = $this->section($ann, 'First', 1);
        $this->section($ann, 'Archived', 3, 0);
        $bobs = $this->section($bob, 'Bob private stuff', 1);
        $this->item($first, $b->id, 2);
        $this->item($first, $a->id, 1);
        $this->item($first, $c->id, 3, 0);
        $this->item($bobs, $c->id, 1);
        $this->actingAs($ann, 'sanctum');

        $sections = GetChannelSectionsQuery::execute();

        $this->assertSame(['First', 'Second'], array_column($sections, 'name'));
        $this->assertSame([(string) $first->id, (string) $second->id], array_column($sections, 'id'));
        $this->assertSame([(int) $a->id, (int) $b->id], $sections[0]['conversation_ids'], 'ordered by item sort_order, inactive item left out');
        $this->assertSame($sections[0]['conversation_ids'], $sections[0]['conversationIds']);
        $this->assertSame([], $sections[1]['conversation_ids']);
        $this->assertStringNotContainsString('Bob', json_encode($sections));
        $this->assertSame(['id', 'name', 'icon', 'sort_order', 'is_private', 'conversation_ids', 'conversationIds', 'created_at'], array_keys($sections[0]));
    }

    #[Test]
    public function a_section_named_private_is_flagged_and_another_account_has_no_sections(): void
    {
        $ann = $this->makeAccount();
        $bob = $this->makeAccount();
        $this->section($ann, 'Private chats', 1);

        $this->actingAs($ann, 'sanctum');
        $this->assertTrue(GetChannelSectionsQuery::execute()[0]['is_private']);

        $this->actingAs($bob, 'sanctum');
        $this->assertSame([], GetChannelSectionsQuery::execute());
    }

    #[Test]
    public function without_a_signed_in_user_there_are_no_sections(): void
    {
        $this->app['auth']->forgetGuards();

        $this->assertSame([], GetChannelSectionsQuery::execute());
    }
}
