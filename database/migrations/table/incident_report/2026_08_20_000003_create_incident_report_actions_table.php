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
        if (!Schema::hasTable('incident_report_actions')) {
            Schema::create('incident_report_actions', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('id_incident')->index('idx_incident_report_actions_id_incident');
                $table->string('action');
                $table->text('notes')->nullable();
                $table->integer('acted_by')->nullable()->index('idx_incident_report_actions_acted_by');
                $table->dateTime('acted_at')->useCurrent();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_report_actions');
    }
};
