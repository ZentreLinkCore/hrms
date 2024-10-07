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
            $table->integer('empstat')->nullable()->after('joblvlid');
            $table->index('empstat', 'idx_accountjob_empstat');
            $table->index('laborid', 'idx_accountjob_laborid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accountjob', function (Blueprint $table) {
            $table->dropColumn('empstat');
            $table->dropIndex('idx_accountjob_empstat');
            $table->dropIndex('idx_accountjob_laborid');
        });
    }
};
