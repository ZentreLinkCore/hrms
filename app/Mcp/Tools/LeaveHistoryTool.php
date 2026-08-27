<?php

namespace App\Mcp\Tools;

use App\Models\Account;
use App\Models\AppLeave;
use App\Queries\Team\GetManagedEmployeesQuery;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('leave.history')]
#[Description('View the history of leave requests and their current statuses. For employees, shows their own leave history. For managers, shows team leave requests or filters by employee.')]
#[IsReadOnly]
class LeaveHistoryTool extends HrmsTool
{
    /**
     * @param  array<string, mixed>  $args
     * @return list<mixed>|array<string, mixed>
     */
    protected function run(Request $request, Account $user, array $args): array
    {
        $empid = $args['empid'] ?? null;
        $role = (int) $user->role;

        $query = AppLeave::query()
            ->leftJoin('vw_accounts_details', 'app_leave.idacct', '=', 'vw_accounts_details.id')
            ->select([
                'app_leave.id',
                'app_leave.docnumber',
                'app_leave.idacct',
                'app_leave.idleave',
                'app_leave.date',
                'app_leave.stime',
                'app_leave.etime',
                'app_leave.days',
                'app_leave.remarks',
                'app_leave.status',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.unit',
            ]);

        if ($empid) {
            $account = Account::where('empid', $empid)->first();
            if (! $account) {
                return ['error' => 'Employee not found'];
            }
            $query->where('app_leave.idacct', $account->id);
        } elseif ($role === 2) {
            // Manager: default to team + own records
            $managedIds = GetManagedEmployeesQuery::execute($user->id)->pluck('id')->toArray();
            $targetIds = array_unique(array_merge([$user->id], $managedIds));
            $query->whereIn('app_leave.idacct', $targetIds ?: [$user->id]);
        } elseif ($role === 3) {
            // Employee: only own records
            $query->where('app_leave.idacct', $user->id);
        }

        $records = $query->orderBy('app_leave.id', 'desc')->limit(15)->get();

        return $records->map(function ($row) {
            $statusLabel = match ((int) $row->status) {
                0 => 'Pending',
                1 => 'Approved',
                2 => 'Rejected',
                3 => 'Canceled',
                default => 'Unknown',
            };

            $leaveName = match ((int) $row->idleave) {
                1 => 'Sick Leave',
                2 => 'Vacation Leave',
                3 => 'Emergency Leave / LWOP',
                default => 'Leave',
            };

            return [
                'id' => $row->id,
                'docnumber' => $row->docnumber,
                'employee' => $row->fullname ?? 'N/A',
                'empid' => $row->empid ?? 'N/A',
                'unit' => $row->unit ?? 'N/A',
                'type' => $leaveName,
                'date' => $row->date,
                'days' => (float) $row->days,
                'status' => $statusLabel,
                'reason' => $row->remarks ?? '',
            ];
        })->toArray();
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'empid' => $schema->string()
                ->description('Filter records for a specific employee ID. Omit to use the current user or team.'),
        ];
    }
}
