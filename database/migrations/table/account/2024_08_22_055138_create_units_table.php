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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('idhead')->nullable();
            $table->integer('scheduler')->nullable();
            $table->integer('site')->nullable();
            $table->integer('deputy1')->nullable();
            $table->integer('deputy2')->nullable();
            $table->integer('idunder')->nullable();
            $table->string('unittype')->nullable();
            $table->tinyInteger('status')->default(1)->comment('active = 1, inactive = 2');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
