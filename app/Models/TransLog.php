<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class TransLog extends Model
{
    use CastNumericStrings;
    
    protected $table = 'translog';

    protected $casts = [
        'oldvalue' => 'array',
        'newvalue' => 'array',
    ];
    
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
    
    public static function logAction($description, $oldValues = [], $newValues = [], $module = '', $request = null, $actionType = 0)
    {
        // Create a new log entry
        self::create([
            'module' => $module,
            'action' => $description,
            'action_type' => $actionType,
            'oldvalue' => $oldValues,
            'newvalue' => $newValues,
            'createdby' => Auth::id(),
            'ip_address' => $request ? $request->ip() : request()->ip(),
            'mac_address' => null,
        ]);
    }
}
