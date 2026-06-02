<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_adjustment_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique()->comment('e.g. Annual Increase, Promotion, Regularization');
            $table->string('description', 255)->nullable();
            $table->tinyInteger('is_active')->default(1);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_adjustment_types');
    }
};
