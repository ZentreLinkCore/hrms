<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Slack-style threads.
 *
 * A message with `reply_to_id` set is a thread reply and no longer belongs in
 * the main conversation list. The exception is a reply the author explicitly
 * chose to share with the room as well — Slack's "Also send to #channel" —
 * which lives in both places. This flag records that choice.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $columnIsNew = !Schema::hasColumn('messages', 'is_thread_broadcast');

        Schema::table('messages', function (Blueprint $table) use ($columnIsNew) {
            if ($columnIsNew) {
                $table->boolean('is_thread_broadcast')->default(false)->after('reply_to_id');
            }
        });

        // Before threads, every reply was an inline message of the room, and the list now hides a
        // reply unless this flag is set: keep the replies that already exist visible. Only when the
        // column was just created, so a later run never flips the thread-only replies written since.
        if ($columnIsNew) {
            DB::table('messages')->whereNotNull('reply_to_id')->update(['is_thread_broadcast' => true]);
        }

        // The main-list query filters on reply_to_id + is_thread_broadcast for
        // every conversation load, so give it an index to read.
        Schema::table('messages', function (Blueprint $table) {
            if (Schema::hasColumn('messages', 'is_thread_broadcast')) {
                $table->index(['conversation_id', 'reply_to_id', 'is_thread_broadcast'], 'messages_thread_listing_index');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex('messages_thread_listing_index');
        });

        Schema::table('messages', function (Blueprint $table) {
            if (Schema::hasColumn('messages', 'is_thread_broadcast')) {
                $table->dropColumn('is_thread_broadcast');
            }
        });
    }
};
