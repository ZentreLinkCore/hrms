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
        Schema::table('leaves', function (Blueprint $table) {
            $table->boolean('paid')->default(true)->after('hours');
            $table->string('eligibility', 50)->default('All')->after('active');
            $table->integer('attachment_threshold')->default(0)->after('eligibility');
            $table->text('description')->nullable()->after('attachment_threshold');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leaves', function (Blueprint $table) {
            $table->dropColumn(['paid', 'eligibility', 'attachment_threshold', 'description']);
        });
    }
};
