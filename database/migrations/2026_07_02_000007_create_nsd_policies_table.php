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
        Schema::create('nsd_policies', function (Blueprint $table) {
            $table->id();
            $table->string('night_start', 10)->default('22:00');
            $table->string('night_end', 10)->default('06:00');
            $table->decimal('standard_rate', 5, 2)->default(10.00);
            $table->decimal('rest_day_special_rate', 5, 2)->default(13.00);
            $table->decimal('regular_holiday_rate', 5, 2)->default(20.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nsd_policies');
    }
};
