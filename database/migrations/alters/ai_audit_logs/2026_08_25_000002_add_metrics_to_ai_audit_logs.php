<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tool wall-clock and originating engine, so slow calls and per-engine
 * failure rates become queryable (GetAiHealthQuery). The two indexes serve
 * that query's date-range scan and its denial-by-tool aggregate.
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
        Schema::table('ai_audit_logs', function (Blueprint $table) {
            $table->unsignedInteger('duration_ms')->nullable()->after('status');
            $table->string('engine', 32)->nullable()->after('duration_ms');

            $table->index('created_at', 'idx_ai_audit_logs_created_at');
            $table->index(['tool_name', 'authorized'], 'idx_ai_audit_logs_tool_authorized');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_audit_logs', function (Blueprint $table) {
            $table->dropIndex('idx_ai_audit_logs_created_at');
            $table->dropIndex('idx_ai_audit_logs_tool_authorized');
            $table->dropColumn(['duration_ms', 'engine']);
        });
    }
};
