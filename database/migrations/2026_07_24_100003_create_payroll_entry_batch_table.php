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
        if (!Schema::hasTable('payroll_entry_batch')) {
            Schema::create('payroll_entry_batch', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('idpayperiod')->index();
                $table->string('filename');
                $table->integer('total_rows')->default(0);
                $table->integer('posted_rows')->default(0);
                $table->integer('valid_rows_count')->default(0);
                $table->integer('invalid_rows_count')->default(0);
                $table->decimal('total_amount', 12, 2)->default(0.00);
                $table->string('status', 50)->default('committed');
                $table->unsignedBigInteger('created_by')->nullable()->index();
                $table->timestamps();
            });
        }

        Schema::table('payroll_entry', function (Blueprint $table) {
            if (!Schema::hasColumn('payroll_entry', 'remarks')) {
                $table->string('remarks')->nullable()->after('source_ref');
            }
            if (!Schema::hasColumn('payroll_entry', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->index()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_entry_batch');

        Schema::table('payroll_entry', function (Blueprint $table) {
            if (Schema::hasColumn('payroll_entry', 'remarks')) {
                $table->dropColumn('remarks');
            }
            if (Schema::hasColumn('payroll_entry', 'created_by')) {
                $table->dropColumn('created_by');
            }
        });
    }
};
