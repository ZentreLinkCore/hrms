<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allowance_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('benefit_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->string('icon')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('employee_allowances', function (Blueprint $table) {
            $table->id();
            $table->integer('idacct')->index('idx_employee_allowances_idacct');
            $table->integer('allowance_type_id')->index('idx_employee_allowances_type');
            $table->tinyInteger('method')->default(1);
            $table->decimal('amount', 12, 2)->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();;
        });

        Schema::create('employee_allowance_periods', function (Blueprint $table) {
            $table->id();
            $table->integer('employee_allowance_id')->index('idx_employee_allowance_periods_allowance');
            $table->tinyInteger('period_code')->default(1)->nullable()->comment('1H = 1, 2H = 2');
            $table->timestamps();
        });

        Schema::create('employee_benefits', function (Blueprint $table) {
            $table->id();
            $table->integer('idacct')->index('idx_employee_benefits_idacct');
            $table->integer('benefit_type_id')->index('idx_employee_benefits_type');
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_benefits');
        Schema::dropIfExists('employee_allowance_periods');
        Schema::dropIfExists('employee_allowances');
        Schema::dropIfExists('benefit_types');
        Schema::dropIfExists('allowance_types');
    }
};