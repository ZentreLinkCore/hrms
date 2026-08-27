<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A failed AI turn must be a durable row, not a lost request. `status`
 * separates a provider failure ('error') from a tool-loop exhaustion
 * ('empty') — different bugs with different fixes — and existing rows
 * backfill to 'ok', which is correct for them.
 *
 * No foreign keys are added here: the SubHRMS convention is index-only.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ai_chat_messages', function (Blueprint $table) {
            $table->enum('status', ['ok', 'error', 'empty'])->default('ok')->after('text');
            $table->string('error_code', 64)->nullable()->after('status');

            // Serves the newest-15 history window and the owner-only history read.
            $table->index(['session_id', 'id'], 'idx_ai_chat_messages_session_id_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_chat_messages', function (Blueprint $table) {
            $table->dropIndex('idx_ai_chat_messages_session_id_id');
            $table->dropColumn(['status', 'error_code']);
        });
    }
};
