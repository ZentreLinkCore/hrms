<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Per-category delivery channel preferences.
     */
    public function up(): void
    {
        if (!Schema::hasTable('notification_preferences')) {
            Schema::create('notification_preferences', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('idacct')->index();
                $table->string('category', 40)->index();
                $table->boolean('channel_in_app')->default(true);
                $table->boolean('channel_push')->default(true);
                $table->boolean('channel_email')->default(false);
                $table->boolean('is_mandatory')->default(false);
                $table->tinyInteger('status')->default(1)->comment('1: active, 0: disabled');
                $table->timestamps();

                $table->unique(['idacct', 'category'], 'uk_notif_pref_account_cat');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
