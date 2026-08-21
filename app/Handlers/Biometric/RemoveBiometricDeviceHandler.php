<?php

namespace App\Handlers\Biometric;

use App\Handlers\Handler;
use App\Models\BiometricDevice;
use App\Models\TransLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RemoveBiometricDeviceHandler extends Handler
{
    /**
     * Delete a biometric device from the inventory.
     * Returns 404 if not found (AC-14/AC-15). Writes a translog entry for audit trail.
     *
     * @param array $params  ['id', 'request']
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    public static function execute($params = []): void
    {
        /** @var Request $request */
        $request = $params['request'];
        $id = $params['id'];

        $device = BiometricDevice::find($id);

        if (!$device) {
            abort(404, 'Device not found.');
        }

        DB::transaction(function () use ($device, $request) {
            $location = $device->location;
            $serialNo = $device->serial_no;

            $device->delete();

            $user = Auth::user();
            $userName = $user ? trim("{$user->fname} {$user->lname}") : 'Unknown User';
            $description = "{$userName} removed device: {$location} (S/N: {$serialNo})";
            TransLog::logAction($description, "Location: {$location}, Serial: {$serialNo}", '-', 'HR Access', $request, 2);
        });
    }
}
