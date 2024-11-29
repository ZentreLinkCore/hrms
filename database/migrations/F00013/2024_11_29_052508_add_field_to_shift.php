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
            $table->tinyInteger('shiftmon')->default(1)->after('reghrs')->comment('0: restday, 1: work day');
            $table->tinyInteger('shifttue')->default(1)->after('shiftmon')->comment('0: restday, 1: work day');
            $table->tinyInteger('shiftwed')->default(1)->after('shifttue')->comment('0: restday, 1: work day');
            $table->tinyInteger('shiftthu')->default(1)->after('shiftwed')->comment('0: restday, 1: work day');
            $table->tinyInteger('shiftfri')->default(1)->after('shiftthu')->comment('0: restday, 1: work day');
            $table->tinyInteger('shiftsat')->default(0)->after('shiftfri')->comment('0: restday, 1: work day');
            $table->tinyInteger('shiftsun')->default(0)->after('shiftsat')->comment('0: restday, 1: work day');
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
