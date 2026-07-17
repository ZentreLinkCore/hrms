<?php

namespace App\Mcp\Tools;

use App\Models\Account;
use App\Models\AppLeave;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('leave.history')]
#[Description('View the history of leave requests and their current statuses.')]
#[IsReadOnly]
class LeaveHistoryTool extends HrmsTool
{
    /**
     * @param  array<string, mixed>  $args
     * @return list<mixed>|array<string, mixed>
     */
    protected function run(Request $request, Account $user, array $args): array
    {
        $empid = $args['empid'] ?? $user->empid;

        $account = Account::where('empid', $empid)->first();
        if (! $account) {
            return ['error' => 'Account not found'];
        }

        return AppLeave::where('idacct', $account->id)
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get()
            ->toArray();
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'empid' => $schema->string()
                ->description('Filter records for a specific employee ID. Omit to use the current user.'),
        ];
    }
}
