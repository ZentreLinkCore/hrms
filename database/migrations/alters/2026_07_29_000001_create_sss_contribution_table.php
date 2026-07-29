<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sss_contribution_table')) {
            Schema::create('sss_contribution_table', function (Blueprint $table) {
                $table->id();
                $table->unsignedSmallInteger('effective_year')->default(2026);
                $table->date('effective_date');
                $table->decimal('salary_min', 12, 2)->default(0.00);
                $table->decimal('salary_max', 12, 2)->nullable();
                $table->decimal('msc', 12, 2)->default(0.00);
                $table->decimal('ee_regular', 12, 2)->default(0.00);
                $table->decimal('er_regular', 12, 2)->default(0.00);
                $table->decimal('ec_share', 12, 2)->default(0.00);
                $table->decimal('wisp_ee', 12, 2)->default(0.00);
                $table->decimal('wisp_er', 12, 2)->default(0.00);
                $table->decimal('total_ee', 12, 2)->default(0.00);
                $table->decimal('total_er', 12, 2)->default(0.00);
                $table->decimal('total_contribution', 12, 2)->default(0.00);
                $table->boolean('is_active')->default(true);
                $table->string('created_by', 150)->nullable();
                $table->string('updated_by', 150)->nullable();
                $table->timestamps();

                $table->index(['effective_year', 'is_active'], 'idx_sss_effective_active');
                $table->index(['salary_min', 'salary_max'], 'idx_sss_salary_range');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sss_contribution_table');
    }
};
