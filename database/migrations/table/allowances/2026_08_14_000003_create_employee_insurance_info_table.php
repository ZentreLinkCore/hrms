<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_insurance_info', function (Blueprint $table) {
            $table->id();
            $table->integer('idacct')->index('idx_ins_idacct')->comment('accounts.id');
            $table->string('provider', 150)->nullable()->comment('e.g. SunLife Corporate Secure');
            $table->string('policy_id', 100)->nullable()->comment('e.g. LIFE-SUN-77291');
            $table->decimal('coverage_amount', 14, 2)->default(0);
            $table->string('beneficiaries', 255)->nullable();
            $table->date('enrolled_date')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_insurance_info');
    }
};
