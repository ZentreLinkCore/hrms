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
        Schema::create('accountjob', function (Blueprint $table) {
            $table->id();
            $table->integer('userid');
            $table->integer('posid')->nullable();
            $table->integer('unitid')->nullable();
            $table->integer('laborid')->nullable();
            $table->integer('joblvlid')->nullable();
            $table->integer('paygrpid')->nullable();
            $table->string('daysmonth')->default('26.0833')->nullable();
            $table->double('salary', 15, 5)->nullable();
            $table->date('hdate')->nullable();
            $table->date('rdate')->nullable();
            $table->date('sdate')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accountjob');
    }
};
