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
        if (Schema::hasTable('app_shift') && !Schema::hasColumn('app_shift', 'filed_by')) {
            Schema::table('app_shift', function (Blueprint $table) {
                $table->integer('filed_by')->nullable()->index('idx_app_shift_filed_by')->after('idacct');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('app_shift') && Schema::hasColumn('app_shift', 'filed_by')) {
            Schema::table('app_shift', function (Blueprint $table) {
                $table->dropIndex('idx_app_shift_filed_by');
                $table->dropColumn('filed_by');
            });
        }
    }
};
