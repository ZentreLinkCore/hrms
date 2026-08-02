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
        if (!Schema::hasTable('processing_checkpoints')) {
            Schema::create('processing_checkpoints', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('idacct')->index('idx_chk_idacct');
                $table->string('task_type', 64)->index('idx_chk_task_type');
                $table->string('scope_key', 191)->index('idx_chk_scope_key');
                $table->integer('total_records')->default(0);
                $table->integer('processed_count')->default(0);
                $table->decimal('progress_pct', 5, 2)->default(0.00);
                $table->string('last_processed_id', 64)->nullable();
                $table->json('completed_ids')->nullable();
                $table->json('pending_ids')->nullable();
                $table->json('payload_params')->nullable();
                $table->string('status', 32)->default('in_progress')->index('idx_chk_status');
                $table->timestamp('last_heartbeat_at')->nullable();
                $table->timestamp('started_at')->useCurrent();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->index(['idacct', 'scope_key', 'status'], 'idx_chk_user_scope');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('processing_checkpoints');
    }
};
