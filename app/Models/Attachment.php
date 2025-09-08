<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attachment extends Model
{
    use CastNumericStrings;
    
    use HasFactory;

    protected $table = 'attachments';

    protected $fillable = [
        'idacct','doc_type','filename'
    ];

    public static function getAttachments($req){
        $sort = $req['sort'] ?? null;
        $search = $req['search'] ?? null;

        $query = self::where('idacct', $req['idacct']);

        if(!is_null($search)){
            $query->where(function ($data) use ($search) {
               $data->where('doc_type', 'LIKE', "%{$search}%")
                    ->orWhere('filename', 'LIKE', "%{$search}%")
                    ->orWhere('created_at', 'LIKE', "%{$search}%");
            });
        }

        if (!is_null($sort)){
            $query->orderBy('doc_type', $sort);
        }

        $attachments = $query->paginate(5, ['*'], 'page', $req['page']);

        return $attachments;
    }
}
