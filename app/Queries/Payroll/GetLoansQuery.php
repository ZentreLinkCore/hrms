<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\PayrollLoan;
use Illuminate\Support\Facades\DB;

class GetLoansQuery extends Query
{
    /**
     * Paginated employee loan list with employee details and loan type resolved.
     *
     * Filters:
     *   - search      : string — searches empid, fullname (concat fname+lname), or reference_no
     *   - idloantype  : int    — filter by loan type
     *   - status      : string — active | paid | suspended
     *   - per_page    : int    — items per page (default 10)
     *   - page        : int    — current page
     *
     * @param array $params
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public static function execute($params = [])
    {
        $search     = $params['search']     ?? null;
        $idloantype = $params['idloantype'] ?? null;
        $status     = $params['status']     ?? null;
        $perPage    = (int)($params['per_page'] ?? $params['entries'] ?? 10);

        $query = PayrollLoan::query()
            ->with(['loanType:id,code,desc,priority', 'account:id,empid,fname,lname'])
            ->leftJoin('accounts', 'accounts.id', '=', 'payroll_loan.idacct')
            ->leftJoin('loantype', 'loantype.id', '=', 'payroll_loan.idloantype')
            ->select([
                'payroll_loan.*',
                'accounts.empid',
                'accounts.fname',
                'accounts.lname',
                'loantype.desc as loan_type_name',
                'loantype.code as loan_type_code',
                'loantype.priority as loan_type_priority',
            ])
            // Count paid schedule rows as paid_terms
            ->selectSub(
                DB::table('payroll_loan_schedule')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('payroll_loan_schedule.idloan', 'payroll_loan.id')
                    ->where('payroll_loan_schedule.paid', 1),
                'paid_terms'
            )
            ->orderBy('accounts.fname', 'asc')
            ->orderBy('accounts.lname', 'asc');

        // ── Filters ────────────────────────────────────────────────────────
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('accounts.empid', 'like', "%{$search}%")
                  ->orWhereRaw("CONCAT(accounts.fname, ' ', accounts.lname) LIKE ?", ["%{$search}%"])
                  ->orWhere('payroll_loan.reference_no', 'like', "%{$search}%");
            });
        }

        if (!empty($idloantype)) {
            $query->where('payroll_loan.idloantype', $idloantype);
        }

        if (!empty($status)) {
            $query->where('payroll_loan.status', $status);
        }

        $paginated = $query->paginate($perPage);

        // ── Shape the response to match the Gate-1 frontend contract ───────
        $paginated->getCollection()->transform(function ($loan) {
            return [
                'id'            => $loan->id,
                'idacct'        => $loan->idacct,
                'idloantype'    => $loan->idloantype,
                'reference_no'  => $loan->reference_no,
                'principal'     => (float)$loan->principal,
                'term_count'    => (int)$loan->term_count,
                'amort_amount'  => (float)$loan->amort_amount,
                'balance'       => (float)$loan->balance,
                'start_period'  => $loan->start_period,
                'status'        => $loan->status,
                'remarks'       => $loan->remarks,
                'created_by'    => $loan->created_by,
                'created_at'    => $loan->created_at,
                'paid_terms'    => (int)$loan->paid_terms,
                'employee'      => [
                    'empid'    => $loan->empid,
                    'fullname' => trim("{$loan->fname} {$loan->lname}"),
                ],
                'loan_type'     => [
                    'id'       => $loan->idloantype,
                    'name'     => $loan->loan_type_name,
                    'code'     => $loan->loan_type_code,
                    'priority' => $loan->loan_type_priority,
                ],
            ];
        });

        return $paginated;
    }
}
