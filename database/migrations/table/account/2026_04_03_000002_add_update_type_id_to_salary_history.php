<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salary_history', function (Blueprint $table) {
            $table->unsignedBigInteger('update_type_id')
                  ->nullable()
                  ->after('status')
                  ->index('idx_salary_history_update_type')
                  ->comment('FK to salary_update_types');

            $table->foreign('update_type_id', 'fk_salary_history_update_type')
                  ->references('id')
                  ->on('salary_update_types')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('salary_history', function (Blueprint $table) {
            $table->dropForeign('fk_salary_history_update_type');
            $table->dropColumn('update_type_id');
        });
    }
};
