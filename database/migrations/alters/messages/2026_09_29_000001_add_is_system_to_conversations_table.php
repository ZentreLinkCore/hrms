<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add is_system boolean to conversations to flag system/default channels.
     *
     * is_system = true  → system/default channel (e.g. #General)
     *   • No per-user conversation_members rows needed for access
     *   • Access determined by accounts.status = 1 (active HRMS account)
     *   • Member-management UI is suppressed on these channels
     *
     * is_system = false → normal user-created channels / DMs (default)
     *
     * Back-fills the seeded General channel automatically.
     */
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (! Schema::hasColumn('conversations', 'is_system')) {
                $table->boolean('is_system')
                      ->default(false)
                      ->after(Schema::hasColumn('conversations', 'created_by') ? 'created_by' : 'role')
                      ->index();
            }
        });

        // Back-fill the seeded General channel.
        // Using created_by IS NULL as the system-channel signal is fragile once
        // admin tooling can set created_by; is_system is explicit and immutable
        // via normal user operations.
        if (Schema::hasColumn('conversations', 'is_system')) {
            DB::table('conversations')
                ->where('type', 'channel')
                ->whereRaw('LOWER(TRIM(name)) = ?', ['general'])
                ->where(function ($q) {
                    $q->whereNull('created_by')->orWhere('created_by', 0);
                })
                ->update(['is_system' => true]);
        }
    }

    /**
     * Reverse the migration.
     * Removes the is_system column; data loss is acceptable for a flag column.
     */
    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (Schema::hasColumn('conversations', 'is_system')) {
                $table->dropIndex(['is_system']);
                $table->dropColumn('is_system');
            }
        });
    }
};
