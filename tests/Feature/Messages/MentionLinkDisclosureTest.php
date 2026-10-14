<?php

namespace Tests\Feature\Messages;

use App\Events\Messages\MessageSent;
use App\Models\Account;
use App\Models\Conversation;
use App\Models\CustomMention;
use App\Models\Message;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * Regression tests for code-review finding #3 of T00001 (CRITICAL): a deep link in a message
 * (`app://message/45`, a `message_link` payload, a `channel_link`) copied the text, author and channel
 * name of ANY message or channel into the mention, for the sender and for every reader. A linked message
 * or channel may be shown only as far as the person looking may read it (Conversation::visibleTo), at
 * send time and again for each viewer.
 */
class MentionLinkDisclosureTest extends MessagesFeatureTestCase
{
    private const SECRET_DM_TEXT = 'SECRET-DM-TEXT-77a1';
    private const SECRET_PRIVATE_TEXT = 'SECRET-PRIVATE-TEXT-5c2';
    private const PRIVATE_CHANNEL_NAME = 'secret-board';
    private const DM_OWNER_LASTNAME = 'Dmowner';

    private Account $attacker;
    private Account $reader;
    private Account $dmOwner;
    private Account $dmPeer;
    private Conversation $ops;
    private Conversation $dm;
    private Conversation $private;
    private Message $dmMessage;
    private Message $privateMessage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->attacker = $this->makeAccount();
        $this->reader = $this->makeAccount();
        $this->dmOwner = $this->makeAccount(['fname' => 'Alice', 'lname' => self::DM_OWNER_LASTNAME]);
        $this->dmPeer = $this->makeAccount(['fname' => 'Bob', 'lname' => 'Dmpeer']);

