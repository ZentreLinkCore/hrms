<?php

namespace Tests\Feature\Messages;

use App\Events\Messages\MessageSent;
use App\Models\Message;
use App\Models\MessageAttachment;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * Regression tests for code-review findings #1 and #2 of T00001 (both CRITICAL):
 *
 *  #1  an attachment path sent by the client was stored as sent and later handed to unlink(), so a
 *      `../../.env` path let any employee delete files outside the upload folder;
 *  #2  reply_to_id was never checked against the conversation, so replying to a message of a private DM
 *      returned (and broadcast) that message's text to anyone who can post anywhere.
 *
 * Every test goes through the real HTTP endpoints, on a disposable database (see the parent classes).
 */
class SendMessageSecurityTest extends MessagesFeatureTestCase
{
    /** Directories holding sentinel files that live outside the project; removed after each test. */
    private array $tempDirs = [];

    protected function setUp(): void
    {
        parent::setUp();

        // Uploaded and deleted files go to a throw-away copy of the `public` disk, never storage/app/public.
        Storage::fake('public');
    }

    protected function tearDown(): void
    {
        foreach ($this->tempDirs as $dir) {
            foreach (glob($dir . '/*') ?: [] as $file) {
                @unlink($file);
            }
            @rmdir($dir);
        }

        parent::tearDown();
    }

    // ──────────────────────────────── helpers ────────────────────────────────

    private function messagesUrl($conversation, $messageId = null): string
    {
        return "/api/employee/messages/conversations/{$conversation->id}/messages" . ($messageId ? "/{$messageId}" : '');
    }

    private function sendAs($sender, $conversation, array $payload)
    {
        return $this->actingAs($sender, 'sanctum')->postJson($this->messagesUrl($conversation), $payload);
    }

