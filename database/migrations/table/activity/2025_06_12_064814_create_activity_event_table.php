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
        Schema::create('activity_event', function (Blueprint $table) {
            $table->id();
            $table->string('title', 250);
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->time('time_start')->nullable();
            $table->string('location', 250)->nullable();
            $table->string('organizer', 150)->nullable();
            $table->string('file')->nullable();
            $table->integer('created_by')->nullable()->index('idx_activity_event_created_by');
            $table->json('seened_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_event');
    }
};
