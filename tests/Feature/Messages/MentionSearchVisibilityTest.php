<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Models\CustomMention;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * Mention autocomplete (GET /api/employee/messages/mentions/search) answers only for a conversation the
 * caller may see, with the same rule as reading it (Conversation::isVisibleTo), and treats the search
 * text as text: LIKE wildcards are escaped, a non-string `q` is ignored, the wide
 * `vw_accounts_details` is read by the columns the response uses, and an account without a unit or a
 * position is shown without one instead of an invented "Operations" / "Staff".
 */
class MentionSearchVisibilityTest extends MessagesFeatureTestCase
{
    use CountsQueries;
    use MakesDirectoryAccounts;

    private const MENTIONS = '/api/employee/messages/mentions/search';

    private Account $employee;
    private Account $managerOne;
    private Account $managerTwo;
    private Conversation $managerChannel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->employee = $this->makeAccount(['role_access' => 3]);
        $this->managerOne = $this->makeAccountWithJob(['fname' => 'Zebulon', 'lname' => 'Hiddenone', 'role_access' => 2], 'Head Of Secrets', 'Vault');
        $this->managerTwo = $this->makeAccount(['fname' => 'Zebulon', 'lname' => 'Hiddentwo', 'role_access' => 7]);

        // A PUBLIC channel that only managers may see (role = manager): the employee is not a member.
        $this->managerChannel = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'managers-lounge', 'role' => 'manager', 'created_by' => $this->managerOne->id],
            [$this->managerOne->id, $this->managerTwo->id]
        );
        CustomMention::create([
            'conversation_id' => $this->managerChannel->id,
            'name'            => 'SecretCrew',
            'display_name'    => 'SecretCrew',
            'user_ids'        => [$this->managerOne->id],
            'created_by'      => $this->managerOne->id,
            'status'          => 1,
        ]);
    }

    private function search(Account $viewer, array $query)
    {
        return $this->actingAs($viewer, 'sanctum')->getJson(self::MENTIONS . '?' . http_build_query($query));
    }

    private function peopleNames($response): array
    {
        return array_column($response->json('data.people') ?? [], 'name');
    }

    #[Test]
    public function an_employee_gets_403_and_no_names_for_a_manager_only_public_channel(): void
    {
        // The empty `q` list is the channel's own members; a typed `q` would search everyone.
        $response = $this->search($this->employee, ['conversation_id' => $this->managerChannel->id]);

        $response->assertStatus(403);
        $body = $response->getContent();
        $this->assertStringNotContainsString('Hiddenone', $body);
        $this->assertStringNotContainsString('Hiddentwo', $body);
        $this->assertStringNotContainsString('SecretCrew', $body);
        $this->assertNull($response->json('data'));
    }

    #[Test]
    #[DataProvider('managerRoles')]
    public function managers_and_admins_still_get_the_members_and_the_group_of_a_manager_only_channel(int $roleAccess): void
    {
        $viewer = $this->makeAccount(['role_access' => $roleAccess]);

        $response = $this->search($viewer, ['conversation_id' => $this->managerChannel->id]);

        $response->assertOk();
        $this->assertEqualsCanonicalizing(['Zebulon Hiddenone', 'Zebulon Hiddentwo'], $this->peopleNames($response));
        $this->assertSame(['SecretCrew'], array_column($response->json('data.custom'), 'name'));
    }

    public static function managerRoles(): array
    {
        return ['admin 1' => [1], 'hr 2' => [2], 'manager 7' => [7]];
    }

    #[Test]
    public function a_member_of_a_private_channel_can_search_its_people_and_an_outsider_gets_403(): void
    {
        $member = $this->makeAccount(['fname' => 'Priya', 'lname' => 'Member']);
        $private = $this->makeConversation(
            ['type' => 'channel', 'is_private' => true, 'name' => 'quiet-room', 'created_by' => $member->id],
            [$member->id, $this->managerTwo->id]
        );

        $asMember = $this->search($member, ['conversation_id' => $private->id]);
        $asMember->assertOk();
        $this->assertEqualsCanonicalizing(['Priya Member', 'Zebulon Hiddentwo'], $this->peopleNames($asMember));

        $asOutsider = $this->search($this->employee, ['conversation_id' => $private->id]);
        $asOutsider->assertStatus(403);
        $this->assertStringNotContainsString('Priya', $asOutsider->getContent());
    }

    #[Test]
    public function an_employee_can_still_search_in_a_public_channel_and_in_a_dm_they_belong_to(): void
    {
        $public = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'open-floor'], [$this->managerTwo->id]);
        $dm = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->employee->id, $this->managerTwo->id]);

        $this->search($this->employee, ['conversation_id' => $public->id, 'q' => 'Hiddentwo'])->assertOk();

        $inDm = $this->search($this->employee, ['conversation_id' => $dm->id, 'q' => 'Hiddentwo']);
        $inDm->assertOk();
        $this->assertTrue($inDm->json('meta.is_direct'));
        $this->assertSame([], $inDm->json('data.special'), '@all and friends are never offered in a one-to-one chat');

        $strangerDm = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->managerOne->id, $this->managerTwo->id]);
        $this->search($this->employee, ['conversation_id' => $strangerDm->id, 'q' => 'x'])->assertStatus(403);
    }

    #[Test]
    public function a_typed_search_does_not_hydrate_the_members_of_the_conversation(): void
    {
        $viewer = $this->makeAccount(['role_access' => 1]);
        $others = [];
        for ($i = 0; $i < 30; $i++) {
            $others[] = $this->makeAccount()->id;
        }
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'big-room'], array_merge([$viewer->id], $others));

        $typed = $this->captureQueries(fn () => $this->search($viewer, ['conversation_id' => $channel->id, 'q' => 'User'])->assertOk());
        $this->assertSame(
            [],
            array_values(array_filter($typed, fn (string $sql) => str_contains($sql, 'pivot_conversation_id'))),
            'The members of the conversation were loaded as Account models for a typed search.'
        );

        // The empty-q list of the room's own people still works, from the member ids only.
        $listed = null;
        $emptyQ = $this->captureQueries(function () use ($viewer, $channel, &$listed) {
            $listed = $this->search($viewer, ['conversation_id' => $channel->id]);
        });
        $listed->assertOk();
        $this->assertCount(12, $listed->json('data.people'), 'The room\'s own people are listed, capped at 12.');
        $this->assertSame(
            [],
            array_values(array_filter($emptyQ, fn (string $sql) => str_contains($sql, 'pivot_conversation_id'))),
            'The empty-q list loads full member models instead of member ids.'
        );
    }

    #[Test]
    public function the_directory_view_is_read_by_its_used_columns_not_select_star(): void
    {
        $viewer = $this->makeAccount(['role_access' => 1]);
        $found = $this->makeAccountWithJob(['fname' => 'Columnar', 'lname' => 'Person'], 'Analyst', 'Finance');

        $response = null;
        $queries = $this->captureQueries(function () use ($viewer, &$response) {
            $response = $this->search($viewer, ['q' => 'Columnar']);
        });

        $response->assertOk();
        $person = collect($response->json('data.people'))->firstWhere('id', $found->id);
        $this->assertSame('Columnar Person', $person['name']);
        $this->assertSame('Analyst', $person['jobTitle']);
        $this->assertSame('Finance', $person['department']);

        $viewQueries = $this->queriesOn($queries, 'vw_accounts_details');
        $this->assertNotEmpty($viewQueries);
        foreach ($viewQueries as $sql) {
            $this->assertDoesNotMatchRegularExpression('/select\s+\*\s+from\s+`vw_accounts_details`/i', $sql, "select * of the wide view: {$sql}");
            foreach (['salary', 'tin_no', 'sss_no', 'philhealth_no', 'hdmf_no', 'bank_acc_no', 'passport'] as $sensitive) {
                $this->assertStringNotContainsString("`{$sensitive}`", $sql, "the query reads {$sensitive}");
            }
        }
    }

    #[Test]
    public function an_account_without_a_unit_or_position_is_shown_without_them_not_as_operations_or_staff(): void
    {
        $viewer = $this->makeAccount(['role_access' => 1]);
        $this->makeAccount(['fname' => 'Nojob', 'lname' => 'Person']);
        $this->makeAccountWithJob(['fname' => 'Withjob', 'lname' => 'Person'], 'Cashier', 'Retail');

        $response = $this->search($viewer, ['q' => 'Person']);
        $response->assertOk();
        $people = collect($response->json('data.people'))->keyBy('name');

        $this->assertNull($people['Nojob Person']['department']);
        $this->assertNull($people['Nojob Person']['jobTitle']);
        $this->assertSame('', $people['Nojob Person']['subtitle']);
        $this->assertSame('Retail', $people['Withjob Person']['department']);
        $this->assertSame('Cashier', $people['Withjob Person']['jobTitle']);
        $this->assertStringNotContainsString('Operations', $response->getContent());
        $this->assertStringNotContainsString('"Staff"', $response->getContent());
    }

    #[Test]
    public function like_wildcards_in_the_search_text_match_only_themselves(): void
    {
        $viewer = $this->makeAccount(['role_access' => 1]);
        $this->makeAccount(['fname' => 'Snake_case', 'lname' => 'Named']);
        $this->makeAccount(['fname' => 'Fifty%', 'lname' => 'Percent']);
        $now = now();
        DB::table('positions')->insert([
            ['name' => 'Plain Position', 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Under_score Position', 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
        DB::table('units')->insert([
            ['name' => 'Plain Unit', 'unittype' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => '100% Unit', 'unittype' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
        CustomMention::create(['name' => 'PlainGroup', 'display_name' => 'PlainGroup', 'user_ids' => [], 'created_by' => $viewer->id, 'status' => 1]);

        $underscore = $this->search($viewer, ['q' => '_']);
        $underscore->assertOk();
        $this->assertSame(['Snake_case Named'], $this->peopleNames($underscore));
        $this->assertSame(['Under_score Position'], array_column($underscore->json('data.positions'), 'name'));
        $this->assertSame([], $underscore->json('data.units'));
        $this->assertSame([], $underscore->json('data.custom'));

        $percent = $this->search($viewer, ['q' => '%']);
        $percent->assertOk();
        $this->assertSame(['Fifty% Percent'], $this->peopleNames($percent));
        $this->assertSame([], $percent->json('data.positions'));
        $this->assertSame(['100% Unit'], array_column($percent->json('data.units'), 'name'));
        $this->assertSame([], $percent->json('data.custom'));
    }

    #[Test]
    public function a_non_string_q_or_conversation_id_is_ignored_instead_of_answering_500(): void
    {
        $viewer = $this->makeAccount(['role_access' => 1]);

        $arrayQ = $this->actingAs($viewer, 'sanctum')->getJson(self::MENTIONS . '?q[]=x');
        $arrayQ->assertOk();
        $this->assertStringNotContainsString('Array to string conversion', $arrayQ->getContent());

        $arrayConversation = $this->actingAs($viewer, 'sanctum')->getJson(self::MENTIONS . '?conversation_id[]=1&q=Test');
        $arrayConversation->assertOk();
        $this->assertNull($arrayConversation->json('meta.conversation_id'));
    }
}
