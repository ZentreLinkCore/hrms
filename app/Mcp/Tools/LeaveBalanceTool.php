<?php

namespace App\Mcp\Tools;

use App\Models\Account;
use App\Handlers\AccountLeave\HandleAccountLeave;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('leave.balance')]
#[Description('Check sick, vacation, and emergency leave credit balances for an employee.')]
#[IsReadOnly]
class LeaveBalanceTool extends HrmsTool
{
    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    protected function run(Request $request, Account $user, array $args): array
    {
        $empid = $args['empid'] ?? $user->empid;

        $account = Account::where('empid', $empid)->first();
        if (! $account) {
            return ['error' => 'Account not found'];
        }

        // Reuses the query behind /api/employee/shift_schedule and the Leave
        // Credits page. This used to read `account_leaves` directly and report
        // `$bal->balance` — a column that does not exist on that table, so every
        // balance came back as 0 — and it mapped idleave 1/2/3 to hardcoded names,
        // which is wrong on both counts: there are 21 active leave types, and
        // idleave 3 is "Leave Without Pay", not Emergency Leave (that is 9).
        // A balance is entitlement minus approved and pending usage; only this
        // query knows that.
        $leaves = HandleAccountLeave::getLeaves($account->id)['data'] ?? [];

        if (empty($leaves)) {
            return ['error' => 'No leave credits are on record for this employee.'];
        }

        $res = [];

        foreach ($leaves as $leave) {
            $name = $leave['leavetype'] ?? null;

            if (empty($name)) {
                continue;
            }

            $res[$name] = [
                'entitle' => (float) ($leave['entitle'] ?? 0),
                'used' => (float) ($leave['used'] ?? 0),
                'pending' => (float) ($leave['pending'] ?? 0),
                'balance' => (float) ($leave['balance'] ?? 0),
            ];
        }

        return $res ?: ['error' => 'No leave credits are on record for this employee.'];
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'empid' => $schema->string()
                ->description('The unique Employee ID. Omit to use the current user.'),
        ];
    }
}
