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
                if (!Schema::hasColumn('payroll_run_detail', 'philhealth_contributable_salary')) {
                    $table->decimal('philhealth_contributable_salary', 12, 2)->default(0.00)->after('sss_total');
                    $table->decimal('philhealth_salary_basis', 12, 2)->default(0.00)->after('philhealth_contributable_salary');
                    $table->decimal('philhealth_rate', 5, 2)->default(0.00)->after('philhealth_salary_basis');
                    $table->decimal('philhealth_ee', 12, 2)->default(0.00)->after('philhealth_rate');
                    $table->decimal('philhealth_er', 12, 2)->default(0.00)->after('philhealth_ee');
                    $table->decimal('philhealth_total', 12, 2)->default(0.00)->after('philhealth_er');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payroll_run_detail')) {
            Schema::table('payroll_run_detail', function (Blueprint $table) {
                $columns = [
                    'philhealth_contributable_salary',
                    'philhealth_salary_basis',
                    'philhealth_rate',
                    'philhealth_ee',
                    'philhealth_er',
                    'philhealth_total',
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
