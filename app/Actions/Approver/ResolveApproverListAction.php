<?php

namespace App\Actions\Approver;

use App\Actions\Action;
use App\Models\ApproverMatrix;
use Illuminate\Support\Collection;
use Exception;

class ResolveApproverListAction extends Action
{
    public static function execute($userdetails): array
    {
        $getApprovers = ApproverMatrix::getApprovers($userdetails);

        if (empty($getApprovers) || empty($getApprovers->approverList)) {
            throw new Exception('No approvers configured for your account. Please contact HR.');
        }

        return $getApprovers->approverList->map(function ($item) {
            if (isset($item['sub_approver']) && $item['sub_approver'] instanceof Collection) {
                $item['sub_approver'] = $item['sub_approver']->values()->all();
            }
            return $item;
        })->toArray();
    }
}
