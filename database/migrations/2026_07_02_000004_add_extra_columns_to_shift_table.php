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
        Schema::table('shift', function (Blueprint $table) {
            $table->string('code', 50)->nullable()->after('type');
            $table->string('color', 50)->nullable()->after('schedtype');
            $table->boolean('is_night_shift')->default(false)->after('reghrs');
            $table->integer('break_minutes')->default(0)->after('breakout');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shift', function (Blueprint $table) {
            $table->dropColumn(['code', 'color', 'is_night_shift', 'break_minutes']);
        });
    }
};
