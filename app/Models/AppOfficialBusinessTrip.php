<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppOfficialBusinessTrip extends Model
{
    use HasFactory;

    protected $table = 'app_obt';

    protected $fillable = [
        'docnumber',
        'idacct',
        'idshift',
        'date',
        'stime',
        'etime',
        'obt_type',
        'hrs',
        'remarks',
        'idpayperiod',
        'approvers',
    ];

    public static function getOBTByCutoff($idacct, $cutoff)
    {
        $obt = self::select(
            'app_obt.id',
            'accounts.fname',
            'accounts.lname',
            'accounts.mname',
            'app_obt.docnumber',
            'app_obt.date',
            'app_obt.stime',
            'app_obt.etime',
            'app_obt.obt_type',
            'app_obt.hrs',
            'app_obt.remarks',
            'app_obt.file',
            'app_obt.date_approve',
            'app_obt.created_at',
            'app_obt.updated_at',
            'app_obt.status',
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_obt.idshift) as shift_str')
            ->where('app_obt.idacct', $idacct)
            ->whereBetween('app_obt.date', [$cutoff['period_start'], $cutoff['period_end']])
            ->leftJoin('accounts', 'app_obt.idacct', '=', 'accounts.id')
            ->paginate(3);


        return [
            'data' => $obt,
        ];
    }

    public static function getOBTDetails($id)
    {
        $obt_details = self::select(
            'app_obt.id',
            'accounts.fname',
            'accounts.lname',
            'accounts.mname',
            'app_obt.docnumber',
            'app_obt.date',
            'app_obt.stime',
            'app_obt.etime',
            'app_obt.obt_type',
            'app_obt.hrs',
            'app_obt.remarks',
            'app_obt.file',
            'app_obt.date_approve',
            'app_obt.created_at',
            'app_obt.updated_at',
            'app_obt.status',
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_obt.idshift) as shift_str')
            ->where('app_obt.id', $id)
            ->leftJoin('accounts', 'app_obt.idacct', '=', 'accounts.id')
            ->first();

        return $obt_details;
    }
    
    public static function pendingApproval() {
        $userId = Auth::id();
        
        $pendingOBT = self::select([
            'app_obt.id',
            'app_obt.docnumber',
            'shift.type as shift',
            DB::raw("CONCAT(accounts.empid, ' ', accounts.fname, ' ', accounts.lname) as name"),
            'accounts.pic as pic',
            'app_obt.date',
            'app_obt.stime',
            'app_obt.etime',
            'app_obt.obt_type',
            'app_obt.hrs',
            'app_obt.remarks',
            'app_obt.file',
            'app_obt.idpayperiod',
            'app_obt.approvers',
            'app_obt.status',
            ])
            ->leftJoin('shift', 'app_obt.idshift', '=', 'shift.id')
            ->leftJoin('accounts', 'app_obt.idacct', '=', 'accounts.id')
            ->where('app_obt.status', 0)
            ->where(function ($query) use ($userId) {
                $query->whereRaw("
                    JSON_CONTAINS(JSON_EXTRACT(app_obt.approvers, '$[*].approver'), CAST(? AS JSON))
                ", [$userId])
                ->orWhereRaw("
                    JSON_SEARCH(JSON_EXTRACT(app_obt.approvers, '$[*].sub_approver'), 'one', CAST(? AS CHAR)) IS NOT NULL
                ", [$userId]);
            })->get();
            
            if($pendingOBT->isNotEmpty() && $pendingOBT) {
                $pendingOBT = $pendingOBT->map(function ($item) {                    
                    $item->approvers = json_decode($item->approvers);
                    $item->content = 
                    '<li class="d-flex align-items-center">
                        <span class="fw-bold">OBT filed:</span>
                        <span class="mx-1 me-2">for ' . $item->obt_type . ' on ' .$item->date. ' </span>
                    </li>
                    ';
                    $item->type = 'Official Business Trip';
                    return $item;
                });
            }

        return $pendingOBT;
    }
}
