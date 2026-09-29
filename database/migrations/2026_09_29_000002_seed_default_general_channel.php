<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Seeds #General, the default company-wide channel.
     * - Public channel: every employee sees it, no conversation_members rows needed
     * - No created_by: that is what marks a channel as default — users cannot
     *   manage, archive, or drop it
     * - Skipped when an active General channel already exists
     */
    public function up(): void
    {
        $hasStatus = Schema::hasColumn('conversations', 'status');

        $exists = DB::table('conversations')
            ->where('type', 'channel')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['general'])
            ->when($hasStatus, fn ($query) => $query->where('status', '!=', 0))
            ->exists();

        if ($exists) {
            return;
        }

        $row = [
            'name'        => 'General',
            'type'        => 'channel',
            'description' => 'Default company-wide channel for all employees',
            'role'        => 'all',
            'created_at'  => now(),
            'updated_at'  => now(),
        ];

        // Columns added by later alter migrations
        $optional = ['is_private' => false, 'is_archived' => false, 'status' => 1];
        foreach ($optional as $column => $value) {
            if (Schema::hasColumn('conversations', $column)) {
                $row[$column] = $value;
            }
        }

        DB::transaction(fn () => DB::table('conversations')->insert($row));
    }

    /**
     * Reverse the migrations.
     * Removes the seeded General only while nobody has posted in it, so a
     * rollback never orphans real messages.
     */
    public function down(): void
    {
        $query = DB::table('conversations')
            ->where('type', 'channel')
            ->where('name', 'General');

        if (Schema::hasColumn('conversations', 'created_by')) {
            $query->whereNull('created_by');
        }

        $query->whereNotExists(function ($messages) {
            $messages->select(DB::raw(1))
                ->from('messages')
                ->whereColumn('messages.conversation_id', 'conversations.id');
        })->delete();
    }
};
