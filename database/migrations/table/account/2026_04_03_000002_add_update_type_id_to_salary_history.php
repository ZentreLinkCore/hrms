<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salary_history', function (Blueprint $table) {
            $table->unsignedBigInteger('adjustment_type_id')
                  ->nullable()
                  ->after('effective_date')
                  ->index('idx_salary_history_adjustment_type')
                  ->comment('FK to salary_adjustment_types');

            $table->foreign('adjustment_type_id', 'fk_salary_history_adjustment_type')
                  ->references('id')
                  ->on('salary_adjustment_types')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('salary_history', function (Blueprint $table) {
            $table->dropForeign('fk_salary_history_adjustment_type');
            $table->dropColumn('adjustment_type_id');
        });
    }
};
