<?php

namespace App\Mcp\Tools;

use App\Models\Account;
use App\Models\AccountDetailVW;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('employee.profile')]
#[Description('Fetch the employment details, department, position, status, and account parameters for a given employee (or the current user if empid is omitted).')]
#[IsReadOnly]
class EmployeeProfileTool extends HrmsTool
{
    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    protected function run(Request $request, Account $user, array $args): array
    {
        $empid = $args['empid'] ?? $user->empid;

        $details = AccountDetailVW::where('empid', $empid)->first();

        return $details ? $details->toArray() : ['error' => 'Profile details not found'];
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'empid' => $schema->string()
                ->description('The unique Employee ID (e.g. EMP001). Omit to use the current user.'),
        ];
    }
}
