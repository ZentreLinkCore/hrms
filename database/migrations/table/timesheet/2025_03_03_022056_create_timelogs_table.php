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
        Schema::create('timelogs', function (Blueprint $table) {
            $table->id();
            $table->integer('idacct')->index('idx_timelogs_idacct');
            $table->date('work_date')->nullable();
            $table->time('work_time')->nullable();
            $table->string('time_type', 10)->nullable()->comment('W/I, W/O');
            $table->string('ip_address', 15)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timelogs');
    }
};
