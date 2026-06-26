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
        Schema::create('change_request', function (Blueprint $table) {
            $table->id();
            $table->string('docnumber')->unique();
            $table->foreignId('created_by')->constrained('accounts')->onDelete('cascade');
            $table->longText('old_data');
            $table->longText('new_data');
            $table->longText('approvers')->nullable();
            $table->integer('status')->default(0); // 0 = Pending, 1 = Approved, 2 = Rejected
            $table->dateTime('date_approve')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('accounts')->onDelete('set null');
            $table->text('remarks')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('change_request');
    }
};
