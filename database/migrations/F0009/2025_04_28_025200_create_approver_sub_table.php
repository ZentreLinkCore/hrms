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
        Schema::create('approver_sub', function (Blueprint $table) {
            $table->id();
            $table->foreignId('approver_list_id')->constrained('approver_list')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('idacct')->index('idx_aapprover_sub_idacct');
            $table->date('sdate')->index('idx_approver_sub_sdate');
            $table->date('edate')->index('idx_approver_sub_edate');
            $table->tinyInteger('status')->default(1)->comment('1=active, 0=inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approver_sub');
    }
};
