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
            $table->integer('unittype')->change();
            $table->dropColumn('deputy1');
            $table->dropColumn('deputy2');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->string('unittype')->change();
            $table->integer('deputy1')->nullable()->after('site');
            $table->integer('deputy2')->nullable()->after('deputy1');
        });
    }
};
