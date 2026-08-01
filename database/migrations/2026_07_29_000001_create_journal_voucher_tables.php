<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for Journal Voucher Header and Detail tables.
     */
    public function up(): void
    {
        if (!Schema::hasTable('journal_voucher_header')) {
            Schema::create('journal_voucher_header', function (Blueprint $table) {
                $table->id();
                $table->string('jv_number', 50)->unique()->comment('Format: JV-YYYYMM-XXXX');
                $table->unsignedBigInteger('idpayrun')->index();
                $table->unsignedBigInteger('idpayperiod')->index();
                $table->date('posting_date');
                $table->date('document_date');
                $table->string('reference', 100)->nullable();
                $table->decimal('total_debit', 15, 2)->default(0.00);
                $table->decimal('total_credit', 15, 2)->default(0.00);
                $table->tinyInteger('status')->default(1)->comment('1=Draft, 2=Posted, 3=Exported');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('journal_voucher_detail')) {
            Schema::create('journal_voucher_detail', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('idjv')->index();
                $table->unsignedBigInteger('coaid')->nullable()->index();
                $table->unsignedBigInteger('sapid')->nullable()->index();
                $table->string('account_code', 50);
                $table->string('sap_code', 50)->nullable();
                $table->string('account_desc', 255);
                $table->string('account_type', 50)->comment('Expense, Liability, Asset, Equity');
                $table->decimal('debit_amount', 15, 2)->default(0.00);
                $table->decimal('credit_amount', 15, 2)->default(0.00);
                $table->string('cost_center', 50)->nullable();
                $table->string('remarks', 255)->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journal_voucher_detail');
        Schema::dropIfExists('journal_voucher_header');
    }
};
