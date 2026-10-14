<?php

namespace Tests\Feature\Messages;

use App\Actions\Messages\ResolveMentionsAction;
use App\Models\Account;
use App\Models\Conversation;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * The `💬 Author in #channel` text chip named its channel with `Conversation::where('name', ...)`, with no
 * visibility rule. For a private channel the sender is not in, the chip resolved to the hidden-link shape
 * (display name "Message"), while an unknown channel resolved to "Author in #name" and a public channel to its
 * conversation id: the difference told an outsider that the private channel exists.
 *
 * A channel the sender cannot see must resolve exactly like one that does not exist.
 */
class MentionHiddenChannelTest extends MessagesFeatureTestCase
{
    private Account $omar;
    private Conversation $ops;
    private Conversation $hiddenChannel;
    private Conversation $publicChannel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->omar = $this->makeAccount();
        $alice = $this->makeAccount(['fname' => 'Alice', 'lname' => 'Alpha']);

        $this->ops = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'ops-room'], [$this->omar->id, $alice->id]);
        $this->hiddenChannel = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'layoffs-2027'], [$alice->id]);
        $this->publicChannel = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'town-hall'], [$alice->id]);
    }

    private function resolveAsOmar(string $text): array
    {
        $this->actingAs($this->omar, 'sanctum');

        return ResolveMentionsAction::execute(['text' => $text, 'conversation_id' => $this->ops->id]);
    }

    /** The mention with the channel's typed name replaced, so a hidden and an unknown channel can be compared. */
    private function withoutName(array $mentions, string $name): array
    {
        return json_decode(str_replace($name, 'CHANNEL', json_encode($mentions)), true);
    }

    public static function chipPrefixes(): array
    {
        return ['public marker' => ['#'], 'private marker' => ['🔒']];
    }

    #[Test]
    #[DataProvider('chipPrefixes')]
    public function a_private_channel_the_sender_is_not_in_resolves_exactly_like_a_channel_that_does_not_exist(string $prefix): void
    {
        $hidden = $this->resolveAsOmar("💬 Alice Alpha in {$prefix}layoffs-2027");
        $unknown = $this->resolveAsOmar("💬 Alice Alpha in {$prefix}no-such-channel");

        $this->assertCount(1, $hidden);
        $this->assertCount(1, $unknown);
        $this->assertSame($this->withoutName($unknown, 'no-such-channel'), $this->withoutName($hidden, 'layoffs-2027'));
        $this->assertNull($hidden[0]['conversation_id'], 'the id of a channel the sender cannot see was stored');
        $this->assertStringNotContainsString((string) $this->hiddenChannel->id, json_encode(array_diff_key($hidden[0], ['display_name' => 1, 'mention_text' => 1, 'channel_name' => 1])));
        $this->assertStringContainsString('Alice Alpha in', $hidden[0]['mention_text']);
    }

    #[Test]
    public function a_public_channel_still_resolves_to_its_conversation(): void
    {
        $mentions = array_values(array_filter(
            $this->resolveAsOmar('💬 Alice Alpha in #town-hall'),
            fn ($m) => $m['type'] === 'message_link'
        ));

        $this->assertCount(1, $mentions);
        $this->assertSame($this->publicChannel->id, $mentions[0]['conversation_id']);
        $this->assertSame('town-hall', $mentions[0]['channel_name']);
        $this->assertSame('Alice Alpha in #town-hall', $mentions[0]['display_name']);
    }

    #[Test]
    public function a_channel_chip_adds_no_second_direct_message_link_for_its_author_word(): void
    {
        $mentions = $this->resolveAsOmar('💬 Alice Alpha in #town-hall');

        $links = array_values(array_filter($mentions, fn ($m) => $m['type'] === 'message_link'));
        $this->assertCount(1, $links, 'the chip was also parsed as a direct-message link to "Alice"');
        $this->assertSame('Alice Alpha in #town-hall', $links[0]['display_name']);
    }

    #[Test]
    public function a_direct_message_chip_is_still_recognised_on_its_own(): void
    {
        $mentions = $this->resolveAsOmar('see 💬 Alice');

        $this->assertCount(1, $mentions);
        $this->assertSame('message_link', $mentions[0]['type']);
        $this->assertTrue($mentions[0]['is_direct']);
        $this->assertSame('Alice', $mentions[0]['author_name']);
    }
}
