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
        Schema::create('approver_list', function (Blueprint $table) {
            $table->id();
            $table->integer('sort')->default(0);
            $table->foreignId('approver_matrix_id')->constrained('approver_matrix')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('idacct')->index('idx_approver_list_idacct');
            $table->tinyInteger('status')->default(1)->comment('1=active, 0=inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approver_list');
    }
};
