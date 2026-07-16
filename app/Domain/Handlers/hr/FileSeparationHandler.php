<?php

namespace App\Domain\Handlers\hr;

use App\Domain\Handlers\Handler;
use App\Models\Account;
use App\Models\EmployeeSeparation;
use App\Models\EmployeeClearance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class FileSeparationHandler extends Handler
{
    /** Accountable areas seeded on filing (Pending). */
    private const AREAS = ['Dept Head', 'IT', 'Finance', 'Admin', 'HR'];

    /**
     * Create the employee_separation (status 'Filed') and seed the
     * employee_clearance rows for each configured area.
     *
     * @param array $params { idacct (empid|id), separation_type, reason,
     *                        filed_date, last_working_day, effective_date, remarks }
     */
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $accountId = self::resolveAccountId($params['idacct'] ?? null);

            if (!$accountId) {
                throw new Exception('Employee not found.');
            }

            $separation = EmployeeSeparation::create([
                'idacct'           => $accountId,
                'separation_type'  => $params['separation_type'] ?? null,
                'reason'           => $params['reason'] ?? null,
                'filed_date'       => $params['filed_date'] ?: null,
                'last_working_day' => $params['last_working_day'] ?: null,
                'effective_date'   => $params['effective_date'] ?: null,
                'status'           => 'Filed',
                'remarks'          => $params['remarks'] ?? null,
                'created_by'       => Auth::id(),
            ]);

            $rows = array_map(fn ($area) => [
                'id_separation' => $separation->id,
                'area'          => $area,
                'status'        => 'Pending',
                'amount'        => 0,
                'created_at'    => now(),
                'updated_at'    => now(),
            ], self::AREAS);

            EmployeeClearance::insert($rows);

            return $separation;
        });
    }

    /** The employee picker submits the empid; fall back to a numeric id. */
    private static function resolveAccountId($idacct): ?int
    {
        if (empty($idacct)) {
            return null;
        }

        $account = Account::where('empid', $idacct)->first();
        if ($account) {
            return (int) $account->id;
        }

        return is_numeric($idacct) ? (int) $idacct : null;
    }
}
