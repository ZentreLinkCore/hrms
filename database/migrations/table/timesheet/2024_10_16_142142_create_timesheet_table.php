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
        Schema::create('timesheet', function (Blueprint $table) {
            $table->id();
            $table->string('temp', 10)->nullable();
            $table->integer('userid');
            $table->string('day',50);
            $table->date('date');
            $table->integer('idshift');
            $table->string('shiftin');
            $table->string('shiftout');
            $table->date('date_in')->nullable();
            $table->time('timein')->nullable();
            $table->date('date_out')->nullable();
            $table->time('timeout')->nullable();
            $table->date('date_in2')->nullable();
            $table->time('timein2')->nullable();
            $table->date('date_out2')->nullable();
            $table->time('timeout2')->nullable();
            $table->decimal('late', 10, 2)->default(0);
            $table->decimal('ut', 10, 2)->default(0);
            $table->decimal('absent', 10, 2)->default(0);
            $table->decimal('reghrs', 10, 2)->default(0);
            $table->decimal('acthrs', 10, 2)->default(0);
            $table->decimal('excess', 10, 2)->default(0);
            $table->decimal('np', 10, 2)->default(0);
            $table->string('np_start', 150)->nullable();
            $table->string('np_end', 150)->nullable();
            $table->tinyInteger('holidayid' )->nullable()->comment('legal = 1, special = 2, legal special = 3, double legal = 4, double special = 5');
            $table->integer('idpayperiod')->nullable();
            $table->string('locationin')->nullable();
            $table->string('locationout')->nullable();
            $table->string('locationin1')->nullable();
            $table->string('locationout2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timesheet');
    }
};
