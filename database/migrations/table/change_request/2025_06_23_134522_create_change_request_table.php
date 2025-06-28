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
        Schema::create('change_request', function (Blueprint $table) {
            $table->id();
            $table->string('docnumber', 50)->unique()->index('idx_change_request_docnumber');
            $table->integer('created_by')->index('idx_change_request_created_by');
            $table->json('old_data')->nullable();
            $table->json('new_data')->nullable();
            $table->string('approvers', 50)->nullable();
            $table->tinyInteger('status')->default(0)->comment('0: pending, 1: approved, 2: rejected');
            $table->integer('approved_by')->nullable()->index('idx_change_request_approved_by');
            $table->dateTime('date_approve')->nullable();
            $table->integer('cancelby')->nullable()->index('idx_change_request_cancelby');
            $table->string('cancel_reason')->nullable();
            $table->dateTime('cancel_date')->nullable();
            $table->string('remarks')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('change_request');
    }
};
