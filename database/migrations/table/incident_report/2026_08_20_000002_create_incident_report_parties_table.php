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
        if (!Schema::hasTable('incident_report_parties')) {
            Schema::create('incident_report_parties', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('id_incident')->index('idx_incident_report_parties_id_incident');
                $table->string('role'); // Subject | Witness | Reporter
                $table->integer('idacct')->nullable()->index('idx_incident_report_parties_idacct');
                $table->string('name')->nullable();
                $table->string('remarks')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_report_parties');
    }
};
