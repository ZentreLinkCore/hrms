<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pagibig_contribution_table')) {
            Schema::create('pagibig_contribution_table', function (Blueprint $table) {
                $table->id();
                $table->string('description', 255)->default('HDMF Circular No. 460 Schedule');
                $table->unsignedSmallInteger('effective_year')->default(2026);
                $table->date('effective_date');
                $table->decimal('monthly_compensation_from', 12, 2)->default(0.00);
                $table->decimal('monthly_compensation_to', 12, 2)->nullable()->default(null);
                $table->decimal('ee_rate', 5, 4)->default(0.0200);
                $table->decimal('er_rate', 5, 4)->default(0.0200);
                $table->decimal('max_monthly_compensation', 12, 2)->default(10000.00);
                $table->decimal('max_ee_contribution', 12, 2)->default(200.00);
                $table->decimal('max_er_contribution', 12, 2)->default(200.00);
                $table->boolean('is_active')->default(true);
                $table->text('notes')->nullable();
                $table->string('created_by', 150)->nullable();
                $table->string('updated_by', 150)->nullable();
                $table->timestamps();

                $table->index(['effective_year', 'is_active'], 'idx_hdmf_effective_active');
                $table->index(['monthly_compensation_from', 'monthly_compensation_to'], 'idx_hdmf_comp_range');
            });

            // Seed default HDMF Circular No. 460 parameters
            DB::table('pagibig_contribution_table')->insert([
                [
                    'description'               => 'HDMF Circular No. 460 - Tier 1 (Below ₱1,500)',
                    'effective_year'            => 2026,
                    'effective_date'            => '2024-02-01',
                    'monthly_compensation_from' => 0.00,
                    'monthly_compensation_to'   => 1500.00,
                    'ee_rate'                   => 0.0100, // 1.0% EE
                    'er_rate'                   => 0.0200, // 2.0% ER
                    'max_monthly_compensation'  => 10000.00,
                    'max_ee_contribution'       => 200.00,
                    'max_er_contribution'       => 200.00,
                    'is_active'                 => true,
                    'notes'                     => 'Prescribed 1.0% EE rate for monthly compensation up to ₱1,500.00 under HDMF Circular 460.',
                    'created_at'                => now(),
                    'updated_at'                => now(),
                ],
                [
                    'description'               => 'HDMF Circular No. 460 - Tier 2 Standard (Above ₱1,500)',
                    'effective_year'            => 2026,
                    'effective_date'            => '2024-02-01',
                    'monthly_compensation_from' => 1500.01,
                    'monthly_compensation_to'   => null, // Open upper bound
                    'ee_rate'                   => 0.0200, // 2.0% EE
                    'er_rate'                   => 0.0200, // 2.0% ER
                    'max_monthly_compensation'  => 10000.00,
                    'max_ee_contribution'       => 200.00,
                    'max_er_contribution'       => 200.00,
                    'is_active'                 => true,
                    'notes'                     => 'Standard 2.0% EE & 2.0% ER rate capped at ₱10,000 max monthly compensation basis (Max ₱200 EE / ₱200 ER).',
                    'created_at'                => now(),
                    'updated_at'                => now(),
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pagibig_contribution_table');
    }
};
