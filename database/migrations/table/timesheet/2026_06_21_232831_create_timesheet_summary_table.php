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
         Schema::create('timesheet_summary', function (Blueprint $table) {
             $table->id();
             $table->integer('idpayperiod')->index('idx_timesheet_summary_idpayperiod');
             $table->integer('idacct')->index('idx_timesheet_summary_idacct');
             $table->decimal('reg_hrs', 10, 2)->default(0.00);
             $table->decimal('worked_hrs', 10, 2)->default(0.00);
             $table->decimal('ot_hrs', 10, 2)->default(0.00);
             $table->decimal('late_hrs', 10, 2)->default(0.00);
             $table->decimal('ut_hrs', 10, 2)->default(0.00);
             $table->decimal('leaves', 10, 2)->default(0.00);
             $table->decimal('absents', 10, 2)->default(0.00);
 
             // Detailed breakdown columns
             $table->decimal('h_sh', 5, 2)->nullable()->default(null);
             $table->decimal('h_shrd', 5, 2)->nullable()->default(null);
             $table->decimal('h_lh', 5, 2)->nullable()->default(null);
             $table->decimal('h_lhrd', 5, 2)->nullable()->default(null);
             $table->decimal('h_lsh', 5, 2)->nullable()->default(null);
             $table->decimal('h_lshrd', 5, 2)->nullable()->default(null);
 
             $table->decimal('ot_reg', 5, 2)->nullable()->default(null);
             $table->decimal('ot_rd', 5, 2)->nullable()->default(null);
             $table->decimal('ot_sh', 5, 2)->nullable()->default(null);
             $table->decimal('ot_shrd', 5, 2)->nullable()->default(null);
             $table->decimal('ot_lh', 5, 2)->nullable()->default(null);
             $table->decimal('ot_lhrd', 5, 2)->nullable()->default(null);
             $table->decimal('ot_lsh', 5, 2)->nullable()->default(null);
             $table->decimal('ot_lshrd', 5, 2)->nullable()->default(null);
 
             $table->decimal('np_npreg', 5, 2)->nullable()->default(null);
             $table->decimal('np_rd', 5, 2)->nullable()->default(null);
             $table->decimal('np_sh', 5, 2)->nullable()->default(null);
             $table->decimal('np_shrd', 5, 2)->nullable()->default(null);
             $table->decimal('np_lh', 5, 2)->nullable()->default(null);
             $table->decimal('np_lhrd', 5, 2)->nullable()->default(null);
             $table->decimal('np_lsh', 5, 2)->nullable()->default(null);
             $table->decimal('np_lshrd', 5, 2)->nullable()->default(null);
 
             $table->decimal('npot_npot', 5, 2)->nullable()->default(null);
             $table->decimal('npot_rd', 5, 2)->nullable()->default(null);
             $table->decimal('npot_sh', 5, 2)->nullable()->default(null);
             $table->decimal('npot_shrd', 5, 2)->nullable()->default(null);
             $table->decimal('npot_lh', 5, 2)->nullable()->default(null);
             $table->decimal('npot_lhrd', 5, 2)->nullable()->default(null);
             $table->decimal('npot_lsh', 5, 2)->nullable()->default(null);
             $table->decimal('npot_lshrd', 5, 2)->nullable()->default(null);
             
             // Adjustment Column
             $table->decimal('adj_aa_reg', 5, 2)->nullable()->default(null);
             $table->decimal('adj_aa_rd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_aa_sh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_aa_shrd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_aa_lh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_aa_lhrd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_aa_lsh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_aa_lshrd', 5, 2)->nullable()->default(null);
 
             $table->decimal('adj_ot_reg', 5, 2)->nullable()->default(null);
             $table->decimal('adj_ot_rd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_ot_sh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_ot_shrd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_ot_lh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_ot_lhrd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_ot_lsh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_ot_lshrd', 5, 2)->nullable()->default(null);
 
             $table->decimal('adj_np_reg', 5, 2)->nullable()->default(null);
             $table->decimal('adj_np_rd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_np_sh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_np_shrd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_np_lh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_np_lhrd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_np_lsh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_np_lshrd', 5, 2)->nullable()->default(null);
 
             $table->decimal('adj_npot_reg', 5, 2)->nullable()->default(null);
             $table->decimal('adj_npot_rd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_npot_sh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_npot_shrd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_npot_lh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_npot_lhrd', 5, 2)->nullable()->default(null);
             $table->decimal('adj_npot_lsh', 5, 2)->nullable()->default(null);
             $table->decimal('adj_npot_lshrd', 5, 2)->nullable()->default(null);
 
             $table->tinyInteger('is_locked')->default(0)->index('idx_timesheet_summary_is_locked');
             $table->timestamps();
         });
     }
 
     /**
      * Reverse the migrations.
      */
     public function down(): void
     {
         Schema::dropIfExists('timesheet_summary');
     }
 };
