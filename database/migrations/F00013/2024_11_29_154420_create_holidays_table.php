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
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->date('date')->index('idx_holidays_date')->nullable();
            $table->text('details')->nullable();
            $table->integer('idtype')->index('idx_holidays_idtype');
            $table->string('regcode')->nullable();
            $table->string('provcode')->nullable();
            $table->integer('munid')->nullable()->index('idx_holidays_munid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holidays');
    }
};
