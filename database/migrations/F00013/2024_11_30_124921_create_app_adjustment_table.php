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
        Schema::create('app_adjustment', function (Blueprint $table) {
            $table->id();
            $table->string('docnumber')->nullable();
            $table->integer('idacct')->index('idx_app_adjustment_idacct');
            $table->integer('idshift')->index('idx_app_adjustment_idshift');
            $table->date('date')->nullable()->index('idx_app_adjustment_date');
            $table->time('stime');
            $table->time('etime');
            $table->string('hrs', 10)->nullable();
            $table->text('remarks')->nullable();
            $table->string('file')->nullable();
            $table->integer('idpayperiod')->nullable()->index('idx_app_adjustment_idpayperiod');
            $table->json('approvers')->nullable();
            $table->integer('cancelby')->nullable()->index('idx_app_adjustment_cancelby');
            $table->dateTime('cancel_at')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->dateTime('date_approve')->nullable()->index('idx_app_adjustment_date_approve');
            $table->tinyInteger('status')->default(0)->comment('0: pending, 1: approved, 2: disapproved');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_adjustment');
    }
};
