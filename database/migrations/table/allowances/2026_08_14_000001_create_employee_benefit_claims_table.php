<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_benefit_claims', function (Blueprint $table) {
            $table->id();
            $table->integer('idacct')->index('idx_ebc_idacct')->comment('Authenticated employee ID (accounts.id)');
            $table->string('claim_type', 100)->comment('e.g. Medical Reimbursement, Optical Claim, Dental Claim, Wellness Benefit');
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('date_filed')->nullable();
            $table->text('description')->nullable();
            $table->string('attachment_path')->nullable()->comment('Stored file path relative to storage/app/public');
            $table->tinyInteger('status')->default(0)->index('idx_ebc_status')->comment('0=Pending, 1=Approved, 2=Rejected');
            $table->text('remarks')->nullable()->comment('HR reviewer notes');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_benefit_claims');
    }
};
