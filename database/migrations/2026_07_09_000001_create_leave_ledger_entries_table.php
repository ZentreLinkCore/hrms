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
        Schema::create('leave_ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idacct')->index('idx_leave_ledger_entries_idacct');
            $table->unsignedBigInteger('idleave')->index('idx_leave_ledger_entries_idleave');
            $table->date('date');
            $table->string('type', 50)->default('Adjustment');
            $table->decimal('change', 8, 2);
            $table->string('operator', 100)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_ledger_entries');
    }
};
