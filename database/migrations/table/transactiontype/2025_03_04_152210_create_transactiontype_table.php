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
        Schema::create('transactiontype', function (Blueprint $table) {
            $table->id();
            $table->string('code')->index('idx_transtype_code');
            $table->string('desc');
            $table->string('rate', 10)->nullable();
            $table->integer('isdef')->nullable();
            $table->integer('idclass')->index('idx_transtype_idclass');
            $table->string('gl_class')->nullable();
            $table->string('entrytype')->index('idx_transtype_entrytype')->nullable();
            $table->string('coaids')->index('idx_transtype_coaids')->nullable();
            $table->integer('status')->comment('0=Disable,1=Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactiontype');
    }
};
