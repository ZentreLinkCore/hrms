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
        Schema::create('account_leaves', function (Blueprint $table) {
            $table->id();
            $table->integer('idacct')->index('idx_account_leaves_idacct');
            $table->integer('idleave')->index('idx_account_leaves_idleave');
            $table->integer('entitle')->default(0);
            $table->integer('used')->default(0);
            $table->integer('balance')->default(0);
            $table->integer('pending_bal')->default(0);
            $table->integer('carry_over')->default(0);
            $table->tinyInteger('isclosed')->default(0)->comment('0: close, 1: not close');
            $table->integer('prev_used')->default(0);
            $table->integer('conversion')->default(0);
            $table->tinyInteger('eto_stat')->default(0)->comment('0: no eto, 1: have eto');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_leaves');
    }
};
