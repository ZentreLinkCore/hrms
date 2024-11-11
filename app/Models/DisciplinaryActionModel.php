<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisciplinaryActionModel extends Model
{
    use HasFactory;

    protected $table = 'accountdiscipaction';

    protected $fillable = [
        'userid',
        'discip_action',
        'penalty',
        'sdate',
        'edate'
    ];

    public static function discipaction($id) {
        $discipaction = self::where('userid', $id)->get();

        $data = [];
        foreach($discipaction as $item) {
            $data[] = array(
                'userid' => $item->userid,
                'discip_action' => $item->discip_action,
                'penalty' => $item->penalty,
                'sdate' => $item->sdate,
                'edate' => $item->edate
            );
        }
        return $data;
    }
}
