<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('conversations') && !Schema::hasColumn('conversations', 'requires_approval')) {
            Schema::table('conversations', function (Blueprint $table) {
                $table->boolean('requires_approval')->default(false)->after('is_system');
            });
        }

        if (!Schema::hasTable('channel_join_requests')) {
            Schema::create('channel_join_requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('conversation_id')->index();
                $table->unsignedBigInteger('account_id')->index();
                $table->enum('status', ['pending', 'approved', 'declined'])->default('pending')->index();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();

                $table->unique(['conversation_id', 'account_id', 'status'], 'conv_account_status_unique');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('channel_join_requests')) {
            Schema::dropIfExists('channel_join_requests');
        }

        if (Schema::hasTable('conversations') && Schema::hasColumn('conversations', 'requires_approval')) {
            Schema::table('conversations', function (Blueprint $table) {
                $table->dropColumn('requires_approval');
            });
        }
    }
};
