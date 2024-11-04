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
        Schema::create('preferences', function (Blueprint $table) {
            $table->id();
            $table->string('alias', 25)->index('idx_preferences_alias');
            $table->string('prefname', 150)->nullable();
            $table->text('remarks')->nullable();
            $table->integer('idmeasure')->index('idx_preferences_idmeasure')->nullable();
            $table->string('value', 200)->nullable();
            $table->integer('createdby')->index('idx_preferences_createdby')->nullable();
            $table->string('flags', 2)->comment('0 = Disable, 1 = Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preferences');
    }
};
