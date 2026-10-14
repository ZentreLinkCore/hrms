<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversation_members', function (Blueprint $table) {
            if (!Schema::hasColumn('conversation_members', 'is_admin')) {
                $table->boolean('is_admin')->default(false)->after('account_id');
            }
        });

        Schema::table('conversations', function (Blueprint $table) {
            if (!Schema::hasColumn('conversations', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('conversation_members', function (Blueprint $table) {
            if (Schema::hasColumn('conversation_members', 'is_admin')) {
                $table->dropColumn('is_admin');
            }
        });

        Schema::table('conversations', function (Blueprint $table) {
            if (Schema::hasColumn('conversations', 'created_by')) {
                $table->dropColumn('created_by');
            }
        });
    }
};
