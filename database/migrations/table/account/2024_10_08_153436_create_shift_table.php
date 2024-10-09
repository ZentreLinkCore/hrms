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
        Schema::create('shift', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable();;
            $table->time('stime')->nullable();;
            $table->time('ftime')->nullable();;
            $table->tinyInteger('break')->default(0)->comment('1 = have break, 0 = no break');
            $table->time('breakin')->nullable();;
            $table->time('breakout')->nullable();;
            $table->string('schedtype')->nullable();;
            $table->double('reghrs', 5, 2)->nullable();;
            $table->tinyInteger('status')->default(1)->comment('1 = Active, 0 = Inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift');
    }
};
