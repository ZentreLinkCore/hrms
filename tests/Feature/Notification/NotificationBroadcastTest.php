<?php

namespace Tests\Feature\Notification;

use App\Actions\Notifications\BroadcastNotificationAction;
use App\Events\Notifications\NotificationCountUpdated;
use App\Events\Notifications\NotificationCreated;
use App\Models\Notification;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class NotificationBroadcastTest extends TestCase
{
    /**
     * Test broadcast event creation and private channel naming.
     */
    public function test_notification_broadcast_channel(): void
    {
        $notification = new Notification([
            'id' => 999,
            'idacct' => 42,
            'type' => 'leave.approved',
            'category' => 'applications_approvals',
            'title' => 'Leave Approved',
            'body' => 'Your leave was approved.',
            'priority' => 'normal',
        ]);

        $createdEvent = new NotificationCreated($notification);
        $channels = $createdEvent->broadcastOn();

        $this->assertCount(1, $channels);
        $this->assertEquals('private-user.42', $channels[0]->name);
        $this->assertEquals('NotificationCreated', $createdEvent->broadcastAs());

        $payload = $createdEvent->broadcastWith();
        $this->assertEquals(999, $payload['id']);
        $this->assertEquals(42, $payload['idacct']);
        $this->assertEquals('leave.approved', $payload['type']);

        $countEvent = new NotificationCountUpdated(42, 5);
        $countChannels = $countEvent->broadcastOn();
        $this->assertEquals('private-user.42', $countChannels[0]->name);
        $this->assertEquals('NotificationCountUpdated', $countEvent->broadcastAs());
        $this->assertEquals(['unread_count' => 5], $countEvent->broadcastWith());
    }

    /**
     * Test BroadcastNotificationAction executes cleanly with Event fake.
     */
    public function test_broadcast_action_dispatches_events(): void
    {
        Event::fake([NotificationCreated::class, NotificationCountUpdated::class]);

        $notification = new Notification([
            'id' => 1001,
            'idacct' => 50,
            'type' => 'payroll.payslip_released',
            'category' => 'payroll_compensation',
            'title' => 'Payslip Released',
            'body' => 'Your payslip is ready',
        ]);

        BroadcastNotificationAction::execute($notification, 3);

        Event::assertDispatched(NotificationCreated::class, function ($e) use ($notification) {
            return $e->notification->id === $notification->id;
        });

        Event::assertDispatched(NotificationCountUpdated::class, function ($e) {
            return $e->idacct === 50 && $e->unreadCount === 3;
        });
    }
}
