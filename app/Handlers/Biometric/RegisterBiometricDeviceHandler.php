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
use Illuminate\Database\QueryException;

class RegisterBiometricDeviceHandler extends Handler
{
    /**
     * Validate and register a new biometric device.
     * Catches the DB unique-constraint violation as a fallback for race conditions (AC-16).
     *
     * @param array $params  ['location', 'serial_no', 'status', 'request']
     * @throws ValidationException
     * @return BiometricDevice
     */
    public static function execute($params = []): BiometricDevice
    {
        /** @var Request $request */
        $request = $params['request'];

        $validator = Validator::make([
            'location'  => $params['location'] ?? null,
            'serial_no' => $params['serial_no'] ?? null,
            'status'    => $params['status'] ?? null,
        ], [
            'location'  => 'required|string|max:255',
            'serial_no' => 'required|string|max:255|unique:biometric_devices,serial_no',
            'status'    => 'required|in:online,offline',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return DB::transaction(function () use ($params, $request) {
            try {
                $device = BiometricDevice::create([
                    'location'    => trim($params['location']),
                    'serial_no'   => trim($params['serial_no']),
                    'status'      => $params['status'],
                    'last_update' => now(),
                ]);
            } catch (QueryException $e) {
                // Catch the race-condition duplicate insert (SQLSTATE 23000 unique violation)
                if (str_contains($e->getMessage(), '23000') || str_contains(strtolower($e->getMessage()), 'duplicate')) {
                    $validator2 = Validator::make([], []);
                    $validator2->errors()->add('serial_no', 'The serial number has already been taken.');
                    throw new ValidationException($validator2);
                }
                throw $e;
            }

            $user = Auth::user();
            $userName = $user ? trim("{$user->fname} {$user->lname}") : 'Unknown User';
            $description = "{$userName} registered device: {$device->location} (S/N: {$device->serial_no})";
            TransLog::logAction($description, '-', "Location: {$device->location}, Serial: {$device->serial_no}, Status: {$device->status}", 'HR Access', $request, 0);

            return $device;
        });
    }
}
