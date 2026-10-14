<?php

namespace Tests\Feature\Messages;

use App\Models\Conversation;
use PHPUnit\Framework\Attributes\Test;

class ConversationVisibilityTest extends MessagesFeatureTestCase
{
    private function visibleIds($user): array
    {
        return Conversation::visibleTo($user)->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    #[Test]
    public function a_private_dm_is_visible_only_to_its_two_members(): void
    {
        $alice = $this->makeAccount();
        $bob = $this->makeAccount();
        $outsider = $this->makeAccount(['role_access' => 3]);
        $admin = $this->makeAccount(['role_access' => 1]);

        $dm = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$alice->id, $bob->id]);

        $this->assertSame([$dm->id], $this->visibleIds($alice));
        $this->assertSame([$dm->id], $this->visibleIds($bob));
        $this->assertSame([], $this->visibleIds($outsider));
        // An admin is not a member, and the admin exception covers manager-only channels only.
        $this->assertSame([], $this->visibleIds($admin));

        $this->assertTrue(Conversation::isVisibleTo($dm->id, $alice));
        $this->assertFalse(Conversation::isVisibleTo($dm->id, $outsider));
        $this->assertFalse(Conversation::isVisibleTo($dm->id, $admin));
    }

    #[Test]
    public function a_private_channel_is_hidden_from_non_members_while_a_public_one_is_not(): void
    {
        $member = $this->makeAccount();
        $outsider = $this->makeAccount(['role_access' => 3]);
        $admin = $this->makeAccount(['role_access' => 1]);

        $private = $this->makeConversation(['type' => 'channel', 'is_private' => true], [$member->id]);
        $public = $this->makeConversation(['type' => 'channel', 'is_private' => false]);

        $this->assertEqualsCanonicalizing([$private->id, $public->id], $this->visibleIds($member));
        $this->assertSame([$public->id], $this->visibleIds($outsider));
        $this->assertSame([$public->id], $this->visibleIds($admin));

        $this->assertFalse(Conversation::isVisibleTo($private->id, $outsider));
        $this->assertTrue(Conversation::isVisibleTo($public->id, $outsider));
    }

    #[Test]
    public function an_announcement_is_visible_to_everyone(): void
    {
        $outsider = $this->makeAccount(['role_access' => 3]);
        $announcement = $this->makeConversation(['type' => 'announcement']);

        $this->assertSame([$announcement->id], $this->visibleIds($outsider));
    }

    #[Test]
    public function a_manager_only_channel_is_visible_to_role_access_1_2_and_7_but_not_to_role_access_3_even_as_member(): void
    {
        $admin = $this->makeAccount(['role_access' => 1]);
        $hr = $this->makeAccount(['role_access' => 2]);
        $manager = $this->makeAccount(['role_access' => 7]);
        $employee = $this->makeAccount(['role_access' => 3]);
        $memberEmployee = $this->makeAccount(['role_access' => 3]);

        $managerOnly = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'role' => 'manager'],
            [$memberEmployee->id]
        );

        $this->assertSame([$managerOnly->id], $this->visibleIds($admin));
        $this->assertSame([$managerOnly->id], $this->visibleIds($hr));
        $this->assertSame([$managerOnly->id], $this->visibleIds($manager));
        $this->assertSame([], $this->visibleIds($employee));
        // Membership does not lift the restriction.
        $this->assertSame([], $this->visibleIds($memberEmployee));

        $this->assertFalse(Conversation::isVisibleTo($managerOnly->id, $memberEmployee));
        $this->assertTrue(Conversation::isVisibleTo($managerOnly->id, $manager));
    }

    #[Test]
    public function a_channel_for_everyone_stays_visible_to_role_access_3(): void
    {
        $employee = $this->makeAccount(['role_access' => 3]);

        $everyone = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'role' => 'all']);

        $this->assertSame([$everyone->id], $this->visibleIds($employee));
    }
}
