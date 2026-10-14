<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Test;

/**
 * GET /conversations/{id}/messages answers who is typing, so it must answer only to someone who may
 * read the conversation, and it must look the typists up in one cache round trip, not one per member.
 */
class TypingVisibilityTest extends MessagesFeatureTestCase
{
    use CountsQueries;

    private const BASE = '/api/employee/messages/conversations';

    private function list(Account $as, Conversation $conversation)
    {
        return $this->actingAs($as, 'sanctum')->getJson(self::BASE . "/{$conversation->id}/messages");
    }

    #[Test]
    public function an_outsider_gets_a_404_and_never_the_name_of_a_typist_in_a_private_conversation(): void
    {
        $ann = $this->makeAccount();
        $bob = $this->makeAccount(['fname' => 'Typist', 'lname' => 'Name']);
        $outsider = $this->makeAccount(['role_access' => 3]);
        $dm = $this->makeConversation(['name' => 'dm', 'type' => 'dm', 'is_private' => true, 'created_by' => $ann->id], [$ann->id, $bob->id]);
        $this->makeMessage($dm, $bob, 'private words');
        Cache::put("typing_{$dm->id}_{$bob->id}", 'Typist Name', 5);

        $response = $this->list($outsider, $dm);

        $response->assertStatus(404)->assertExactJson(['success' => false, 'message' => 'Conversation not found']);
        $this->assertStringNotContainsString('Typist Name', $response->getContent());
        $this->assertStringNotContainsString('private words', $response->getContent());

        // The same answer as for an id that does not exist: the response does not confirm the DM is there.
        $this->actingAs($outsider, 'sanctum')->getJson(self::BASE . '/987654/messages')->assertExactJson($response->json());
    }

    #[Test]
    public function an_unknown_conversation_id_is_a_404(): void
    {
        $user = $this->makeAccount();

        $this->actingAs($user, 'sanctum')
            ->getJson(self::BASE . '/987654/messages')
            ->assertStatus(404)
            ->assertExactJson(['success' => false, 'message' => 'Conversation not found']);
    }

    #[Test]
    public function a_member_still_sees_who_is_typing(): void
    {
        $ann = $this->makeAccount();
        $bob = $this->makeAccount(['fname' => 'Typist', 'lname' => 'Name']);
        $dm = $this->makeConversation(['name' => 'dm', 'type' => 'dm', 'is_private' => true, 'created_by' => $ann->id], [$ann->id, $bob->id]);
        $this->makeMessage($dm, $bob, 'hello');

        $this->list($ann, $dm)->assertOk()->assertJsonPath('typing', ['is_typing' => false, 'user' => '']);

        Cache::put("typing_{$dm->id}_{$bob->id}", 'Typist Name', 5);

        $this->list($ann, $dm)->assertOk()->assertJsonPath('typing', ['is_typing' => true, 'user' => 'Typist Name']);

        // Your own typing is never reported back to you.
        $this->list($bob, $dm)->assertOk()->assertJsonPath('typing.is_typing', false);
    }

    #[Test]
    public function a_public_channel_is_readable_by_anyone_so_its_typing_state_is_too(): void
    {
        $typist = $this->makeAccount(['fname' => 'Typist', 'lname' => 'Name']);
        $visitor = $this->makeAccount();
        $channel = $this->makeConversation(['name' => 'Town hall', 'type' => 'channel', 'is_private' => false], [$typist->id]);
        $this->makeMessage($channel, $typist, 'hi');
        Cache::put("typing_{$channel->id}_{$typist->id}", 'Typist Name', 5);

        $this->list($visitor, $channel)
            ->assertOk()
            ->assertJsonPath('typing', ['is_typing' => true, 'user' => 'Typist Name']);
    }

    #[Test]
    public function the_typists_are_looked_up_in_one_cache_query_whatever_the_member_count(): void
    {
        config(['cache.default' => 'database']);

        foreach ([3, 20] as $members) {
            $ids = [];
            for ($i = 0; $i < $members; $i++) {
                $ids[] = $this->makeAccount()->id;
            }
            $channel = $this->makeConversation(['name' => "Crowd {$members}", 'type' => 'channel', 'is_private' => false, 'created_by' => $ids[0]], $ids);
            $this->makeMessage($channel, Account::find($ids[0]), 'hello');
            $viewer = Account::find($ids[1]);

            $log = $this->captureQueryLog(fn () => $this->list($viewer, $channel)->assertOk()->assertJsonPath('typing.is_typing', false));

            $typingLookups = count(array_filter($log, function (array $entry) use ($channel) {
                return preg_match('/from\s+`cache`/i', $entry['query'])
                    && str_contains(implode(' ', array_map('strval', $entry['bindings'])), "typing_{$channel->id}_");
            }));

            $this->assertSame(1, $typingLookups, "{$members} members: the typing keys are read in exactly one query");
        }
    }
}
