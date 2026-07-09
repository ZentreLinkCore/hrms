<?php
 
 namespace App\Models;
 
 use Illuminate\Database\Eloquent\Model;
 
 class TimesheetSummary extends Model
 {
     protected $table = 'timesheet_summary';
 
     protected $fillable = [
         'idpayperiod',
         'idacct',
         'reg_hrs',
         'worked_hrs',
         'ot_hrs',
         'late_hrs',
         'ut_hrs',
         'leaves',
         'absents',
         'is_locked',
 
         // Detailed breakdown columns
         'h_sh', 'h_shrd', 'h_lh', 'h_lhrd', 'h_lsh', 'h_lshrd',
         'ot_reg', 'ot_rd', 'ot_sh', 'ot_shrd', 'ot_lh', 'ot_lhrd', 'ot_lsh', 'ot_lshrd',
         'np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd',
        'npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd',

        // Late-approved application adjustments (prior cutoff approvals carried into current processing)
        'adj_aa_reg', 'adj_aa_rd', 'adj_aa_sh', 'adj_aa_shrd', 'adj_aa_lh', 'adj_aa_lhrd', 'adj_aa_lsh', 'adj_aa_lshrd',
        'adj_ot_reg', 'adj_ot_rd', 'adj_ot_sh', 'adj_ot_shrd', 'adj_ot_lh', 'adj_ot_lhrd', 'adj_ot_lsh', 'adj_ot_lshrd',
        'adj_np_reg', 'adj_np_rd', 'adj_np_sh', 'adj_np_shrd', 'adj_np_lh', 'adj_np_lhrd', 'adj_np_lsh', 'adj_np_lshrd',
        'adj_npot_reg', 'adj_npot_rd', 'adj_npot_sh', 'adj_npot_shrd', 'adj_npot_lh', 'adj_npot_lhrd', 'adj_npot_lsh', 'adj_npot_lshrd'
     ];
 
     protected $casts = [
         'reg_hrs' => 'decimal:2',
         'worked_hrs' => 'decimal:2',
         'ot_hrs' => 'decimal:2',
         'late_hrs' => 'decimal:2',
         'ut_hrs' => 'decimal:2',
         'leaves' => 'decimal:2',
         'absents' => 'decimal:2',
         'is_locked' => 'integer',
 
         // Casting detailed breakdown columns
         'h_sh' => 'decimal:2',
         'h_shrd' => 'decimal:2',
         'h_lh' => 'decimal:2',
         'h_lhrd' => 'decimal:2',
         'h_lsh' => 'decimal:2',
         'h_lshrd' => 'decimal:2',
 
         'ot_reg' => 'decimal:2',
         'ot_rd' => 'decimal:2',
         'ot_sh' => 'decimal:2',
         'ot_shrd' => 'decimal:2',
         'ot_lh' => 'decimal:2',
         'ot_lhrd' => 'decimal:2',
         'ot_lsh' => 'decimal:2',
         'ot_lshrd' => 'decimal:2',
 
         'np_npreg' => 'decimal:2',
         'np_rd' => 'decimal:2',
         'np_sh' => 'decimal:2',
         'np_shrd' => 'decimal:2',
         'np_lh' => 'decimal:2',
         'np_lhrd' => 'decimal:2',
         'np_lsh' => 'decimal:2',
         'np_lshrd' => 'decimal:2',
 
         'npot_npot' => 'decimal:2',
         'npot_rd' => 'decimal:2',
         'npot_sh' => 'decimal:2',
         'npot_shrd' => 'decimal:2',
         'npot_lh' => 'decimal:2',
         'npot_lhrd' => 'decimal:2',
         'npot_lsh' => 'decimal:2',
        'npot_lshrd' => 'decimal:2',

        'adj_aa_reg' => 'decimal:2',
        'adj_aa_rd' => 'decimal:2',
        'adj_aa_sh' => 'decimal:2',
        'adj_aa_shrd' => 'decimal:2',
        'adj_aa_lh' => 'decimal:2',
        'adj_aa_lhrd' => 'decimal:2',
        'adj_aa_lsh' => 'decimal:2',
        'adj_aa_lshrd' => 'decimal:2',

        'adj_ot_reg' => 'decimal:2',
        'adj_ot_rd' => 'decimal:2',
        'adj_ot_sh' => 'decimal:2',
        'adj_ot_shrd' => 'decimal:2',
        'adj_ot_lh' => 'decimal:2',
        'adj_ot_lhrd' => 'decimal:2',
        'adj_ot_lsh' => 'decimal:2',
        'adj_ot_lshrd' => 'decimal:2',

        'adj_np_reg' => 'decimal:2',
        'adj_np_rd' => 'decimal:2',
        'adj_np_sh' => 'decimal:2',
        'adj_np_shrd' => 'decimal:2',
        'adj_np_lh' => 'decimal:2',
        'adj_np_lhrd' => 'decimal:2',
        'adj_np_lsh' => 'decimal:2',
        'adj_np_lshrd' => 'decimal:2',

        'adj_npot_reg' => 'decimal:2',
        'adj_npot_rd' => 'decimal:2',
        'adj_npot_sh' => 'decimal:2',
        'adj_npot_shrd' => 'decimal:2',
        'adj_npot_lh' => 'decimal:2',
        'adj_npot_lhrd' => 'decimal:2',
        'adj_npot_lsh' => 'decimal:2',
        'adj_npot_lshrd' => 'decimal:2'
     ];
 
     /**
      * Get the account associated with the summary
      */
     public function account()
     {
         return $this->belongsTo(Account::class, 'idacct', 'id');
     }
 
     /**
      * Get the pay period associated with the summary
      */
     public function payPeriod()
     {
         return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
     }
 }
