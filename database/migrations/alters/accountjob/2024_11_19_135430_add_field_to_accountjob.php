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
        Schema::table('accountjob', function (Blueprint $table) {
            $table->string('payrelease')->default('Bank')->after('site');
            $table->integer('basicpay')->default(1)->after('payrelease');
            $table->integer('absences')->default(1)->after('basicpay');
            $table->integer('lates')->default(1)->after('absences');
            $table->integer('undertime')->default(1)->after('lates');
            $table->string('cba')->default('Non Member')->after('undertime');
            $table->tinyInteger('sc_stat')->default(0)->after('cba')->comment('0: inactive, 1: active');
            
            $table->integer('sss_type')->default(1)->after('sc_stat');
            $table->json('sss_period_type')->nullable()->after('sss_type')->comment('1: 1st-half, 2: 2nd-half');
            $table->decimal('sss_amount', 15,5)->default(0.00)->after('sss_period_type');
            
            $table->integer('ibig_type')->default(1)->after('sss_amount');
            $table->json('ibig_period_type')->nullable()->after('ibig_type')->comment('1: 1st-half, 2: 2nd-half');
            $table->decimal('ibig_amount', 15,5)->default(0.00)->after('ibig_period_type');
            
            $table->integer('philhealth_type')->default(1)->after('ibig_amount');
            $table->json('philhealth_period_type')->nullable()->after('philhealth_type')->comment('1: 1st-half, 2: 2nd-half');
            $table->decimal('philhealth_amount', 15,5)->default(0.00)->after('philhealth_period_type');
            
            $table->string('internal_revenue')->default('Table-Based')->after('philhealth_amount');
            $table->json('internal_revenue_period_type')->nullable()->after('internal_revenue')->comment('1: 1st-half, 2: 2nd-half');
            $table->tinyInteger('prev_employer')->default(0)->after('internal_revenue_period_type')->comment('0: uncheck, 1: check');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accountjob', function (Blueprint $table) {
            $table->dropColumn('payrelease');
            $table->dropColumn('basicpay');
            $table->dropColumn('absences');
            $table->dropColumn('lates');
            $table->dropColumn('undertime');
            $table->dropColumn('cba');
            $table->dropColumn('sc_stat');
            $table->dropColumn('sss_type');
            $table->dropColumn('sss_period_type');
            $table->dropColumn('sss_amount');
            $table->dropColumn('ibig_type');
            $table->dropColumn('ibig_period_type');
            $table->dropColumn('ibig_amount');
            $table->dropColumn('philhealth_type');
            $table->dropColumn('philhealth_period_type');
            $table->dropColumn('philhealth_amount');
            $table->dropColumn('internal_revenue');
            $table->dropColumn('internal_revenue_period_type');
            $table->dropColumn('prev_employer');
        });
    }
};
