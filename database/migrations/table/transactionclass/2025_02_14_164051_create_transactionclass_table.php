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
        Schema::create('transactionclass', function (Blueprint $table) {
            $table->id();
            $table->string('code')->index('idx_transclass_code');
            $table->string('desc');
            $table->integer('istax')->comment('0=Non-taxable, 1=Taxable');
            $table->integer('transtype')->comment('0=Deduction,1=Earnings');
            $table->integer('status')->comment('0=Disable,1=Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactionclass');
    }
};
