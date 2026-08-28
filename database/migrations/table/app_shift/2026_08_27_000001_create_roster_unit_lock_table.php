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
        if (!Schema::hasTable('roster_unit_lock')) {
            Schema::create('roster_unit_lock', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('idunit')->index('idx_roster_unit_lock_idunit');
                $table->unsignedBigInteger('idpayperiod')->index('idx_roster_unit_lock_idpayperiod');
                $table->tinyInteger('is_locked')->default(0)->index('idx_roster_unit_lock_is_locked');
                $table->string('lock_source', 10)->default('manual');
                $table->unsignedBigInteger('locked_by')->nullable()->index('idx_roster_unit_lock_locked_by');
                $table->dateTime('locked_at')->nullable();
                $table->string('comments', 500)->nullable();
                $table->timestamps();

                $table->unique(['idunit', 'idpayperiod'], 'idx_roster_unit_lock_unit_period');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roster_unit_lock');
    }
};
