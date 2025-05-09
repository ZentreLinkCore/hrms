<?php

namespace App\Models;

use App\Models\ApproverList;
use Illuminate\Database\Eloquent\Model;

class ApproverMatrix extends Model
{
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
}
