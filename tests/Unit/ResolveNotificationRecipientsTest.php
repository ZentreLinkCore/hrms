<?php

namespace Tests\Unit;

use App\Actions\Notifications\ResolveNotificationRecipientsAction;
use Tests\TestCase;

class ResolveNotificationRecipientsTest extends TestCase
{
    /**
     * Test empty accounts scope returns empty array.
     */
    public function test_empty_accounts_scope_returns_empty(): void
    {
        $recipients = ResolveNotificationRecipientsAction::execute([
            'scope' => 'accounts',
            'account_ids' => [],
        ]);

        $this->assertIsArray($recipients);
        $this->assertEmpty($recipients);
    }

    /**
     * Test exclusion logic filters out specified account IDs.
     */
    public function test_exclusion_filters_out_recipient_ids(): void
    {
        $recipients = ResolveNotificationRecipientsAction::execute([
            'scope' => 'accounts',
            'account_ids' => [101, 102, 103],
            'exclude_ids' => [101],
        ]);

        $this->assertIsArray($recipients);
        $this->assertNotContains(101, $recipients);
    }
}
