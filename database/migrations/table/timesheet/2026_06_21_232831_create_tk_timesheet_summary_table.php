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
        Schema::create('tk_timesheet_summary', function (Blueprint $table) {
            $table->id();
            $table->integer('idpayperiod')->index('idx_tk_timesheet_summary_idpayperiod');
            $table->integer('idacct')->index('idx_tk_timesheet_summary_idacct');
            $table->decimal('reg_hrs', 10, 2)->default(0.00);
            $table->decimal('worked_hrs', 10, 2)->default(0.00);
            $table->decimal('ot_hrs', 10, 2)->default(0.00);
            $table->decimal('late_hrs', 10, 2)->default(0.00);
            $table->decimal('ut_hrs', 10, 2)->default(0.00);
            $table->decimal('leaves', 10, 2)->default(0.00);
            $table->decimal('absents', 10, 2)->default(0.00);
            $table->tinyInteger('is_locked')->default(0)->index('idx_tk_timesheet_summary_is_locked');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tk_timesheet_summary');
    }
};
