<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('translog', function (Blueprint $table) {
            if (Schema::hasTable('translog')) {
                $table->index('created_at', 'idx_translog_created_at');
                $table->index('module', 'idx_translog_module');
                $table->index('action_type', 'idx_translog_action_type');
                $table->index(['module', 'created_at'], 'idx_translog_module_created');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('translog', function (Blueprint $table) {
            if (Schema::hasTable('translog')) {
                $table->dropIndex('idx_translog_created_at');
                $table->dropIndex('idx_translog_module');
                $table->dropIndex('idx_translog_action_type');
                $table->dropIndex('idx_translog_module_created');
            }
        });
    }
};
