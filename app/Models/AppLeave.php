<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppLeave extends Model
{
    protected $table = 'app_leave';

    protected $fillable = [
        'docnumber',
        'idacct',
        'idleave',
        'idshift',
        'date',
        'idtimeleavetype',
        'stime',
        'etime',
        'hrs',
        'days',
        'remarks',
        'file',
        'idpayperiod',
        'approvers',
    ];

    public static function app_leave($idacct) {
        $appLeave = self::where('idacct', $idacct)
        ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
        ->leftJoin('shift', 'app_leave.idshift', '=', 'shift.id')
        ->select('app_leave.*', 'leaves.type', 'leaves.color', 'shift.type as shift')
        ->get();
            
        return $appLeave;
    }

    public static function getLeaveByCutoff($idacct, $cutoff) {
        $leave = self::select(
            'app_leave.id',
            'accounts.fname',
            'accounts.lname',
            'accounts.mname',
            'app_leave.docnumber',
            'leaves.type',
            'app_leave.date',
            'app_leave.stime',
            'app_leave.etime',
            'app_leave.hrs',
            'app_leave.days',
            'app_leave.remarks',
            'app_leave.file',
            'app_leave.date_approve',
            'app_leave.created_at',
            'app_leave.updated_at',
            'app_leave.status',
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_leave.idshift) as shift_str')
            ->where('app_leave.idacct', $idacct)
            ->whereBetween('app_leave.date', [$cutoff['period_start'], $cutoff['period_end']])
            ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->leftJoin('accounts', 'app_leave.idacct', '=', 'accounts.id')
            ->paginate(3);


        return [
            'data' => $leave,
        ];
    }

    public static function getLeaveDetails($id) {
        $leave_details = self::select(
            'app_leave.id',
            'accounts.fname',
            'accounts.lname',
            'accounts.mname',
            'app_leave.docnumber',
            'leaves.type',
            'app_leave.date',
            'app_leave.stime',
            'app_leave.etime',
            'app_leave.hrs',
            'app_leave.days',
            'app_leave.remarks',
            'app_leave.file',
            'app_leave.date_approve',
            'app_leave.created_at',
            'app_leave.updated_at',
            'app_leave.status',
        )
            ->selectRaw('(SELECT type FROM shift WHERE id = app_leave.idshift) as shift_str')
            ->where('app_leave.id', $id)
            ->leftJoin('leaves', 'app_leave.idleave', '=', 'leaves.id')
            ->leftJoin('accounts', 'app_leave.idacct', '=', 'accounts.id')
            ->first();

        return $leave_details;
    }
}
