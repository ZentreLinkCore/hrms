<?php

namespace Tests\Feature\Messages;

use App\Models\Message;
use App\Models\MessageAttachment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * `attachments[]` arrives as a free-form request array: its length and each entry's `type`, `size`
 * and `name` must be bounded before anything is stored, broadcast or returned in a list.
 */
class SendMessageAttachmentsValidationTest extends MessagesFeatureTestCase
{
    use UsesPrivatePublicDisk;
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

    private function channelFor($sender)
    {
        return $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'Ops'], [$sender->id]);
    }

    /** A path the upload endpoint would have issued, with its file stored. */
    private function issuedPath(string $extension = 'png'): string
    {
        $name = Str::uuid()->toString() . '.' . $extension;
        Storage::disk('public')->put('messages/' . $name, 'stored upload bytes');

        return 'storage/messages/' . $name;
    }

    private function sendWith($sender, $channel, array $attachments)
    {
        return $this->actingAs($sender, 'sanctum')->postJson(
            "/api/employee/messages/conversations/{$channel->id}/messages",
            ['text' => 'files', 'attachments' => $attachments]
        );
    }

    #[Test]
    public function more_than_ten_attachments_are_refused_before_anything_is_stored(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->channelFor($sender);
        $path = $this->issuedPath();
        $attachments = array_fill(0, 11, ['name' => 'a.png', 'type' => 'image', 'size' => '1 KB', 'path' => $path]);

        $this->sendWith($sender, $channel, $attachments)
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->assertSame(0, Message::count());
        $this->assertSame(0, MessageAttachment::count());
    }

    #[Test]
    public function ten_attachments_are_accepted(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->channelFor($sender);
        $path = $this->issuedPath();
        $attachments = array_fill(0, 10, ['name' => 'a.png', 'type' => 'image', 'size' => '1 KB', 'path' => $path]);

        $this->sendWith($sender, $channel, $attachments)->assertOk()->assertJson(['success' => true]);

        $this->assertSame(10, MessageAttachment::count());
    }

    public static function malformedAttachmentFields(): array
    {
        return [
            'type is an array'            => [['type' => ['image']]],
            'type is an object'           => [['type' => ['a' => 'b']]],
            'type is not a known kind'    => [['type' => 'executable']],
            'type is a very long string'  => [['type' => str_repeat('x', 300)]],
            'size is an array'            => [['size' => ['1 KB']]],
            'size is longer than 20'      => [['size' => str_repeat('9', 21)]],
            'name is an array'            => [['name' => ['a.png']]],
            'name is longer than 255'     => [['name' => str_repeat('n', 256)]],
        ];
    }

    #[Test]
    #[DataProvider('malformedAttachmentFields')]
    public function a_malformed_attachment_entry_is_refused_with_422_and_nothing_is_stored(array $override): void
    {
        $sender = $this->makeAccount();
        $channel = $this->channelFor($sender);
        $entry = ['name' => 'a.png', 'type' => 'image', 'size' => '1 KB', 'path' => $this->issuedPath()] + [];
        $entry = array_merge($entry, $override);

        $this->sendWith($sender, $channel, [$entry])
            ->assertStatus(422)
            ->assertJson(['success' => false, 'message' => 'Invalid attachment.']);

        $this->assertSame(0, Message::count());
        $this->assertSame(0, MessageAttachment::count());
    }

    public static function attachmentKindsTheAppSends(): array
    {
        return [
            'image' => ['image'], 'video' => ['video'], 'audio' => ['audio'], 'voice' => ['voice'],
            'gif' => ['gif'], 'pdf' => ['pdf'], 'excel' => ['excel'], 'file' => ['file'],
        ];
    }

    #[Test]
    #[DataProvider('attachmentKindsTheAppSends')]
    public function every_attachment_kind_the_app_sends_is_accepted_and_stored(string $kind): void
    {
        $sender = $this->makeAccount();
        $channel = $this->channelFor($sender);

        $response = $this->sendWith($sender, $channel, [
            ['name' => 'item.bin', 'type' => $kind, 'size' => '1.2 MB', 'path' => $this->issuedPath()],
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertSame($kind, MessageAttachment::query()->value('type'));
    }

    #[Test]
    public function an_entry_without_type_size_or_name_still_gets_the_defaults(): void
    {
        $sender = $this->makeAccount();
        $channel = $this->channelFor($sender);

        $this->sendWith($sender, $channel, [['path' => $this->issuedPath()]])->assertOk();

        $attachment = MessageAttachment::query()->first();
        $this->assertSame('file', $attachment->type);
        $this->assertSame('0 KB', $attachment->size);
        $this->assertSame('attachment.dat', $attachment->name);
    }
}
