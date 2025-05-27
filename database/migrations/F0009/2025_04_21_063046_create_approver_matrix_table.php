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
        Schema::create('approver_matrix', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unitid')->constrained('units')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('lvlid')->default(0);
            $table->json('posid')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1=active, 0=inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approver_matrix');
    }
};
