<?php

namespace Tests\Feature\Notification;

use Tests\TestCase;

class NotificationSchemaTest extends TestCase
{
    protected function getMigration(string $filename)
    {
        $path = database_path("migrations/T00002/{$filename}");
        if (!file_exists($path)) {
            $path = database_path("migrations/{$filename}");
        }
        return require $path;
    }

    /**
     * Test notifications migration file exists and is valid.
     */
    public function test_notifications_migration_structure(): void
    {
        $migration = $this->getMigration('2026_10_15_000001_create_notifications_table.php');
        $this->assertNotNull($migration);
        $this->assertTrue(method_exists($migration, 'up'));
        $this->assertTrue(method_exists($migration, 'down'));
    }

    /**
     * Test notification_settings migration file exists and is valid.
     */
    public function test_notification_settings_migration_structure(): void
    {
        $migration = $this->getMigration('2026_10_15_000002_create_notification_settings_table.php');
        $this->assertNotNull($migration);
        $this->assertTrue(method_exists($migration, 'up'));
        $this->assertTrue(method_exists($migration, 'down'));
    }

    /**
     * Test notification_preferences migration file exists and is valid.
     */
    public function test_notification_preferences_migration_structure(): void
    {
        $migration = $this->getMigration('2026_10_15_000003_create_notification_preferences_table.php');
        $this->assertNotNull($migration);
        $this->assertTrue(method_exists($migration, 'up'));
        $this->assertTrue(method_exists($migration, 'down'));
    }
}
