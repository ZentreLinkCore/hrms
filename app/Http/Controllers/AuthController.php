<?php

namespace App\Http\Controllers;

use App\Models\AccountJob;
use App\Models\Account;
use App\Models\UserBiometricDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request) {        
        $validator = Validator::make($request->all(),[
            'email' => ['unique:'.Account::class],
        ]);
        
        if($validator->fails()){
            return response()->json([
                'validation_errors'=>$validator->messages(),
            ], 422);
        }else{
            $lastEmpID = $this->getLastEmpid();

            if(!empty($lastEmpID)){
                $newEmpID = str_pad($lastEmpID + 1, 5, '0', STR_PAD_LEFT);
            }else{
                $newEmpID = '00000';
            }

            $account = Account::create([
                'empid'=>$newEmpID,
                'fname'=>$request->fname,
                'lname'=>$request->lname,
                'email'=>$request->email,
                'password'=>Hash::make($request->password),
                'role_access'=>2,
                'status'=>1,
            ]);
            
            if(!empty($account)){
                $lastInsertedId = $account->id;
                AccountJob::create([
                    'idacct' => $lastInsertedId,
                ]);   
            }else{
                return response()->json([
                    'status'=>500,
                    'message'=>'Failed to register',
                ], 500);
            }

            $token = $account->createToken($account->email.'_Token')->plainTextToken;

            // Establish a browser session for stateful (cookie-based) frontends.
            // Non-stateful callers (e.g. the native mobile app) get no session
            // middleware at all, so $request->session() would throw for them.
            if ($request->hasSession()) {
                Auth::guard('web')->login($account);
                $request->session()->regenerate();
            }

            return response()->json([
                'status' => 200,
                'email' => $account->email,
                'token' => $token,
                'role' => $account->role_access,
                'message' => 'Registered Successfully',
            ], 200);
        }
    }
    
    public function login(Request $request) {        
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);
        
        if($validator->fails()){
            return response()->json([
                'validation_errors'=>$validator->messages(),
            ], 422);
        }else{
            $identifier = trim($request->email);
            $account = Account::where('email', $identifier)
                ->orWhere('empid', $identifier)
                ->first();
            
            if(!$account || !Hash::check($request->password, $account->password)) {
                return response()->json([
                    'status'=>401,
                    'message'=>'Invalid Credentials',
                ], 401);
            }

            // Check if account has been deactivated
            if(isset($account->status) && (int)$account->status === 0) {
                return response()->json([
                    'status'=>401,
                    'message'=>'Account has been deactivated. Please contact your HR administrator.',
                ], 401);
            }

            $tokenName = $request->filled('device_name') 
                ? $request->device_name . '_' . time()
                : $account->email . '_Token';

            $token = $account->createToken($tokenName)->plainTextToken;

            // Establish a browser session for stateful (cookie-based) frontends.
            // Non-stateful callers (e.g. the native mobile app) get no session
            // middleware at all, so $request->session() would throw for them.
            if ($request->hasSession()) {
                Auth::guard('web')->login($account);
                $request->session()->regenerate();
            }

            // Check if user has registered biometric device
            $hasBiometric = UserBiometricDevice::where('user_id', $account->id)
                ->where('is_active', true)
                ->exists();

            return response()->json([
                'status' => 200,
                'email' => $account->email,
                'token' => $token,
                'role' => $account->role_access,
                'biometric_registered' => $hasBiometric,
                'message' => 'Logged In Successfully',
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
    }
    
    public function logout(Request $request) {
        $token = $request->user()->currentAccessToken();
        if ($token instanceof \Laravel\Sanctum\PersonalAccessToken) {
            $token->delete();
        }

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json([
            'status' => 200,
            'message' => 'Logged out successfully',
        ], 200);
    }

    private function getLastEmpid(){
        $lastEmpid = Account::max('empid');
        return $lastEmpid;
    }
}
