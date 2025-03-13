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
        Schema::create('banklist', function (Blueprint $table) {
            $table->id();
            $table->string('acronym')->index('idx_banklist_acronym');
            $table->string('bank');
            $table->tinyInteger('status')->default(1)->comment('0=Disable,1=Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banklist');
    }
};
