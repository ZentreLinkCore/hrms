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
        Schema::create('translog', function (Blueprint $table) {
            $table->id();
            $table->string('module', 150);
            $table->string('action');
            $table->tinyInteger('action_type')->comment('0=insert, 1=update, 2=delete');
            $table->json('oldvalue')->nullable();
            $table->json('newvalue')->nullable();
            $table->integer('createdby')->index('idx_translog_createdby');
            $table->string('ip_address');
            $table->string('mac_address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('translog');
    }
};
