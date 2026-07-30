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
                if (!Schema::hasColumn('payroll_run_detail', 'pagibig_contributable_salary')) {
                    $table->decimal('pagibig_contributable_salary', 12, 2)->default(0.00)->after('philhealth_total');
                    $table->decimal('pagibig_salary_basis', 12, 2)->default(0.00)->after('pagibig_contributable_salary');
                    $table->decimal('pagibig_ee_rate', 5, 4)->default(0.0000)->after('pagibig_salary_basis');
                    $table->decimal('pagibig_er_rate', 5, 4)->default(0.0000)->after('pagibig_ee_rate');
                    $table->decimal('pagibig_ee', 12, 2)->default(0.00)->after('pagibig_er_rate');
                    $table->decimal('pagibig_er', 12, 2)->default(0.00)->after('pagibig_ee');
                    $table->decimal('pagibig_total', 12, 2)->default(0.00)->after('pagibig_er');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payroll_run_detail')) {
            Schema::table('payroll_run_detail', function (Blueprint $table) {
                $columns = [
                    'pagibig_contributable_salary',
                    'pagibig_salary_basis',
                    'pagibig_ee_rate',
                    'pagibig_er_rate',
                    'pagibig_ee',
                    'pagibig_er',
                    'pagibig_total',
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
