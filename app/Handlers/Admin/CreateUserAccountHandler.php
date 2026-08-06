<?php

namespace App\Handlers\Admin;

use App\Handlers\Handler;
use App\Models\Account;
use App\Models\AccountJob;
use App\Models\AccessType;
use App\Models\TransLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateUserAccountHandler extends Handler
{
    public static function execute(array $req, $request = null): array
    {
        $accessType = AccessType::find($req['access_type_id']);
        if (!$accessType || (int)$accessType->id === 1) {
            throw new \Exception('Invalid access type selected.', 422);
        }

        $generatedPassword = null;
        if (!empty($req['generate_password'])) {
            $generatedPassword = Str::random(12);
            $password = $generatedPassword;
        } else {
            $password = $req['password'];
        }

        $account = DB::transaction(function () use ($req, $password, $accessType, $request) {
            $lastEmpID = Account::max('empid');
            $newEmpID = !empty($lastEmpID) ? str_pad($lastEmpID + 1, 5, '0', STR_PAD_LEFT) : '00000';

            $account = Account::create([
                'empid' => $newEmpID,
                'fname' => $req['fname'],
                'lname' => $req['lname'],
                'mname' => $req['mname'] ?? null,
                'email' => $req['email'],
                'password' => Hash::make($password),
                'role_access' => $accessType->id,
                'status' => 1,
            ]);

            AccountJob::create(['idacct' => $account->id]);

            $userName = optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname;
            $description = trim($userName) . " created user account: {$account->fname} {$account->lname} ({$account->empid}) with role \"{$accessType->type}\"";
            TransLog::logAction($description, null, [
                'empid' => $account->empid,
                'fname' => $account->fname,
                'lname' => $account->lname,
                'email' => $account->email,
                'role_access' => $accessType->type,
            ], TransLog::MODULE_ADMIN_ACCESS, $request, TransLog::ACTION_INSERT);

            return $account;
        });

        return [
            'id' => $account->id,
            'empid' => $account->empid,
            'fname' => $account->fname,
            'lname' => $account->lname,
            'email' => $account->email,
            'generated_password' => $generatedPassword,
        ];
    }
}
