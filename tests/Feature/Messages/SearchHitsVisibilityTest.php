<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * Message search (GET /api/employee/messages/search) returns a hit only from a conversation the caller
 * may read, and never a deleted message: not a private channel they are not in, not a manager-only
 * channel (for an employee), not somebody else's direct message, not a private channel they left.
 * The directory view is read by its used columns, not `select *`.
 */
class SearchHitsVisibilityTest extends MessagesFeatureTestCase
{
    use CountsQueries;
    use MakesDirectoryAccounts;

    private const WORD = 'zeppelin';

    private Account $employee;
    private Account $manager;
    private Account $other;

    protected function setUp(): void
    {
        parent::setUp();

        $this->employee = $this->makeAccount(['role_access' => 3]);
        $this->manager = $this->makeAccount(['role_access' => 2]);
        $this->other = $this->makeAccount(['role_access' => 3]);
    }

    private function search(Account $viewer, string $extra = '')
    {
        return $this->actingAs($viewer, 'sanctum')->getJson('/api/employee/messages/search?q=' . self::WORD . $extra);
    }

    private function hitConversations($response): array
    {
        $ids = array_map('intval', array_column($response->json('messages'), 'conversation_id'));
        sort($ids);

        return $ids;
    }

    private function postHit(Conversation $conversation, Account $sender, string $suffix = 'note'): void
    {
        $this->makeMessage($conversation, $sender, self::WORD . ' ' . $suffix);
    }

    #[Test]
    public function the_hits_come_only_from_conversations_the_caller_may_read(): void
    {
        $joined = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'joined'], [$this->employee->id, $this->other->id]);
        $publicNotJoined = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'public-not-joined'], [$this->other->id]);
        $privateMine = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'private-mine'], [$this->employee->id, $this->other->id]);
        $privateTheirs = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'private-theirs'], [$this->other->id, $this->manager->id]);
        $managerOnly = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'managers-only', 'role' => 'manager'], [$this->employee->id, $this->manager->id]);
        $myDm = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->employee->id, $this->other->id]);
        $theirDm = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->other->id, $this->manager->id]);
        $announcement = $this->makeConversation(['type' => 'announcement', 'name' => 'news'], []);

        foreach ([$joined, $publicNotJoined, $privateMine, $privateTheirs, $managerOnly, $myDm, $theirDm, $announcement] as $conversation) {
            $this->postHit($conversation, $this->other);
        }

        $response = $this->search($this->employee);
        $response->assertOk();

        $expected = [(int) $joined->id, (int) $privateMine->id, (int) $myDm->id, (int) $announcement->id];
        sort($expected);
        $this->assertSame($expected, $this->hitConversations($response), 'only joined, own private, own DM and announcement hits');

        $body = $response->getContent();
        $this->assertStringNotContainsString('private-theirs', $body);
        $this->assertStringNotContainsString('managers-only', $body);

        // The manager sees the manager-only channel and the private channel they belong to, but not the others' DM.
        $asManager = $this->search($this->manager);
        $asManager->assertOk();
        $managerSees = $this->hitConversations($asManager);
        $this->assertContains((int) $managerOnly->id, $managerSees);
        $this->assertContains((int) $privateTheirs->id, $managerSees);
        $this->assertContains((int) $theirDm->id, $managerSees);
        $this->assertNotContains((int) $privateMine->id, $managerSees);
        $this->assertNotContains((int) $myDm->id, $managerSees);
    }

    #[Test]
    public function a_conversation_id_filter_cannot_reach_a_hidden_conversation(): void
    {
        $privateTheirs = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'private-theirs'], [$this->other->id]);
        $managerOnly = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'managers-only', 'role' => 'manager'], [$this->manager->id]);
        $theirDm = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->other->id, $this->manager->id]);
        foreach ([$privateTheirs, $managerOnly, $theirDm] as $conversation) {
            $this->postHit($conversation, $this->other);

            $response = $this->search($this->employee, '&conversation_id=' . $conversation->id);
            $response->assertOk();
            $this->assertSame([], $response->json('messages'), "conversation {$conversation->id} leaked hits");
            $this->assertNull($response->json('channel'));
        }
    }

    #[Test]
    public function deleted_messages_and_a_private_channel_the_caller_left_are_not_returned(): void
    {
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'ops'], [$this->employee->id, $this->other->id]);
        $this->postHit($channel, $this->other, 'kept');
        $deleted = $this->makeMessage($channel, $this->other, self::WORD . ' removed');
        DB::table('messages')->where('id', $deleted->id)->update(['is_deleted' => 1]);

        $left = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'left-room'], [$this->other->id]);
        $this->postHit($left, $this->other, 'after I left');

        $response = $this->search($this->employee);
        $response->assertOk();

        $texts = array_column($response->json('messages'), 'text');
        $this->assertSame([self::WORD . ' kept'], $texts);
        $this->assertSame(1, $response->json('pagination.total'));
    }

    #[Test]
    public function the_people_search_reads_the_directory_view_by_its_used_columns(): void
    {
        $this->makeAccountWithJob(['fname' => self::WORD, 'lname' => 'Person'], 'Pilot', 'Airship');

        $response = null;
        $queries = $this->captureQueries(function () use (&$response) {
            $response = $this->search($this->employee);
        });

        $response->assertOk();
        $person = collect($response->json('users'))->firstWhere('name', self::WORD . ' Person');
        $this->assertSame('Pilot', $person['position']);
        $this->assertSame('Airship', $person['unit']);

        $viewQueries = $this->queriesOn($queries, 'vw_accounts_details');
        $this->assertNotEmpty($viewQueries);
        foreach ($viewQueries as $sql) {
            $this->assertDoesNotMatchRegularExpression('/select\s+\*\s+from\s+`vw_accounts_details`/i', $sql, "select * of the wide view: {$sql}");
            foreach (['salary', 'tin_no', 'sss_no', 'philhealth_no', 'hdmf_no', 'bank_acc_no', 'passport'] as $sensitive) {
                $this->assertStringNotContainsString("`{$sensitive}`", $sql, "the query reads {$sensitive}");
            }
        }
    }
}
