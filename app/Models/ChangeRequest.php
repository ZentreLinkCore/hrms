<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class ChangeRequest extends Model
{
    use CastNumericStrings;
    
    protected $table = 'change_request';

    protected $fillable = [
        'docnumber',
        'created_by',
        'old_data',
        'new_data',
        'approvers',
        'status',
        'date_approve',
        'approved_by',
        'remarks',
        'file'
    ];

    public static function changeRequest($req) {
        $search = $req['search'] ?? null;
        $sort = $req['sort'] ?? null;
        
        $query = self::leftJoin('vw_accounts_details', 'change_request.approved_by', '=', 'vw_accounts_details.id')
                    ->where('created_by', $req['idacct'])
                    ->select('change_request.docnumber', 'change_request.new_data', 'change_request.status', 'change_request.date_approve',
                        'change_request.approved_by', 'change_request.remarks', 'change_request.file', 'vw_accounts_details.fullname as approver_name',
                        DB::raw("DATE_FORMAT(change_request.date_approve, '%M %e, %Y') as date_app_formatted"),
                        DB::raw("DATE_FORMAT(created_at, '%M %e, %Y, %h:%i %p') as created_at_formatted")
                    );
        
        if(!is_null($search)){
            $query->where(function ($educ) use ($search) {
               $educ->where('change_request.docnumber', 'LIKE', "%{$search}%")
                    ->orWhere('change_request.new_data', 'LIKE', "%{$search}%")
                    ->orWhere('change_request.remarks', 'LIKE', "%{$search}%")
                    ->orWhere(DB::raw("IF(change_request.status = 0, 'Pending', IF(change_request.status = 2, 'Rejected', 'Approved'))"), 'LIKE', "%{$search}%")
                    ->orWhere(DB::raw("DATE_FORMAT(change_request.date_approve, '%M %e, %Y')"), 'LIKE', "%{$search}%");
            });
        }
        
        if (!is_null($sort)){
            $query->orderBy('change_request.created_at', $sort);
        }
        
        $changereq = $query->paginate(5);
        $changereq->getCollection()->transform(function ($item) {
            $item->new_data = json_decode($item->new_data, true);
            return $item;
        });
        
        return $changereq;
    }
}
