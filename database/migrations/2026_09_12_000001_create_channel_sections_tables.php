<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates channel_sections and channel_section_items for organizing user-specific custom sections.
     * Following SubHRMS standards: No foreign constraints (index only), soft delete via status column.
     */
    public function up(): void
    {
        if (!Schema::hasTable('channel_sections')) {
            Schema::create('channel_sections', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('account_id')->index();
                $table->string('name');
                $table->string('icon')->default('folder');
                $table->integer('sort_order')->default(0);
                $table->tinyInteger('status')->default(1)->comment('1: active, 0: deleted');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('channel_section_items')) {
            Schema::create('channel_section_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('channel_section_id')->index();
                $table->unsignedBigInteger('conversation_id')->index();
                $table->integer('sort_order')->default(0);
                $table->tinyInteger('status')->default(1)->comment('1: active, 0: deleted');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('channel_section_items');
        Schema::dropIfExists('channel_sections');
    }
};
