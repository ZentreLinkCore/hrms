<?php

namespace App\Policies;

use App\Models\Account;
use Illuminate\Auth\Access\HandlesAuthorization;

class McpToolPolicy
{
    use HandlesAuthorization;

    /**
     * Map roles to tool prefixes or specific tools allowed.
     * Roles matching:
     * 1 or 7 = Admin
     * 2 = Manager
     * 3 = Employee
     * 4 = HR
     * 5 = Timekeeping
     * 6 = Payroll
     */
    protected array $rolePermissions = [
        // Admin: Full access
        1 => ['*'],
        7 => ['*'],

        // Manager: Team features
        2 => [
            'leave.approve', 'leave.history',
            'attendance.logs', 'attendance.summary',
            'roster.view',
            'incident.list', 'incident.details'
        ],

        // Employee: Personal data only
        3 => [
            'employee.profile',
            'leave.balance', 'leave.apply', 'leave.cancel', 'leave.history', 'leave.show_form',
            'attendance.logs', 'attendance.summary', 'attendance.missing_logs', 'attendance.adjustments',
            'changeshift.apply', 'changeshift.cancel', 'changeshift.show_form',
            'overtime.apply', 'overtime.cancel', 'overtime.show_form',
            'businesstrip.apply', 'businesstrip.cancel', 'businesstrip.show_form',
            'roster.view',
            'payroll.payslip',
            'incident.create'
        ],

        // HR Specialist
        4 => [
            'employee.profile', 'employee.search',
            'leave.history', 'leave.approve', 'leave.balance',
            'incident.create', 'incident.list', 'incident.details',
            'roster.view'
        ],

        // Timekeeper
        5 => [
            'employee.profile', 'employee.search',
            'attendance.logs', 'attendance.summary', 'attendance.missing_logs', 'attendance.adjustments',
            'roster.view', 'roster.assign', 'roster.generate',
            'leave.history'
        ],

        // Payroll Auditor
        6 => [
            'employee.profile',
            'payroll.summary', 'payroll.payslip', 'payroll.run_status',
            'finalpay.compute', 'finalpay.checklist', 'finalpay.summary'
        ]
    ];

    /**
     * Determine whether the user can execute the given MCP tool.
     */
    public function authorize(Account $user, string $tool, array $args = []): bool
    {
        $role = (int)$user->role;

        // Retrieve allowed tools for the user's role
        $allowedTools = $this->rolePermissions[$role] ?? [];

        // Admin override wildcard
        if (in_array('*', $allowedTools)) {
            return true;
        }

        // Verify tool is explicitly allowed for this role
        if (!in_array($tool, $allowedTools)) {
            return false;
        }

        // Apply instance-level restrictions (data privacy validation)
        return $this->validateOwnershipAndScope($user, $tool, $args);
    }

    /**
     * Prevent users from requesting other employees' private records (Scope verification).
     */
    protected function validateOwnershipAndScope(Account $user, string $tool, array $args): bool
    {
        $role = (int)$user->role;

        // Employees can only access their own records
        if ($role === 3) {
            if (isset($args['empid']) && $args['empid'] !== $user->empid) {
                return false;
            }
            if (isset($args['employee_id']) && $args['employee_id'] !== $user->id) {
                return false;
            }
        }

        // Managers can only access team records (Assume a hypothetical relationship for scope validation)
        if ($role === 2) {
            // In a production codebase, verify if the target empid reports to this manager
            // For the mockup validation, we permit team scoped actions.
            return true;
        }

        return true;
    }
}
