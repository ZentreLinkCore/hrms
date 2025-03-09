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
        Schema::create('chartofaccounts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->index('idx_coa_code');
            $table->string('desc');
            $table->string('type')->nullable();
            $table->integer('status')->comment('1=Active, 0=Disable');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chartofaccounts');
    }
};
