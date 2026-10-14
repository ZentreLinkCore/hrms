<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use PHPUnit\Framework\Attributes\Test;
use Illuminate\Support\Facades\DB;

/**
 * Field values of GET /api/employee/messages/conversations (GetConversationsQuery): the stored read
 * position, no presence claim, no invented job title / department, the system channel decided by
 * `is_system` alone, and previews / avatars shaped by the same helpers as the message list.
 */
class ConversationListFieldsTest extends MessagesFeatureTestCase
{
    use MakesDirectoryAccounts;

    private Account $viewer;
    private Account $colleague;

    protected function setUp(): void
    {
        parent::setUp();

        $this->viewer = $this->makeAccount(['role_access' => 3]);
        $this->colleague = $this->makeAccountWithJob(['fname' => 'Carla', 'lname' => 'Colleague'], 'Cashier', 'Retail');
    }

    private function rows(?Account $viewer = null): \Illuminate\Support\Collection
    {
        $response = $this->actingAs($viewer ?? $this->viewer, 'sanctum')->getJson('/api/employee/messages/conversations');
        $response->assertOk();

        return collect($response->json('data'))->keyBy('id');
    }

    #[Test]
    public function the_list_returns_the_stored_read_position_of_every_joined_conversation(): void
    {
        $channel = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'ops', 'created_by' => $this->colleague->id],
            [$this->viewer->id, $this->colleague->id]
        );
        $first = $this->makeMessage($channel, $this->colleague, 'one');
        $this->makeMessage($channel, $this->colleague, 'two');
        DB::table('conversation_members')->where('conversation_id', $channel->id)->where('account_id', $this->viewer->id)
            ->update(['last_read_message_id' => $first->id]);

        $unread = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'fresh', 'created_by' => $this->colleague->id], [$this->viewer->id, $this->colleague->id]);
        $this->makeMessage($unread, $this->colleague, 'unseen');

        $rows = $this->rows();

        $this->assertSame((int) $first->id, $rows[$channel->id]['last_read_message_id']);
        $this->assertSame(1, $rows[$channel->id]['unreadCount']);
        $this->assertSame(0, $rows[$unread->id]['last_read_message_id']);
        $this->assertSame(1, $rows[$unread->id]['unreadCount']);
    }

    #[Test]
    public function no_row_claims_a_colleague_or_channel_is_online(): void
    {
        $dm = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->viewer->id, $this->colleague->id]);
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'ops'], [$this->viewer->id]);

        $rows = $this->rows();

        foreach ([$dm->id, $channel->id] as $id) {
            $this->assertArrayHasKey($id, $rows->all());
            $this->assertArrayNotHasKey('online', $rows[$id], "conversation {$id} still carries a presence claim");
        }
    }

    #[Test]
    public function a_dm_partner_without_a_unit_or_position_has_none_instead_of_staff_and_operations(): void
    {
        $nojob = $this->makeAccount(['fname' => 'Nora', 'lname' => 'Nojob']);
        $dmNoJob = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->viewer->id, $nojob->id]);
        $dmJob = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->viewer->id, $this->colleague->id]);

        $rows = $this->rows();

        $this->assertSame('', $rows[$dmNoJob->id]['jobTitle']);
        $this->assertSame('', $rows[$dmNoJob->id]['department']);
        $this->assertNull($rows[$dmNoJob->id]['role']);
        $this->assertSame('Cashier', $rows[$dmJob->id]['jobTitle']);
        $this->assertSame('Retail', $rows[$dmJob->id]['department']);
        $this->assertSame('Cashier', $rows[$dmJob->id]['role']);
    }

    #[Test]
    public function only_the_is_system_flag_makes_a_channel_a_system_channel(): void
    {
        // A user-created channel that merely carries the name "General" is an ordinary channel.
        $lookalike = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => ' General ', 'created_by' => $this->viewer->id],
            [$this->viewer->id]
        );
        $system = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'Town Hall', 'is_system' => true],
            []
        );

        $rows = $this->rows();

        $this->assertFalse($rows[$lookalike->id]['is_system']);
        $this->assertFalse($rows[$lookalike->id]['isDefault']);
        $this->assertTrue($rows[$lookalike->id]['isCurrentUserAdmin'], 'its creator manages it like any other channel');
        $this->assertSame([(int) $this->viewer->id], $rows[$lookalike->id]['adminIds']);

        $this->assertTrue($rows[$system->id]['is_system']);
        $this->assertTrue($rows[$system->id]['isDefault']);
        $this->assertTrue($rows[$system->id]['isMember'], 'a system channel is open to every active account');
        $this->assertFalse($rows[$system->id]['isCurrentUserAdmin']);
    }

    #[Test]
    public function the_preview_and_the_avatars_are_shaped_like_the_message_list(): void
    {
        $custom = $this->makeAccount(['fname' => 'Cora', 'lname' => 'Custom', 'pic' => 'cora.png']);
        $plain = $this->makeAccount(['fname' => 'Pia', 'lname' => 'Plain']);
        $placeholder = $this->makeAccount(['fname' => 'Dee', 'lname' => 'Default', 'pic' => 'default.webp']);

        $dmCustom = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->viewer->id, $custom->id]);
        $dmPlain = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->viewer->id, $plain->id]);
        $dmPlaceholder = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->viewer->id, $placeholder->id]);
        $this->makeMessage($dmCustom, $custom, "Look:\n```php\n\$total = 1;\n```\nand `inline` code");

        $rows = $this->rows();

        $this->assertSame(asset('assets/images/profile/cora.png'), $rows[$dmCustom->id]['avatar']);
        $this->assertSame(asset('assets/images/profile/cora.png'), $rows[$dmCustom->id]['other_user_avatar']);
        $this->assertNull($rows[$dmPlain->id]['avatar']);
        $this->assertNull($rows[$dmPlain->id]['other_user_avatar']);
        $this->assertNull($rows[$dmPlaceholder->id]['avatar'], 'a placeholder picture is no avatar, as in the message list');
        $this->assertNull($rows[$dmPlaceholder->id]['other_user_avatar']);
        $this->assertSame('Look: $total = 1; and inline code', $rows[$dmCustom->id]['lastMessage']);
    }
}
