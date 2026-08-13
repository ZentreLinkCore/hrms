<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_hmo_info', function (Blueprint $table) {
            $table->id();
            $table->integer('idacct')->index('idx_hmo_idacct')->comment('accounts.id');
            $table->string('plan_name', 150)->nullable()->comment('e.g. CareHealth Max Premium Plus');
            $table->string('member_id', 100)->nullable()->comment('e.g. HMO-2026-89472');
            $table->string('coverage', 100)->nullable()->comment('e.g. Individual + 2 Dependents');
            $table->decimal('max_limit', 12, 2)->default(0)->comment('Annual maximum benefit limit');
            $table->json('dependents')->nullable()->comment('[{name, relationship, status, enrolled_date}]');
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_hmo_info');
    }
};
