<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use PHPUnit\Framework\Attributes\Test;

/**
 * Code review finding #7: GET /recipients listed every channel and announcement with no scope, and the
 * channel list of the search only filtered `is_private = false`, so a non-member saw a private channel's
 * name and a regular employee (role_access 3) saw a manager-only channel and its description.
 */
class ChannelListingVisibilityTest extends MessagesFeatureTestCase
{
    private const SECRET_DESCRIPTION = 'salary review committee';

    private Account $employee;      // role_access 3, member of nothing
    private Account $manager;       // role_access 2
    private Account $execMember;    // role_access 3, the only member of the private channel

    private Conversation $townSquare;
    private Conversation $execs;
    private Conversation $payrollManagers;
    private Conversation $payrollNews;

    protected function setUp(): void
    {
        parent::setUp();

        $this->employee = $this->makeAccount(['role_access' => 3]);
        $this->manager = $this->makeAccount(['role_access' => 2]);
        $this->execMember = $this->makeAccount(['role_access' => 3]);

        $this->townSquare = $this->makeConversation(['name' => 'Payroll Town Square', 'type' => 'channel', 'is_private' => false, 'description' => 'Open to everyone']);
        $this->execs = $this->makeConversation(['name' => 'Payroll Execs', 'type' => 'channel', 'is_private' => true, 'description' => 'Executives only'], [$this->execMember->id]);
        $this->payrollManagers = $this->makeConversation([
            'name'        => 'Payroll Managers',
            'type'        => 'channel',
            'is_private'  => false,
            'role'        => 'manager',
            'description' => self::SECRET_DESCRIPTION,
        ]);
        $this->payrollNews = $this->makeConversation(['name' => 'Payroll News', 'type' => 'announcement', 'is_private' => false, 'description' => 'Announcements']);
    }

    /** [channel ids, raw body] of GET /recipients as seen by the user. */
    private function recipientChannelIds(Account $user): array
    {
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/employee/messages/recipients');
        $response->assertOk()->assertJson(['success' => true]);

        $ids = collect($response->json('data'))->where('isChannel', true)->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all();

        return [$ids, $response->getContent()];
    }

    /** [channel ids, raw body] of the channel list of GET /search?q=... as seen by the user. */
    private function searchChannelIds(Account $user, string $query = 'Payroll'): array
    {
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/employee/messages/search?q=' . urlencode($query));
        $response->assertOk()->assertJson(['success' => true]);

        $ids = collect($response->json('conversations'))->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all();

        return [$ids, $response->getContent()];
    }

    private function ids(Conversation ...$conversations): array
    {
        return collect($conversations)->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all();
    }

    #[Test]
    public function test_finding_7_recipients_hides_a_private_channel_from_a_non_member(): void
    {
        [$ids, $body] = $this->recipientChannelIds($this->employee);

        $this->assertNotContains((int) $this->execs->id, $ids);
        $this->assertStringNotContainsString('Payroll Execs', $body);
    }

    #[Test]
    public function test_finding_7_recipients_hides_a_manager_only_channel_from_role_access_3(): void
    {
        [$ids, $body] = $this->recipientChannelIds($this->employee);

        $this->assertNotContains((int) $this->payrollManagers->id, $ids);
        $this->assertStringNotContainsString('Payroll Managers', $body);
        // What a regular employee may see: the public channel and the announcement, nothing else.
        $this->assertSame($this->ids($this->townSquare, $this->payrollNews), $ids);
    }

    #[Test]
    public function test_finding_7_recipients_lists_what_each_user_may_see(): void
    {
        // The private channel's own member sees it, and still not the manager-only channel.
        [$execIds] = $this->recipientChannelIds($this->execMember);
        $this->assertSame($this->ids($this->townSquare, $this->execs, $this->payrollNews), $execIds);

        // A manager (role_access 2) sees the manager-only channel, but not a private channel they are not in.
        [$managerIds] = $this->recipientChannelIds($this->manager);
        $this->assertSame($this->ids($this->townSquare, $this->payrollManagers, $this->payrollNews), $managerIds);
    }

    #[Test]
    public function test_finding_7_recipients_shows_a_manager_only_channel_to_role_access_1_2_and_7(): void
    {
        foreach ([1, 2, 7] as $role) {
            [$ids] = $this->recipientChannelIds($this->makeAccount(['role_access' => $role]));

            $this->assertContains((int) $this->payrollManagers->id, $ids, "role_access {$role} may see the manager-only channel");
        }
    }

    #[Test]
    public function test_finding_7_search_does_not_return_the_manager_only_channel_or_its_description_to_role_access_3(): void
    {
        // "Payroll" matches every channel's name; the employee may only get the two they can see.
        [$ids, $body] = $this->searchChannelIds($this->employee);

        $this->assertSame($this->ids($this->townSquare, $this->payrollNews), $ids);
        $this->assertStringNotContainsString('Payroll Managers', $body);
        $this->assertStringNotContainsString(self::SECRET_DESCRIPTION, $body);
        $this->assertStringNotContainsString('Payroll Execs', $body);

        // Searching by a word only the description carries finds nothing for them.
        [$byDescription, $descriptionBody] = $this->searchChannelIds($this->employee, 'committee');
        $this->assertSame([], $byDescription);
        $this->assertStringNotContainsString(self::SECRET_DESCRIPTION, $descriptionBody);
    }

    #[Test]
    public function test_finding_7_search_lists_the_manager_only_channel_for_a_manager_and_never_a_private_channel_to_a_non_member(): void
    {
        [$ids, $body] = $this->searchChannelIds($this->manager);

        $this->assertSame($this->ids($this->townSquare, $this->payrollManagers, $this->payrollNews), $ids);
        $this->assertStringContainsString(self::SECRET_DESCRIPTION, $body);
        $this->assertNotContains((int) $this->execs->id, $ids);

        [$byDescription] = $this->searchChannelIds($this->manager, 'committee');
        $this->assertSame($this->ids($this->payrollManagers), $byDescription);
    }
}
