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
        Schema::create('sapcodes', function (Blueprint $table) {
            $table->id();
            $table->string('sapcodes')->index('idx_sapcode');
            $table->string('desc');
            $table->integer('coaid');
            $table->integer('status')->comment('1=Active, 0=Disable');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sapcodes');
    }
};
