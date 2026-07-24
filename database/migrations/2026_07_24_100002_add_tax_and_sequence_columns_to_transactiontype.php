<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add per-item tax + ordering columns to transactiontype.
     *
     * Tax treatment is really per-ITEM, not per-category: within one class
     * (e.g. BONUS) 13th-month is non-taxable up to a ceiling while a plain
     * incentive is fully taxable. These columns let a type override its
     * transactionclass defaults without touching the class.
     *
     * - istax       : 0=Non-taxable, 1=Taxable; NULL = inherit transactionclass.istax
     * - tax_ceiling : non-taxable ceiling (e.g. 90000.00 for 13th month); NULL = none
     * - sequence    : display / computation order (lower first)
     *
     * All additive & nullable/defaulted, so existing rows and the tables that
     * reference transactiontype.id (payroll_entry, payroll_bonus_run, loantypes)
     * are unaffected.
     */
    public function up(): void
    {
        Schema::table('transactiontype', function (Blueprint $table) {
            if (!Schema::hasColumn('transactiontype', 'istax')) {
                $table->integer('istax')->nullable()->comment('0=Non-taxable,1=Taxable; NULL=inherit class')->after('entrytype');
            }
            if (!Schema::hasColumn('transactiontype', 'tax_ceiling')) {
                $table->decimal('tax_ceiling', 12, 2)->nullable()->comment('Non-taxable ceiling, e.g. 90000 for 13th month')->after('istax');
            }
            if (!Schema::hasColumn('transactiontype', 'sequence')) {
                $table->integer('sequence')->default(0)->comment('Display/computation order')->after('tax_ceiling');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactiontype', function (Blueprint $table) {
            $table->dropColumn(['istax', 'tax_ceiling', 'sequence']);
        });
    }
};
