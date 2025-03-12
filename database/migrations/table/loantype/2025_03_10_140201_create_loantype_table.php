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
        Schema::create('loantype', function (Blueprint $table) {
            $table->id();
            $table->string('code')->index('idx_loantype_code');
            $table->string('desc');
            $table->integer('type')->comment('1=Government,2=Company,3=Third Party');
            $table->string('loan_mode');
            $table->integer('priority');
            $table->integer('idtrans')->index('idx_loantype_idtranstype')->nullable();
            $table->integer('status')->comment('0=Disable,1=Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loantype');
    }
};
