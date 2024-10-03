<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accesstype', function (Blueprint $table) {
            $table->id();
            $table->string('type', 100);
            $table->tinyInteger('employees_portal_access')->default(0)->comment('0 = unathorized, 1 = authorized');
            $table->tinyInteger('manager_portal_access')->default(0)->comment('0 = unathorized, 1 = authorized');
            $table->tinyInteger('hr_portal_access')->default(0)->comment('0 = unathorized, 1 = authorized');
            $table->tinyInteger('tk_portal_access')->default(0)->comment('0 = unathorized, 1 = authorized');
            $table->tinyInteger('payroll_portal_access')->default(0)->comment('0 = unathorized, 1 = authorized');
            $table->tinyInteger('adm_portal_access')->default(0)->comment('0 = unathorized, 1 = authorized');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accesstype');
    }
};
