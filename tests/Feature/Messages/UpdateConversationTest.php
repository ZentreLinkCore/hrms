<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * PUT /conversations/{id}: a channel's details are edited by its admins, only on channels, and only
 * with values the columns can hold (name and description VARCHAR(255)); a channel photo is a URL
 * the app can load, never a path from somebody's phone.
 */
class UpdateConversationTest extends MessagesFeatureTestCase
{
    private const BASE = '/api/employee/messages/conversations';
    private const CHANNELS_ONLY = 'This is only available for channels.';

    private Account $ann;      // creator of the DM and of the channel
    private Account $bob;
    private Account $manager; // role_access 2: allowed to edit channels, not allowed into other people's DMs

    private Conversation $dm;
    private Conversation $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ann = $this->makeAccount();
        $this->bob = $this->makeAccount();
        $this->manager = $this->makeAccount(['role_access' => 2]);

        $this->dm = $this->makeConversation(
            ['name' => 'dm-ann-bob', 'type' => 'dm', 'is_private' => true, 'created_by' => $this->ann->id],
            [$this->ann->id, $this->bob->id]
        );
        $this->makeMessage($this->dm, $this->ann, 'for Bob only');

        $this->channel = $this->makeConversation(
            ['name' => 'Project Falcon', 'type' => 'channel', 'is_private' => false, 'created_by' => $this->ann->id, 'description' => 'Launch work'],
            [$this->ann->id, $this->bob->id]
        );
    }

    private function update(Account $as, Conversation $conversation, array $payload)
    {
        return $this->actingAs($as, 'sanctum')->putJson(self::BASE . "/{$conversation->id}", $payload);
    }

    private function eventMessages(Conversation $conversation): int
    {
        return DB::table('messages')->where('conversation_id', $conversation->id)->whereNotNull('system_event')->count();
    }

    #[Test]
    public function a_manager_cannot_rename_someone_elses_direct_message_and_nothing_is_written_into_it(): void
    {
        $messagesBefore = DB::table('messages')->where('conversation_id', $this->dm->id)->count();

        $this->update($this->manager, $this->dm, ['name' => 'hijacked'])
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => self::CHANNELS_ONLY]);

        $this->assertSame('dm-ann-bob', Conversation::find($this->dm->id)->name);
        $this->assertSame($messagesBefore, DB::table('messages')->where('conversation_id', $this->dm->id)->count(), 'no channel_renamed row is written into the DM');
        $this->assertSame(0, $this->eventMessages($this->dm));
    }

    #[Test]
    public function the_creator_of_a_direct_message_cannot_rename_it_or_change_its_description(): void
    {
        $this->update($this->ann, $this->dm, ['name' => 'renamed', 'description' => 'now it is a channel'])
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => self::CHANNELS_ONLY]);

        $dm = Conversation::find($this->dm->id);
        $this->assertSame('dm-ann-bob', $dm->name);
        $this->assertNotSame('now it is a channel', $dm->description);
        $this->assertSame(0, $this->eventMessages($this->dm));
    }

    #[Test]
    public function an_announcement_conversation_is_refused_too(): void
    {
        $announcement = $this->makeConversation(['name' => 'Company news', 'type' => 'announcement', 'created_by' => $this->ann->id], [$this->ann->id]);

        $this->update($this->ann, $announcement, ['name' => 'Renamed news'])
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => self::CHANNELS_ONLY]);

        $this->assertSame('Company news', Conversation::find($announcement->id)->name);
    }

    #[Test]
    public function a_name_or_description_longer_than_the_column_is_a_validation_error_not_a_server_error(): void
    {
        $this->update($this->ann, $this->channel, ['name' => str_repeat('n', 300)])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name']);

        $this->update($this->ann, $this->channel, ['description' => str_repeat('d', 256)])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['description']);

        $channel = Conversation::find($this->channel->id);
        $this->assertSame('Project Falcon', $channel->name);
        $this->assertSame('Launch work', $channel->description);
        $this->assertSame(0, $this->eventMessages($this->channel));

        // The longest value the column holds is accepted.
        $this->update($this->ann, $this->channel, ['name' => str_repeat('n', 255)])->assertOk();
        $this->assertSame(255, mb_strlen(Conversation::find($this->channel->id)->name));
    }

    #[Test]
    public function non_boolean_flags_are_a_validation_error(): void
    {
        $this->update($this->ann, $this->channel, ['is_private' => 'banana'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['is_private']);
        $this->update($this->ann, $this->channel, ['requires_approval' => ['x']])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['requires_approval']);

        $channel = Conversation::find($this->channel->id);
        $this->assertFalse((bool) $channel->is_private);
        $this->assertFalse((bool) $channel->requires_approval);
    }

    #[Test]
    public function a_channel_admin_can_still_update_name_description_and_settings_and_the_events_are_recorded(): void
    {
        $this->update($this->ann, $this->channel, [
            'name'              => '  Project Eagle ',
            'description'       => 'New plan',
            'is_private'        => true,
            'requires_approval' => true,
        ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'data'    => [
                    'id'                => $this->channel->id,
                    'name'              => 'Project Eagle',
                    'type'              => 'channel',
                    'description'       => 'New plan',
                    'is_private'        => true,
                    'requires_approval' => true,
                ],
            ]);

        $channel = Conversation::find($this->channel->id);
        $this->assertSame('Project Eagle', $channel->name);
        $this->assertTrue((bool) $channel->is_private);
        $this->assertTrue((bool) $channel->requires_approval);
        $this->assertSame(2, $this->eventMessages($this->channel), 'a rename and a description change are each recorded once');
    }

    #[Test]
    public function a_member_who_is_not_an_admin_still_cannot_update_a_channel_that_has_a_creator(): void
    {
        $this->update($this->bob, $this->channel, ['name' => 'bob-was-here'])
            ->assertStatus(403)
            ->assertJson(['success' => false]);

        $this->assertSame('Project Falcon', Conversation::find($this->channel->id)->name);
    }

    #[Test]
    public function an_avatar_that_is_a_device_file_path_is_refused_and_the_stored_avatar_is_untouched(): void
    {
        $this->update($this->ann, $this->channel, ['avatar' => 'https://cdn.example.test/falcon.png'])->assertOk();

        foreach (['file:///var/mobile/Containers/Data/photo.jpg', 'javascript:alert(1)', '/etc/passwd', 'ftp://host/x.png', 'content://media/external/1', 'storage/messages/../../.env'] as $bad) {
            $this->update($this->ann, $this->channel, ['avatar' => $bad])
                ->assertStatus(422)
                ->assertJsonValidationErrors(['avatar']);
        }

        $this->update($this->ann, $this->channel, ['avatar' => ['a']])->assertStatus(422)->assertJsonValidationErrors(['avatar']);
        $this->update($this->ann, $this->channel, ['avatar' => 'https://cdn.example.test/' . str_repeat('a', 65540)])->assertStatus(422)->assertJsonValidationErrors(['avatar']);

        $this->assertSame('https://cdn.example.test/falcon.png', Conversation::find($this->channel->id)->avatar);
    }

    #[Test]
    public function an_avatar_may_be_an_uploaded_url_a_data_image_a_storage_path_or_cleared(): void
    {
        $accepted = [
            'https://hrms.example.test/storage/messages/0b0c3e5a-1f2d-4c6e-9a7b-3d4e5f607182.png',
            'http://localhost:8000/storage/messages/0b0c3e5a-1f2d-4c6e-9a7b-3d4e5f607182.jpg',
            'data:image/png;base64,iVBORw0KGgo=',
            'storage/messages/0b0c3e5a-1f2d-4c6e-9a7b-3d4e5f607182.webp',
        ];

        foreach ($accepted as $avatar) {
            $this->update($this->ann, $this->channel, ['avatar' => $avatar])
                ->assertOk()
                ->assertJson(['success' => true, 'data' => ['avatar' => $avatar]]);
            $this->assertSame($avatar, Conversation::find($this->channel->id)->avatar);
        }

        $this->update($this->ann, $this->channel, ['avatar' => null])->assertOk()->assertJson(['data' => ['avatar' => null]]);
        $this->assertNull(Conversation::find($this->channel->id)->avatar);
    }
}
