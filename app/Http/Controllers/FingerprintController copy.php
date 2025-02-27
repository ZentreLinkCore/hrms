<?php

namespace App\Http\Controllers;

use App\Models\Fingerprint;
use Illuminate\Http\Request;
use lbuchs\WebAuthn\WebAuthn;
use Illuminate\Support\Facades\Auth;

class FingerprintController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $webAuthn = new WebAuthn($user->fname, $user->email);
    
        $options = $webAuthn->getCreateArgs($user->id, $user->fname, $user->email);
        // dd($options);
        
        // $options['challenge'] = base64_encode($options['challenge']);
        // $options['user']['id'] = base64_encode($options['user']['id']);
        
        session(['webauthn_options' => $options]);
    
        return response()->json($options);
    }
    
    public function store(Request $request)
    {
        $user = Auth::user();
        $webAuthn = new WebAuthn($user->name, $user->email);

        $options = session('webauthn_options');
        $data = $request->input('registration');

        $result = $webAuthn->processCreate($data, $options);
        
        $fingerprint = new Fingerprint();
        $fingerprint->idacct = $user->id;
        
        dump($fingerprint);
        
        // $fingerprint->fingerprint_data = json_encode($result);
        // $fingerprint->save();

        return response()->json(['message' => 'Fingerprint registered successfully']);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'fingerprint_data' => 'required'
        ]);

        $user = Auth::user();
        $fingerprint = Fingerprint::where('idacct', $user->id)
        ->where('fingerprint_data', $request->fingerprint_data)
        ->first();

        if ($fingerprint) {
            return response()->json(['message' => 'Fingerprint verified']);
        } else {
            Auth::logout();
            return response()->json(['error' => 'Fingerprint does not match, logging out...'], 401);
        }
    }
}