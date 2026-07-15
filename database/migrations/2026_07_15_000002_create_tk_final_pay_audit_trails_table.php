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
        Schema::create('tk_final_pay_audit_trails', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id');
            $table->string('user');
            $table->string('action');
            $table->timestamp('timestamp')->useCurrent();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index('account_id', 'idx_tk_final_pay_audit_trails_account_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tk_final_pay_audit_trails');
    }
};
