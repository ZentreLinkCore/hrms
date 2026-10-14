<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use PHPUnit\Framework\Attributes\Test;

/**
 * GET /api/employee/messages/search treats the search text as text: `_` and `%` match themselves only,
 * and a non-string `q` answers an empty 200 instead of a 500 with the raw exception text.
 */
class SearchWildcardTest extends MessagesFeatureTestCase
{
    private Account $viewer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->viewer = $this->makeAccount();
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'plain-room'], [$this->viewer->id]);
        $this->makeMessage($channel, $this->viewer, 'a plain message');
        $this->makeMessage($channel, $this->viewer, 'another plain message');
        $this->makeMessage($channel, $this->viewer, 'run the snake_case migration');
        $this->makeMessage($channel, $this->viewer, 'we reached 100% of the goal');
        $this->makeMessage($channel, $this->viewer, 'path C:\\temp\\file');
    }

    private function search(string $query)
    {
        return $this->actingAs($this->viewer, 'sanctum')->getJson('/api/employee/messages/search?' . $query);
    }

    private function texts($response): array
    {
        return array_column($response->json('messages'), 'text');
    }

    #[Test]
    public function an_underscore_matches_only_messages_that_contain_an_underscore(): void
    {
        $response = $this->search('q=' . urlencode('_'));

        $response->assertOk();
        $this->assertSame(['run the snake_case migration'], $this->texts($response));
        $this->assertSame(1, $response->json('pagination.total'));
    }

    #[Test]
    public function a_percent_sign_matches_only_messages_that_contain_a_percent_sign(): void
    {
        $response = $this->search('q=' . urlencode('%'));

        $response->assertOk();
        $this->assertSame(['we reached 100% of the goal'], $this->texts($response));
    }

    #[Test]
    public function a_backslash_matches_only_messages_that_contain_a_backslash(): void
    {
        $response = $this->search('q=' . urlencode('\\'));

        $response->assertOk();
        $this->assertSame(['path C:\\temp\\file'], $this->texts($response));
    }

    #[Test]
    public function wildcards_inside_a_multi_word_search_are_escaped_too_and_people_are_not_matched_by_them(): void
    {
        $this->makeAccount(['fname' => 'Wild_card', 'lname' => 'Named']);
        $this->makeAccount(['fname' => 'Plain', 'lname' => 'Named']);

        $multi = $this->search('q=' . urlencode('100% of'));
        $multi->assertOk();
        $this->assertSame(['we reached 100% of the goal'], $this->texts($multi));

        $people = $this->search('q=' . urlencode('_'));
        $people->assertOk();
        $this->assertSame(['Wild_card Named'], array_column($people->json('users'), 'name'));
    }

    #[Test]
    public function an_array_q_answers_an_empty_200_without_the_raw_exception_text(): void
    {
        $response = $this->search('q[]=x');

        $response->assertOk();
        $this->assertSame([], $response->json('messages'));
        $this->assertSame([], $response->json('users'));
        $this->assertStringNotContainsString('Array to string conversion', $response->getContent());

        $arrayChannel = $this->search('q=plain&channel[]=x');
        $arrayChannel->assertOk();
        $this->assertStringNotContainsString('Array to string conversion', $arrayChannel->getContent());
    }
}
