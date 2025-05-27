<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payroll_period', function (Blueprint $table) {
            $table->dateTime('grace_hour_temp')->nullable();
        });

        DB::statement("UPDATE payroll_period SET grace_hour_temp = FROM_UNIXTIME(grace_hour * 3600) WHERE grace_hour IS NOT NULL");

        Schema::table('payroll_period', function (Blueprint $table) {
            $table->dropColumn('grace_hour');
        });

        Schema::table('payroll_period', function (Blueprint $table) {
            $table->renameColumn('grace_hour_temp', 'grace_hour');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payroll_period', function (Blueprint $table) {
            $table->integer('grace_hour_temp')->default(24);
        });

        DB::statement("UPDATE payroll_period SET grace_hour_temp = HOUR(grace_hour) WHERE grace_hour IS NOT NULL");

        Schema::table('payroll_period', function (Blueprint $table) {
            $table->dropColumn('grace_hour');
        });

        Schema::table('payroll_period', function (Blueprint $table) {
            $table->renameColumn('grace_hour_temp', 'grace_hour');
        });
    }
};
