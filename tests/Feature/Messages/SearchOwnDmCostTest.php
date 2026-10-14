<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use PHPUnit\Framework\Attributes\Test;

/**
 * GET /api/employee/messages/search names the partner of each direct message the caller wrote; that
 * lookup is one query for the whole page, not one per hit.
 */
class SearchOwnDmCostTest extends MessagesFeatureTestCase
{
    use CountsQueries;

    /** @return array<int, array{partner: Account, conversation: int}> */
    private function addOwnDms(Account $viewer, int $count, int $from = 0): array
    {
        $dms = [];
        for ($i = $from; $i < $from + $count; $i++) {
            $partner = $this->makeAccount(['fname' => "Partner{$i}", 'lname' => "Lastname{$i}"]);
            $dm = $this->makeConversation(['type' => 'dm', 'name' => "dm-{$i}"], [$viewer->id, $partner->id]);
            $this->makeMessage($dm, $viewer, "quarterly numbers {$i}");
            $dms[] = ['partner' => $partner, 'conversation' => (int) $dm->id];
        }

        return $dms;
    }

    private function searchQueries(Account $viewer, ?array &$data = null): array
    {
        $response = null;
        $queries = $this->captureQueries(function () use ($viewer, &$response) {
            $response = $this->actingAs($viewer, 'sanctum')->getJson('/api/employee/messages/search?q=quarterly&limit=100');
        });
        $response->assertOk();
        $data = $response->json('data');

        return $queries;
    }

    #[Test]
    public function twenty_own_dm_hits_cost_no_more_queries_than_three_and_carry_the_partner_names(): void
    {
        $viewer = $this->makeAccount();
        $small = $this->addOwnDms($viewer, 3);
        $smallQueries = $this->searchQueries($viewer, $smallData);
        $this->assertCount(3, $smallData);

        $big = array_merge($small, $this->addOwnDms($viewer, 17, 3));
        $bigQueries = $this->searchQueries($viewer, $bigData);

        $this->assertCount(20, $bigData);
        $this->assertLessThanOrEqual(
            count($smallQueries) + 1,
            count($bigQueries),
            sprintf('%d queries for 3 own-DM hits but %d for 20: the partner is looked up once per hit.', count($smallQueries), count($bigQueries))
        );

        $nameByConversation = collect($bigData)->pluck('conversation_name', 'conversation_id');
        foreach ($big as $dm) {
            $this->assertSame(
                "{$dm['partner']->fname} {$dm['partner']->lname}",
                $nameByConversation[$dm['conversation']],
                'an own-DM hit is titled with the partner\'s name'
            );
        }
    }

    #[Test]
    public function a_hit_written_by_the_partner_is_titled_with_the_sender_and_a_channel_hit_with_its_name(): void
    {
        $viewer = $this->makeAccount();
        $partner = $this->makeAccount(['fname' => 'Peer', 'lname' => 'Writer']);
        $dm = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$viewer->id, $partner->id]);
        $this->makeMessage($dm, $partner, 'quarterly from the partner');
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'finance-room'], [$viewer->id]);
        $this->makeMessage($channel, $viewer, 'quarterly in the channel');

        $this->searchQueries($viewer, $data);
        $names = collect($data)->pluck('conversation_name', 'conversation_id');

        $this->assertSame('Peer Writer', $names[$dm->id]);
        $this->assertSame('finance-room', $names[$channel->id]);
    }
}
