<?php

namespace Tests\Unit;

use Tests\TestCase;

/**
 * Code review finding #15: a messaging branch forced the MySQL session time zone for the whole
 * application (`'timezone' => env('DB_TIMEZONE', '+08:00')`) and called `date_default_timezone_set`
 * from the service provider (Laravel already does that from APP_TIMEZONE). TIMESTAMP columns are
 * converted on read through the session zone, so on a server running UTC every existing timestamp
 * (messages, attendance, payroll) would read 8 hours later after the deploy.
 *
 * The connection must not force a zone unless the environment sets DB_TIMEZONE explicitly, and the
 * provider must not reset PHP's default zone.
 */
class DatabaseTimezoneConfigTest extends TestCase
{
    public function test_finding_15_the_mysql_connection_does_not_force_a_session_time_zone(): void
    {
        $configured = config('database.connections.mysql.timezone');

        // Only an explicit DB_TIMEZONE may set it; there is no built-in default such as '+08:00'.
        $explicit = env('DB_TIMEZONE');
        $this->assertSame(
            $explicit === null || $explicit === '' ? null : $explicit,
            $configured === '' ? null : $configured,
            'config/database.php forces a MySQL session time zone that DB_TIMEZONE did not ask for.'
        );
    }

    public function test_finding_15_the_connection_config_file_has_no_default_zone(): void
    {
        $source = file_get_contents(config_path('database.php'));

        $this->assertNotFalse($source);
        $this->assertDoesNotMatchRegularExpression(
            '/[\'"]timezone[\'"]\s*=>\s*env\(\s*[\'"]DB_TIMEZONE[\'"]\s*,\s*[\'"][^\'"]+[\'"]\s*\)/',
            $source,
            "config/database.php defaults a connection's session time zone."
        );
        $this->assertStringNotContainsString('+08:00', $source);
    }

    public function test_finding_15_the_service_provider_does_not_reset_the_php_time_zone(): void
    {
        $source = file_get_contents(app_path('Providers/AppServiceProvider.php'));

        $this->assertNotFalse($source);
        $this->assertStringNotContainsString(
            'date_default_timezone_set',
            $source,
            'AppServiceProvider overrides the PHP default time zone, which Laravel already sets from APP_TIMEZONE.'
        );
    }

    public function test_finding_15_php_runs_in_the_configured_application_time_zone(): void
    {
        // Laravel sets this from config('app.timezone') on its own, with no help from the provider.
        $this->assertSame(config('app.timezone'), date_default_timezone_get());
    }
}
