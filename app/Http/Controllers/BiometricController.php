<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\BiometricAuthLog;
use App\Models\UserBiometricDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class BiometricController extends Controller
{
    /**
     * Register a new biometric device
     * Step 1: Verify password, Step 2: Register device
     */
    public function register(Request $request)
    {
        $authUser = auth('sanctum')->user();

        $validator = Validator::make($request->all(), [
            'email' => [$authUser ? 'nullable' : 'required', 'email'],
            'password' => [$authUser ? 'nullable' : 'required', 'string'],
            'device_id' => ['required', 'string', 'max:255'],
            'device_name' => ['nullable', 'string', 'max:255'],
            'device_platform' => ['required', 'in:ios,android,web'],
            'biometric_type' => ['required', 'in:fingerprint,face_id,iris,other'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->messages(),
            ], 422);
        }

        // Find user either by Sanctum auth session or email
        $account = $authUser ?: Account::where('email', $request->email)->first();

        if (!$account) {
            return response()->json([
                'status' => 404,
                'message' => 'Account not found',
            ], 404);
        }

        // Verify password only when registering from unauthenticated state
        if (!$authUser) {
            if (!$request->filled('password') || !Hash::check($request->password, $account->password)) {
                BiometricAuthLog::logAction(
                    $account->id,
                    $request->device_id,
                    'login_failed',
                    'Invalid password during biometric registration',
                    $request->ip(),
                    $request->userAgent()
                );

                return response()->json([
                    'status' => 401,
                    'message' => 'Invalid password',
                ], 401);
            }
        }

        // Check if device is already registered
        $existingDevice = UserBiometricDevice::where('user_id', $account->id)
            ->where('device_id', $request->device_id)
            ->first();

        if ($existingDevice) {
            // Reactivate if previously revoked
            $existingDevice->update([
                'is_active' => true,
                'biometric_type' => $request->biometric_type,
                'device_name' => $request->device_name,
                'device_platform' => $request->device_platform,
                'revoked_at' => null,
                'registered_at' => now(),
            ]);

            $device = $existingDevice;
        } else {
            // Check max devices limit (default 3)
            $activeDevicesCount = UserBiometricDevice::where('user_id', $account->id)
                ->active()
                ->count();

            if ($activeDevicesCount >= 3) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Maximum number of devices reached. Please remove a device first.',
                ], 400);
            }

            // Register new device
            $device = UserBiometricDevice::create([
                'user_id' => $account->id,
                'device_id' => $request->device_id,
                'device_name' => $request->device_name,
                'device_platform' => $request->device_platform,
                'biometric_type' => $request->biometric_type,
                'is_active' => true,
                'registered_at' => now(),
            ]);
        }

        // Log the registration
        BiometricAuthLog::logAction(
            $account->id,
            $request->device_id,
            'register',
            null,
            $request->ip(),
            $request->userAgent()
        );

        // Create auth token for seamless authentication
        $token = $account->createToken($account->email . '_BiometricToken')->plainTextToken;

        if ($request->hasSession()) {
            Auth::guard('web')->login($account);
            $request->session()->regenerate();
        }

        return response()->json([
            'status' => 200,
            'message' => 'Biometric registered successfully',
            'token' => $token,
            'email' => $account->email,
            'name' => $account->name,
            'role' => $account->role_access,
            'biometric_registered' => true,
            'user' => [
                'id' => $account->id,
                'email' => $account->email,
                'empid' => $account->empid,
                'fname' => $account->fname,
                'lname' => $account->lname,
                'role_access' => $account->role_access,
                'status' => $account->status,
                'profile' => $account->pic,
                'avatar' => $account->pic,
                'pic' => $account->pic,
            ],
            'device' => [
                'id' => $device->id,
                'device_id' => $device->device_id,
                'biometric_type' => $device->biometric_type,
                'registered_at' => $device->registered_at,
            ],
        ], 200);
    }

    /**
     * Verify account password only — used as Setup Wizard Step 1 gate.
     * No device is created or modified. Returns 200 on valid credentials,
     * 401 on invalid password, 404 if the account does not exist.
     */
    public function verifyPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 422,
                'message' => 'Validation failed',
                'errors'  => $validator->messages(),
            ], 422);
        }

        $account = Account::where('email', $request->email)->first();

        if (!$account || !Hash::check($request->password, $account->password)) {
            if ($account) {
                BiometricAuthLog::logAction(
                    $account->id,
                    $request->input('device_id', 'setup_wizard'),
                    'login_failed',
                    'Invalid password during biometric setup wizard Step 1',
                    $request->ip(),
                    $request->userAgent()
                );
            }

            return response()->json([
                'status'  => 401,
                'message' => 'Invalid email or password',
            ], 401);
        }

        return response()->json([
            'status'  => 200,
            'message' => 'Password verified',
        ], 200);
    }

    /**
     * Authenticate using biometric (device verification)
     */
    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'device_id' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->messages(),
            ], 422);
        }

        // Find user by email
        $account = Account::where('email', $request->email)->first();

        if (!$account) {
            return response()->json([
                'status' => 404,
                'message' => 'Account not found',
            ], 404);
        }

        // Check if device is registered and active
        $device = UserBiometricDevice::where('user_id', $account->id)
            ->where('device_id', $request->device_id)
            ->active()
            ->first();

        if (!$device) {
            BiometricAuthLog::logAction(
                $account->id,
                $request->device_id,
                'login_failed',
                'Device not registered or inactive',
                $request->ip(),
                $request->userAgent()
            );

            return response()->json([
                'status' => 401,
                'message' => 'Biometric not registered for this device',
            ], 401);
        }

        // Update last used
        $device->update(['last_used_at' => now()]);

        // Log successful login
        BiometricAuthLog::logAction(
            $account->id,
            $request->device_id,
            'login_success',
            null,
            $request->ip(),
            $request->userAgent()
        );

        // Create auth token
        $token = $account->createToken($account->email . '_BiometricToken')->plainTextToken;

        // Establish a browser session for stateful (cookie-based) frontends.
        // Non-stateful callers (e.g. the native mobile app) get no session
        // middleware at all, so $request->session() would throw for them.
        if ($request->hasSession()) {
            Auth::guard('web')->login($account);
            $request->session()->regenerate();
        }

        return response()->json([
            'status' => 200,
            'message' => 'Biometric authentication successful',
            'email' => $account->email,
            'token' => $token,
            'role' => $account->role_access,
            'biometric_registered' => true,
            'user' => [
                'id' => $account->id,
                'email' => $account->email,
                'empid' => $account->empid,
                'fname' => $account->fname,
                'lname' => $account->lname,
                'role_access' => $account->role_access,
                'status' => $account->status,
                'profile' => $account->pic,
                'avatar' => $account->pic,
                'pic' => $account->pic,
            ],
        ], 200);
    }

    /**
     * Check if biometric is registered for a device
     */
    public function checkStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'device_id' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->messages(),
            ], 422);
        }

        $account = Account::where('email', $request->email)->first();

        if (!$account) {
            return response()->json([
                'status' => 200,
                'is_registered' => false,
            ], 200);
        }

        $device = UserBiometricDevice::where('user_id', $account->id)
            ->where('device_id', $request->device_id)
            ->active()
            ->first();

        return response()->json([
            'status' => 200,
            'is_registered' => $device !== null,
            'biometric_type' => $device?->biometric_type,
        ], 200);
    }

    /**
     * Check if any biometric is registered for this device (device-only check)
     */
    public function checkDeviceRegistration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'device_id' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->messages(),
            ], 422);
        }

        $device = UserBiometricDevice::where('device_id', $request->device_id)
            ->active()
            ->with('user:id,email,fname,lname,mname')
            ->first();

        if (!$device) {
            return response()->json([
                'status' => 200,
                'is_registered' => false,
            ], 200);
        }

        return response()->json([
            'status' => 200,
            'is_registered' => true,
            'biometric_type' => $device->biometric_type,
            'user_email' => $device->user->email ?? null,
            'user_name' => $device->user->name ?? null,
        ], 200);
    }

    /**
     * Authenticate using biometric with device_id only (no email required)
     */
    public function authenticateByDevice(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'device_id' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->messages(),
            ], 422);
        }

        // Find device registration
        $device = UserBiometricDevice::where('device_id', $request->device_id)
            ->active()
            ->first();

        if (!$device) {
            return response()->json([
                'status' => 401,
                'message' => 'No biometric registered for this device',
            ], 401);
        }

        // Get the user account
        $account = Account::find($device->user_id);

        if (!$account) {
            return response()->json([
                'status' => 404,
                'message' => 'Account not found',
            ], 404);
        }

        // Update last used
        $device->update(['last_used_at' => now()]);

        // Log successful login
        BiometricAuthLog::logAction(
            $account->id,
            $request->device_id,
            'login_success',
            'Device-only authentication',
            $request->ip(),
            $request->userAgent()
        );

        // Create auth token
        $token = $account->createToken($account->email . '_BiometricToken')->plainTextToken;

        // Establish a browser session for stateful (cookie-based) frontends.
        // Non-stateful callers (e.g. the native mobile app) get no session
        // middleware at all, so $request->session() would throw for them.
        if ($request->hasSession()) {
            Auth::guard('web')->login($account);
            $request->session()->regenerate();
        }

        return response()->json([
            'status' => 200,
            'message' => 'Biometric authentication successful',
            'email' => $account->email,
            'name' => $account->name,
            'token' => $token,
            'role' => $account->role_access,
            'biometric_registered' => true,
            'user' => [
                'id' => $account->id,
                'email' => $account->email,
                'empid' => $account->empid,
                'fname' => $account->fname,
                'lname' => $account->lname,
                'role_access' => $account->role_access,
                'status' => $account->status,
                'profile' => $account->pic,
                'avatar' => $account->pic,
                'pic' => $account->pic,
            ],
        ], 200);
    }

    /**
     * Revoke biometric for a device (logout from biometric)
     */
    public function revoke(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'device_id' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->messages(),
            ], 422);
        }

        $user = $request->user();

        $device = UserBiometricDevice::where('user_id', $user->id)
            ->where('device_id', $request->device_id)
            ->first();

        if (!$device) {
            return response()->json([
                'status' => 404,
                'message' => 'Device not found',
            ], 404);
        }

        $device->update([
            'is_active' => false,
            'revoked_at' => now(),
        ]);

        BiometricAuthLog::logAction(
            $user->id,
            $request->device_id,
            'revoke',
            null,
            $request->ip(),
            $request->userAgent()
        );

        return response()->json([
            'status' => 200,
            'message' => 'Biometric revoked successfully',
        ], 200);
    }

    /**
     * Get all registered devices for the authenticated user
     */
    public function getDevices(Request $request)
    {
        $user = $request->user();

        $devices = UserBiometricDevice::where('user_id', $user->id)
            ->active()
            ->get(['id', 'device_id', 'device_name', 'device_platform', 'biometric_type', 'last_used_at', 'registered_at']);

        return response()->json([
            'status' => 200,
            'devices' => $devices,
        ], 200);
    }
}
