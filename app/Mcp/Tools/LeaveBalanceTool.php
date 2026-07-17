<?php

namespace App\Mcp\Tools;

use App\Models\Account;
use App\Models\AccountLeave;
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

        $balances = AccountLeave::where('idacct', $account->id)->get();
        if ($balances->isEmpty()) {
            return [
                'Sick Leave' => ['entitle' => 10, 'balance' => 10],
                'Vacation Leave' => ['entitle' => 15, 'balance' => 15],
                'Emergency Leave' => ['entitle' => 5, 'balance' => 5],
            ];
        }

        $res = [];
        foreach ($balances as $bal) {
            $leaveTypeName = 'Leave';
            if ($bal->idleave === 1) {
                $leaveTypeName = 'Sick Leave';
            } elseif ($bal->idleave === 2) {
                $leaveTypeName = 'Vacation Leave';
            } elseif ($bal->idleave === 3) {
                $leaveTypeName = 'Emergency Leave';
            }
            $res[$leaveTypeName] = [
                'entitle' => (float) $bal->entitle,
                'balance' => (float) $bal->balance,
            ];
        }

        return $res;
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
