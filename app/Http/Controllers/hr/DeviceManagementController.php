<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Models\BiometricDevice;
use App\Queries\Biometric\GetBiometricDeviceQuery;
use App\Queries\Biometric\GetBiometricDeviceStatsQuery;
use App\Handlers\Biometric\RegisterBiometricDeviceHandler;
use App\Handlers\Biometric\UpdateBiometricDeviceHandler;
use App\Handlers\Biometric\RemoveBiometricDeviceHandler;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DeviceManagementController extends Controller
{
    /**
     * Display a listing of biometric devices with global stats.
     * Stats are whole-table (unfiltered), matching the incident_report precedent (AC-3, AC-4).
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $devices = GetBiometricDeviceQuery::execute($request->all());
            $stats   = GetBiometricDeviceStatsQuery::execute();

            return response()->json([
                'devices' => $devices,
                'stats'   => $stats,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Register a new biometric device (AC-6, AC-7, AC-8, AC-9, AC-16).
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            RegisterBiometricDeviceHandler::execute([
                'location'  => $request->input('location'),
                'serial_no' => $request->input('serial_no'),
                'status'    => $request->input('status'),
                'request'   => $request,
            ]);

            return response()->json(['message' => 'Device registered successfully.']);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Update an existing biometric device (AC-10, AC-11, AC-12, AC-15).
     *
     * @param Request $request
     * @param int|string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            // Merge id into params so the handler can resolve it
            UpdateBiometricDeviceHandler::execute([
                'id'        => $id,
                'location'  => $request->input('location'),
                'serial_no' => $request->input('serial_no'),
                'status'    => $request->input('status'),
                'request'   => $request,
            ]);

            return response()->json(['message' => 'Device updated successfully.']);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getStatusCode());
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Remove a biometric device from inventory (AC-13, AC-14, AC-15).
     *
     * @param Request $request
     * @param int|string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request, $id)
    {
        try {
            RemoveBiometricDeviceHandler::execute([
                'id'      => $id,
                'request' => $request,
            ]);

            return response()->json(['message' => 'Device removed successfully.']);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            return response()->json(['message' => $e->getMessage()], $e->getStatusCode());
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
