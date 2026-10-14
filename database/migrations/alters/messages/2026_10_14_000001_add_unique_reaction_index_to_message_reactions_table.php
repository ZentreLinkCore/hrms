<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const INDEX = 'uq_message_reactions_message_account_emoji';

    /**
     * One reaction row per account, message and emoji. Without it, two identical toggles at once (a second
     * device, a double tap) each insert a row and the emoji is counted twice.
     *
     * The key is 16 bytes of ids plus the emoji column (VARCHAR(255) utf8mb4_bin, 1,020 bytes), well inside
     * the 3,072-byte limit. Existing duplicates are never deleted here: the migration stops and says how
     * many groups need a decision, so no reaction is lost silently.
     */
    public function up(): void
    {
        if (!Schema::hasTable('message_reactions') || $this->hasIndex()) {
            return;
        }

        $duplicates = DB::table('message_reactions')
            ->select('message_id', 'account_id', 'emoji')
            ->groupBy('message_id', 'account_id', 'emoji')
            ->havingRaw('COUNT(*) > 1')
            ->get()
            ->count();

        if ($duplicates > 0) {
            throw new \RuntimeException(
                "message_reactions has {$duplicates} duplicate (message_id, account_id, emoji) groups; "
                . 'resolve them, then run the migration again.'
            );
        }

        Schema::table('message_reactions', function (Blueprint $table) {
            $table->unique(['message_id', 'account_id', 'emoji'], self::INDEX);
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('message_reactions') && $this->hasIndex()) {
            Schema::table('message_reactions', function (Blueprint $table) {
                $table->dropUnique(self::INDEX);
            });
        }
    }

    private function hasIndex(): bool
    {
        return collect(Schema::getIndexes('message_reactions'))
            ->pluck('name')
            ->contains(self::INDEX);
    }
};
