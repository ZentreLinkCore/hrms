<?php

namespace App\Models;

use App\Models\ApproverList;
use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;

class ApproverMatrix extends Model
{
    use CastNumericStrings;
    
    protected $table = 'approver_matrix';
    
    protected $fillable = [
        'unitid',
        'lvlid',
        'posid',
        'status',
    ];
    public function approverList()
    {
        return $this->hasMany(ApproverList::class, 'approver_matrix_id')->orderBY('sort', 'asc');
    }
    
    public function unit() {
        return $this->belongsTo(Unit::class, 'unitid');
    }
    
    public static function getApprovers($user){
        $approvers = self::where('unitid', $user->unit_id)
            ->where('status', 1)
            ->whereJsonContains('posid', $user->pos_id)
            ->with('approverList')
            ->first();
        if ($approvers && $approvers->approverList->isNotEmpty()) {
            $approvers->approverList = $approvers->approverList->map(function ($item) {
                $approvers = array(
                    'id' => $item->id,
                    'order' => $item->sort,
                    'approver' => optional($item->account)->id ?? null,
                    'status' => 0,
                );
                if ($item->approverSub && $item->approverSub->isNotEmpty()) {
                    $approvers['sub_approver'] = $item->approverSub->pluck('idacct');
                }

                return $approvers;
            });
        } else {
            return [];
        }
        
        return $approvers;
    }
}
