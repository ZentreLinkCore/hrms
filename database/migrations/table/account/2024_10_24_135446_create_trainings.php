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
        Schema::create('trainings_or_exam', function (Blueprint $table) {
            $table->id();
            $table->integer('userid')->index('idx_trainings_userid');
            $table->string('date', 150)->nullable();
            $table->string('issueorg');
            $table->string('description');
            $table->string('location');
            $table->string('facilitator')->nullable();
            $table->string('type');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainings_or_exam');
    }
};
