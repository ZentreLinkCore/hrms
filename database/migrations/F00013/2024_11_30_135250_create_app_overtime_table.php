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
        Schema::create('app_overtime', function (Blueprint $table) {
            $table->id();
            $table->string('docnumber')->nullable();
            $table->integer('idacct')->index('idx_app_overtime_idacct');
            $table->integer('idshift')->index('idx_app_overtime_idshift');
            $table->date('date')->index('idx_app_overtime_date');
            $table->date('date_from')->index('idx_app_overtime_date_from');
            $table->date('date_to')->index('idx_app_overtime_date_to');
            $table->time('stime')->nullable();
            $table->time('etime')->nullable();
            $table->string('planhrs', 10)->nullable();
            $table->string('hrs', 10)->nullable();
            $table->text('remarks')->nullable();
            $table->string('file')->nullable();
            $table->integer('eto_stat')->default(0)->comment('0: inactive, 1: active');
            $table->integer('idpayperiod')->nullable()->index('idx_app_overtime_idpayperiod');
            $table->json('approvers')->nullable();
            $table->integer('cancelby')->nullable()->index('idx_app_overtime_cancelby');
            $table->dateTime('cancel_at')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->dateTime('date_approve')->nullable()->index('idx_app_overtime_date_approve');
            $table->tinyInteger('status')->default(0)->comment('0: pending, 1: approved, 2: disapproved');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_overtime');
    }
};
