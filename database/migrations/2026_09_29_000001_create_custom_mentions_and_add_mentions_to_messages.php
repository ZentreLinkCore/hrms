<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Follows SubHRMS standards:
     * - No foreign() constraints — index only, integrity handled in Query/Handler
     * - Soft delete via `status` column (1: active, 0: deleted)
     */
    public function up(): void
    {
        if (!Schema::hasTable('custom_mentions')) {
            Schema::create('custom_mentions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('conversation_id')->nullable()->index();
                $table->string('name')->index();
                $table->string('display_name')->nullable();
                $table->text('description')->nullable();
                $table->json('user_ids');
                $table->unsignedBigInteger('created_by')->nullable()->index();
                $table->tinyInteger('status')->default(1)->comment('1: active, 0: deleted');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('messages') && !Schema::hasColumn('messages', 'mentions')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->json('mentions')->nullable()->after('linked_ticket_data');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('messages') && Schema::hasColumn('messages', 'mentions')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->dropColumn('mentions');
            });
        }

        Schema::dropIfExists('custom_mentions');
    }
};
