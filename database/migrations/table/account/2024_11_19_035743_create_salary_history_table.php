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
        Schema::create('salary_history', function (Blueprint $table) {
            $table->id();
            $table->integer('idacct')->index('idx_salary_history_idacct');
            $table->double('amount', 15, 5)->nullable();
            $table->date('effective_date');
            $table->tinyInteger('status')->default(0)->comment('0: old, 1: new, 2: pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_history');
    }
};
