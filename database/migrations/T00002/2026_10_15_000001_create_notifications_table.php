<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Following SubHRMS database standards:
     * - No foreign key constraints (indexed integer relationship columns)
     * - id-prefixed relationship column: idacct
     * - Soft delete via status column (1=active, 0=deleted/dismissed)
     */
    public function up(): void
    {
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('idacct')->index();
                $table->string('type', 80)->index();
                $table->string('category', 40)->index();
                $table->string('title', 255);
                $table->text('body');
                $table->string('priority', 20)->default('normal');
                $table->unsignedInteger('actor_idacct')->nullable()->index();
                $table->string('resource_type', 60)->nullable();
                $table->unsignedBigInteger('resource_id')->nullable()->index();
                $table->json('data')->nullable();
                $table->string('dedup_key', 120)->nullable()->index();
                $table->boolean('is_actionable')->default(false);
                $table->string('action_state', 20)->nullable();
                $table->timestamp('read_at')->nullable();
                $table->tinyInteger('status')->default(1)->comment('1: active, 0: dismissed/deleted');
                $table->timestamps();

                $table->index(['idacct', 'status', 'read_at'], 'idx_notifications_idacct_status_read');
                $table->index('created_at', 'idx_notifications_created_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
