<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\EmployeeProfileTool;
use App\Mcp\Tools\LeaveBalanceTool;
use App\Mcp\Tools\LeaveHistoryTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('ZentreLink HRMS Server')]
#[Version('1.0.0')]
#[Instructions('Role-aware HRMS tools for the ZentreLink Human Resource Management System. Every tool enforces role-based access control and only returns data the authenticated employee is permitted to see. Employees may only read their own records; managers, HR, timekeeping, and payroll roles have wider scopes.')]
class HrmsServer extends Server
{
    protected array $tools = [
        EmployeeProfileTool::class,
        LeaveBalanceTool::class,
        LeaveHistoryTool::class,
    ];

    protected array $resources = [
        //
    ];

    protected array $prompts = [
        //
    ];
}
