<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Alter message_reactions emoji column to utf8mb4_bin to ensure strict
     * binary comparison of distinct 4-byte Unicode emojis in MySQL.
     */
    public function up(): void
    {
        if (Schema::hasTable('message_reactions') && Schema::hasColumn('message_reactions', 'emoji')) {
            DB::statement('ALTER TABLE `message_reactions` MODIFY `emoji` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('message_reactions') && Schema::hasColumn('message_reactions', 'emoji')) {
            DB::statement('ALTER TABLE `message_reactions` MODIFY `emoji` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL');
        }
    }
};
