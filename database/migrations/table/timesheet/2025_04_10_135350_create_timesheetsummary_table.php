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
        Schema::create('timesheetsummary', function (Blueprint $table) {
            $table->id();
            $table->integer('idpayperiod')->index('idx_ts_payperiod');
            $table->tinyInteger('stat_onhold')->default(0);
            $table->string('processing_type', 50);
            $table->tinyInteger('idpaygrp')->index('idx_ts_paygroup');
            $table->integer('idbunit')->index('idx_ts_bunit');
            $table->integer('idacct')->index('idx_ts_acct');

            // attendance
            $table->decimal('reghrs',10,2)->nullable()->default(0);
            $table->decimal('regdays',10,2)->nullable()->default(0);
            $table->decimal('wrkhrs',10,2)->nullable()->default(0);
            $table->decimal('wrkdays',10,2)->nullable()->default(0);
            $table->decimal('late',10,2)->nullable()->default(0);
            $table->decimal('ut',10,2)->nullable()->default(0);
            $table->decimal('absent',10,2)->nullable()->default(0);

            // leaves
            $table->decimal('lwop',10,2)->nullable()->default(0);
            $table->decimal('sl',10,2)->nullable()->default(0);
            $table->decimal('vl',10,2)->nullable()->default(0);
            $table->decimal('bdl',10,2)->nullable()->default(0);
            $table->decimal('el',10,2)->nullable()->default(0);
            $table->decimal('edo',10,2)->nullable()->default(0);
            $table->decimal('cl',10,2)->nullable()->default(0);
            $table->decimal('brvl',10,2)->nullable()->default(0);
            $table->decimal('ml',10,2)->nullable()->default(0);
            $table->decimal('pl',10,2)->nullable()->default(0);
            $table->decimal('spl',10,2)->nullable()->default(0);
            $table->decimal('vawc',10,2)->nullable()->default(0);
            $table->decimal('mcl',10,2)->nullable()->default(0);

            // obt
            $table->decimal('obt',10,2)->nullable()->default(0);

            // overtime
            $table->decimal('rd',10,2)->nullable()->default(0);
            $table->decimal('ot_reg',10,2)->nullable()->default(0);
            $table->decimal('ot_sh',10,2)->nullable()->default(0);
            $table->decimal('ot_lh',10,2)->nullable()->default(0);
            $table->decimal('ot_rd',10,2)->nullable()->default(0);
            $table->decimal('ot_rdsh',10,2)->nullable()->default(0);
            $table->decimal('ot_rdlh',10,2)->nullable()->default(0);

            // night premium
            $table->decimal('np_reg',10,2)->nullable()->default(0);
            $table->decimal('np_rd',10,2)->nullable()->default(0);
            $table->decimal('np_sh',10,2)->nullable()->default(0);
            $table->decimal('np_lh',10,2)->nullable()->default(0);
            $table->decimal('np_rdsh',10,2)->nullable()->default(0);
            $table->decimal('np_rdlh',10,2)->nullable()->default(0);

            // night premium overtime
            $table->decimal('npot_reg',10,2)->nullable()->default(0);
            $table->decimal('npot_rd',10,2)->nullable()->default(0);
            $table->decimal('npot_sh',10,2)->nullable()->default(0);
            $table->decimal('npot_lh',10,2)->nullable()->default(0);
            $table->decimal('npot_rdsh',10,2)->nullable()->default(0);
            $table->decimal('npot_rdlh',10,2)->nullable()->default(0);

            // holidays
            $table->decimal('sh',10,2)->nullable()->default(0);
            $table->decimal('lh',10,2)->nullable()->default(0);
            $table->decimal('rdsh',10,2)->nullable()->default(0);
            $table->decimal('rdlh',10,2)->nullable()->default(0);

            // adj attendance
            $table->decimal('adj_late',10,2)->nullable()->default(0);
            $table->decimal('adj_ut',10,2)->nullable()->default(0);
            $table->decimal('adj_absent',10,2)->nullable()->default(0);
            
            // adj overtime
            $table->decimal('adj_rd',10,2)->nullable()->default(0);
            $table->decimal('adj_ot_reg',10,2)->nullable()->default(0);
            $table->decimal('adj_ot_sh',10,2)->nullable()->default(0);
            $table->decimal('adj_ot_lh',10,2)->nullable()->default(0);
            $table->decimal('adj_ot_rd',10,2)->nullable()->default(0);
            $table->decimal('adj_ot_rdsh',10,2)->nullable()->default(0);
            $table->decimal('adj_ot_rdlh',10,2)->nullable()->default(0);

            // adj night premium
            $table->decimal('adj_np_reg',10,2)->nullable()->default(0);
            $table->decimal('adj_np_rd',10,2)->nullable()->default(0);
            $table->decimal('adj_np_sh',10,2)->nullable()->default(0);
            $table->decimal('adj_np_lh',10,2)->nullable()->default(0);
            $table->decimal('adj_np_rdsh',10,2)->nullable()->default(0);
            $table->decimal('adj_np_rdlh',10,2)->nullable()->default(0);

            // adj night premium overtime
            $table->decimal('adj_npot_reg',10,2)->nullable()->default(0);
            $table->decimal('adj_npot_rd',10,2)->nullable()->default(0);
            $table->decimal('adj_npot_sh',10,2)->nullable()->default(0);
            $table->decimal('adj_npot_lh',10,2)->nullable()->default(0);
            $table->decimal('adj_npot_rdsh',10,2)->nullable()->default(0);
            $table->decimal('adj_npot_rdlh',10,2)->nullable()->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timesheetsummary');
    }
};
