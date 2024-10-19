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
        Schema::create('educ_attain', function (Blueprint $table) {
            $table->id();
            $table->integer('userid');
            $table->string('attainment');
            $table->string('school');
            $table->string('sy_from');
            $table->string('sy_to');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('educ_attain');
    }
};
