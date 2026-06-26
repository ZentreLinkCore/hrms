<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds height_ft and height_inch columns to accounts table.
     * The existing height (cm) column is kept and the values are
     * converted to ft/inch to populate the new columns.
     */
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            if (!Schema::hasColumn('accounts', 'height_ft')) {
                $table->string('height_ft', 11)->nullable()->after('bloodtype')->comment('feet part of height');
            }
            if (!Schema::hasColumn('accounts', 'height_inch')) {
                $table->string('height_inch', 11)->nullable()->after('height_ft')->comment('inches part of height');
            }
        });

        // Migrate existing height (cm) values to height_ft and height_inch
        $accounts = DB::table('accounts')->whereNotNull('height')->get(['id', 'height']);
        foreach ($accounts as $account) {
            $totalCm     = (float) $account->height;
            $totalInches = $totalCm / 2.54;
            $ft          = (int) floor($totalInches / 12);
            $inch        = (int) round($totalInches % 12);

            DB::table('accounts')->where('id', $account->id)->update([
                'height_ft'   => $ft,
                'height_inch' => $inch,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn(['height_ft', 'height_inch']);
        });
    }
};
