<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Alter leaves table to add rule configurations
        if (Schema::hasTable('leaves')) {
            Schema::table('leaves', function (Blueprint $table) {
                if (!Schema::hasColumn('leaves', 'is_paid')) {
                    $table->boolean('is_paid')->default(true)->after('active');
                }
                if (!Schema::hasColumn('leaves', 'is_unpaid')) {
                    $table->boolean('is_unpaid')->default(false)->after('is_paid');
                }
                if (!Schema::hasColumn('leaves', 'deduct_balance')) {
                    $table->boolean('deduct_balance')->default(true)->after('is_unpaid');
                }
                if (!Schema::hasColumn('leaves', 'is_final_pay_convertible')) {
                    $table->boolean('is_final_pay_convertible')->default(false)->after('deduct_balance');
                }
            });

            // Seed/Update initial values for main leave types based on the requirements
            // VL: Paid = Y, Unpaid = N, Deduct = Y, Convertible = Y, Final Pay = Y
            DB::table('leaves')->where('alias', 'VL')->update([
                'is_paid' => true,
                'is_unpaid' => false,
                'deduct_balance' => true,
                'isconvertible' => 'Y',
                'is_final_pay_convertible' => true,
            ]);

            // SL: Paid = Y, Unpaid = N, Deduct = Y, Convertible = Y, Final Pay = N
            DB::table('leaves')->where('alias', 'SL')->update([
                'is_paid' => true,
                'is_unpaid' => false,
                'deduct_balance' => true,
                'isconvertible' => 'Y',
                'is_final_pay_convertible' => false,
            ]);

            // LWOP: Paid = N, Unpaid = Y, Deduct = N, Convertible = N, Final Pay = N
            DB::table('leaves')->where('alias', 'LWOP')->update([
                'is_paid' => false,
                'is_unpaid' => true,
                'deduct_balance' => false,
                'isconvertible' => 'N',
                'is_final_pay_convertible' => false,
            ]);
        }

        // 2. Create leave_conversion_periods table
        Schema::create('leave_conversion_periods', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status')->default('Closed');
            $table->decimal('max_convertible_credits', 8, 2)->default(15.00);
            $table->decimal('min_leave_retain', 8, 2)->default(5.00);
            $table->timestamps();
        });

        // 3. Create leave_conversion_requests table
        Schema::create('leave_conversion_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idacct')->index();
            $table->unsignedBigInteger('idleave')->index();
            $table->decimal('credits_to_convert', 8, 2);
            $table->decimal('daily_rate', 12, 2);
            $table->decimal('gross_amount', 12, 2);
            $table->decimal('deductions', 12, 2);
            $table->decimal('net_amount', 12, 2);
            $table->text('remarks')->nullable();
            $table->string('status')->default('Submitted');
            $table->string('approved_by')->nullable();
            $table->text('admin_remarks')->nullable();
            $table->date('payment_date')->nullable();
            $table->timestamps();
        });

        // 4. Create leave_type_config_logs table
        Schema::create('leave_type_config_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idleave')->index();
            $table->string('action');
            $table->string('user')->default('HR Administrator');
            $table->timestamps();
        });

        // Seed first active period so it matches mock dates
        DB::table('leave_conversion_periods')->insert([
            'code' => 'PER-2026-001',
            'title' => 'CY 2026 Annual Leave Cash Conversion',
            'start_date' => '2026-06-16',
            'end_date' => '2026-06-30',
            'status' => 'Open',
            'max_convertible_credits' => 15.00,
            'min_leave_retain' => 5.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_type_config_logs');
        Schema::dropIfExists('leave_conversion_requests');
        Schema::dropIfExists('leave_conversion_periods');

        if (Schema::hasTable('leaves')) {
            Schema::table('leaves', function (Blueprint $table) {
                $table->dropColumn(['is_paid', 'is_unpaid', 'deduct_balance', 'is_final_pay_convertible']);
            });
        }
    }
};
