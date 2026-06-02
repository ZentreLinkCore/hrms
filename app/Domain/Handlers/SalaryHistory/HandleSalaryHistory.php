<?php

namespace App\Domain\Handlers\SalaryHistory;

use App\Domain\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\AccountJob;
use App\Models\SalaryHistory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HandleSalaryHistory extends Handler
{
    public static function showSalary(array $req): array
    {
        // Resolve account ID from either empid or idacct
        $idacct = $req['idacct'] ?? null;
        if (!$idacct && !empty($req['empid'])) {
            $acct = AccountDetailVW::where('empid', $req['empid'])->first();
            $idacct = $acct?->id ?? null;
        }

        if (!$idacct) {
            return [
                'message' => 'Employee not found.',
                'status'  => 404
            ];
        }

        $account = AccountJob::select('salary', 'hdate')
            ->where('idacct', $idacct)
            ->first();

        if (empty($account['salary'])) {
            return [
                'message' => 'Salary information is not available for this account.',
                'status'  => 422
            ];
        }

        // Verify password against the authenticated user's stored hash
        if (empty($req['type'])) {
            $authUser = Auth::user();

            if (!$authUser || !Hash::check($req['password'] ?? '', $authUser->password)) {
                return [
                    'message' => 'Incorrect password. Please try again.',
                    'status'  => 422
                ];
            }
        }

        $salaryHistory = self::getSalaryHistory([
            'idacct' => $idacct,
            'search' => $req['search'] ?? '',
            'status' => $req['salary_status'] ?? '',
            'page'   => $req['page'] ?? 1,
        ]);

        $effectiveDate = collect($salaryHistory['data'])
            ->firstWhere('status', 1)['effective_date'] ?? $account['hdate'];

        return [
            'salary_history' => $salaryHistory,
            'salary'         => '₱' . number_format((float) $account['salary'], 2, '.', ','),
            'effective_date' => date('F j, Y', strtotime($effectiveDate)),
            'message'        => 'Access granted.',
            'status'         => 200
        ];
    }

    public static function getSalaryHistory(array $req): Collection
    {
        $search  = trim($req['search'] ?? '');
        $status  = ($req['status'] ?? '') !== '' ? (int) $req['status'] : null;
        $page    = max(1, (int) ($req['page'] ?? 1));
        $perPage = 3;

        $statusLabels = [
            0 => 'Past',
            1 => 'Current',
            2 => 'Pending',
        ];

        // Apply status filter at the DB level so pagination totals are accurate.
        // Order by effective_date DESC so the newest salary appears first;
        // use id DESC as tiebreaker for same-date entries.
        $query = SalaryHistory::with('adjustmentType')
            ->where('idacct', $req['idacct'])
            ->orderByDesc('effective_date')
            ->orderByDesc('id');

        if ($status !== null) {
            $query->where('status', $status);
        }

        $allRecords = $query->get();

        // Fallback: when the employee has no SalaryHistory rows and no active
        // filter/search is applied, show the base salary from AccountDetailVW.
        if ($allRecords->isEmpty() && $status === null && $search === '') {
            $allRecords = AccountDetailVW::select('salary as amount', 'hire_date as effective_date', 'status')
                ->where('id', $req['idacct'])
                ->orderByDesc('hire_date')
                ->get();
        }

        // Map to formatted array so search can match human-readable values.
        $mapped = $allRecords->map(function ($record) use ($statusLabels) {
            return [
                'amount'         => number_format((float) $record->amount, 2, '.', ','),
                'effective_date' => date('F j, Y', strtotime($record->effective_date)),
                'stat_str'       => $statusLabels[$record->status] ?? 'Unknown',
                'status'         => $record->status,
                'type_name'      => $record->adjustmentType?->name ?? 'Initial',
            ];
        })->values()->toArray();

        // Apply search on the fully-formatted dataset.
        if ($search !== '') {
            $mapped = array_values(array_filter($mapped, function ($item) use ($search) {
                return stripos($item['stat_str'], $search) !== false
                    || stripos($item['effective_date'], $search) !== false
                    || stripos(str_replace(',', '', $item['amount']), $search) !== false
                    || stripos($item['type_name'] ?? '', $search) !== false;
            }));
        }

        // Manual pagination over the filtered set.
        $total    = count($mapped);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page     = min($page, $lastPage);
        $offset   = ($page - 1) * $perPage;
        $items    = array_slice($mapped, $offset, $perPage);
        $from     = $total > 0 ? $offset + 1 : 0;
        $to       = $total > 0 ? min($offset + $perPage, $total) : 0;

        return collect([
            'current_page' => $page,
            'data'         => $items,
            'from'         => $from,
            'last_page'    => $lastPage,
            'per_page'     => $perPage,
            'to'           => $to,
            'total'        => $total,
        ]);
    }
}
