<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('messages') && !Schema::hasColumn('messages', 'system_event')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->json('system_event')->nullable()->after('linked_ticket_data');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('messages') && Schema::hasColumn('messages', 'system_event')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->dropColumn('system_event');
            });
        }
    }
};
