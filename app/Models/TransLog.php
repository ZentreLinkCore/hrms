<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class TransLog extends Model
{
    use CastNumericStrings;
    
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
            'oldvalue' => $oldValues,
            'newvalue' => $newValues,
            'createdby' => Auth::id(),
            'ip_address' => $request->ip(),
            'mac_address' => null,
        ]);
    }
}
