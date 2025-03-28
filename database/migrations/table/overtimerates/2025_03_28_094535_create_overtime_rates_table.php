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
        Schema::create('overtime_rates', function (Blueprint $table) {
            $table->id();
            $table->string('code', 25)->index('idx_otrate_code');
            $table->string('desc');
            $table->decimal('rate', 10, 2)->nullable();
            $table->text('payregfields')->nullable();
            $table->integer('idclass')->index('idx_idclass')->nullable();
            $table->integer('coaids')->index('idx_coaids')->nullable();
            $table->tinyInteger('status')->comment('0=Disable, 1=Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('overtime_rates');
    }
};
