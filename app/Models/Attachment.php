<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    use HasFactory;

    protected $table = 'attachments';

    protected $fillable = [
        'idacct','doc_type','filename'
    ];

    public static function getAttachments($id, $page){
        return self::where('idacct', $id)->paginate(5, ['*'], 'page', $page);
    }
}
