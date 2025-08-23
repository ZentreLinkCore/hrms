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
        
        Schema::table('timesheet', function (Blueprint $table) {
            $table->index('idacct', 'idx_timesheet_idacct');
            $table->index('idshift', 'idx_timesheet_idshift');
            $table->index('holidayid', 'idx_timesheet_holidayid');
            $table->index('idpayperiod', 'idx_timesheet_idpayperiod');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('timesheet', function (Blueprint $table) {
            $table->dropIndex('idx_timesheet_idacct');
            $table->dropIndex('idx_timesheet_idshift');
            $table->dropIndex('idx_timesheet_holidayid');
            $table->dropIndex('idx_timesheet_idpayperiod');
        });
    }
};
