<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BiometricDevice;
use App\Queries\Biometric\GetBiometricDeviceQuery;

class DeviceManagementController extends Controller
{
    /**
     * Display a listing of the biometric devices.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $devices = GetBiometricDeviceQuery::execute($request->all());

        // Get count stats for top status dashboard
        $stats = [
            'total' => BiometricDevice::count(),
            'online' => BiometricDevice::where('status', 'online')->count(),
            'offline' => BiometricDevice::where('status', 'offline')->count(),
        ];

        return response()->json([
            'devices' => $devices,
            'stats' => $stats,
        ]);
    }
}
