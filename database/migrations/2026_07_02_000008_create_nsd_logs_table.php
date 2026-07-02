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
        Schema::create('nsd_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('timesheet_id')->unique()->index('idx_nsd_logs_timesheet_id');
            $table->decimal('override_hours', 8, 2)->nullable();
            $table->string('status', 30)->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nsd_logs');
    }
};
