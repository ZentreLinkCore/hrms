<?php

namespace App\Domain\Handlers\SalaryHistory;

use App\Models\AccountJob;
use App\Models\SalaryHistory;
use App\Models\SalaryUpdateType;
use App\Models\AccountDetailVW;
use App\Domain\Handlers\Handler;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;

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
            $authUser = auth()->user();

            if (!$authUser || !Hash::check($req['password'] ?? '', $authUser->password)) {
                return [
                    'message' => 'Incorrect password. Please try again.',
                    'status'  => 422
                ];
            }
        }

        $salaryHistory = self::getSalaryHistory(['idacct' => $idacct]);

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
        $search = $req['search'] ?? null;

        $salaryHistory = SalaryHistory::where('idacct', $req['idacct'])
            ->orderByDesc('id')
            ->paginate(3);

        if ($salaryHistory->isEmpty()) {
            $salaryHistory = AccountDetailVW::select('salary as amount', 'hire_date as effective_date', 'status')
                ->where('id', $req['idacct'])
                ->paginate(3);
        }

        $statusLabels = [
            0 => 'Old',
            1 => 'Current',
            2 => 'Pending',
        ];

        $data = $salaryHistory->map(function ($record) use ($statusLabels) {
            return [
                'amount'         => number_format((float) $record->amount, 2, '.', ','),
                'effective_date' => date('F j, Y', strtotime($record->effective_date)),
                'stat_str'       => $statusLabels[$record->status] ?? 'Unknown',
                'status'         => $record->status,
                'type_name'      => $record->updateType?->name ?? 'Initial',
            ];
        })->toArray();

        if ($search !== null) {
            $data = array_values(array_filter($data, function ($item) use ($search) {
                return stripos($item['stat_str'], $search) !== false
                    || stripos($item['effective_date'], $search) !== false
                    || stripos(str_replace(',', '', $item['amount']), $search) !== false
                    || stripos((string) $item['status'], $search) !== false;
            }));
        }

        return collect([
            'current_page' => $salaryHistory->currentPage(),
            'data' => $data,
            'first_page_url' => $salaryHistory->url(1),
            'from' => $salaryHistory->firstItem(),
            'last_page' => $salaryHistory->lastPage(),
            'last_page_url' => $salaryHistory->url($salaryHistory->lastPage()),
            'next_page_url' => $salaryHistory->nextPageUrl(),
            'per_page' => $salaryHistory->perPage(),
            'prev_page_url' => $salaryHistory->previousPageUrl(),
            'to' => $salaryHistory->lastItem(),
            'total' => $salaryHistory->total(),
        ]);
    }

    public static function saveSalaryHistory(array $req): array
    {
        $idacct = $req['idacct'] ?? null;
        if (!$idacct && !empty($req['empid'])) {
            $acct = AccountDetailVW::where('empid', $req['empid'])->first();
            $idacct = $acct?->id ?? null;
        }

        if (!$idacct) {
            return ['message' => 'Employee not found.', 'status' => 404];
        }

        if (empty($req['amount']) || empty($req['effective_date'])) {
            return ['message' => 'Amount and effective date are required.', 'status' => 422];
        }

        // Determine status based on effective date:
        // 1 = Current (today or past), 2 = Pending (future)
        $effectiveDate = Carbon::parse($req['effective_date']);
        $isImmediate = $effectiveDate->lte(now()->startOfDay());
        $newStatus = $isImmediate ? 1 : 2;

        // Resolve update type
        $updateTypeId = null;
        if (!empty($req['type_name'])) {
            $type = SalaryUpdateType::where('name', $req['type_name'])->first();
            $updateTypeId = $type?->id;
        }

        DB::transaction(function () use ($idacct, $req, $updateTypeId, $newStatus, $isImmediate) {
            if ($isImmediate) {
                // Mark the previous current record as old
                SalaryHistory::where('idacct', $idacct)
                    ->where('status', 1)
                    ->update(['status' => 0]);
            }

            // Insert new salary history record
            SalaryHistory::create([
                'idacct'         => $idacct,
                'amount'         => $req['amount'],
                'effective_date' => $req['effective_date'],
                'status'         => $newStatus,
                'update_type_id' => $updateTypeId,
            ]);

            // Only update account_jobs immediately if effective date is now/past
            // Future (Pending) records are activated by the cron on their effective date
            if ($isImmediate) {
                AccountJob::where('idacct', $idacct)
                    ->update(['salary' => $req['amount']]);
            }
        });

        $statusLabel = $isImmediate ? 'Current' : 'Pending';

        return [
            'message' => "Salary history saved as {$statusLabel}.",
            'status'  => 200
        ];
    }
}
