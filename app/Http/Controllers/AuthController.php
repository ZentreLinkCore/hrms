<?php

namespace App\Http\Controllers;

use App\Models\AccountJob;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request) {        
        $validator = Validator::make($request->all(),[
            'email' => ['unique:'.User::class],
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

            $users = User::create([
                'empid'=>$newEmpID,
                'fname'=>$request->fname,
                'lname'=>$request->lname,
                'email'=>$request->email,
                'password'=>Hash::make($request->password),
                'role_access'=>2,
            ]);
            
            if(!empty($users)){
                $lastInsertedId = $users->id;
                AccountJob::create([
                    'userid' => $lastInsertedId,
                ]);   
            }else{
                return response()->json([
                    'status'=>500,
                    'message'=>'Failed to register',
                ], 500);
            }

            $token = $users->createToken($users->email.'_Token')->plainTextToken;

            return response()->json([
                'status' => 200,
                'email' => $users->email,
                'token' => $token,
                'role' => $users->role_access,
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
            $users = User::where('email', $request->email)->first();
            
            if(!$users || !Hash::check($request->password, $users->password)) {
                return response()->json([
                    'status'=>401,
                    'message'=>'Invalid Credentials',
                ], 401);
            }else{
                $token = $users->createToken($users->email.'_Token')->plainTextToken;

                return response()->json([
                    'status' => 200,
                    'email' => $users->email,
                    'token' => $token,
                    'role' => $users->role_access,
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
        $lastEmpid = User::max('empid');
        return $lastEmpid;
    }
}
