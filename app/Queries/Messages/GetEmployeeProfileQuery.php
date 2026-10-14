<?php

namespace App\Queries\Messages;

use App\Actions\Approver\ResolveApproverListAction;
use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Queries\Query;
use Illuminate\Support\Facades\DB;

/**
 * The colleague card of the chat: name, position, unit, employment status, contact details and the
 * direct supervisor.
 *
 * The supervisor is the first approver the approval flow itself resolves for the employee's unit and
 * position (ResolveApproverListAction), so the card never names someone the flow would not use.
 */
class GetEmployeeProfileQuery extends Query
{
    /**
     * @param  array  $params  {id: the employee's account id}
     * @return array|null  the card, or null when there is no such employee
     */
    public static function execute($params = []): ?array
    {
        $id = $params['id'] ?? null;

        $employee = AccountDetailVW::find($id);
        if (!$employee) {
            $acc = Account::find($id);
            if (!$acc) {
                return null;
            }
            $employee = (object)[
                'empid'          => $acc->empid ?? null,
                'fullname'       => $acc->fname . ' ' . $acc->lname,
                'position'       => 'Staff',
                'unit'           => 'Operations',
                'unit_id'        => null,
                'pos_id'         => null,
                'email'          => $acc->email,
                'contact_number' => $acc->cnumber ?? $acc->pnumber ?? null,
            ];
        }

        // --- Employment Status ---
        $jobRecord = DB::table('accountjob')
            ->where('idacct', $id)
            ->select('empstat')
            ->first();

        $empStatusLabel = 'Active';
        if ($jobRecord && $jobRecord->empstat) {
            $statusRow = DB::table('employee_status')
                ->where('id', $jobRecord->empstat)
                ->value('type');
            if ($statusRow) {
                $empStatusLabel = $statusRow;
            }
        }

        $avatarColors = ['purple', 'blue', 'green', 'orange', 'teal', 'pink', 'indigo'];
        $avatarColor  = $avatarColors[(int) $id % count($avatarColors)];

        return [
            'id'               => $id,
            'employeeId'       => $employee->empid ?? null,
            'name'             => $employee->fullname,
            'jobTitle'         => $employee->position ?? 'Staff',
            'department'       => $employee->unit ?? 'Operations',
            'employmentStatus' => $empStatusLabel,
            'email'            => $employee->email,
            'phone'            => $employee->contact_number ?? null,
            'reportingManager' => self::directSupervisor($id),
            'avatarColor'      => $avatarColor,
        ];
    }

    /**
     * "<name> (<Position>)" of the first approver for the employee, or null when the approval flow has no
     * matrix for their unit and position (it refuses such an employee, so the card names nobody).
     */
    private static function directSupervisor($employeeId): ?string
    {
        try {
            $approvers = ResolveApproverListAction::execute($employeeId);
        } catch (\Exception $e) {
            // Only the action's own refusal ("No approval matrix configured ...") means "no supervisor";
            // a database error or a bug must not be shown as an employee without one.
            if (get_class($e) !== \Exception::class) {
                throw $e;
            }

            return null;
        }

        $approverAcctId = $approvers[0]['approver'] ?? null;
        if (!$approverAcctId) {
            return null;
        }

        $approverDetail = AccountDetailVW::find($approverAcctId);
        if (!$approverDetail) {
            return null;
        }

        return trim($approverDetail->fullname)
            . ' (' . ucwords(strtolower($approverDetail->position ?? 'Supervisor')) . ')';
    }
}
