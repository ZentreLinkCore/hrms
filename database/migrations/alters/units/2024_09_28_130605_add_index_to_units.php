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
        Schema::table('units', function (Blueprint $table) {
            $table->index('name', 'idx_units_name');
            $table->index('idhead', 'idx_units_idhead');
            $table->index('scheduler', 'idx_units_scheduler');
            $table->index('unittype', 'idx_units_unittype');
            $table->index('created_at', 'idx_units_created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropIndex('idx_units_name');
            $table->dropIndex('idx_units_idhead');
            $table->dropIndex('idx_units_scheduler');
            $table->dropIndex('idx_units_created_at');
        });
    }
};
