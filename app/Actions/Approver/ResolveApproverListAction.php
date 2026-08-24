<?php

namespace App\Actions\Approver;

use App\Actions\Action;
use App\Models\AccountDetailVW;
use App\Models\ApproverMatrix;
use Illuminate\Support\Collection;
use Exception;

class ResolveApproverListAction extends Action
{
    public static function execute($userdetails): array
    {
        if (is_numeric($userdetails)) {
            $userdetails = AccountDetailVW::where('id', $userdetails)->first();
        }

        if (!$userdetails) {
            throw new Exception('Employee account details not found.');
        }

        $getApprovers = ApproverMatrix::getApprovers($userdetails);

        if (empty($getApprovers) || empty($getApprovers->approverList) || (is_countable($getApprovers->approverList) && count($getApprovers->approverList) === 0)) {
            $name = $userdetails->fullname ?? $userdetails->name ?? 'this employee';
            throw new Exception("No approval matrix configured for {$name}. Please contact HR to set up the approval matrix before filing an application.");
        }

        return $getApprovers->approverList->map(function ($item) {
            if (isset($item['sub_approver']) && $item['sub_approver'] instanceof Collection) {
                $item['sub_approver'] = $item['sub_approver']->values()->all();
            }
            return $item;
        })->toArray();
    }
}
