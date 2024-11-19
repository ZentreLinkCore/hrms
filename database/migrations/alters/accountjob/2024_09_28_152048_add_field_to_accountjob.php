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
        Schema::table('accountjob', function (Blueprint $table) {
            $table->integer('empstat')->nullable()->after('joblvlid')->index('idx_accountjob_empstat');
            $table->integer('wshift')->nullable()->after('paygrpid')->index('idx_accountjob_wshift');
            $table->integer('wshifttype')->nullable()->after('wshift')->index('idx_accountjob_wshifttype');
            $table->integer('site')->nullable()->after('sdate')->index('idx_accountjob_site');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accountjob', function (Blueprint $table) {
            $table->dropColumn('empstat');
            $table->dropColumn('wshift');
            $table->dropColumn('wshifttype');
            $table->dropColumn('site');
        });
    }
};
