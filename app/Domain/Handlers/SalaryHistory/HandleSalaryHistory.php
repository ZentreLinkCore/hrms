<?php

namespace App\Domain\Handlers\SalaryHistory;

use App\Models\AccountJob;
use App\Models\SalaryHistory;
use App\Models\AccountDetailVW;
use App\Domain\Handlers\Handler;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;

class HandleSalaryHistory extends Handler
{
    public static function showSalary(array $req): array
    {
        $account = AccountJob::select('salary', 'hdate')
            ->where('idacct', $req['idacct'])
            ->first();

        if (empty($account['salary'])) {
            return [
                'message' => 'Salary information is not available for this account.',
                'status' => 422
            ];
        }

        $defaultPasswordHash = Hash::make('admin123');
        $isUnauthorized = isset($account['salary']) 
            && empty($req['type']) 
            && !Hash::check($req['password'], $defaultPasswordHash);

        if ($isUnauthorized) {
            return [
                'message' => 'Unauthorized access. Please provide the correct password to view salary details.',
                'status' => 422
            ];
        }

        $salaryHistory = self::getSalaryHistory($req);

        $effectiveDate = collect($salaryHistory['data'])
            ->firstWhere('status', 1)['effective_date'] ?? $account['hdate'];

        return [
            'salary_history' => $salaryHistory,
            'salary' => number_format((float) $account['salary'], 2, '.', ','),
            'effective_date' => date('F j, Y', strtotime($effectiveDate)),
            'message' => 'Access granted.',
            'status' => 200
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
                'amount' => number_format((float) $record->amount, 2, '.', ','),
                'effective_date' => date('F j, Y', strtotime($record->effective_date)),
                'stat_str' => $statusLabels[$record->status] ?? 'Unknown',
                'status' => $record->status,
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
}
