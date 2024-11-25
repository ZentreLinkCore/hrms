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
        Schema::create('allowances', function (Blueprint $table) {
            $table->id();
            $table->integer('idacct')->index('idx_allowances_idacct');
            $table->integer('idtype')->index('idx_allowances_idtype');
            $table->integer('idmethod')->index('idx_allowances_idmethod');
            $table->decimal('amount', 15,5)->default(0.00000);
            $table->json('period')->nullable()->comment('1: 1st-half, 2: 2nd-half');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('allowances');
    }
};
