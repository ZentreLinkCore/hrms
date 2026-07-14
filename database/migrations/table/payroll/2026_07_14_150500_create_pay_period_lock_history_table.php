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
        Schema::create('pay_period_lock_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idpayperiod')->index('idx_pay_period_lock_history_idpayperiod');
            $table->string('action', 50)->comment('Locked, Unlocked');
            $table->text('comments')->nullable();
            $table->unsignedBigInteger('created_by')->index('idx_pay_period_lock_history_created_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pay_period_lock_history');
    }
};
