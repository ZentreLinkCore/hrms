<?php

namespace Tests\Feature\Messages;

use App\Actions\Messages\ResolveMentionsAction;
use App\Models\Account;
use App\Models\Conversation;
use PHPUnit\Framework\Attributes\Test;

/**
 * The free-text `@First` fallback (used when the client sends no structured mention for a token) cut the name at the
 * first space and took `fullname LIKE %Maria% ->first()`: a structured mention of "Maria Clara" in `@Maria Clara
 * please review` also mentioned an arbitrary other Maria, and a bare `@ma` hit the first account containing "ma".
 * A token already covered by a structured user mention is skipped, and the fallback adds a user only for a unique
 * exact match (nickname or full name).
 */
class MentionFallbackTest extends MessagesFeatureTestCase
{
    private Account $santos;
    private Account $clara;
    private Account $sender;
    private Conversation $room;

    protected function setUp(): void
    {
        parent::setUp();

        $this->santos = $this->makeAccount(['fname' => 'Maria', 'lname' => 'Santos']);
        $this->clara = $this->makeAccount(['fname' => 'Maria', 'lname' => 'Clara']);
        $this->sender = $this->makeAccount(['fname' => 'Sam', 'lname' => 'Sender']);
        $this->room = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'maria-room'], [$this->sender->id]);
    }

    private function resolve(array $items, string $text): array
    {
        $this->actingAs($this->sender, 'sanctum');

        return ResolveMentionsAction::execute(['mentions' => $items, 'text' => $text, 'conversation_id' => $this->room->id]);
    }

    #[Test]
    public function a_structured_mention_is_not_joined_by_another_person_with_the_same_first_name(): void
    {
        $mentions = $this->resolve(
            [['type' => 'user', 'target_id' => $this->clara->id, 'display_name' => 'Maria Clara']],
            '@Maria Clara please review'
        );

        $this->assertCount(1, $mentions, 'the text fallback added a second person: ' . json_encode($mentions));
        $this->assertSame([(int) $this->clara->id], $mentions[0]['user_ids']);
        $this->assertSame('Maria Clara', $mentions[0]['display_name']);
    }

    #[Test]
    public function an_ambiguous_first_name_in_plain_text_mentions_nobody(): void
    {
        $this->assertSame([], $this->resolve([], 'thanks @Maria for this'));
    }

    #[Test]
    public function a_fragment_that_only_appears_inside_names_mentions_nobody(): void
    {
        $this->assertSame([], $this->resolve([], 'hi @ma'));
        $this->assertSame([], $this->resolve([], 'hi @Santos'));
    }

    #[Test]
    public function a_unique_exact_nickname_in_plain_text_still_resolves(): void
    {
        $zed = $this->makeAccount(['fname' => 'Zedekiah', 'lname' => 'Quill', 'nickname' => 'Zed']);

        $mentions = $this->resolve([], 'ping @Zed about it');

        $this->assertCount(1, $mentions);
        $this->assertSame('user', $mentions[0]['type']);
        $this->assertSame([(int) $zed->id], $mentions[0]['user_ids']);
        $this->assertSame('Zedekiah Quill', $mentions[0]['display_name']);
    }

    #[Test]
    public function a_nickname_shared_by_two_people_mentions_nobody(): void
    {
        $this->makeAccount(['fname' => 'Kim', 'lname' => 'One', 'nickname' => 'Kay']);
        $this->makeAccount(['fname' => 'Kay', 'lname' => 'Two', 'nickname' => 'Kay']);

        $this->assertSame([], $this->resolve([], 'ask @Kay'));
    }

    #[Test]
    public function a_plain_text_mention_next_to_a_structured_one_for_a_different_person_still_resolves(): void
    {
        $zed = $this->makeAccount(['fname' => 'Zedekiah', 'lname' => 'Quill', 'nickname' => 'Zed']);

        $mentions = $this->resolve(
            [['type' => 'user', 'target_id' => $this->clara->id, 'display_name' => 'Maria Clara']],
            '@Maria Clara and @Zed please review'
        );

        $this->assertEqualsCanonicalizing([(int) $this->clara->id, (int) $zed->id], array_merge(...array_column($mentions, 'user_ids')));
        $this->assertCount(2, $mentions);
    }
}
