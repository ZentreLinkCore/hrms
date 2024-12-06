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
            $table->integer('shiftmon')->default(1)->index('idx_shift_shiftmon')->after('reghrs');
            $table->integer('shifttue')->default(1)->index('idx_shift_shifttue')->after('shiftmon');
            $table->integer('shiftwed')->default(1)->index('idx_shift_shiftwed')->after('shifttue');
            $table->integer('shiftthu')->default(1)->index('idx_shift_shiftthu')->after('shiftwed');
            $table->integer('shiftfri')->default(1)->index('idx_shift_shiftfri')->after('shiftthu');
            $table->integer('shiftsat')->default(1)->index('idx_shift_shiftsat')->after('shiftfri');
            $table->integer('shiftsun')->default(1)->index('idx_shift_shiftsun')->after('shiftsat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shift', function (Blueprint $table) {
            $table->dropColumn('shiftmon');
            $table->dropColumn('shifttue');
            $table->dropColumn('shiftwed');
            $table->dropColumn('shiftthu');
            $table->dropColumn('shiftfri');
            $table->dropColumn('shiftsat');
            $table->dropColumn('shiftsun');
        });
    }
};
