<?php

namespace App\Handlers\Biometric;

use App\Handlers\Handler;
use App\Models\BiometricDevice;
use App\Models\TransLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class UpdateBiometricDeviceHandler extends Handler
{
    /**
     * Validate and update an existing biometric device.
     * Uniqueness check excludes the current device's own id (AC-11/AC-12).
     *
     * @param array $params  ['id', 'location', 'serial_no', 'status', 'request']
     * @throws ValidationException|\Illuminate\Database\Eloquent\ModelNotFoundException
     * @return BiometricDevice
     */
    public static function execute($params = []): BiometricDevice
    {
        /** @var Request $request */
        $request = $params['request'];
        $id = $params['id'];

        $device = BiometricDevice::find($id);

        if (!$device) {
            abort(404, 'Device not found.');
        }

        $validator = Validator::make([
            'location'  => $params['location'] ?? null,
            'serial_no' => $params['serial_no'] ?? null,
            'status'    => $params['status'] ?? null,
        ], [
            'location'  => 'required|string|max:255',
            'serial_no' => "required|string|max:255|unique:biometric_devices,serial_no,{$id}",
            'status'    => 'required|in:online,offline',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return DB::transaction(function () use ($params, $device, $request) {
            $oldLocation  = $device->location;
            $oldSerialNo  = $device->serial_no;
            $oldStatus    = $device->status;

            $device->update([
                'location'    => trim($params['location']),
                'serial_no'   => trim($params['serial_no']),
                'status'      => $params['status'],
                'last_update' => now(),
            ]);

            $user = Auth::user();
            $userName = $user ? trim("{$user->fname} {$user->lname}") : 'Unknown User';
            $oldVal = "Location: {$oldLocation}, Serial: {$oldSerialNo}, Status: {$oldStatus}";
            $newVal = "Location: {$device->location}, Serial: {$device->serial_no}, Status: {$device->status}";
            $description = "{$userName} updated device: {$device->location} (S/N: {$device->serial_no})";
            TransLog::logAction($description, $oldVal, $newVal, 'HR Access', $request, 1);

            return $device->fresh();
        });
    }
}
