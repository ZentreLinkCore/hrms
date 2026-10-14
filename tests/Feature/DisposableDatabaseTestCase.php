<?php

namespace Tests\Feature;

use App\Models\Account;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Sandbox for Feature tests that need real tables.
 *
 * RefreshDatabase runs `migrate:fresh` once per run and wraps every test in a transaction, so
 * these tests must never boot against a real database. They only run when the connection points
 * at a database whose name ends in `_test` (start a disposable MySQL and pass DB_* through the
 * process environment); otherwise they are skipped before anything is migrated.
 */
abstract class DisposableDatabaseTestCase extends TestCase
{
    use RefreshDatabase {
        refreshTestDatabase as protected migrateDisposableDatabase;
    }

    private static int $sequence = 0;

    protected function refreshTestDatabase()
    {
        $database = (string) DB::connection()->getDatabaseName();

        if (!str_ends_with($database, '_test')) {
            $this->markTestSkipped("This test migrates the database; `{$database}` is not a disposable `*_test` database.");
        }

        $this->migrateDisposableDatabase();
    }

    protected function setUp(): void
    {
        parent::setUp();

        // No broadcast server in tests: events are accepted and dropped.
        config(['broadcasting.default' => 'null']);
    }

    protected function nextSequence(): int
    {
        return ++self::$sequence;
    }

    protected function makeAccount(array $attributes = []): Account
    {
        $n = $this->nextSequence();

        return Account::create($attributes + [
            'empid'       => sprintf('T%05d', $n),
            'fname'       => 'Test',
            'lname'       => "User{$n}",
            'email'       => "user{$n}@example.test",
            'password'    => bcrypt('secret'),
            'status'      => 1,
            'role_access' => 3,
        ]);
    }
}
