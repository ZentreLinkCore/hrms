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
        Schema::create('shift_policies', function (Blueprint $table) {
            $table->id();
            $table->string('default_rest_day_shift_id')->nullable();
            $table->integer('grace_period_minutes')->default(10);
            $table->integer('min_break_duration')->default(30);
            $table->boolean('auto_flag_night_shifts')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_policies');
    }
};
