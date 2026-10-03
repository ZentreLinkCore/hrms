<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            if (!Schema::hasColumn('messages', 'is_pinned')) {
                $table->boolean('is_pinned')->default(false)->after('reply_to_id')->index();
            }
            if (!Schema::hasColumn('messages', 'pinned_at')) {
                $table->timestamp('pinned_at')->nullable()->after('is_pinned');
            }
            if (!Schema::hasColumn('messages', 'pinned_by')) {
                $table->unsignedBigInteger('pinned_by')->nullable()->after('pinned_at')->index();
            }
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->index(['conversation_id', 'is_pinned'], 'idx_messages_conversation_is_pinned');
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex('idx_messages_conversation_is_pinned');
            $table->dropColumn(['is_pinned', 'pinned_at', 'pinned_by']);
        });
    }
};
