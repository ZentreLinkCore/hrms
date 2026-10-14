<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Lower-cased names of the channels created without a creator: General (the seeder) and master's defaults. */
    private const SYSTEM_CHANNEL_NAMES = [
        'general',
        'hr department support',
        'timekeeping & attendance',
        'payroll & benefits support',
        'management board discussions',
    ];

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
     * Back-fills the existing system channels automatically (General and master's default channels).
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

        // Back-fill the system channels that already exist: General, and the default channels master
        // created once, without a creator (GetConversationsQuery::initializeDefaultConversations).
        // Using created_by IS NULL as the only signal is fragile once admin tooling can set created_by,
        // and an id never identifies them, so they are found by type, name and "no creator": a channel
        // a user made with the same name is left alone. Company Announcements is deliberately not
        // listed: an announcement is not a system conversation (spec AC-67 / AC-73).
        if (Schema::hasColumn('conversations', 'is_system')) {
            DB::table('conversations')
                ->where('type', 'channel')
                ->whereRaw('LOWER(TRIM(name)) IN (' . implode(',', array_fill(0, count(self::SYSTEM_CHANNEL_NAMES), '?')) . ')', self::SYSTEM_CHANNEL_NAMES)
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
