<?php

namespace App\Queries\Employee;

use App\Queries\Query;
use App\Models\EmployeeBenefitClaim;
use Illuminate\Support\Facades\Auth;

class GetBenefitClaimsQuery extends Query
{
    /**
     * Fetch paginated benefit/reimbursement claims for the authenticated employee.
     *
     * @param array $params  Keys: idacct, entries (per page), status (filter), search
     * @return array
     */
    public static function execute($params = [])
    {
        $userId  = $params['idacct'] ?? Auth::id();
        $entries = (int) ($params['entries'] ?? 10);
        $status  = $params['status'] ?? null;   // null = all statuses
        $search  = $params['search'] ?? null;

        $query = EmployeeBenefitClaim::query()
            ->where('idacct', $userId)
            ->orderBy('date_filed', 'desc')
            ->orderBy('id', 'desc');

        if ($status !== null && $status !== '') {
            $query->where('status', (int) $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('claim_type', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $paginated = $query->paginate($entries);

        // Map rows to the same shape as the Gate-1 hard-coded stubs
        $mapped = collect($paginated->items())->map(fn($c) => [
            'id'         => 'CLM-' . date('Y', strtotime($c->created_at)) . '-' . sprintf('%04d', $c->id),
            'db_id'      => $c->id,
            'claim_type' => $c->claim_type,
            'amount'     => (float) $c->amount,
            'date_filed' => $c->date_filed ? $c->date_filed->format('Y-m-d') : null,
            'description'=> $c->description,
            'status'     => (int) $c->status,
            'receipt'    => $c->attachment_path,
        ])->values()->toArray();

        return [
            'success' => true,
            'data'    => $mapped,
            'meta'    => [
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
            ],
        ];
    }
}
