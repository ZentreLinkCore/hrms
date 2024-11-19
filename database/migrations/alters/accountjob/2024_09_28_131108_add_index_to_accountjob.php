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
            $table->index('idacct', 'idx_accountjob_idacct');
            $table->index('posid', 'idx_accountjob_posid');
            $table->index('unitid', 'idx_accountjob_unitid');
            $table->index('joblvlid', 'idx_accountjob_joblvlid');
            $table->index('laborid', 'idx_accountjob_laborid');
            $table->index('paygrpid', 'idx_accountjob_paygrpid');
            $table->index('hdate', 'idx_accountjob_hdate');
            $table->index('rdate', 'idx_accountjob_rdate');
            $table->index('sdate', 'idx_accountjob_sdate');
            $table->index('created_at', 'idx_accountjob_created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accountjob', function (Blueprint $table) {
            $table->dropIndex('idx_accountjob_idacct');
            $table->dropIndex('idx_accountjob_posid');
            $table->dropIndex('idx_accountjob_unitid');
            $table->dropIndex('idx_accountjob_joblvlid');
            $table->dropIndex('idx_accountjob_laborid');
            $table->dropIndex('idx_accountjob_paygrpid');
            $table->dropIndex('idx_accountjob_hdate');
            $table->dropIndex('idx_accountjob_rdate');
            $table->dropIndex('idx_accountjob_sdate');
            $table->dropIndex('idx_accountjob_created_at');
        });
    }
};
