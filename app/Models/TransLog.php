<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class TransLog extends Model
{
    use CastNumericStrings;
    
    protected $table = 'translog';

    public const ACTION_INSERT = 0;
    public const ACTION_UPDATE = 1;
    public const ACTION_DELETE = 2;

    public const MODULE_HR_ACCESS = 'HR Access';
    public const MODULE_PAYROLL_ACCESS = 'Payroll Access';
    public const MODULE_EMPLOYEE_ACCESS = 'Employee Access';
    public const MODULE_PAYROLL_PROCESSING = 'Payroll Processing';
    public const MODULE_TIMESHEET_PROCESSING = 'Timesheet Processing';
    public const MODULE_TIMESHEET_ADJUSTMENT = 'Timesheet Adjustment';
    public const MODULE_LEAVE_RECORDS = 'Leave Records';
    public const MODULE_TIMESHEET_CLOSING = 'Timesheet Closing';
    public const MODULE_BIOMETRIC_SYNC = 'Biometric Sync';
    public const MODULE_ADMIN_ACCESS = 'Admin Access';

    public const MODULES = [
        self::MODULE_HR_ACCESS,
        self::MODULE_PAYROLL_ACCESS,
        self::MODULE_EMPLOYEE_ACCESS,
        self::MODULE_PAYROLL_PROCESSING,
        self::MODULE_TIMESHEET_PROCESSING,
        self::MODULE_TIMESHEET_ADJUSTMENT,
        self::MODULE_LEAVE_RECORDS,
        self::MODULE_TIMESHEET_CLOSING,
        self::MODULE_BIOMETRIC_SYNC,
        self::MODULE_ADMIN_ACCESS,
    ];

    protected $casts = [
        'oldvalue' => 'array',
        'newvalue' => 'array',
        'action_type' => 'integer',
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

    public static function resolveUserId($createdBy = null): int
    {
        if ($createdBy && (int)$createdBy !== 0) {
            return (int)$createdBy;
        }

        $userId = Auth::guard('sanctum')->id()
            ?: Auth::id()
            ?: (request() && request()->user() ? request()->user()->id : 0);

        return (int)($userId ?: 0);
    }

    public static function resolveActionType($actionType = self::ACTION_INSERT, string $actionDescription = ''): int
    {
        $type = (int)$actionType;

        if ($type === self::ACTION_INSERT || $type === self::ACTION_DELETE) {
            return $type;
        }

        $desc = strtolower($actionDescription);
        if (str_contains($desc, 'delete') || str_contains($desc, 'deleted') || str_contains($desc, 'remove') || str_contains($desc, 'removed')) {
            return self::ACTION_DELETE; // 2
        }

        if (str_contains($desc, 'add') || str_contains($desc, 'added') || str_contains($desc, 'create') || str_contains($desc, 'created') || str_contains($desc, 'insert') || str_contains($desc, 'inserted')) {
            return self::ACTION_INSERT; // 0
        }

        return self::ACTION_UPDATE; // 1
    }
    
    public static function logAction($description, $oldValues = [], $newValues = [], $module = '', $request = null, $actionType = self::ACTION_INSERT, $createdBy = null)
    {
        $old = is_string($oldValues) ? (json_decode($oldValues, true) ?? ['value' => $oldValues]) : ($oldValues ?? []);
        $new = is_string($newValues) ? (json_decode($newValues, true) ?? ['value' => $newValues]) : ($newValues ?? []);

        $userId = self::resolveUserId($createdBy);
        $resolvedType = self::resolveActionType($actionType, $description);

        self::create([
            'module' => $module ?: self::MODULE_HR_ACCESS,
            'action' => $description,
            'action_type' => $resolvedType,
            'oldvalue' => $old,
            'newvalue' => $new,
            'createdby' => $userId,
            'ip_address' => $request ? $request->ip() : (request() ? request()->ip() : '127.0.0.1'),
            'mac_address' => null,
        ]);
    }
}
