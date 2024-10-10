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
        Schema::create('company', function (Blueprint $table) {
            $table->id();
            $table->integer('unittype')->nullable()->index('idx_company_unittype');
            $table->string('employername')->nullable();
            $table->string('rdo')->nullable();
            $table->string('companyname')->nullable();
            $table->text('profile')->nullable();
            $table->string('cnumber')->nullable();
            $table->string('fnumber')->nullable();
            $table->string('email')->nullable();
            $table->integer('idtype')->nullable();
            $table->integer('idind')->nullable();
            $table->integer('idsize')->nullable();
            $table->string('website')->nullable();
            $table->string('idbir')->nullable();
            $table->string('idsss')->nullable();
            $table->string('idibig')->nullable();
            $table->string('idhealth')->nullable();
            $table->string('addr_bldg')->nullable();
            $table->string('addr_street')->nullable();
            $table->string('addr_brgy')->nullable();
            $table->string('addr_city')->nullable();
            $table->string('addr_prov')->nullable();
            $table->string('addr_code')->nullable();
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company');
    }
};
