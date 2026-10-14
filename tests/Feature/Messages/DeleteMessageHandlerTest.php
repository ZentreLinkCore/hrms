<?php

namespace Tests\Feature\Messages;

use App\Events\Messages\UnreadCountUpdated;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\MessageReaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;

/**
 * Deleting a message: authorization, the thread cascade, the files it owns, and the unread counts
 * its delete broadcast carries (from the stored read position, never from the cache).
 */
class DeleteMessageHandlerTest extends MessagesFeatureTestCase
{
    use UsesPrivatePublicDisk;
    use CountsQueries;

    protected function setUp(): void
    {
        parent::setUp();

        $this->usePrivatePublicDisk();
    }

    protected function tearDown(): void
    {
        $this->removePrivatePublicDisk();

        parent::tearDown();
    }

    private function url($channel, $messageId): string
    {
        return "/api/employee/messages/conversations/{$channel->id}/messages/{$messageId}";
    }

    private function deleteAs($user, $channel, $messageId)
    {
        return $this->actingAs($user, 'sanctum')->deleteJson($this->url($channel, $messageId));
    }

    private function publicChannel(array $members)
    {
        return $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'Ops'],
            array_map(fn ($a) => $a->id, $members)
        );
    }

    /** Stores a file as the upload endpoint would and returns its `storage/...` path. */
    private function storedFile(): string
    {
        $name = Str::uuid()->toString() . '.png';
        Storage::disk('public')->put('messages/' . $name, 'bytes');

        return 'storage/messages/' . $name;
    }

    private function attach(Message $message, string $path): MessageAttachment
    {
        return MessageAttachment::create([
            'message_id' => $message->id,
            'name'       => 'photo.png',
            'size'       => '1 KB',
            'type'       => 'image',
            'path'       => $path,
        ]);
    }

    private function diskPath(string $path): string
    {
        return substr($path, strlen('storage/'));
    }

    /** @var \ArrayObject<int, int> transaction depth at which each user's broadcast was dispatched */
    private \ArrayObject $broadcastDepths;

    /** @return \ArrayObject<int, int> unread count carried to each user by the delete's broadcasts */
    private function captureUnreadBroadcasts(): \ArrayObject
    {
        $received = new \ArrayObject();
        $this->broadcastDepths = new \ArrayObject();
        Event::listen(UnreadCountUpdated::class, function (UnreadCountUpdated $event) use ($received) {
            $received[$event->userId] = $event->unreadCount;
            $this->broadcastDepths[$event->userId] = DB::transactionLevel();
        });

        return $received;
    }

    // ───────────────────────────── authorization ─────────────────────────────

    #[Test]
    public function only_the_sender_can_delete_a_message(): void
    {
        $sender = $this->makeAccount();
        $other = $this->makeAccount();
        $channel = $this->publicChannel([$sender, $other]);
        $message = $this->makeMessage($channel, $sender);

        $this->deleteAs($other, $channel, $message->id)
            ->assertStatus(403)
            ->assertJson(['success' => false, 'message' => 'You can only delete your own messages']);

        $this->assertTrue(Message::whereKey($message->id)->exists());
    }

    #[Test]
    public function a_message_of_another_conversation_is_not_found(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->publicChannel([$sender]);
        $elsewhere = $this->publicChannel([$sender]);
        $message = $this->makeMessage($elsewhere, $sender);

        $this->deleteAs($sender, $channel, $message->id)->assertStatus(404);

        $this->assertTrue(Message::whereKey($message->id)->exists());
    }

    // ───────────────────────────── cascade ─────────────────────────────

    #[Test]
    public function deleting_a_thread_root_removes_every_reply_reaction_and_attachment_and_nothing_else(): void
    {
        $sender = $this->makeAccount();
        $other = $this->makeAccount();
        $channel = $this->publicChannel([$sender, $other]);

        $root = $this->makeMessage($channel, $sender, 'root');
        $reply = Message::create(['conversation_id' => $channel->id, 'sender_id' => $other->id, 'text' => 'reply', 'reply_to_id' => $root->id]);
        $subReply = Message::create(['conversation_id' => $channel->id, 'sender_id' => $sender->id, 'text' => 'sub', 'reply_to_id' => $reply->id]);
        $unrelated = $this->makeMessage($channel, $other, 'unrelated');
        $rootFile = $this->storedFile();
        $replyFile = $this->storedFile();
        $keptFile = $this->storedFile();
        $this->attach($root, $rootFile);
        $this->attach($reply, $replyFile);
        $this->attach($unrelated, $keptFile);
        MessageReaction::create(['message_id' => $reply->id, 'account_id' => $sender->id, 'emoji' => '👍']);

        $response = $this->deleteAs($sender, $channel, $root->id)->assertOk();

        $response->assertJson(['success' => true, 'data' => ['isDeleted' => true, 'isThreadRoot' => true]]);
        $this->assertEqualsCanonicalizing([$root->id, $reply->id, $subReply->id], $response->json('data.deletedMessageIds'));
        $this->assertSame(0, Message::whereIn('id', [$root->id, $reply->id, $subReply->id])->count());
        $this->assertSame(0, MessageReaction::count());
        $this->assertSame([$unrelated->id], MessageAttachment::pluck('message_id')->map(fn ($id) => (int) $id)->all());
        $this->assertFalse(Storage::disk('public')->exists($this->diskPath($rootFile)));
        $this->assertFalse(Storage::disk('public')->exists($this->diskPath($replyFile)));
        $this->assertTrue(Storage::disk('public')->exists($this->diskPath($keptFile)), 'another message\'s file was removed');
        $this->assertTrue(Message::whereKey($unrelated->id)->exists());
    }

    #[Test]
    public function deleting_a_reply_removes_only_that_reply_and_re_parents_its_replies(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->publicChannel([$sender]);
        $root = $this->makeMessage($channel, $sender, 'root');
        $reply = Message::create(['conversation_id' => $channel->id, 'sender_id' => $sender->id, 'text' => 'reply', 'reply_to_id' => $root->id]);
        $subReply = Message::create(['conversation_id' => $channel->id, 'sender_id' => $sender->id, 'text' => 'sub', 'reply_to_id' => $reply->id]);

        $response = $this->deleteAs($sender, $channel, $reply->id)->assertOk();

        $response->assertJson(['data' => ['isThreadRoot' => false, 'deletedMessageIds' => [$reply->id]]]);
        $this->assertFalse(Message::whereKey($reply->id)->exists());
        $this->assertSame($root->id, (int) Message::find($subReply->id)->reply_to_id);
        $this->assertTrue(Message::whereKey($root->id)->exists());
    }

    // ───────────────────────────── files ─────────────────────────────

    #[Test]
    public function a_file_another_message_still_references_is_kept_until_its_last_message_goes(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->publicChannel([$sender]);
        $shared = $this->storedFile();
        $first = $this->makeMessage($channel, $sender, 'first');
        $second = $this->makeMessage($channel, $sender, 'second');
        $this->attach($first, $shared);
        $this->attach($second, $shared);

        $this->deleteAs($sender, $channel, $first->id)->assertOk();
        $this->assertTrue(Storage::disk('public')->exists($this->diskPath($shared)), 'the file is still used by the second message');

        $this->deleteAs($sender, $channel, $second->id)->assertOk();
        $this->assertFalse(Storage::disk('public')->exists($this->diskPath($shared)));
    }

    #[Test]
    public function a_failure_inside_the_transaction_leaves_the_files_the_rows_and_the_broadcasts_untouched(): void
    {
        $sender = $this->makeAccount();
        $member = $this->makeAccount();
        $channel = $this->publicChannel([$sender, $member]);
        $message = $this->makeMessage($channel, $sender, 'with a photo');
        $file = $this->storedFile();
        $this->attach($message, $file);

        $received = $this->captureUnreadBroadcasts();
        // The message row is the last thing removed: the attachment rows are already deleted when it fails.
        Message::deleting(function () {
            throw new \RuntimeException('injected failure before the commit');
        });

        $response = $this->deleteAs($sender, $channel, $message->id);

        $this->assertGreaterThanOrEqual(400, $response->getStatusCode());
        $this->assertTrue(Storage::disk('public')->exists($this->diskPath($file)), 'the file was unlinked although the delete rolled back');
        $this->assertSame(1, MessageAttachment::count(), 'the attachment row must survive the rollback');
        $this->assertTrue(Message::whereKey($message->id)->exists());
        $this->assertCount(0, $received, 'a broadcast was sent for a delete that rolled back');
    }

    // ───────────────────────────── unread counts ─────────────────────────────

    #[Test]
    public function the_delete_broadcast_carries_each_members_real_unread_count_even_with_a_cold_cache(): void
    {
        $sender = $this->makeAccount();
        $reader = $this->makeAccount();
        $lagging = $this->makeAccount();
        $channel = $this->publicChannel([$sender, $reader, $lagging]);

        $messages = [];
        for ($i = 1; $i <= 6; $i++) {
            $messages[$i] = $this->makeMessage($channel, $sender, "message {$i}");
        }
        // $reader has read up to message 3, $lagging has read nothing; no cache entry exists for either.
        DB::table('conversation_members')->where('conversation_id', $channel->id)->where('account_id', $reader->id)
            ->update(['last_read_message_id' => $messages[3]->id]);

        $received = $this->captureUnreadBroadcasts();

        $this->deleteAs($sender, $channel, $messages[6]->id)->assertOk();

        $this->assertSame(0, $received[$sender->id], 'the sender\'s own devices carry 0');
        $this->assertSame(2, $received[$reader->id], 'messages 4 and 5 are unread (6 is gone)');
        $this->assertSame(5, $received[$lagging->id], 'messages 1 to 5 are unread');
    }

    #[Test]
    public function the_delete_broadcasts_are_sent_only_after_the_commit(): void
    {
        $sender = $this->makeAccount();
        $member = $this->makeAccount();
        $channel = $this->publicChannel([$sender, $member]);
        $first = $this->makeMessage($channel, $sender, 'one');
        $second = $this->makeMessage($channel, $sender, 'two');

        $baseline = DB::transactionLevel();
        $received = $this->captureUnreadBroadcasts();

        $this->deleteAs($sender, $channel, $second->id)->assertOk();

        $this->assertArrayHasKey($member->id, $received);
        foreach ($this->broadcastDepths as $userId => $depth) {
            $this->assertSame($baseline, $depth, "the broadcast to {$userId} was sent inside the open transaction");
        }
        $this->assertSame(1, $received[$member->id]);
        $this->assertNotNull($first);
    }

    #[Test]
    public function the_delete_costs_the_same_number_of_queries_with_three_members_or_thirty(): void
    {
        $this->freezeTime();

        $measure = function (int $memberCount) {
            $sender = $this->makeAccount();
            $members = [$sender];
            for ($i = 1; $i < $memberCount; $i++) {
                $members[] = $this->makeAccount();
            }
            $channel = $this->publicChannel($members);
            $this->makeMessage($channel, $sender, 'keep');
            $doomed = $this->makeMessage($channel, $sender, 'delete me');

            $queries = $this->captureQueries(function () use ($sender, $channel, $doomed) {
                $this->deleteAs($sender, $channel, $doomed->id)->assertOk();
            });

            return $queries;
        };

        $few = $measure(3);
        $many = $measure(30);

        $this->assertSame(count($few), count($many), 'A delete runs ' . count($few) . ' queries with 3 members but ' . count($many) . ' with 30.');
        $this->assertSame([], $this->queriesOn($many, 'accounts'), 'full account rows were loaded only to read member ids');
    }
}
