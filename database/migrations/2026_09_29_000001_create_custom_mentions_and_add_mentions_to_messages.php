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

            // Seed default custom mentions so queries like @pay -> @PayrollTeam work out of the box
            $sampleUsers = DB::table('accounts')->where('status', '!=', 0)->limit(4)->pluck('id')->all();
            if (!empty($sampleUsers)) {
                DB::table('custom_mentions')->insert([
                    [
                        'conversation_id' => null,
                        'name'            => 'PayrollTeam',
                        'display_name'    => 'Payroll Team',
                        'description'     => 'Payroll and compensation staff',
                        'user_ids'        => json_encode($sampleUsers),
                        'created_by'      => $sampleUsers[0] ?? 1,
                        'status'          => 1,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ],
                    [
                        'conversation_id' => null,
                        'name'            => 'OperationsSupport',
                        'display_name'    => 'Operations Support',
                        'description'     => 'Operations and facilities team',
                        'user_ids'        => json_encode(array_slice($sampleUsers, 0, 2)),
                        'created_by'      => $sampleUsers[0] ?? 1,
                        'status'          => 1,
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ],
                ]);
            }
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
