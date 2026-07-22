<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add a dedicated retro-active differential earnings column.
     *
     * Previously the merged-mode retro differential was folded into `adjustments`.
     * It now lives in its own `retro` column so it can be queried/picked directly
     * (e.g. the Payroll Register retro column) without parsing breakdown_json, and
     * `adjustments` is reserved for other manual/one-off earnings adjustments.
     *
     * Populated only when payroll_run.cycle = 'regular' AND retro_pay_mode = 'merged'
     * and a backdated raise owes a differential; otherwise stays 0.00.
     */
    public function up(): void
    {
        Schema::table('payroll_run_detail', function (Blueprint $table) {
            $table->decimal('retro', 12, 2)->default(0.00)->after('adjustments')
                ->comment('Merged-mode retro-active differential for prior paid cutoffs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payroll_run_detail', function (Blueprint $table) {
            $table->dropColumn('retro');
        });
    }
};
