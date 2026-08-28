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
        if (Schema::hasTable('tk_period_lock_history') && !Schema::hasColumn('tk_period_lock_history', 'idunit')) {
            Schema::table('tk_period_lock_history', function (Blueprint $table) {
                $table->unsignedBigInteger('idunit')->nullable()->index('idx_tk_period_lock_history_idunit')->after('idpayperiod');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('tk_period_lock_history') && Schema::hasColumn('tk_period_lock_history', 'idunit')) {
            Schema::table('tk_period_lock_history', function (Blueprint $table) {
                $table->dropIndex('idx_tk_period_lock_history_idunit');
                $table->dropColumn('idunit');
            });
        }
    }
};
