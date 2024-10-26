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
        Schema::create('educational', function (Blueprint $table) {
            $table->id();
            $table->integer('userid')->index('idx_educational_userid');
            $table->string('from', 150)->nullable();
            $table->string('to', 150)->nullable();
            $table->string('lvl');
            $table->string('school');
            $table->string('course')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('educational');
    }
};