        // #Ops: public, every one of them has joined it.
        $this->ops = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'Ops'],
            [$this->attacker->id, $this->reader->id, $this->dmOwner->id, $this->dmPeer->id]
        );
        // A private DM and a private channel that $attacker and $reader are NOT part of.
        $this->dm = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$this->dmOwner->id, $this->dmPeer->id]);
        $this->dmMessage = $this->makeMessage($this->dm, $this->dmOwner, self::SECRET_DM_TEXT);
        $this->private = $this->makeConversation(
            ['type' => 'channel', 'is_private' => true, 'name' => self::PRIVATE_CHANNEL_NAME],
            [$this->dmOwner->id]
        );
        $this->privateMessage = $this->makeMessage($this->private, $this->dmOwner, self::SECRET_PRIVATE_TEXT);
    }

    // ──────────────────────────────── helpers ────────────────────────────────

    private function send(Account $as, array $payload)
    {
        return $this->actingAs($as, 'sanctum')->postJson("/api/employee/messages/conversations/{$this->ops->id}/messages", $payload);
    }

    private function list(Account $as)
    {
        return $this->actingAs($as, 'sanctum')->getJson("/api/employee/messages/conversations/{$this->ops->id}/messages");
    }

    /** The mentions of one message as the list endpoint shows them to $as. */
    private function mentionsSeenBy(Account $as, int $messageId): array
    {
        $row = collect($this->list($as)->assertOk()->json('data'))->firstWhere('id', $messageId);
        $this->assertNotNull($row, "message {$messageId} is in the list");

        return $row['mentions'];
    }

    private function firstOfType(array $mentions, string $type): array
    {
        $found = collect($mentions)->firstWhere('type', $type);
        $this->assertNotNull($found, "a `{$type}` mention is present");

        return $found;
    }

    /**
     * @param  bool  $dmOwnerPostedHere  the DM owner is the sender of the message under test, so her name is
     *                                   legitimately in the payload; her DM text and the channel name are not
     */
    private function assertNothingSecretIn(string $body, bool $dmOwnerPostedHere = false): void
    {
        $needles = [self::SECRET_DM_TEXT, self::SECRET_PRIVATE_TEXT, self::PRIVATE_CHANNEL_NAME];
        if (!$dmOwnerPostedHere) {
            array_push($needles, self::DM_OWNER_LASTNAME, 'Alice');
        }
        foreach ($needles as $needle) {
            $this->assertStringNotContainsString($needle, $body);
        }
    }

    /** A link the viewer may not read names only the id the sender typed: nothing about the message. */
    private function assertLinkRevealsNothing(array $mention): void
    {
        $this->assertSame('message_link', $mention['type']);
        $this->assertNull($mention['message_text'], 'message_text');
        $this->assertNull($mention['author_name'], 'author_name');
        $this->assertNull($mention['author_avatar'], 'author_avatar');
        $this->assertNull($mention['created_at'], 'created_at');
        $this->assertNull($mention['conversation_id'], 'conversation_id');
        $this->assertSame('', $mention['channel_name'], 'channel_name');
    }

    // ───────── message links: text form, for the sender and for another reader ─────────

    public static function deepLinkTextForms(): array
    {
        return [
            'app://message/<id>'                         => ['app://message/%1$d'],
            'hrms://message/<id>'                        => ['hrms://message/%1$d'],
            'app://channel/<dm>/message/<id>'            => ['app://channel/%2$d/message/%1$d'],
            'hrms://conversation/<dm>/message/<id>'      => ['hrms://conversation/%2$d/message/%1$d'],
            'web link with message_id only'              => ['https://hr.example/chat?message_id=%1$d'],
            'web link with id then message_id'           => ['https://hr.example/chat?id=%2$d&message_id=%1$d'],
            'web link with message_id then conversation' => ['https://hr.example/chat?message_id=%1$d&conversation_id=%2$d'],
        ];
    }

    #[Test]
    #[DataProvider('deepLinkTextForms')]
    public function test_finding_3_a_text_deep_link_to_a_private_dm_message_reveals_nothing_to_anyone(string $form): void
    {
        $link = sprintf($form, $this->dmMessage->id, $this->dm->id);

        $response = $this->send($this->attacker, ['text' => "see {$link}"]);

        $response->assertOk();
        $this->assertLinkRevealsNothing($this->firstOfType($response->json('data.mentions'), 'message_link'));
        $this->assertNothingSecretIn($response->getContent());

        $messageId = $response->json('data.id');
        foreach ([$this->reader, $this->attacker] as $viewer) {
            $listed = $this->list($viewer)->assertOk();
            $this->assertLinkRevealsNothing($this->firstOfType($this->mentionsSeenBy($viewer, $messageId), 'message_link'));
            $this->assertNothingSecretIn($listed->getContent());
        }
    }

    public static function structuredMessageLinks(): array
    {
        return [
            'by message_id'                           => [fn ($t) => ['type' => 'message_link', 'message_id' => $t->dmMessage->id]],
            'by target_id and conversation_id'        => [fn ($t) => ['type' => 'message_link', 'target_id' => $t->dmMessage->id, 'conversation_id' => $t->dm->id]],
            'with forged text, author and channel'    => [fn ($t) => [
                'type' => 'message_link', 'message_id' => $t->dmMessage->id,
                'message_text' => 'forged text', 'author_name' => 'Forged Name', 'channel_name' => 'forged-channel',
            ]],
            'a private message by id'                 => [fn ($t) => ['type' => 'message_link', 'message_id' => $t->privateMessage->id]],
            'a bare id of a private channel'          => [fn ($t) => ['type' => 'message_link', 'conversation_id' => $t->private->id]],
            'channel_id of a private channel'         => [fn ($t) => ['type' => 'message_link', 'channel_id' => $t->private->id]],
            'a missing message in a private channel'  => [fn ($t) => ['type' => 'message_link', 'message_id' => 987654321, 'conversation_id' => $t->private->id]],
        ];
    }

    #[Test]
    #[DataProvider('structuredMessageLinks')]
    public function test_finding_3_a_message_link_payload_to_a_conversation_the_sender_cannot_read_reveals_nothing(\Closure $payload): void
    {
        $response = $this->send($this->attacker, ['text' => 'look', 'mentions' => [$payload($this)]]);

        $response->assertOk();
        $this->assertLinkRevealsNothing($this->firstOfType($response->json('data.mentions'), 'message_link'));
        $this->assertNothingSecretIn($response->getContent());

        // A reader gets the same: nothing of the message, its author or its channel.
        $this->assertLinkRevealsNothing($this->firstOfType($this->mentionsSeenBy($this->reader, $response->json('data.id')), 'message_link'));
        $this->assertNothingSecretIn($this->list($this->reader)->getContent());
    }

    // ───────── channel links ─────────

    public static function channelLinksToThePrivateChannel(): array
    {
        return [
            'payload target_id'   => [fn ($t) => ['mentions' => [['type' => 'channel_link', 'target_id' => $t->private->id]], 'text' => 'join us']],
            'payload channel_id'  => [fn ($t) => ['mentions' => [['type' => 'channel_link', 'channel_id' => $t->private->id]], 'text' => 'join us']],
            'text app://channel'  => [fn ($t) => ['text' => "join app://channel/{$t->private->id}"]],
            'text web link ?id='  => [fn ($t) => ['text' => "join https://hr.example/chat?id={$t->private->id}"]],
        ];
    }

    #[Test]
    #[DataProvider('channelLinksToThePrivateChannel')]
    public function test_finding_3_a_channel_link_never_names_a_private_channel_the_viewer_cannot_see(\Closure $payload): void
    {
        $response = $this->send($this->attacker, $payload($this));

        $response->assertOk();
        $mention = $this->firstOfType($response->json('data.mentions'), 'channel_link');
        $this->assertSame('channel', $mention['display_name']);
        $this->assertSame('#channel', $mention['mention_text']);
        $this->assertNothingSecretIn($response->getContent());

        $listed = $this->list($this->reader);
        $seen = $this->firstOfType($this->mentionsSeenBy($this->reader, $response->json('data.id')), 'channel_link');
        $this->assertSame('channel', $seen['display_name']);
        $this->assertNothingSecretIn($listed->getContent());
    }

    #[Test]
    public function test_finding_3_a_channel_link_to_a_channel_the_viewer_can_see_still_shows_its_name(): void
    {
        $response = $this->send($this->attacker, [
            'text'     => 'ops room',
            'mentions' => [['type' => 'channel_link', 'target_id' => $this->ops->id]],
        ]);

        $response->assertOk();
        $this->assertSame('Ops', $this->firstOfType($response->json('data.mentions'), 'channel_link')['display_name']);
        $this->assertSame('Ops', $this->firstOfType($this->mentionsSeenBy($this->reader, $response->json('data.id')), 'channel_link')['display_name']);
    }

    #[Test]
    public function test_finding_3_a_stored_channel_mention_of_a_private_channel_holds_no_channel_name(): void
    {
        $response = $this->send($this->attacker, ['text' => "join app://channel/{$this->private->id}"]);
        $response->assertOk();

        $stored = Message::findOrFail($response->json('data.id'))->mentions;

        $this->assertStringNotContainsString(self::PRIVATE_CHANNEL_NAME, json_encode($stored));
    }

    #[Test]
    public function test_finding_3_typing_the_name_of_a_private_channel_does_not_resolve_it(): void
    {
        $response = $this->send($this->attacker, ['text' => 'cc #' . self::PRIVATE_CHANNEL_NAME]);

        $response->assertOk();
        // No mention is made, so the reply cannot tell whether a private channel of that name exists.
        $this->assertSame([], $response->json('data.mentions'));
        $this->assertStringNotContainsString((string) $this->private->id, json_encode($response->json('data.mentions')));
        // Nothing resolved: stored as an empty list (resolved, nothing), never null (null means never resolved).
        $this->assertSame([], Message::findOrFail($response->json('data.id'))->mentions);
    }

    // ───────── the same link, viewed by people with different access (formatForViewer) ─────────

    #[Test]
    public function test_finding_3_a_dm_member_who_links_their_own_dm_message_shows_it_only_to_readers_of_that_dm(): void
    {
        Event::fake([MessageSent::class]);
        $link = "app://message/{$this->dmMessage->id}";

        // Alice is in the DM, so her own view of the link has the text.
        $sent = $this->send($this->dmOwner, ['text' => "as discussed {$link}"]);
        $sent->assertOk();
        $own = $this->firstOfType($sent->json('data.mentions'), 'message_link');
        $this->assertSame(self::SECRET_DM_TEXT, $own['message_text']);
        $this->assertSame('Alice ' . self::DM_OWNER_LASTNAME, $own['author_name']);
        $messageId = $sent->json('data.id');

        // Bob is in the DM too: he sees it. $reader is only in #Ops: he does not.
        $peer = $this->firstOfType($this->mentionsSeenBy($this->dmPeer, $messageId), 'message_link');
        $this->assertSame(self::SECRET_DM_TEXT, $peer['message_text']);
        $this->assertLinkRevealsNothing($this->firstOfType($this->mentionsSeenBy($this->reader, $messageId), 'message_link'));
        $this->assertNothingSecretIn($this->list($this->reader)->getContent(), true);
        $this->assertNothingSecretIn($this->list($this->attacker)->getContent(), true);

        // One live payload goes to every subscriber of #Ops, so it only carries what every employee may read.
        Event::assertDispatched(MessageSent::class, function (MessageSent $event) use ($messageId) {
            if ((int) $event->message['id'] !== (int) $messageId) {
                return false;
            }
            $this->assertLinkRevealsNothing($this->firstOfType($event->message['mentions'], 'message_link'));
            $this->assertNothingSecretIn(json_encode($event->message), true);

            return true;
        });
    }

    #[Test]
    public function test_finding_3_a_structured_link_without_link_text_is_also_filtered_for_each_reader(): void
    {
        // The text holds no `://`, so a reader's view is built from the stored mention alone.
        $sent = $this->send($this->dmOwner, [
            'text'     => 'as discussed',
            'mentions' => [['type' => 'message_link', 'message_id' => $this->dmMessage->id]],
        ]);
        $sent->assertOk();
        $messageId = $sent->json('data.id');
        $this->assertSame(self::SECRET_DM_TEXT, $this->firstOfType($sent->json('data.mentions'), 'message_link')['message_text']);

        $this->assertSame(
            self::SECRET_DM_TEXT,
            $this->firstOfType($this->mentionsSeenBy($this->dmPeer, $messageId), 'message_link')['message_text']
        );
        $this->assertLinkRevealsNothing($this->firstOfType($this->mentionsSeenBy($this->reader, $messageId), 'message_link'));
        $this->assertNothingSecretIn($this->list($this->reader)->getContent(), true);
    }

    #[Test]
    public function test_finding_3_a_link_to_a_message_of_a_public_channel_shows_its_text_to_everyone(): void
    {
        $opsMessage = $this->makeMessage($this->ops, $this->dmPeer, 'Standup moved to 10:00');

        $sent = $this->send($this->attacker, ['text' => "see app://message/{$opsMessage->id}"]);

        $sent->assertOk();
        $mine = $this->firstOfType($sent->json('data.mentions'), 'message_link');
        $this->assertSame('Standup moved to 10:00', $mine['message_text']);
        $this->assertSame('Bob Dmpeer', $mine['author_name']);
        $this->assertSame('Ops', $mine['channel_name']);
        $this->assertSame((int) $this->ops->id, (int) $mine['conversation_id']);

        $theirs = $this->firstOfType($this->mentionsSeenBy($this->reader, $sent->json('data.id')), 'message_link');
        $this->assertSame('Standup moved to 10:00', $theirs['message_text']);
        $this->assertSame('Bob Dmpeer', $theirs['author_name']);
    }

    // ───────── custom mentions: the lookup is bound to the conversation ─────────

    private function customMention(?Conversation $scope, string $name, array $userIds): CustomMention
    {
        return CustomMention::create([
            'conversation_id' => $scope?->id,
            'name'            => $name,
            'display_name'    => $name,
            'user_ids'        => $userIds,
            'created_by'      => $this->dmOwner->id,
            'status'          => 1,
        ]);
    }

    #[Test]
    public function test_finding_3_a_custom_mention_of_another_conversation_is_not_resolved_by_id_or_name(): void
    {
        $hidden = $this->customMention($this->private, 'blackops', [$this->dmOwner->id, $this->dmPeer->id]);

        foreach ([
            'by target_id' => ['type' => 'custom', 'target_id' => $hidden->id],
            'by name'      => ['type' => 'custom', 'display_name' => 'blackops'],
        ] as $label => $item) {
            $response = $this->send($this->attacker, ['text' => 'hello', 'mentions' => [$item]]);

            $response->assertOk();
            $mention = $this->firstOfType($response->json('data.mentions'), 'custom');
            $this->assertSame([], $mention['user_ids'], "{$label}: the group's members are not copied");
            $this->assertFalse($mention['is_targeted']);
            $this->assertStringNotContainsString((string) $this->dmOwner->id . ',', json_encode($mention['user_ids']));

            // The members of the hidden group are not pinged either.
            $this->assertFalse($this->firstOfType($this->mentionsSeenBy($this->dmOwner, $response->json('data.id')), 'custom')['is_targeted'], $label);
        }
    }

    #[Test]
    public function test_finding_3_typing_the_name_of_a_custom_mention_of_another_conversation_pings_nobody(): void
    {
        $this->customMention($this->private, 'blackops', [$this->dmOwner->id]);

        $response = $this->send($this->attacker, ['text' => 'hello @blackops']);

        $response->assertOk();
        $mention = collect($response->json('data.mentions'))->firstWhere('type', 'custom');
        $this->assertSame([], $mention['user_ids'] ?? []);
        $this->assertFalse($this->firstOfType($this->mentionsSeenBy($this->dmOwner, $response->json('data.id')), 'custom')['is_targeted']);
    }

    #[Test]
    public function test_finding_3_a_custom_mention_of_this_conversation_or_of_everyone_still_resolves(): void
    {
        $inOps = $this->customMention($this->ops, 'opsteam', [$this->reader->id]);
        $global = $this->customMention(null, 'everyoneteam', [$this->reader->id]);

        foreach ([[$inOps, 'opsteam'], [$global, 'everyoneteam']] as [$cm, $name]) {
            $response = $this->send($this->attacker, ['text' => 'ping', 'mentions' => [['type' => 'custom', 'display_name' => $name]]]);
            $response->assertOk();
            $this->assertSame([(int) $this->reader->id], $this->firstOfType($response->json('data.mentions'), 'custom')['user_ids'], $name);
            $this->assertTrue($this->firstOfType($this->mentionsSeenBy($this->reader, $response->json('data.id')), 'custom')['is_targeted'], $name);

            $byId = $this->send($this->attacker, ['text' => 'ping', 'mentions' => [['type' => 'custom', 'target_id' => $cm->id]]]);
            $byId->assertOk();
            $this->assertSame([(int) $this->reader->id], $this->firstOfType($byId->json('data.mentions'), 'custom')['user_ids'], "{$name} by id");
        }
    }
}
