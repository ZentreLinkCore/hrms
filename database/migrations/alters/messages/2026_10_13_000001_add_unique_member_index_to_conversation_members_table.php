<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const INDEX = 'uq_conversation_members_conv_account';

    /**
     * One membership row per account per conversation. Without it, two first reads at once (a second
     * device, a reconnect) each insert a row, and the account is then counted twice in the member
     * list and in the seen-by list.
     *
     * Existing duplicates are never deleted here: the migration stops and says how many pairs need a
     * decision, so no read position is lost silently.
     */
    public function up(): void
    {
        if (!Schema::hasTable('conversation_members') || $this->hasIndex()) {
            return;
        }

        $duplicates = DB::table('conversation_members')
            ->select('conversation_id', 'account_id')
            ->groupBy('conversation_id', 'account_id')
            ->havingRaw('COUNT(*) > 1')
            ->get()
            ->count();

        if ($duplicates > 0) {
            throw new \RuntimeException(
                "conversation_members has {$duplicates} duplicate (conversation_id, account_id) pairs; "
                . 'resolve them, then run the migration again.'
            );
        }

        Schema::table('conversation_members', function (Blueprint $table) {
            $table->unique(['conversation_id', 'account_id'], self::INDEX);
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('conversation_members') && $this->hasIndex()) {
            Schema::table('conversation_members', function (Blueprint $table) {
                $table->dropUnique(self::INDEX);
            });
        }
    }

    private function hasIndex(): bool
    {
        return collect(Schema::getIndexes('conversation_members'))
            ->pluck('name')
            ->contains(self::INDEX);
    }
};
