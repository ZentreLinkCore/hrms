<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use PHPUnit\Framework\Attributes\Test;

/**
 * Regression tests for code-review finding #4 of T00001 (CRITICAL): GET /conversations/{id} answered a
 * conversation that the conversation list leaves out (status 0, disabled) with the member rows as raw
 * Account models, so any employee received a member's tax, social-security, bank and address data.
 * A member may be shown only as id, name and avatar.
 */
class ConversationExposureTest extends MessagesFeatureTestCase
{
    /** What the endpoint may say about a member: a public profile, nothing else. */
    private const PUBLIC_MEMBER_KEYS = ['id', 'name', 'fname', 'lname', 'avatar'];

    /** Account attributes that must never appear for a member. */
    private const PRIVATE_ATTRIBUTES = [
        'tin', 'sss', 'philhealth', 'pag_ibig', 'tin_date', 'sss_date', 'philhealth_date', 'pag_ibig_date',
        'bank_account', 'bankid', 'passport', 'driver_licence', 'prc_licence',
        'bdate', 'birth_place', 'addr_street', 'addr_city', 'per_street', 'cnumber', 'pnumber',
        'emergency_name', 'emergency_number', 'email', 'empid', 'role_access', 'password', 'remember_token',
    ];

    private const PRIVATE_VALUES = [
        '123-456-789-000', '33-1234567-8', '12-345678901-2', '1234-5678-9012', 'BANK-ACCT-0042',
        'P1234567A', '1990-05-17', '12 Hidden Street', '.private@example.test', '09171234567', '09179999999',
    ];

    private function memberWithPrivateData(string $first, string $last): Account
    {
        return $this->makeAccount([
            'fname'            => $first,
            'lname'            => $last,
            'email'            => strtolower($first) . '.private@example.test',
            'tin'              => '123-456-789-000',
            'sss'              => '33-1234567-8',
            'philhealth'       => '12-345678901-2',
            'pag_ibig'         => '1234-5678-9012',
            'bank_account'     => 'BANK-ACCT-0042',
            'passport'         => 'P1234567A',
            'bdate'            => '1990-05-17',
            'addr_street'      => '12 Hidden Street',
            'cnumber'          => '09171234567',
            'emergency_name'   => 'Emergency Contact',
            'emergency_number' => '09179999999',
        ]);
    }

    private function show($viewer, $conversation)
    {
        return $this->actingAs($viewer, 'sanctum')->getJson("/api/employee/messages/conversations/{$conversation->id}");
    }

    /** Every array key found anywhere in the JSON, so a nested leak cannot hide. */
    private function allKeys(mixed $value): array
    {
        $keys = [];
        if (is_array($value)) {
            foreach ($value as $key => $child) {
                if (is_string($key)) {
                    $keys[] = $key;
                }
                array_push($keys, ...$this->allKeys($child));
            }
        }

        return $keys;
    }

    private function assertOnlyPublicMemberData($response): void
    {
        $body = $response->getContent();
        foreach (self::PRIVATE_VALUES as $value) {
            $this->assertStringNotContainsString($value, $body, "the response must not carry `{$value}`");
        }

        $leaked = array_values(array_intersect($this->allKeys($response->json()), self::PRIVATE_ATTRIBUTES));
        $this->assertSame([], $leaked, 'private Account attributes in the response: ' . implode(', ', $leaked));

        foreach ($response->json('data.members') ?? [] as $member) {
            $this->assertSame([], array_values(array_diff(array_keys($member), self::PUBLIC_MEMBER_KEYS)));
        }
    }

    #[Test]
    public function test_finding_4_a_disabled_public_channel_shows_a_non_member_only_the_public_profile_of_its_members(): void
    {
        $outsider = $this->makeAccount();
        $member = $this->memberWithPrivateData('Maria', 'Santos');
        // status 0: GetConversationsQuery leaves it out, which is what sent getConversation down the raw-Account path.
        $disabled = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'Retired', 'status' => 0], [$member->id]);

        $response = $this->show($outsider, $disabled);

        $response->assertOk()->assertJson([
            'success' => true,
            'data'    => [
                'id'          => $disabled->id,
                'name'        => 'Retired',
                'isMember'    => false,
                'memberIds'   => [$member->id],
                'totalMembers' => 1,
            ],
        ]);
        $this->assertCount(1, $response->json('data.members'));
        $this->assertOnlyPublicMemberData($response);
        $this->assertSame(
            ['id' => $member->id, 'name' => 'Maria Santos', 'fname' => 'Maria', 'lname' => 'Santos', 'avatar' => null],
            $response->json('data.members.0')
        );
    }

    #[Test]
    public function test_finding_4_a_member_of_a_disabled_channel_gets_the_same_public_member_data(): void
    {
        $member = $this->memberWithPrivateData('Maria', 'Santos');
        $other = $this->memberWithPrivateData('Jose', 'Reyes');
        $disabled = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'Old team', 'status' => 0], [$member->id, $other->id]);

        $response = $this->show($member, $disabled);

        $response->assertOk()->assertJson(['data' => ['isMember' => true, 'totalMembers' => 2]]);
        $this->assertOnlyPublicMemberData($response);
        $this->assertEqualsCanonicalizing(['Maria Santos', 'Jose Reyes'], array_column($response->json('data.members'), 'name'));
    }

    #[Test]
    public function test_finding_4_a_disabled_private_channel_stays_invisible_to_a_non_member(): void
    {
        $outsider = $this->makeAccount();
        $member = $this->memberWithPrivateData('Maria', 'Santos');
        $private = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'Hidden', 'status' => 0], [$member->id]);

        $response = $this->show($outsider, $private);

        $response->assertStatus(404)->assertJson(['success' => false]);
        $this->assertStringNotContainsString('Maria', $response->getContent());
        $this->assertStringNotContainsString('123-456-789-000', $response->getContent());
    }

    #[Test]
    public function test_finding_4_an_active_conversation_also_shows_only_public_member_data(): void
    {
        $outsider = $this->makeAccount();
        $member = $this->memberWithPrivateData('Maria', 'Santos');
        $active = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'Ops', 'status' => 1], [$member->id]);

        $response = $this->show($outsider, $active);

        $response->assertOk()->assertJson(['data' => ['id' => $active->id, 'name' => 'Ops']]);
        $this->assertOnlyPublicMemberData($response);
    }
}
