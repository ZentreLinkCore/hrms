<?php

namespace App\Domain\Handlers\Attachment;

use App\Domain\Handlers\Handler;
use App\Models\Attachment;

class HandleAttachment extends Handler
{
    public static function getAttachments($req){
        $sort = $req['sort'] ?? null;
        $search = $req['search'] ?? null;

        $query = Attachment::where('idacct', $req['idacct']);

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