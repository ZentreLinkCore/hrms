<?php

namespace App\Queries\MasterFileReport;

use App\Queries\Query;
use App\Models\EmployeeMasterlist;
use Illuminate\Support\Facades\DB;

/**
 * GetMasterFileReportQuery
 *
 * Centralised read-only query for all six Masterfile Report endpoints.
 * Reuses the EmployeeMasterlist model (which maps to `vw_accounts_details`)
 * and its existing joins. Each report delegates here, passing only the
 * columns it needs so the SELECT is always minimal.
 *
 * SubHRMS conventions applied:
 *   - No DB-level foreign keys — index only; integrity in Query layer.
 *   - status column: 1 = Active, 3 = Resigned/Inactive.
 *   - No API Resources — callers return response()->json() directly.
 */
class GetMasterFileReportQuery extends Query
{
    /**
     * Common base query with all required joins and shared parameters.
     * Returns an un-executed Builder so each report can SELECT only what it needs.
     *
     * @param array $params  ['sort' => 'ASC|DESC|', 'search' => string, 'entries' => int]
     * @param int|null $status  1 = active employees, 3 = resigned; null = no status filter.
     */
    private static function baseQuery(array $params, ?int $status = 1)
    {
        $sort = strtolower($params['sort'] ?? 'asc');
        if (!in_array($sort, ['asc', 'desc'])) {
            $sort = 'asc';
        }

        $query = EmployeeMasterlist::query()
            ->leftJoin('joblvl', 'vw_accounts_details.idlvl', '=', 'joblvl.id')
            ->leftJoin('units', 'vw_accounts_details.unit_id', '=', 'units.id')
            ->leftJoin('positions', 'vw_accounts_details.pos_id', '=', 'positions.id')
            ->leftJoin('vw_accounts_details as head_acc', 'units.idhead', '=', 'head_acc.id')
            ->where('vw_accounts_details.id', '!=', 1)
            ->orderBy('vw_accounts_details.fullname', $sort);

        if ($status !== null) {
            $query->where('vw_accounts_details.status', $status);
        }

        return $query;
    }

    /**
     * Apply search across a specific list of searchable columns.
     * Avoids the anti-pattern of looping over all SELECT aliases;
     * each report passes its relevant columns explicitly.
     */
    private static function applySearch($query, ?string $search, array $searchColumns): void
    {
        if (!$search) {
            return;
        }

        $query->where(function ($q) use ($search, $searchColumns) {
            foreach ($searchColumns as $col) {
                $q->orWhere($col, 'like', "%{$search}%");
            }
        });
    }

    /**
     * Hired Dates Report — active employees with onboarding date.
     *
     * Response key: `hiredate`
     */
    public static function getHireDate(array $params = [])
    {
        $entries = (int) ($params['entries'] ?? 10);
        $query = self::baseQuery($params, 1)
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'joblvl.type as joblvl',
                'units.name as unit',
                'positions.name as position',
                'vw_accounts_details.hire_date'
            );

        self::applySearch($query, $params['search'] ?? null, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'units.name',
            'positions.name',
            'joblvl.type',
            'vw_accounts_details.hire_date',
        ]);

        return $query->paginate($entries);
    }

    /**
     * Birthday Report — active employees with birth dates.
     *
     * Response key: `birthdate`
     */
    public static function getBirthDate(array $params = [])
    {
        $entries = (int) ($params['entries'] ?? 10);
        $query = self::baseQuery($params, 1)
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'vw_accounts_details.gender',
                'joblvl.type as joblvl',
                'units.name as unit',
                'positions.name as position',
                'vw_accounts_details.bdate'
            );

        self::applySearch($query, $params['search'] ?? null, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'vw_accounts_details.gender',
            'units.name',
            'positions.name',
            'vw_accounts_details.bdate',
        ]);

        return $query->paginate($entries);
    }

    /**
     * Contacts Report — active employees with address, phone, email.
     *
     * Response key: `contacts`
     */
    public static function getContacts(array $params = [])
    {
        $entries = (int) ($params['entries'] ?? 10);
        $query = self::baseQuery($params, 1)
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'units.name as unit',
                'positions.name as position',
                'vw_accounts_details.contact_number',
                'vw_accounts_details.email',
                'vw_accounts_details.address'
            );

        self::applySearch($query, $params['search'] ?? null, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'units.name',
            'vw_accounts_details.contact_number',
            'vw_accounts_details.email',
            'vw_accounts_details.address',
        ]);

        return $query->paginate($entries);
    }

    /**
     * Classifications / Business Units Report — org hierarchy with direct superior.
     *
     * Response key: `classification`
     */
    public static function getClassifications(array $params = [])
    {
        $entries = (int) ($params['entries'] ?? 10);
        $query = self::baseQuery($params, 1)
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'joblvl.type as joblvl',
                'units.name as unit',
                'positions.name as position',
                'head_acc.fullname as head_name'
            );

        self::applySearch($query, $params['search'] ?? null, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'joblvl.type',
            'units.name',
            'positions.name',
            'head_acc.fullname',
        ]);

        return $query->paginate($entries);
    }

    /**
     * Compensation & Benefits Report — salary, hire/regular dates, and
     * all statutory government registration numbers (SSS, PhilHealth, HDMF, TIN, Bank).
     *
     * Response key: `compbenefits`
     */
    public static function getCompensationBenefits(array $params = [])
    {
        $entries = (int) ($params['entries'] ?? 10);
        $query = self::baseQuery($params, 1)
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'joblvl.type as joblvl',
                'units.name as unit',
                'positions.name as position',
                'vw_accounts_details.hire_date',
                'vw_accounts_details.regular_date',
                'vw_accounts_details.salary',
                // Statutory government IDs — monospace display in frontend (Rule 33)
                'vw_accounts_details.sss_no',
                'vw_accounts_details.philhealth_no',
                'vw_accounts_details.hdmf_no',
                'vw_accounts_details.tin_no',
                'vw_accounts_details.bank_acc_no'
            );

        self::applySearch($query, $params['search'] ?? null, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'units.name',
            'positions.name',
            'vw_accounts_details.sss_no',
            'vw_accounts_details.philhealth_no',
            'vw_accounts_details.hdmf_no',
            'vw_accounts_details.tin_no',
            'vw_accounts_details.bank_acc_no',
        ]);

        return $query->paginate($entries);
    }

    /**
     * Resigned Employees Report — separated employees (status = 3).
     * Includes tenure calculation from hire_date to separation_date.
     *
     * Response key: `resignee`
     */
    public static function getResignedEmployees(array $params = [])
    {
        $entries = (int) ($params['entries'] ?? 10);
        $query = self::baseQuery($params, 3)  // status 3 = resigned/inactive
            ->select(
                'vw_accounts_details.id',
                'vw_accounts_details.empid',
                'vw_accounts_details.fullname',
                'units.name as unit',
                'positions.name as position',
                'vw_accounts_details.hire_date',
                'vw_accounts_details.separation_date',
                'vw_accounts_details.years_of_service',
                DB::raw("IF(vw_accounts_details.status = 3, 'Resigned', 'Inactive') as status_name")
            );

        self::applySearch($query, $params['search'] ?? null, [
            'vw_accounts_details.empid',
            'vw_accounts_details.fullname',
            'units.name',
            'positions.name',
            'vw_accounts_details.hire_date',
            'vw_accounts_details.separation_date',
        ]);

        return $query->paginate($entries);
    }
}
