<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Fingerprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function index(Request $request){
        $account = DB::table('vw_accounts_details')->where('id', Auth::id())->first();

        if (isset($account->access_type_id)) {
            $access = DB::table('accesstype')
                ->select(
                    'id',
                    'employees_portal_access',
                    'manager_portal_access',
                    'hr_portal_access',
                    'tk_portal_access',
                    'payroll_portal_access',
                    'adm_portal_access'
                )
                ->where('id', $account->access_type_id)
                ->first();

            $account->portal_access = $this->getPortalAccess($access);
        }

        $fingerprint = Fingerprint::checkFingerprint($account->id);
        if ($this->isFingerprintNotRegistered($fingerprint)) {
            return response()->json([
                'message' => $this->getFingerprintMessage($fingerprint),
                'status' => false
            ]);
        }

        return response()->json($account);
    }

    private function getPortalAccess($access)
    {
        $portalAccess = [];

        if (!empty($access->employees_portal_access)) {
            $portalAccess['employees_portal_access'] = $access->employees_portal_access;
        }
        if (!empty($access->manager_portal_access)) {
            $portalAccess['manager_portal_access'] = $access->manager_portal_access;
        }
        if (!empty($access->hr_portal_access)) {
            $portalAccess['hr_portal_access'] = $access->hr_portal_access;
        }
        if (!empty($access->tk_portal_access)) {
            $portalAccess['tk_portal_access'] = $access->tk_portal_access;
        }
        if (!empty($access->payroll_portal_access)) {
            $portalAccess['payroll_portal_access'] = $access->payroll_portal_access;
        }
        if (!empty($access->adm_portal_access)) {
            $portalAccess['adm_portal_access'] = $access->adm_portal_access;
        }

        return $portalAccess;
    }

    private function isFingerprintNotRegistered($fingerprint)
    {
        return empty($fingerprint->finger_left) || empty($fingerprint->finger_right);
    }

    private function getFingerprintMessage($fingerprint)
    {
        if (empty($fingerprint->finger_left) && empty($fingerprint->finger_right)) {
            return 'Please register your fingerprints';
        }

        return empty($fingerprint->finger_left) ? 'Left fingerprint is not yet registered' : 'Right fingerprint is not yet registered';
    }
}