<?php

namespace App\Policies;

use App\Models\Account;
use App\Queries\Team\GetManagedEmployeesQuery;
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

        // Manager: Team features + their own records
        2 => [
            'leave.approve', 'leave.history',
            'overtime.approve', 'overtime.history',
            'changeshift.history', 'businesstrip.history',
            'approvals.pending', 'approvals.show_form',
            'attendance.logs', 'attendance.summary',
            'roster.view',
            'incident.list', 'incident.details',
            // Own records only — see $selfOnlyByRole
            'leave.balance', 'payroll.payslip',
            'leave.show_form', 'changeshift.show_form', 'overtime.show_form', 'businesstrip.show_form', 'adjustment.show_form'
        ],

        // Employee: Personal data only
        3 => [
            'employee.profile',
            'leave.balance', 'leave.apply', 'leave.cancel', 'leave.history', 'leave.show_form',
            'attendance.logs', 'attendance.summary', 'attendance.missing_logs', 'attendance.adjustments',
            'changeshift.apply', 'changeshift.cancel', 'changeshift.history', 'changeshift.show_form',
            'overtime.apply', 'overtime.cancel', 'overtime.history', 'overtime.show_form',
            'businesstrip.apply', 'businesstrip.cancel', 'businesstrip.history', 'businesstrip.show_form',
            'adjustment.show_form',
            'roster.view',
            'payroll.payslip',
            'incident.create'
        ],

        // HR Specialist
        4 => [
            'employee.profile', 'employee.search',
            'leave.history', 'leave.approve', 'leave.balance',
            'overtime.history', 'overtime.approve',
            'changeshift.history', 'businesstrip.history',
            'approvals.pending', 'approvals.show_form',
            'incident.create', 'incident.list', 'incident.details',
            'roster.view',
            // Own records only — see $selfOnlyByRole
            'payroll.payslip', 'attendance.summary',
            'leave.show_form', 'changeshift.show_form', 'overtime.show_form', 'businesstrip.show_form', 'adjustment.show_form'
        ],

        // Timekeeper
        5 => [
            'employee.profile', 'employee.search',
            'attendance.logs', 'attendance.summary', 'attendance.missing_logs', 'attendance.adjustments',
            'roster.view', 'roster.assign', 'roster.generate',
            'leave.history', 'overtime.history', 'changeshift.history', 'businesstrip.history',
            'approvals.pending', 'approvals.show_form',
            // Own records only — see $selfOnlyByRole
            'leave.balance', 'payroll.payslip',
            'leave.show_form', 'changeshift.show_form', 'overtime.show_form', 'businesstrip.show_form', 'adjustment.show_form'
        ],

        // Payroll Auditor
        6 => [
            'employee.profile',
            'payroll.summary', 'payroll.payslip', 'payroll.run_status',
            'finalpay.compute', 'finalpay.checklist', 'finalpay.summary',
            // Own records only — see $selfOnlyByRole
            'leave.balance', 'attendance.summary', 'roster.view',
            'leave.show_form', 'changeshift.show_form', 'overtime.show_form', 'businesstrip.show_form', 'adjustment.show_form'
        ]
    ];

    /**
     * Tool names this user's role may execute, or ['*'] for the admin wildcard.
     *
     * Used to filter the declarations advertised to the model. Offering a tool
     * the caller cannot run only invites the model to call it and report
     * "unable to access" — a permission denial reads to the user as the
     * assistant being broken.
     *
     * @return array<int, string>
     */
    public function allowedTools(Account $user): array
    {
        return $this->rolePermissions[(int) $user->role] ?? [];
    }

    /**
     * Tools a given role may run ONLY against its own `empid`.
     *
     * Every user is also an employee: a manager has their own payslip and leave
     * credits, and before this the assistant could not reach them at all — role 2
     * held no self-service tool, so "show my payslip" was refused outright.
     *
     * The grant is deliberately narrow. A tool listed here for a role is
     * self-only FOR THAT ROLE; the same tool stays team- or audit-scoped for the
     * roles whose job it is. `payroll.payslip` is self-only for a manager, HR,
     * and a timekeeper, but stays audit-wide for Payroll (role 6);
     * `attendance.summary` and `roster.view` stay team-wide for roles 2 and 5.
     *
     * @var array<int, array<int, string>>
     */
    protected array $selfOnlyByRole = [
        2 => [
            'leave.balance', 'payroll.payslip',
            'leave.show_form', 'changeshift.show_form', 'overtime.show_form', 'businesstrip.show_form', 'adjustment.show_form',
        ],
        4 => [
            'payroll.payslip', 'attendance.summary',
            'leave.show_form', 'changeshift.show_form', 'overtime.show_form', 'businesstrip.show_form', 'adjustment.show_form',
        ],
        5 => [
            'leave.balance', 'payroll.payslip',
            'leave.show_form', 'changeshift.show_form', 'overtime.show_form', 'businesstrip.show_form', 'adjustment.show_form',
        ],
        6 => [
            'leave.balance', 'attendance.summary', 'roster.view',
            'leave.show_form', 'changeshift.show_form', 'overtime.show_form', 'businesstrip.show_form', 'adjustment.show_form',
        ],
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
     * Do these two employee IDs identify the same person?
     *
     * A plain === is not safe here. Employee IDs are stored zero-padded
     * ('00342'), but the app-wide CastNumericStrings trait returns 342 from
     * `$user->empid`, so comparing a caller-supplied '00342' against it failed
     * and the employee was denied their own record. Compare numerically when
     * both sides are digits, exactly otherwise.
     */
    private function sameEmpid(mixed $a, mixed $b): bool
    {
        if (! is_scalar($a) || ! is_scalar($b)) {
            return false;
        }

        $a = (string) $a;
        $b = (string) $b;

        if ($a === $b) {
            return true;
        }

        return ctype_digit($a) && ctype_digit($b) && (int) $a === (int) $b;
    }

    /**
     * Prevent users from requesting other employees' private records (Scope verification).
     */
    protected function validateOwnershipAndScope(Account $user, string $tool, array $args): bool
    {
        $role = (int)$user->role;

        // Employees can only access their own records
        if ($role === 3) {
            if (isset($args['empid']) && ! $this->sameEmpid($args['empid'], $user->empid)) {
                return false;
            }
            if (isset($args['employee_id']) && $args['employee_id'] !== $user->id) {
                return false;
            }
        }

        // A tool granted to this role for self-service only must target the caller.
        // Checked before the team branch below, so widening a manager's access to
        // their own payslip cannot widen it to a team member's.
        if (in_array($tool, $this->selfOnlyByRole[$role] ?? [], true)) {
            $empid = $args['empid'] ?? null;

            return $empid === null || $empid === '' || $this->sameEmpid($empid, $user->empid);
        }

        // Managers reach their own record and their team's — nothing else.
        // "Team" is the app's existing definition: the units this user heads,
        // plus every descendant unit (App\Queries\Team\GetManagedEmployeesQuery).
        // A manager who heads no unit therefore manages nobody, and every
        // empid-scoped request they make is denied rather than silently widened.
        if ($role === 2) {
            $empid = $args['empid'] ?? null;

            if ($empid === null || $empid === '' || $this->sameEmpid($empid, $user->empid)) {
                return true;
            }

            return GetManagedEmployeesQuery::managesEmpid((int) $user->id, (string) $empid);
        }

        return true;
    }
}
