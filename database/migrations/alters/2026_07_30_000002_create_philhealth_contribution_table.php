<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('philhealth_contribution_table')) {
            Schema::create('philhealth_contribution_table', function (Blueprint $table) {
                $table->id();
                $table->string('description', 255)->default('PhilHealth Contribution Schedule (RA 11223 UHC)');
                $table->unsignedSmallInteger('effective_year')->default(2026);
                $table->date('effective_date');
                $table->decimal('salary_floor', 12, 2)->default(10000.00);
                $table->decimal('salary_ceiling', 12, 2)->default(100000.00);
                $table->decimal('contribution_rate', 5, 2)->default(5.00);
                $table->decimal('ee_share_ratio', 5, 2)->default(50.00);
                $table->decimal('er_share_ratio', 5, 2)->default(50.00);
                $table->boolean('is_active')->default(true);
                $table->text('notes')->nullable();
                $table->string('created_by', 150)->nullable();
                $table->string('updated_by', 150)->nullable();
                $table->timestamps();

                $table->index(['effective_year', 'is_active'], 'idx_phic_effective_active');
                $table->index(['effective_date'], 'idx_phic_effective_date');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('philhealth_contribution_table');
    }
};
