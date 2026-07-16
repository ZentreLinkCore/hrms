<?php

namespace App\Domain\Handlers\hr;

use App\Domain\Handlers\Handler;
use App\Models\EmployeeSeparation;
use App\Models\EmployeeClearance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SignClearanceHandler extends Handler
{
    /**
     * Sign off one clearance area (Cleared / With Accountability / Pending reset),
     * then re-derive the separation status:
     *   - every area non-Pending          -> 'Cleared'
     *   - at least one area signed         -> 'For Clearance'
     * (Approved/Endorsed/Completed are left untouched.)
     *
     * @param array $params { id (separation id), area, status, amount, accountability, cleared_by, remarks }
     */
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $separation = EmployeeSeparation::with('clearance')->findOrFail($params['id']);

            $status = $params['status'] ?? 'Pending';
            $isPending = $status === 'Pending';

            EmployeeClearance::where('id_separation', $separation->id)
                ->where('area', $params['area'])
                ->update([
                    'status'         => $status,
                    'amount'         => $status === 'With Accountability' ? ($params['amount'] ?? 0) : 0,
                    'accountability' => $status === 'With Accountability' ? ($params['accountability'] ?? null) : null,
                    'cleared_by'     => $isPending ? null : ($params['cleared_by'] ?? null), // departmental signatory
                    'signed_by'      => $isPending ? null : Auth::id(),                       // HR encoder
                    'signed_date'    => $isPending ? null : now()->toDateString(),
                    'remarks'        => $params['remarks'] ?? null,
                ]);

            // Re-derive separation status from the fresh clearance rows.
            $rows = EmployeeClearance::where('id_separation', $separation->id)->get();
            $signed = $rows->where('status', '!=', 'Pending')->count();

            if (in_array($separation->status, ['Approved', 'For Clearance', 'Cleared'], true)) {
                if ($rows->count() > 0 && $signed === $rows->count()) {
                    $separation->update(['status' => 'Cleared']);
                } elseif ($signed > 0) {
                    $separation->update(['status' => 'For Clearance']);
                }
            }

            return $separation->fresh('clearance');
        });
    }
}
