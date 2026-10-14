<?php

namespace Tests\Feature\Messages;

use App\Handlers\Messages\SendMessageHandler;
use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * Editing a message: the sender alone, only where they still belong, never a system event, and never
 * longer than a message can be sent.
 *
 * A system event ("X was removed from #ops by L") is a messages row whose sender_id is the actor, so
 * "only the sender edits" used to let the actor rewrite the channel's audit trail.
 */
class EditMessageAuthorizationTest extends MessagesFeatureTestCase
{
    private const BASE = '/api/employee/messages/conversations';

    private Account $lead;
    private Account $bob;
    private Conversation $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->lead = $this->makeAccount();
        $this->bob = $this->makeAccount();
        $this->channel = $this->makeConversation(
            ['name' => 'ops', 'type' => 'channel', 'is_private' => false, 'created_by' => $this->lead->id],
            [$this->lead->id, $this->bob->id]
        );
    }

    private function edit(Account $as, Conversation $conversation, Message $message, string $text)
    {
        return $this->actingAs($as, 'sanctum')
            ->putJson(self::BASE . "/{$conversation->id}/messages/{$message->id}", ['text' => $text]);
    }

    #[Test]
    public function a_member_can_edit_their_own_message_in_a_channel_they_belong_to(): void
    {
        $message = $this->makeMessage($this->channel, $this->bob, 'first draft');

        $this->edit($this->bob, $this->channel, $message, 'second draft')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.text', 'second draft')
            ->assertJsonPath('data.edited', true);

        $this->assertSame('second draft', $message->fresh()->text);
        $this->assertTrue((bool) $message->fresh()->is_edited);
    }

    #[Test]
    public function the_actor_cannot_rewrite_a_system_event_they_triggered(): void
    {
        // The lead removes Bob through the real endpoint: the system event row is authored by the lead.
        $this->actingAs($this->lead, 'sanctum')
            ->deleteJson(self::BASE . "/{$this->channel->id}/members/{$this->bob->id}")
            ->assertOk();

        $event = Message::where('conversation_id', $this->channel->id)->whereNotNull('system_event')->firstOrFail();
        $this->assertSame((int) $this->lead->id, (int) $event->sender_id);
        $original = $event->text;

        $this->edit($this->lead, $this->channel, $event, 'Bob Smith was promoted to Lead Admin by HR.')
            ->assertStatus(404)
            ->assertJson(['success' => false]);

        $this->assertSame($original, $event->fresh()->text, 'the system event text is untouched');
        $this->assertFalse((bool) $event->fresh()->is_edited);
    }

    #[Test]
    public function a_text_over_the_send_limit_is_refused_with_422_and_nothing_changes(): void
    {
        $message = $this->makeMessage($this->channel, $this->bob, 'short');

        $this->edit($this->bob, $this->channel, $message, str_repeat('a', SendMessageHandler::MAX_TEXT_LENGTH + 1))
            ->assertStatus(422)
            ->assertJson(['success' => false, 'message' => 'A message cannot exceed ' . SendMessageHandler::MAX_TEXT_LENGTH . ' characters.']);

        $this->assertSame('short', $message->fresh()->text);
    }

    #[Test]
    public function a_text_of_exactly_the_limit_is_accepted_counting_characters_not_bytes(): void
    {
        $message = $this->makeMessage($this->channel, $this->bob, 'short');
        $limit = SendMessageHandler::MAX_TEXT_LENGTH;

        $this->edit($this->bob, $this->channel, $message, str_repeat('é', $limit))
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSame($limit, mb_strlen($message->fresh()->text));
    }

    #[Test]
    public function an_empty_edit_is_still_refused_with_422(): void
    {
        $message = $this->makeMessage($this->channel, $this->bob, 'short');

        $this->edit($this->bob, $this->channel, $message, '   ')->assertStatus(422);
        $this->assertSame('short', $message->fresh()->text);
    }

    #[Test]
    public function someone_else_cannot_edit_a_message(): void
    {
        $message = $this->makeMessage($this->channel, $this->bob, 'mine');

        $this->edit($this->lead, $this->channel, $message, 'hijacked')
            ->assertStatus(403)
            ->assertJson(['success' => false, 'message' => 'You can only edit your own messages']);

        $this->assertSame('mine', $message->fresh()->text);
    }

    #[Test]
    public function a_member_removed_from_a_public_channel_cannot_edit_their_old_message(): void
    {
        $message = $this->makeMessage($this->channel, $this->bob, 'before leaving');
        DB::table('conversation_members')->where('conversation_id', $this->channel->id)->where('account_id', $this->bob->id)->delete();

        $this->edit($this->bob, $this->channel, $message, 'edited after leaving')
            ->assertStatus(403)
            ->assertJson(['success' => false]);

        $this->assertSame('before leaving', $message->fresh()->text);
    }

    #[Test]
    public function a_member_removed_from_a_private_channel_cannot_edit_their_old_message(): void
    {
        $private = $this->makeConversation(
            ['name' => 'secret', 'type' => 'channel', 'is_private' => true, 'created_by' => $this->lead->id],
            [$this->lead->id, $this->bob->id]
        );
        $message = $this->makeMessage($private, $this->bob, 'before leaving');
        DB::table('conversation_members')->where('conversation_id', $private->id)->where('account_id', $this->bob->id)->delete();

        $this->edit($this->bob, $private, $message, 'edited after leaving')
            ->assertStatus(404)
            ->assertJson(['success' => false, 'message' => 'Conversation not found']);

        $this->assertSame('before leaving', $message->fresh()->text);
    }

    #[Test]
    public function someone_who_cannot_see_a_conversation_cannot_edit_in_it(): void
    {
        $stranger = $this->makeAccount();
        $dm = $this->makeConversation(['name' => 'dm', 'type' => 'dm', 'is_private' => true], [$this->lead->id, $this->bob->id]);
        $message = $this->makeMessage($dm, $this->bob, 'for the lead only');

        $this->edit($stranger, $dm, $message, 'tampered')->assertStatus(404);

        $this->assertSame('for the lead only', $message->fresh()->text);
    }

    #[Test]
    public function the_sender_can_still_edit_in_a_direct_message(): void
    {
        $dm = $this->makeConversation(['name' => 'dm', 'type' => 'dm', 'is_private' => true], [$this->lead->id, $this->bob->id]);
        $message = $this->makeMessage($dm, $this->bob, 'typo');

        $this->edit($this->bob, $dm, $message, 'fixed')->assertOk();

        $this->assertSame('fixed', $message->fresh()->text);
    }

    #[Test]
    public function a_message_id_from_another_conversation_is_not_found(): void
    {
        $other = $this->makeConversation(['name' => 'other', 'type' => 'channel', 'is_private' => false], [$this->bob->id]);
        $message = $this->makeMessage($other, $this->bob, 'elsewhere');

        $this->edit($this->bob, $this->channel, $message, 'moved')->assertStatus(404);

        $this->assertSame('elsewhere', $message->fresh()->text);
    }

    #[Test]
    public function a_user_made_channel_named_general_still_needs_membership_to_edit(): void
    {
        // The name never makes a channel a system channel: only the is_system flag does.
        $general = $this->makeConversation(
            ['name' => 'General', 'type' => 'channel', 'is_private' => false, 'is_system' => false, 'created_by' => $this->lead->id],
            [$this->lead->id, $this->bob->id]
        );
        $message = $this->makeMessage($general, $this->bob, 'before leaving');
        DB::table('conversation_members')->where('conversation_id', $general->id)->where('account_id', $this->bob->id)->delete();

        $this->edit($this->bob, $general, $message, 'edited after leaving')
            ->assertStatus(403)
            ->assertJson(['success' => false, 'message' => 'You must join this channel before editing messages.']);
        $this->assertSame('before leaving', $message->fresh()->text);

        // A member of the same channel edits as usual.
        $own = $this->makeMessage($general, $this->lead, 'lead draft');
        $this->edit($this->lead, $general, $own, 'lead final')->assertOk();
        $this->assertSame('lead final', $own->fresh()->text);
    }

    #[Test]
    public function the_flagged_system_general_channel_needs_no_membership_row_to_edit(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'type' => 'channel', 'is_private' => false, 'is_system' => true, 'created_by' => null]);
        $message = $this->makeMessage($general, $this->bob, 'no member row for anyone here');
        $this->assertSame(0, $this->memberRowCount($general, $this->bob));

        $this->edit($this->bob, $general, $message, 'edited')->assertOk();

        $this->assertSame('edited', $message->fresh()->text);
    }

    #[Test]
    public function a_default_channel_flagged_as_system_under_another_name_needs_no_membership_row_either(): void
    {
        $support = $this->makeConversation(['name' => 'HR Department Support', 'type' => 'channel', 'is_private' => false, 'is_system' => true, 'created_by' => null]);
        $message = $this->makeMessage($support, $this->bob, 'question');

        $this->edit($this->bob, $support, $message, 'question, reworded')->assertOk();

        $this->assertSame('question, reworded', $message->fresh()->text);
    }
}
