<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Creates the payroll_service_charge_share child table — the per-employee
     * audit record for each distributed pool. Stores the worked-hours weight and
     * the reconciled share so a distribution can be reproduced/audited.
     * Referential integrity is enforced in the Handler layer (no DB-level FKs).
     */
    public function up(): void
    {
        if (!Schema::hasTable('payroll_service_charge_share')) {
            Schema::create('payroll_service_charge_share', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('idsvcharge')->index();   // → payroll_service_charge.id
                $table->unsignedBigInteger('idacct')->index();       // → vw_accounts_details.id
                $table->decimal('hours', 12, 2)->default(0.00);      // worked-hours weight (hours method)
                $table->decimal('weight', 12, 4)->default(0.0000);   // resolved weight for the active method (equal = 1)
                $table->decimal('share_amount', 14, 2)->default(0.00); // reconciled share posted to payroll_entry
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_service_charge_share');
    }
};
