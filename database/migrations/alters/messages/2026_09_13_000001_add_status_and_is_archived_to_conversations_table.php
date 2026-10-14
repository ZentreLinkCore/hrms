<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add status (soft delete / dropped) and is_archived to conversations.
     */
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (!Schema::hasColumn('conversations', 'status')) {
                $table->tinyInteger('status')->default(1)->comment('1: active, 0: dropped/deleted');
            }
            if (!Schema::hasColumn('conversations', 'is_archived')) {
                $table->boolean('is_archived')->default(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (Schema::hasColumn('conversations', 'is_archived')) {
                $table->dropColumn('is_archived');
            }
            if (Schema::hasColumn('conversations', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
