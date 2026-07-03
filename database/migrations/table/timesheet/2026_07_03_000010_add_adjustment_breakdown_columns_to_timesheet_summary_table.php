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
        Schema::table('timesheet_summary', function (Blueprint $table) {
            $table->decimal('adj_aa_reg', 8, 2)->nullable()->default(null);
            $table->decimal('adj_aa_rd', 8, 2)->nullable()->default(null);
            $table->decimal('adj_aa_sh', 8, 2)->nullable()->default(null);
            $table->decimal('adj_aa_shrd', 8, 2)->nullable()->default(null);
            $table->decimal('adj_aa_lh', 8, 2)->nullable()->default(null);
            $table->decimal('adj_aa_lhrd', 8, 2)->nullable()->default(null);
            $table->decimal('adj_aa_lsh', 8, 2)->nullable()->default(null);
            $table->decimal('adj_aa_lshrd', 8, 2)->nullable()->default(null);

            $table->decimal('adj_ot_reg', 8, 2)->nullable()->default(null);
            $table->decimal('adj_ot_rd', 8, 2)->nullable()->default(null);
            $table->decimal('adj_ot_sh', 8, 2)->nullable()->default(null);
            $table->decimal('adj_ot_shrd', 8, 2)->nullable()->default(null);
            $table->decimal('adj_ot_lh', 8, 2)->nullable()->default(null);
            $table->decimal('adj_ot_lhrd', 8, 2)->nullable()->default(null);
            $table->decimal('adj_ot_lsh', 8, 2)->nullable()->default(null);
            $table->decimal('adj_ot_lshrd', 8, 2)->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('timesheet_summary', function (Blueprint $table) {
            $table->dropColumn([
                'adj_aa_reg', 'adj_aa_rd', 'adj_aa_sh', 'adj_aa_shrd', 'adj_aa_lh', 'adj_aa_lhrd', 'adj_aa_lsh', 'adj_aa_lshrd',
                'adj_ot_reg', 'adj_ot_rd', 'adj_ot_sh', 'adj_ot_shrd', 'adj_ot_lh', 'adj_ot_lhrd', 'adj_ot_lsh', 'adj_ot_lshrd',
            ]);
        });
    }
};
