<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountJob;
use App\Models\Fingerprint;
use Illuminate\Http\Request;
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
            $account = Account::where('email', $request->email)->first();
            
            $fingerprint_detail = Fingerprint::checkFingerprint($account->id);
            
            if(!$account || !Hash::check($request->password, $account->password)) {
                return response()->json([
                    'status'=>401,
                    'message'=>'Invalid Credentials',
                ], 401);
            }else{
                $fp_query = $this->isFingerprintNotRegistered($fingerprint_detail);
                
                $fingerprint = array();                
                if($fp_query){
                    $fingerprint = array(
                        'message' => $this->getFingerprintMessage($fingerprint_detail),
                        'biometric' => false
                    );
                }
                
                $token = $account->createToken($account->email.'_Token')->plainTextToken;

                return response()->json([
                    'status' => 200,
                    'email' => $account->email,
                    'token' => $token,
                    'role' => $account->role_access,
                    'fingerprint' => $fingerprint,
                    'message' => 'Logged In Successfully',
                ], 200);
            }
        }
    }
    
    public function logout(Request $request) {
        $request->user()->tokens()->delete();
        
        return response()->json([
            'status' => 200,
            'message' => 'Logged out successfully',
        ], 200);
    }

    private function getLastEmpid(){
        $lastEmpid = Account::max('empid');
        return $lastEmpid;
    }
    
    private function isFingerprintNotRegistered($fingerprint)
    {
        return empty($fingerprint->finger_left) || empty($fingerprint->finger_right);
    }

    private function getFingerprintMessage($fingerprint)
    {   
        
        
        if (empty($fingerprint['finger_left']) && empty($fingerprint['finger_right'])) {
            return 'Please register your fingerprints';
        }

        return empty($fingerprint['finger_left']) ? 'Left Hand fingerprint is not yet registered' : 'Right Hand fingerprint is not yet registered';
    }
}
