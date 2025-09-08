<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class ApproverList extends Model
{
    use CastNumericStrings;
    
    protected $table = 'approver_list';

    protected $fillable = [
        'approver_matrix_id',
        'idacct',
        'sort',
        'status',
    ];

    public function approverMatrix() {
        return $this->belongsTo(ApproverMatrix::class, 'approver_matrix_id');
    }
    
    public function approverSub() {
        return $this->hasMany(ApproverSub::class, 'approver_list_id');
    }
    
    public function account() {
        return $this->belongsTo(Account::class, 'idacct')
            ->select(
                'accounts.id', 
                DB::raw("CONCAT(accounts.fname, ' ', accounts.lname) as approver_name"), 
                'positions.name as position_name',
                'accounts.pic')
            ->leftJoin('accountjob', 'accounts.id', '=', 'accountjob.idacct')
            ->leftJoin('positions', 'accountjob.posid', '=', 'positions.id');
    }
    
    public static function checkApproverAccess(){
        $user_id = Auth::id();
        
        $checkapprover = self::where(function ($query) use ($user_id) {
            $query->where('approver_list.idacct', $user_id)
              ->orWhere('approver_sub.idacct', $user_id);
        })->leftjoin('approver_sub', 'approver_list.id', '=', 'approver_sub.approver_list_id')->count();
        
        if ($checkapprover > 0) {
            return true;
        } else {
            return false;
        }
    }
}
