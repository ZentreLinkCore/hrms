<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payroll_run_detail')) {
            Schema::table('payroll_run_detail', function (Blueprint $table) {
                if (!Schema::hasColumn('payroll_run_detail', 'sss_contributable_salary')) {
                    $table->decimal('sss_contributable_salary', 12, 2)->default(0.00)->after('gross_pay');
                    $table->decimal('sss_msc', 12, 2)->default(0.00)->after('sss_contributable_salary');
                    $table->decimal('sss_ee', 12, 2)->default(0.00)->after('sss_msc');
                    $table->decimal('sss_er', 12, 2)->default(0.00)->after('sss_ee');
                    $table->decimal('sss_ec', 12, 2)->default(0.00)->after('sss_er');
                    $table->decimal('sss_wisp_ee', 12, 2)->default(0.00)->after('sss_ec');
                    $table->decimal('sss_wisp_er', 12, 2)->default(0.00)->after('sss_wisp_ee');
                    $table->decimal('sss_total', 12, 2)->default(0.00)->after('sss_wisp_er');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payroll_run_detail')) {
            Schema::table('payroll_run_detail', function (Blueprint $table) {
                $columns = [
                    'sss_contributable_salary',
                    'sss_msc',
                    'sss_ee',
                    'sss_er',
                    'sss_ec',
                    'sss_wisp_ee',
                    'sss_wisp_er',
                    'sss_total',
                ];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('payroll_run_detail', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
