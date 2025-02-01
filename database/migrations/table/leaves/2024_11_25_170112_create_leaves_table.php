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
        Schema::create('leaves', function (Blueprint $table) {
            $table->id();
            $table->integer('idclasstrans')->nullable()->index('idx_leaves_idclasstrans');
            $table->string('type')->nullable();
            $table->integer('hours')->default(0);
            $table->integer('idtype')->nullable()->index('idx_leaves_idtype');
            $table->char('isconvertible', 1)->nullable();
            $table->string('accumulation')->nullable();
            $table->char('active', 1)->nullable();
            $table->string('imgicon')->nullable();
            $table->string('color')->nullable();
            $table->string('alias')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
