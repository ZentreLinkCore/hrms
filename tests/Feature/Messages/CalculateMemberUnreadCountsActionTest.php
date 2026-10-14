<?php

namespace Tests\Feature\Messages;

use App\Actions\Messages\CalculateMemberUnreadCountsAction;
use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * CalculateMemberUnreadCountsAction: every member's unread count of one conversation from the stored read
 * position, in one grouped query. Runs on the disposable database because the count is a join over
 * conversation_members and messages.
 */
class CalculateMemberUnreadCountsActionTest extends MessagesFeatureTestCase
{
    use CountsQueries;

    private Account $ann;
    private Account $bob;
    private Account $carol;
    private Conversation $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ann = $this->makeAccount();
        $this->bob = $this->makeAccount();
        $this->carol = $this->makeAccount();
        $this->channel = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->ann->id, $this->bob->id, $this->carol->id]);
    }

    private function setLastRead(Account $account, ?int $messageId): void
    {
        DB::table('conversation_members')
            ->where('conversation_id', $this->channel->id)
            ->where('account_id', $account->id)
            ->update(['last_read_message_id' => $messageId]);
    }

    #[Test]
    public function a_member_with_no_read_position_counts_every_message_that_is_not_theirs(): void
    {
        $this->makeMessage($this->channel, $this->ann, 'a1');
        $this->makeMessage($this->channel, $this->ann, 'a2');
        $this->makeMessage($this->channel, $this->bob, 'b1');

        $counts = CalculateMemberUnreadCountsAction::execute(['conversation_id' => $this->channel->id]);

        $this->assertSame(1, $counts[$this->ann->id], 'Ann sent two of the three');
        $this->assertSame(2, $counts[$this->bob->id], 'Bob sent one of the three');
        $this->assertSame(3, $counts[$this->carol->id]);
    }

    #[Test]
    public function messages_at_or_before_the_read_position_do_not_count(): void
    {
        $m1 = $this->makeMessage($this->channel, $this->ann, 'a1');
        $m2 = $this->makeMessage($this->channel, $this->ann, 'a2');
        $m3 = $this->makeMessage($this->channel, $this->ann, 'a3');
        $this->setLastRead($this->bob, $m2->id);
        $this->setLastRead($this->carol, $m3->id);

        $counts = CalculateMemberUnreadCountsAction::execute(['conversation_id' => $this->channel->id]);

        $this->assertSame(1, $counts[$this->bob->id], 'only the message after the position');
        $this->assertSame(0, $counts[$this->carol->id], 'a member who read everything has 0, not a missing entry');
        $this->assertTrue($counts->has($this->carol->id));
        $this->assertSame(0, $counts[$this->ann->id], 'their own messages never count');
        $this->assertNotSame($m1->id, $m3->id);
    }

    #[Test]
    public function a_null_read_position_is_treated_as_nothing_read_not_everything_read(): void
    {
        $this->makeMessage($this->channel, $this->ann, 'a1');
        $this->setLastRead($this->bob, null);

        $counts = CalculateMemberUnreadCountsAction::execute(['conversation_id' => $this->channel->id]);

        $this->assertSame(1, $counts[$this->bob->id]);
    }

    #[Test]
    public function the_sender_can_be_left_out(): void
    {
        $this->makeMessage($this->channel, $this->ann, 'a1');

        $counts = CalculateMemberUnreadCountsAction::execute([
            'conversation_id'   => $this->channel->id,
            'except_account_id' => $this->ann->id,
        ]);

        $this->assertEqualsCanonicalizing([$this->bob->id, $this->carol->id], $counts->keys()->all());
        $this->assertFalse($counts->has($this->ann->id));
    }

    #[Test]
    public function only_the_asked_accounts_are_returned(): void
    {
        $this->makeMessage($this->channel, $this->ann, 'a1');

        $counts = CalculateMemberUnreadCountsAction::execute([
            'conversation_id' => $this->channel->id,
            'account_ids'     => [$this->carol->id, 987654],
        ]);

        $this->assertSame([$this->carol->id => 1], $counts->all(), 'a non-member id has no entry');
    }

    #[Test]
    public function another_conversations_messages_and_an_empty_conversation_do_not_leak_in(): void
    {
        $other = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$this->ann->id, $this->bob->id]);
        $this->makeMessage($other, $this->ann, 'elsewhere');

        $counts = CalculateMemberUnreadCountsAction::execute(['conversation_id' => $this->channel->id]);

        $this->assertSame([$this->ann->id => 0, $this->bob->id => 0, $this->carol->id => 0], $counts->all());
        $this->assertSame([], CalculateMemberUnreadCountsAction::execute(['conversation_id' => 987654])->all());
    }

    #[Test]
    public function it_runs_one_query_whatever_the_number_of_members(): void
    {
        for ($i = 0; $i < 12; $i++) {
            $member = $this->makeAccount();
            DB::table('conversation_members')->insert([
                'conversation_id' => $this->channel->id, 'account_id' => $member->id, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $this->makeMessage($this->channel, $this->ann, 'a1');

        $queries = $this->captureQueries(fn () => CalculateMemberUnreadCountsAction::execute(['conversation_id' => $this->channel->id]));

        $this->assertCount(1, $queries);
    }
}
