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
        Schema::create('payroll_policy_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->string('value', 255);
            $table->string('label', 255)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // Seed default settings
        DB::table('payroll_policy_settings')->insert([
            [
                'key'         => 'retro_pay_mode',
                'value'       => 'separate',
                'label'       => 'Retro Pay Mode',
                'description' => 'Controls whether backdated salary adjustments are processed as a separate retro cycle (visible Retro Active tab, manual approval) or automatically merged into the regular payroll run (hidden tab, auto-included in basic pay adjustments).',
                'updated_by'  => null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_policy_settings');
    }
};
