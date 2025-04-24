<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class TransLog extends Model
{
    protected $table = 'translog';
    
    protected $fillable = [
        'module',
        'action',
        'action_type',
        'oldvalue',
        'newvalue',
        'createdby',
        'ip_address',
        'mac_address',
    ];
    
    public static function logAction($description, $oldValues = [], $newValues = [], $module, $request, $actionType)
    {
        // Create a new log entry
        self::create([
            'module' => $module,
            'action' => $description,
            'action_type' => $actionType,
            'oldvalue' => json_encode($oldValues),
            'newvalue' => json_encode($newValues),
            'createdby' => Auth::id(),
            'ip_address' => $request->ip(),
            'mac_address' => null,
        ]);
    }
}
