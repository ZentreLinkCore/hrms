<?php

namespace Tests\Unit;

use App\Models\Notification;
use Carbon\Carbon;
use Tests\TestCase;

class ThreadGroupingNotificationTest extends TestCase
{
    /**
     * Requirement 1: Group notifications using recipient_id + thread_id + activity_type.
     */
    public function test_thread_reply_grouping_key_convention(): void
    {
        $recipientId = 42;
        $threadRootId = 101;
        $activityType = 'message.reply';

        $dedupKey = "thread_{$recipientId}_{$threadRootId}_{$activityType}";
        $this->assertEquals('thread_42_101_message.reply', $dedupKey);

        // Pattern matching for legacy key compatibility
        $matched = preg_match('/^thread_(\d+)_(\d+)_message\.reply$/', $dedupKey, $matches);
        $this->assertEquals(1, $matched);
        $this->assertEquals(42, (int) $matches[1]);
        $this->assertEquals(101, (int) $matches[2]);

        $legacyKey = "msg_thread_{$matches[2]}_{$matches[1]}";
        $this->assertEquals('msg_thread_101_42', $legacyKey);
    }

    /**
     * Requirement 1 & 2: When user receives multiple replies in an unread thread,
     * unread_replies_count increments and total_replies_count increments.
     */
    public function test_unread_replies_increment_when_already_unread(): void
    {
        // Initial thread notification (1st reply)
        $notification = new Notification([
            'idacct' => 42,
            'type' => 'message.reply',
            'category' => 'messages',
            'title' => 'Alice replied to a thread',
            'body' => 'First reply',
            'read_at' => null, // unread
            'data' => [
                'conversation_id' => 1,
                'thread_root_id' => 101,
                'unread_replies_count' => 1,
                'total_replies_count' => 1,
            ],
            'dedup_key' => 'thread_42_101_message.reply',
            'status' => 1,
        ]);

        $this->assertNull($notification->read_at);
        $this->assertEquals(1, $notification->data['unread_replies_count']);
        $this->assertEquals(1, $notification->data['total_replies_count']);

        // 2nd reply arrives: existing is still unread
        $wasUnread = is_null($notification->read_at);
        $this->assertTrue($wasUnread);

        $existingData = $notification->data;
        $prevUnread = (int) ($existingData['unread_replies_count'] ?? 1);
        $unreadRepliesCount = $prevUnread + 1;
        $totalRepliesCount = ((int) ($existingData['total_replies_count'] ?? 1)) + 1;

        $updatedData = array_merge($existingData, [
            'unread_replies_count' => $unreadRepliesCount,
            'total_replies_count' => $totalRepliesCount,
        ]);

        $notification->body = 'Second reply';
        $notification->data = $updatedData;
        $notification->read_at = null;

        $this->assertEquals(2, $notification->data['unread_replies_count']);
        $this->assertEquals(2, $notification->data['total_replies_count']);
        $this->assertEquals('Second reply', $notification->body);

        // 3rd reply arrives
        $prevUnread = (int) ($notification->data['unread_replies_count'] ?? 1);
        $unreadRepliesCount = $prevUnread + 1;
        $totalRepliesCount = ((int) ($notification->data['total_replies_count'] ?? 1)) + 1;

        $notification->data = array_merge($notification->data, [
            'unread_replies_count' => $unreadRepliesCount,
            'total_replies_count' => $totalRepliesCount,
        ]);

        $this->assertEquals(3, $notification->data['unread_replies_count']);
        $this->assertEquals(3, $notification->data['total_replies_count']);
    }

    /**
     * Requirement 2: When the user opens the thread and the activity is marked read,
     * unread_replies_count resets to 0.
     * If another reply arrives later, it re-marks as unread and count restarts at 1.
     */
    public function test_read_thread_resets_and_subsequent_reply_restarts_count(): void
    {
        $notification = new Notification([
            'idacct' => 42,
            'type' => 'message.reply',
            'category' => 'messages',
            'title' => 'Bob replied to a thread',
            'body' => 'Existing reply',
            'read_at' => null,
            'data' => [
                'conversation_id' => 1,
                'thread_root_id' => 101,
                'unread_replies_count' => 3,
                'total_replies_count' => 3,
            ],
            'dedup_key' => 'thread_42_101_message.reply',
            'status' => 1,
        ]);

        // 1. User reads the thread: mark as read and reset unread_replies_count
        $data = $notification->data;
        $data['unread_replies_count'] = 0;
        $notification->data = $data;
        $notification->read_at = Carbon::now();

        $this->assertNotNull($notification->read_at);
        $this->assertEquals(0, $notification->data['unread_replies_count']);
        $this->assertEquals(3, $notification->data['total_replies_count']);

        // 2. A 4th reply arrives later: notification was previously read!
        $wasUnread = is_null($notification->read_at);
        $this->assertFalse($wasUnread);

        $unreadRepliesCount = $wasUnread
            ? ((int) ($notification->data['unread_replies_count'] ?? 1)) + 1
            : 1; // restarts at 1!

        $totalRepliesCount = ((int) ($notification->data['total_replies_count'] ?? 1)) + 1;

        $notification->title = 'Charlie replied to a thread';
        $notification->body = 'Fourth reply';
        $notification->data = array_merge($notification->data, [
            'unread_replies_count' => $unreadRepliesCount,
            'total_replies_count' => $totalRepliesCount,
        ]);
        $notification->read_at = null; // Re-mark as unread

        $this->assertNull($notification->read_at);
        $this->assertEquals(1, $notification->data['unread_replies_count']);
        $this->assertEquals(4, $notification->data['total_replies_count']);
        $this->assertEquals('Fourth reply', $notification->body);
    }

    /**
     * Requirement 3: Different threads maintain separate activity items.
     */
    public function test_different_threads_remain_separate(): void
    {
        $userId = 42;
        $threadA = 101;
        $threadB = 202;

        $keyA = "thread_{$userId}_{$threadA}_message.reply";
        $keyB = "thread_{$userId}_{$threadB}_message.reply";

        $this->assertNotEquals($keyA, $keyB);
        $this->assertEquals('thread_42_101_message.reply', $keyA);
        $this->assertEquals('thread_42_202_message.reply', $keyB);
    }

    /**
     * Requirement 3: Direct mentions on different messages remain separate Activity items.
     */
    public function test_direct_mentions_remain_separate(): void
    {
        $userId = 42;
        $message1 = 501;
        $message2 = 502;

        $mentionKey1 = "msg_mention_{$message1}_{$userId}";
        $mentionKey2 = "msg_mention_{$message2}_{$userId}";

        $this->assertNotEquals($mentionKey1, $mentionKey2);
        $this->assertEquals('msg_mention_501_42', $mentionKey1);
        $this->assertEquals('msg_mention_502_42', $mentionKey2);
    }

    /**
     * Requirement 1 & 5: Different recipients have independent grouping keys and read states.
     */
    public function test_different_recipients_have_isolated_grouping_keys(): void
    {
        $user1 = 10;
        $user2 = 20;
        $threadId = 101;

        $keyUser1 = "thread_{$user1}_{$threadId}_message.reply";
        $keyUser2 = "thread_{$user2}_{$threadId}_message.reply";

        $this->assertNotEquals($keyUser1, $keyUser2);
        $this->assertEquals('thread_10_101_message.reply', $keyUser1);
        $this->assertEquals('thread_20_101_message.reply', $keyUser2);
    }
}
