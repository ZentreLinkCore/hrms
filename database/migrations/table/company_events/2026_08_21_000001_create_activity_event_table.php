<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Provides a reproducible migration for activity_event table (AC-1, AC-2).
     */
    public function up(): void
    {
        if (!Schema::hasTable('activity_event')) {
            Schema::create('activity_event', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->date('start_date')->index('idx_activity_event_start_date');
                $table->date('end_date')->nullable();
                $table->string('file')->nullable();
                $table->unsignedBigInteger('created_by')->nullable()->index('idx_activity_event_created_by');
                $table->text('seened_by')->nullable();
                $table->string('location')->nullable();
                $table->string('organizer')->nullable();
                $table->time('time_start')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_event');
    }
};
