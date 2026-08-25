<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roster_draft', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idacct');      // employee account id
            $table->unsignedBigInteger('filed_by');    // manager who created the draft
            $table->unsignedBigInteger('oldshiftid')->nullable(); // original shift (for audit)
            $table->unsignedBigInteger('newshiftid');  // drafted shift id
            $table->date('date');                      // target schedule date
            $table->string('remarks')->nullable();
            $table->unsignedBigInteger('idpayperiod')->default(0);
            $table->timestamps();

            $table->index('idacct');
            $table->index('filed_by');
            $table->index('date');
            $table->unique(['idacct', 'date']); // one draft per employee per day
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roster_draft');
    }
};
