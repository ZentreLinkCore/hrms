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
        Schema::create('app_matrix', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('unit_id')->index('idx_app_matrix_unit_id');
            $table->integer('idacct')->index('idx_app_matrix_idacct');
            $table->timestamps();
            $table->foreignId('unit_id')->constrained('units')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_matrix');
    }
};
