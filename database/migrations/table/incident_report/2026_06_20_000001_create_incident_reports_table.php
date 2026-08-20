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
        if (!Schema::hasTable('incident_reports')) {
            Schema::create('incident_reports', function (Blueprint $table) {
                $table->id();
                $table->string('ir_number')->unique();
                $table->string('title');
                $table->string('category');
                $table->string('severity');
                $table->string('status')->default('open');
                $table->string('reported_by')->nullable();
                $table->integer('idacct')->nullable()->index('idx_incident_reports_idacct');
                $table->string('department')->nullable();
                $table->string('location')->nullable();
                $table->timestamp('reported_at')->nullable();
                $table->string('assignee')->nullable();
                $table->text('description')->nullable();
                $table->text('witnesses')->nullable(); // JSON array (legacy)
                $table->text('actions')->nullable(); // JSON array (legacy)
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_reports');
    }
};
