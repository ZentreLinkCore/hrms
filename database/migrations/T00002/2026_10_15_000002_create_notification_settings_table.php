<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Master user-level notification settings.
     */
    public function up(): void
    {
        if (!Schema::hasTable('notification_settings')) {
            Schema::create('notification_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('idacct')->unique();
                $table->boolean('dnd_enabled')->default(false);
                $table->time('dnd_start_time')->default('22:00:00');
                $table->time('dnd_end_time')->default('07:00:00');
                $table->boolean('email_notifications_enabled')->default(true);
                $table->boolean('push_notifications_enabled')->default(true);
                $table->boolean('in_app_notifications_enabled')->default(true);
                $table->boolean('reminder_missing_attendance')->default(true);
                $table->boolean('reminder_filing_deadlines')->default(true);
                $table->unsignedInteger('reminder_lead_hours')->default(4);
                $table->boolean('birthday_privacy_opt_out')->default(false);
                $table->boolean('anniversary_privacy_opt_out')->default(false);
                $table->tinyInteger('status')->default(1)->comment('1: active, 0: disabled');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
    }
};
