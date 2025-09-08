<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DisciplinaryActionModel extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'accountdiscipaction';

    protected $fillable = [
        'idacct',
        'discip_action',
        'penalty',
        'sdate',
        'edate'
    ];

    public static function discipaction($id) {
        $discipaction = self::where('idacct', $id)->get();

        $data = [];
        foreach($discipaction as $item) {
            $data[] = array(
                'idacct' => $item->idacct,
                'discip_action' => $item->discip_action,
                'penalty' => $item->penalty,
                'sdate' => $item->sdate,
                'edate' => $item->edate
            );
        }
        return $data;
    }

    public static function getDiscipAction($id) {
        $disciplinary = self::where('idacct', $id)
            ->select('discip_action', 'penalty', 'sdate', 'edate')
            ->orderBy('sdate', 'desc')
            ->get();

        return $disciplinary;
    }
}