    /** A public channel the given accounts have joined (a channel only accepts posts from its members). */
    private function publicChannel(string $name, array $members)
    {
        return $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => $name], array_map(fn ($a) => $a->id, $members));
    }

    /** A file outside the project and outside storage/app/public that must survive every request. */
    private function sentinelOutsideStorage(): string
    {
        // A short name: the path is stored in message_attachments.path, a varchar(255).
        $dir = rtrim(sys_get_temp_dir(), '/') . '/t1f1_' . bin2hex(random_bytes(3));
        mkdir($dir, 0777, true);
        $this->tempDirs[] = $dir;

        $file = $dir . '/sentinel.txt';
        file_put_contents($file, 'must survive');

        return $file;
    }

    /** The relative path that climbs from $from up to the filesystem root and down to $file. */
    private function climbTo(string $file, string $from): string
    {
        $depth = count(array_filter(explode('/', $from), 'strlen'));

        return str_repeat('../', $depth + 1) . ltrim($file, '/');
    }

    private function issuedPath(string $extension = 'png'): string
    {
        $name = Str::uuid()->toString() . '.' . $extension;
        Storage::disk('public')->put('messages/' . $name, 'stored upload bytes');

        return 'storage/messages/' . $name;
    }

    // ───────────────────────── Finding #1: attachment paths ─────────────────────────

    public static function rejectedAttachmentPaths(): array
    {
        $uuid = '123e4567-e89b-42d3-a456-426614174000';

        return [
            'dot-dot to .env'                       => ['../../.env'],
            'dot-dot to index.php'                  => ['../../../public/index.php'],
            'storage prefix then dot-dot'           => ['storage/../../.env'],
            'dot-dot inside the messages folder'    => ['storage/messages/../../../.env'],
            'absolute path'                         => ['/etc/passwd'],
            'absolute path under storage'           => ['/var/www/html/storage/logs/laravel.log'],
            'windows path'                          => ['C:\\Windows\\win.ini'],
            'http url'                              => ['http://evil.example/payload.png'],
            'https url'                             => ['https://evil.example/payload.gif'],
            'ftp url'                               => ['ftp://evil.example/payload'],
            'file url'                              => ['file:///etc/passwd'],
            'not a path /upload issues'             => ['uploads/attachments/abcdef'],
            'messages folder, name is not a uuid'   => ['storage/messages/not-a-uuid.png'],
            'issued shape, file never uploaded'     => ["storage/messages/{$uuid}.png"],
            'issued shape with a nul byte'          => ["storage/messages/{$uuid}.png\0.php"],
        ];
    }

    #[Test]
    #[DataProvider('rejectedAttachmentPaths')]
    public function test_finding_1_send_rejects_an_attachment_path_that_upload_did_not_issue(string $path): void
    {
        $sender = $this->makeAccount();
        $channel = $this->publicChannel('Ops', [$sender]);

        $response = $this->sendAs($sender, $channel, [
            'text'        => 'see attached',
            'attachments' => [['name' => 'x.png', 'type' => 'image', 'path' => $path]],
        ]);

        $response->assertStatus(422)->assertJson(['success' => false, 'message' => 'Invalid attachment.']);
        $this->assertSame(0, Message::count(), 'a refused send must not leave a message behind');
        $this->assertSame(0, MessageAttachment::count(), 'a refused send must not store the path');
    }

    #[Test]
    public function test_finding_1_send_rejects_a_malformed_attachments_payload(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->publicChannel('Ops', [$sender]);

        foreach ([
            'attachments not a list' => ['attachments' => 'not-a-list'],
            'attachment not an object' => ['attachments' => ['../../.env']],
            'path is an array' => ['attachments' => [['name' => 'x', 'path' => ['../../.env']]]],
        ] as $label => $extra) {
            $this->sendAs($sender, $channel, ['text' => 'hi'] + $extra)
                ->assertStatus(422)
                ->assertJson(['success' => false, 'message' => 'Invalid attachment.']);
        }

        $this->assertSame(0, Message::count());
        $this->assertSame(0, MessageAttachment::count());
    }

    #[Test]
    public function test_finding_1_send_accepts_a_path_issued_by_the_upload_endpoint_and_delete_removes_that_file(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->publicChannel('Ops', [$sender]);
        $path = $this->issuedPath('png');
        $diskPath = substr($path, strlen('storage/'));
        $this->assertTrue(Storage::disk('public')->exists($diskPath));

        $sent = $this->sendAs($sender, $channel, [
            'text'        => 'the photo',
            'attachments' => [['name' => 'photo.png', 'type' => 'image', 'path' => $path]],
        ]);

        $sent->assertOk()->assertJson(['success' => true]);
        $this->assertSame($path, $sent->json('data.attachments.0.path'));
        $this->assertSame($path, MessageAttachment::query()->value('path'));

        $messageId = $sent->json('data.id');
        $this->actingAs($sender, 'sanctum')
            ->deleteJson($this->messagesUrl($channel, $messageId))
            ->assertOk()
            ->assertJson(['success' => true, 'data' => ['isDeleted' => true]]);

        $this->assertFalse(Storage::disk('public')->exists($diskPath), 'the uploaded file is removed with its message');
        $this->assertSame(0, MessageAttachment::count());
    }

    #[Test]
    public function test_finding_1_the_real_upload_endpoint_issues_a_path_that_send_accepts(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->publicChannel('Ops', [$sender]);

        $upload = $this->actingAs($sender, 'sanctum')->post('/api/employee/messages/upload', [
            // A real 1x1 PNG (no GD needed): the endpoint stores the file under its detected content type.
            'file' => \Illuminate\Http\UploadedFile::fake()->createWithContent(
                'holiday.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
            ),
        ], ['Accept' => 'application/json']);

        $upload->assertOk();
        $issued = $upload->json('data.path');
        $this->assertMatchesRegularExpression('#^storage/messages/[0-9a-f-]{36}\.png$#', $issued);

        $this->sendAs($sender, $channel, [
            'text'        => 'uploaded',
            'attachments' => [['name' => 'holiday.png', 'type' => 'image', 'path' => $issued]],
        ])->assertOk()->assertJson(['success' => true, 'data' => ['attachments' => [['path' => $issued]]]]);
    }

    public static function storedPathsThatMustNeverBeUnlinked(): array
    {
        return [
            'climbs out of storage/app/public'          => ['storage_branch'],
            'same, with the storage/ prefix'            => ['storage_prefix'],
            'climbs out of public/'                     => ['public_branch'],
            'dot-dot that stays inside the public disk' => ['inside_disk'],
        ];
    }

    /**
     * The attack of finding #1: a path stored as sent, then removed with the message. The send step now
     * refuses such a path, so the row is planted directly (what data stored before the fix looks like):
     * deleting the message must leave the file alone.
     */
    #[Test]
    #[DataProvider('storedPathsThatMustNeverBeUnlinked')]
    public function test_finding_1_deleting_a_message_never_unlinks_a_file_outside_the_public_disk(string $variant): void
    {
        $sender = $this->makeAccount();
        $channel = $this->publicChannel('Ops', [$sender]);

        if ($variant === 'inside_disk') {
            Storage::disk('public')->put('avatars/keep.png', 'someone elses avatar');
            $rawPath = 'messages/../avatars/keep.png';
            $survivor = fn () => Storage::disk('public')->exists('avatars/keep.png');
        } else {
            $sentinel = $this->sentinelOutsideStorage();
            // storage_branch / storage_prefix start from storage/app/public, public_branch from public/.
            $climb = $this->climbTo($sentinel, $variant === 'public_branch' ? public_path() : storage_path('app/public'));
            $rawPath = $variant === 'storage_prefix' ? 'storage/' . $climb : $climb;
            $survivor = fn () => is_file($sentinel) && file_get_contents($sentinel) === 'must survive';
        }

        $message = $this->makeMessage($channel, $sender, 'with a hostile attachment row');
        MessageAttachment::create([
            'message_id' => $message->id,
            'name'       => 'x',
            'size'       => '1 KB',
            'type'       => 'file',
            'path'       => $rawPath,
        ]);

        $this->actingAs($sender, 'sanctum')
            ->deleteJson($this->messagesUrl($channel, $message->id))
            ->assertOk()
            ->assertJson(['success' => true, 'data' => ['isDeleted' => true]]);

        $this->assertTrue($survivor(), "deleting the message must not unlink a file reached through `{$rawPath}`");
        $this->assertSame(0, Message::whereKey($message->id)->count(), 'the message itself is still deleted');
        $this->assertSame(0, MessageAttachment::where('message_id', $message->id)->count());
    }

    #[Test]
    public function test_finding_1_the_whole_attack_send_then_delete_cannot_remove_a_file_outside_storage(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->publicChannel('Ops', [$sender]);
        $sentinel = $this->sentinelOutsideStorage();

        $response = $this->sendAs($sender, $channel, [
            'text'        => 'attack',
            'attachments' => [['name' => 'x', 'path' => $this->climbTo($sentinel, storage_path('app/public'))]],
        ]);

        // Step 1 is already refused: nothing is stored that step 2 could delete.
        $response->assertStatus(422);
        $this->assertSame(0, Message::count());
        $this->assertFileExists($sentinel);
        $this->assertSame('must survive', file_get_contents($sentinel));
    }

    // ─────────────────────── Finding #2: reply_to_id across conversations ───────────────────────

    private const SECRET_DM_TEXT = 'SECRET-DM-TEXT-9f31';

    /** Ops (public) with $attacker in it, and a private DM between two other accounts holding a secret message. */
    private function opsAndPrivateDm(): array
    {
        $attacker = $this->makeAccount();
        $colleague = $this->makeAccount();
        $ops = $this->publicChannel('Ops', [$attacker, $colleague]);

        $alice = $this->makeAccount(['fname' => 'Alice', 'lname' => 'Dmowner']);
        $bob = $this->makeAccount(['fname' => 'Bob', 'lname' => 'Dmpeer']);
        $dm = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$alice->id, $bob->id]);
        $secret = $this->makeMessage($dm, $alice, self::SECRET_DM_TEXT);

        return [$attacker, $colleague, $ops, $dm, $secret, $alice];
    }

    public static function waysToNameAReplyParent(): array
    {
        return [
            'reply_to_id'         => [fn (int $id) => ['reply_to_id' => $id]],
            'reply_to as a scalar' => [fn (int $id) => ['reply_to' => $id]],
            'reply_to as an object' => [fn (int $id) => ['reply_to' => ['id' => $id]]],
        ];
    }

    #[Test]
    #[DataProvider('waysToNameAReplyParent')]
    public function test_finding_2_a_reply_to_a_message_of_another_conversation_is_rejected_and_discloses_nothing(\Closure $name): void
    {
        [$attacker, , $ops, , $secret, $alice] = $this->opsAndPrivateDm();
        Event::fake([MessageSent::class]);

        $response = $this->sendAs($attacker, $ops, ['text' => 'replying'] + $name((int) $secret->id));

        $response->assertStatus(422)->assertJson([
            'success' => false,
            'message' => 'The message you are replying to was not found.',
        ]);
        $body = $response->getContent();
        $this->assertStringNotContainsString(self::SECRET_DM_TEXT, $body);
        $this->assertStringNotContainsString('Alice', $body);
        $this->assertStringNotContainsString('Dmowner', $body);
        $this->assertNull($response->json('data'));

        $this->assertSame(0, Message::where('conversation_id', $ops->id)->count(), 'nothing was posted in Ops');
        Event::assertNotDispatched(MessageSent::class);
    }

    #[Test]
    public function test_finding_2_every_message_id_outside_the_conversation_is_refused_including_a_private_channel_and_a_missing_id(): void
    {
        [$attacker, , $ops, , $secret, $alice] = $this->opsAndPrivateDm();
        $private = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'board'], [$alice->id]);
        $privateMessage = $this->makeMessage($private, $alice, 'SECRET-PRIVATE-CHANNEL-TEXT');
        $managerOnly = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'role' => 'manager', 'name' => 'managers']);
        $managerMessage = $this->makeMessage($managerOnly, $alice, 'SECRET-MANAGER-TEXT');

        foreach ([$privateMessage->id, $managerMessage->id, 987654321] as $parentId) {
            $response = $this->sendAs($attacker, $ops, ['text' => 'replying', 'reply_to_id' => $parentId]);

            $response->assertStatus(422)->assertJson(['message' => 'The message you are replying to was not found.']);
            $this->assertStringNotContainsString('SECRET-', $response->getContent());
        }

        $this->assertSame(0, Message::where('conversation_id', $ops->id)->count());
    }

    #[Test]
    public function test_finding_2_a_reply_to_a_message_of_the_same_conversation_still_returns_and_broadcasts_its_text(): void
    {
        [$attacker, $colleague, $ops] = $this->opsAndPrivateDm();
        $parent = $this->makeMessage($ops, $colleague, 'Lunch at noon?');
        Event::fake([MessageSent::class]);

        $response = $this->sendAs($attacker, $ops, ['text' => 'Sounds good', 'reply_to_id' => $parent->id]);

        $response->assertOk()->assertJson([
            'success' => true,
            'data'    => [
                'reply_to_id' => $parent->id,
                'replyTo'     => ['id' => $parent->id, 'text' => 'Lunch at noon?'],
            ],
        ]);
        $this->assertSame($parent->id, (int) Message::where('text', 'Sounds good')->value('reply_to_id'));

        // The live payload carries the reply's parent for members of Ops (same conversation: no disclosure).
        Event::assertDispatched(
            MessageSent::class,
            fn (MessageSent $e) => $e->conversationId === (int) $ops->id
                && ($e->message['replyTo']['text'] ?? null) === 'Lunch at noon?'
        );
    }

    #[Test]
    public function test_finding_2_the_broadcast_of_an_accepted_reply_never_carries_another_conversations_text(): void
    {
        [$attacker, , $ops, , $secret] = $this->opsAndPrivateDm();
        Event::fake([MessageSent::class]);

        // A rejected attack followed by an ordinary message: the only MessageSent is the ordinary one.
        $this->sendAs($attacker, $ops, ['text' => 'attack', 'reply_to_id' => $secret->id])->assertStatus(422);
        $this->sendAs($attacker, $ops, ['text' => 'ordinary'])->assertOk();

        Event::assertDispatchedTimes(MessageSent::class, 1);
        Event::assertDispatched(MessageSent::class, function (MessageSent $e) {
            return $e->message['text'] === 'ordinary'
                && $e->message['replyTo'] === null
                && !str_contains(json_encode($e->message), self::SECRET_DM_TEXT);
        });
    }
}
