<?php

namespace Tests\Feature\Messages;

use App\Actions\Messages\ResolveThreadRootAction;
use App\Handlers\Messages\SendMessageHandler;
use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use App\Queries\Messages\GetMessagesQuery;
use App\Queries\Messages\GetThreadRepliesQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;

/**
 * Shared message links (`/messages/link/{uuid}`): every message carries a random public id, and
 * `GET /api/employee/messages/links/{uuid}` turns it into where it points for the viewer, with the visibility rule of
 * every message list (`Conversation::visibleTo`). Unknown, deleted and not-visible all answer the same 404.
 */
class MessageLinkTest extends MessagesFeatureTestCase
{
    private const V4 = '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/';

    private Account $member;
    private Account $outsider;
    private Conversation $private;

    protected function setUp(): void
    {
        parent::setUp();

        $this->member = $this->makeAccount(['role_access' => 3]);
        $this->outsider = $this->makeAccount(['role_access' => 3]);
        $this->private = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'inner-circle'], [$this->member->id]);
    }

    private function resolve(Account $as, string $uuid)
    {
        return $this->actingAs($as, 'sanctum')->getJson("/api/employee/messages/links/{$uuid}");
    }

    private function insertReply(Conversation $room, int $replyTo, bool $broadcast = false): Message
    {
        return Message::create([
            'conversation_id' => $room->id, 'sender_id' => $this->member->id, 'text' => 'a reply',
            'reply_to_id' => $replyTo, 'is_thread_broadcast' => $broadcast,
        ]);
    }

    // ── The public id ───────────────────────────────────────────────────────────────────────────────────────────

    #[Test]
    public function every_new_message_gets_its_own_random_v4_uuid(): void
    {
        $first = $this->makeMessage($this->private, $this->member, 'one');
        $second = $this->makeMessage($this->private, $this->member, 'two');

        $this->assertMatchesRegularExpression(self::V4, $first->uuid);
        $this->assertMatchesRegularExpression(self::V4, $second->uuid);
        $this->assertNotSame($first->uuid, $second->uuid);
        $this->assertSame($first->uuid, DB::table('messages')->where('id', $first->id)->value('uuid'));
    }

    #[Test]
    public function a_request_cannot_choose_the_uuid_of_a_message(): void
    {
        $chosen = '11111111-1111-4111-8111-111111111111';
        $message = Message::create([
            'conversation_id' => $this->private->id, 'sender_id' => $this->member->id, 'text' => 'hi', 'uuid' => $chosen,
        ]);

        $this->assertNotSame($chosen, $message->fresh()->uuid);
        $this->assertMatchesRegularExpression(self::V4, $message->fresh()->uuid);
    }

    #[Test]
    public function the_message_list_the_thread_and_the_send_response_carry_the_uuid(): void
    {
        $root = $this->makeMessage($this->private, $this->member, 'root');
        $this->actingAs($this->member, 'sanctum');

        $sent = SendMessageHandler::execute(['conversation_id' => $this->private->id, 'text' => 'in thread', 'reply_to' => $root->id]);
        $stored = Message::find($sent['id']);

        $this->assertMatchesRegularExpression(self::V4, $sent['uuid']);
        $this->assertSame($stored->uuid, $sent['uuid']);

        $list = GetMessagesQuery::execute(['conversation_id' => $this->private->id])['messages'];
        $this->assertSame($root->uuid, $list[0]['uuid']);

        $thread = GetThreadRepliesQuery::execute(['conversation_id' => $this->private->id, 'root_id' => $root->id]);
        $this->assertSame($root->uuid, $thread['root']['uuid']);
        $this->assertSame($stored->uuid, $thread['replies'][0]['uuid']);
    }

    // ── Resolving a link: allowed ───────────────────────────────────────────────────────────────────────────────

    #[Test]
    public function a_member_resolves_a_link_to_the_conversation_and_the_message(): void
    {
        $message = $this->makeMessage($this->private, $this->member, 'look at this');

        $this->resolve($this->member, $message->uuid)
            ->assertOk()
            ->assertExactJson(['success' => true, 'data' => [
                'conversation_id' => $this->private->id, 'message_id' => $message->id, 'thread_root_id' => null,
            ]]);
    }

    #[Test]
    public function the_answer_carries_ids_only_never_what_the_message_says(): void
    {
        $message = $this->makeMessage($this->private, $this->member, 'secret salary figures');

        $body = $this->resolve($this->member, $message->uuid)->assertOk()->getContent();

        $this->assertStringNotContainsString('secret salary figures', $body);
        $this->assertStringNotContainsString('inner-circle', $body);
    }

    #[Test]
    public function an_upper_case_uuid_resolves_too(): void
    {
        $message = $this->makeMessage($this->private, $this->member);

        $this->resolve($this->member, strtoupper($message->uuid))->assertOk()->assertJsonPath('data.message_id', $message->id);
    }

    #[Test]
    public function a_public_channel_link_opens_for_a_colleague_who_has_not_joined(): void
    {
        $public = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'open-floor'], [$this->member->id]);
        $message = $this->makeMessage($public, $this->member);

        $this->resolve($this->outsider, $message->uuid)->assertOk()->assertJsonPath('data.conversation_id', $public->id);
    }

    #[Test]
    public function a_reply_that_lives_only_in_its_thread_points_at_the_thread_root(): void
    {
        $root = $this->makeMessage($this->private, $this->member, 'root');
        $reply = $this->insertReply($this->private, $root->id);
        $replyToReply = $this->insertReply($this->private, $reply->id);

        $this->resolve($this->member, $reply->uuid)->assertOk()
            ->assertJsonPath('data.message_id', $reply->id)
            ->assertJsonPath('data.thread_root_id', $root->id);
        $this->resolve($this->member, $replyToReply->uuid)->assertOk()
            ->assertJsonPath('data.thread_root_id', $root->id);
    }

    #[Test]
    public function a_reply_also_sent_to_the_conversation_is_in_the_feed_so_it_has_no_thread_root(): void
    {
        $root = $this->makeMessage($this->private, $this->member, 'root');
        $broadcast = $this->insertReply($this->private, $root->id, true);

        $this->resolve($this->member, $broadcast->uuid)->assertOk()->assertJsonPath('data.thread_root_id', null);
    }

    // ── Resolving a link: refused, all with the same answer ─────────────────────────────────────────────────────

    #[Test]
    public function an_outsider_gets_the_same_404_as_for_a_link_that_does_not_exist(): void
    {
        $message = $this->makeMessage($this->private, $this->member);

        $refused = $this->resolve($this->outsider, $message->uuid)->assertNotFound();
        $unknown = $this->resolve($this->outsider, (string) Str::uuid())->assertNotFound();

        $this->assertSame($unknown->json(), $refused->json());
        $this->assertSame(['success' => false, 'message' => 'Message not found'], $refused->json());
    }

    #[Test]
    public function a_direct_message_link_opens_only_for_its_two_people(): void
    {
        $peer = $this->makeAccount();
        $dm = $this->makeConversation(['type' => 'dm', 'is_private' => true, 'name' => 'dm'], [$this->member->id, $peer->id]);
        $message = $this->makeMessage($dm, $this->member);

        $this->resolve($peer, $message->uuid)->assertOk();
        $this->resolve($this->outsider, $message->uuid)->assertNotFound();
    }

    #[Test]
    public function a_manager_only_channel_link_opens_for_managers_only(): void
    {
        $managers = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'role' => 'manager', 'name' => 'managers'], [$this->member->id]);
        $message = $this->makeMessage($managers, $this->member);

        $this->resolve($this->makeAccount(['role_access' => 2]), $message->uuid)->assertOk();
        $this->resolve($this->outsider, $message->uuid)->assertNotFound();
    }

    #[Test]
    public function a_deleted_message_no_longer_resolves(): void
    {
        $message = $this->makeMessage($this->private, $this->member);
        $message->update(['is_deleted' => true]);

        $this->resolve($this->member, $message->uuid)->assertNotFound();
    }

    #[Test]
    public function an_inactive_account_cannot_open_a_system_channel_message_through_a_link(): void
    {
        $general = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'is_system' => true, 'name' => 'General']);
        $message = $this->makeMessage($general, $this->member);

        $this->resolve($this->makeAccount(['status' => 1]), $message->uuid)->assertOk();
        $this->resolve($this->makeAccount(['status' => 2]), $message->uuid)
            ->assertForbidden()
            ->assertJsonPath('code', 'ACCOUNT_INACTIVE');
    }

    #[Test]
    public function something_that_is_not_a_uuid_never_reaches_the_controller(): void
    {
        $message = $this->makeMessage($this->private, $this->member);
        $resolver = fn (string $path) => rescue(
            fn () => Route::getRoutes()->match(Request::create($path, 'GET'))->getActionMethod(),
            null,
            false
        );

        $this->assertSame('resolveMessageLink', $resolver("/api/employee/messages/links/{$message->uuid}"));
        foreach ([(string) $message->id, 'not-a-uuid', "{$message->uuid}x", "' OR 1=1 --"] as $junk) {
            $path = '/api/employee/messages/links/' . rawurlencode($junk);
            // Only the SPA fallback (or nothing) matches; the resolver never runs, so no message id comes back
            $this->assertNotSame('resolveMessageLink', $resolver($path), $junk);
            $this->assertStringNotContainsString('message_id', (string) $this->resolve($this->member, rawurlencode($junk))->getContent(), $junk);
        }
    }

    #[Test]
    public function a_signed_out_visitor_is_refused(): void
    {
        $message = $this->makeMessage($this->private, $this->member);

        $this->getJson("/api/employee/messages/links/{$message->uuid}")->assertUnauthorized();
    }

    #[Test]
    public function the_link_endpoint_is_rate_limited(): void
    {
        $route = collect(Route::getRoutes()->getRoutes())->first(fn ($r) => $r->uri() === 'api/employee/messages/links/{uuid}');

        $this->assertNotNull($route);
        $this->assertContains('throttle:60,1', $route->gatherMiddleware());
        $this->assertContains('auth:sanctum', $route->gatherMiddleware());
    }

    // ── The thread root (shared with SendMessageHandler) ────────────────────────────────────────────────────────

    #[Test]
    public function the_thread_root_walk_stays_inside_the_conversation_and_stops_on_a_loop(): void
    {
        $root = $this->makeMessage($this->private, $this->member, 'root');
        $reply = $this->insertReply($this->private, $root->id);
        $this->assertSame($root->id, ResolveThreadRootAction::execute($reply));
        $this->assertNull(ResolveThreadRootAction::execute($root));

        // A parent in another conversation is never followed: the walk ends on the id that pointed at it
        $elsewhere = $this->makeConversation(['type' => 'channel', 'name' => 'elsewhere'], [$this->member->id]);
        $foreignRoot = $this->makeMessage($elsewhere, $this->member, 'foreign root');
        $foreignChild = $this->insertReply($elsewhere, $foreignRoot->id);
        $crossLinked = $this->insertReply($this->private, $foreignChild->id);
        $this->assertSame($foreignChild->id, ResolveThreadRootAction::execute($crossLinked));

        // a → b → a
        $a = $this->insertReply($this->private, $root->id);
        $b = $this->insertReply($this->private, $a->id);
        DB::table('messages')->where('id', $a->id)->update(['reply_to_id' => $b->id]);
        $this->assertContains(ResolveThreadRootAction::execute($b->fresh()), [$a->id, $b->id]);
    }
}
