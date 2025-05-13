<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
