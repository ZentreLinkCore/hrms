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
        Schema::create('excel_uploader', function (Blueprint $table) {
            $table->id();
            $table->string('template', 200);
            $table->string('filename', 200);
            $table->string('foldername', 200);
            $table->string('phpfile', 200);
            $table->text('column');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('excel_uploader');
    }
};
