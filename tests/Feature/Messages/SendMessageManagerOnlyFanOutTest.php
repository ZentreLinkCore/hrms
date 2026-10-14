<?php

namespace Tests\Feature\Messages;

use App\Events\Messages\UnreadCountUpdated;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Test;

/**
 * A manager-only channel (`role = 'manager'`) is visible only to role_access 1, 2 and 7. A membership
 * row held by anyone else (an employee who joined it before the restriction, or through a bug) must
 * not receive the channel's message previews over the live `UnreadCountUpdated` event.
 */
class SendMessageManagerOnlyFanOutTest extends MessagesFeatureTestCase
{
    use CountsQueries;

    private function sendText($sender, $channel, string $text)
    {
        return $this->actingAs($sender, 'sanctum')->postJson(
            "/api/employee/messages/conversations/{$channel->id}/messages",
            ['text' => $text]
        );
    }

    #[Test]
    public function a_member_who_may_not_see_a_manager_only_channel_receives_no_preview_of_its_messages(): void
    {
        $manager = $this->makeAccount(['role_access' => 1]);
        $coManager = $this->makeAccount(['role_access' => 2]);
        $hrLead = $this->makeAccount(['role_access' => 7]);
        $intruder = $this->makeAccount(['role_access' => 3]);
        $channel = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'role' => 'manager', 'name' => 'Managers'],
            [$manager->id, $coManager->id, $hrLead->id, $intruder->id]
        );

        $received = [];
        Event::listen(UnreadCountUpdated::class, function (UnreadCountUpdated $event) use (&$received) {
            $received[$event->userId] = $event->lastMessage;
        });

        $this->sendText($manager, $channel, 'Confidential: layoff list ready')->assertOk();

        $this->assertArrayNotHasKey($intruder->id, $received, 'the employee row received the restricted channel\'s text');
        $this->assertSame('Confidential: layoff list ready', $received[$coManager->id] ?? null);
        $this->assertSame('Confidential: layoff list ready', $received[$hrLead->id] ?? null);
        $this->assertSame('Confidential: layoff list ready', $received[$manager->id] ?? null, 'the sender\'s own devices are still told');
        foreach ($received as $text) {
            $this->assertSame('Confidential: layoff list ready', $text);
        }
        $this->assertCount(3, $received);
    }

    #[Test]
    public function an_ordinary_channel_still_tells_every_member(): void
    {
        $sender = $this->makeAccount(['role_access' => 3]);
        $colleague = $this->makeAccount(['role_access' => 3]);
        $channel = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'Ops'],
            [$sender->id, $colleague->id]
        );

        $received = [];
        Event::listen(UnreadCountUpdated::class, function (UnreadCountUpdated $event) use (&$received) {
            $received[$event->userId] = $event->lastMessage;
        });

        $this->sendText($sender, $channel, 'lunch at 12')->assertOk();

        $this->assertSame('lunch at 12', $received[$colleague->id] ?? null);
        $this->assertSame('lunch at 12', $received[$sender->id] ?? null);
    }

    #[Test]
    public function the_role_check_costs_one_query_whatever_the_member_count(): void
    {
        $this->freezeTime();

        $measure = function (int $memberCount) {
            $manager = $this->makeAccount(['role_access' => 1]);
            $members = [$manager->id];
            for ($i = 1; $i < $memberCount; $i++) {
                $members[] = $this->makeAccount(['role_access' => $i % 2 ? 2 : 3])->id;
            }
            $channel = $this->makeConversation(
                ['type' => 'channel', 'is_private' => false, 'role' => 'manager', 'name' => 'Managers'],
                $members
            );

            return count($this->captureQueries(function () use ($manager, $channel) {
                $this->sendText($manager, $channel, 'cost check')->assertOk();
            }));
        };

        $few = $measure(3);
        $many = $measure(30);

        $this->assertSame($few, $many, "A send runs {$few} queries with 3 members but {$many} with 30 in a manager-only channel.");
    }
}
