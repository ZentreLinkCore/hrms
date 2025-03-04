<?php

namespace App\Http\Controllers;

use App\Models\Fingerprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FingerprintController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'fingerprint_data' => 'required'
        ]);

        $user = Auth::user();

        Fingerprint::updateOrCreate(
            ['idacct' => $user->id],
            ['fingerprint_data' => $request->fingerprint_data]
        );

        return response()->json(['message' => 'Fingerprint saved successfully']);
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