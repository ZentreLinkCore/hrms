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
        Schema::table('accounts', function (Blueprint $table) {
            $table->integer('dependents')->nullable()->after('civil_status');
            $table->tinyInteger('addr_flag')->default(0)->comment('0 = current, 1 = permanent')->nullable()->after('remember_token');
            $table->index('nationality', 'idx_accounts_nationality');
            $table->index('bankid', 'idx_accounts_bankid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn('dependents');
            $table->dropColumn('addr_flag');
            $table->dropColumn('nationality');
            $table->dropColumn('bankid');
        });
    }
};
