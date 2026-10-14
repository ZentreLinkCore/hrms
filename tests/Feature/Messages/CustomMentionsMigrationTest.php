<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\Feature\DisposableDatabaseTestCase;

/**
 * Code review finding #14: the migration that creates `custom_mentions` also inserted two invented
 * groups, `PayrollTeam` and `OperationsSupport`, filled with the first four active accounts it found
 * (`limit(4)`, no ordering). In production four arbitrary employees would have become "the payroll
 * team": `@PayrollTeam` messages are addressed to, and highlighted for, them.
 *
 * The migration must create the structure only. Groups come from an admin screen or a keyed seeder.
 */
class CustomMentionsMigrationTest extends DisposableDatabaseTestCase
{
    private const MIGRATION = 'database/migrations/2026_09_29_000001_create_custom_mentions_and_add_mentions_to_messages.php';

    /**
     * This test drops and recreates a table. DDL commits implicitly in MySQL, so the usual
     * per-test transaction cannot wrap it (and would force a full re-migration of the next test);
     * the test cleans up after itself instead.
     */
    public function beginDatabaseTransaction()
    {
    }

    public function test_finding_14_the_migration_source_seeds_nothing(): void
    {
        $source = file_get_contents(base_path(self::MIGRATION));

        $this->assertNotFalse($source);
        $this->assertStringNotContainsString('PayrollTeam', $source);
        $this->assertStringNotContainsString('OperationsSupport', $source);
        $this->assertDoesNotMatchRegularExpression(
            '/DB::table\(\s*[\'"]custom_mentions[\'"]\s*\)\s*->\s*insert/i',
            $source,
            'The migration inserts rows into custom_mentions.'
        );
        $this->assertDoesNotMatchRegularExpression(
            '/DB::table\(\s*[\'"]accounts[\'"]\s*\)/i',
            $source,
            'The migration reads accounts to build groups from them.'
        );
    }

    public function test_finding_14_running_the_migration_on_a_database_with_accounts_creates_no_groups(): void
    {
        // The seed only ran when active accounts already existed, which a freshly migrated empty
        // database never has: put accounts in place first, then run this migration again.
        $accounts = [];
        for ($i = 0; $i < 5; $i++) {
            $accounts[] = $this->makeAccount();
        }
        $accountIds = array_map(fn (Account $account) => $account->id, $accounts);

        $migration = require base_path(self::MIGRATION);

        try {
            $migration->down();
            $this->assertFalse(Schema::hasTable('custom_mentions'));
            $this->assertFalse(Schema::hasColumn('messages', 'mentions'));

            $migration->up();

            $this->assertTrue(Schema::hasTable('custom_mentions'), 'The migration still creates the custom_mentions table.');
            $this->assertTrue(Schema::hasColumns('custom_mentions', [
                'id', 'conversation_id', 'name', 'display_name', 'description', 'user_ids', 'created_by', 'status',
            ]));
            $this->assertTrue(Schema::hasColumn('messages', 'mentions'), 'The migration still adds messages.mentions.');

            $this->assertSame(
                0,
                DB::table('custom_mentions')->whereIn('name', ['PayrollTeam', 'OperationsSupport'])->count(),
                'The migration invented PayrollTeam / OperationsSupport groups from arbitrary accounts.'
            );
            $this->assertSame(0, DB::table('custom_mentions')->count(), 'The migration seeded rows into custom_mentions.');
        } finally {
            DB::table('accounts')->whereIn('id', $accountIds)->delete();

            // Leave the schema as the other tests expect it, whatever happened above.
            if (!Schema::hasTable('custom_mentions') || !Schema::hasColumn('messages', 'mentions')) {
                $migration->up();
            }
            DB::table('custom_mentions')->delete();
        }
    }

    public function test_finding_14_a_freshly_migrated_database_has_no_custom_mention_groups(): void
    {
        $this->assertTrue(Schema::hasTable('custom_mentions'));
        $this->assertSame(0, DB::table('custom_mentions')->count());
    }
}
