<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\Shift;
use App\Models\AccountJob;

class GetShiftsQuery extends Query
{
    public static function execute($params = [])
    {
        $query = Shift::query();

        // Apply search filter (code or type name)
        if (!empty($params['search'])) {
            $search = strtolower($params['search']);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(code) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(type) LIKE ?', ["%{$search}%"]);
            });
        }

        // Apply status filter
        if (!empty($params['status']) && $params['status'] !== 'All') {
            $statusVal = strtolower($params['status']) === 'active' ? 1 : 0;
            $query->where('status', $statusVal);
        }

        // Apply time band filter (Day, Evening, Night, Rest)
        if (!empty($params['timeBand']) && $params['timeBand'] !== 'All') {
            $timeBand = $params['timeBand'];
            if ($timeBand === 'Night') {
                $query->where(function ($q) {
                    $q->where('is_night_shift', true)->orWhere('color', 'indigo');
                });
            } else if ($timeBand === 'Evening') {
                $query->where('color', 'blue');
            } else if ($timeBand === 'Rest') {
                $query->where(function ($q) {
                    $q->where('color', 'slate')->orWhereRaw('LOWER(type) LIKE ?', ['%rest%']);
                });
            } else if ($timeBand === 'Day') {
                $query->where('is_night_shift', false)
                      ->where('color', '!=', 'blue')
                      ->where('color', '!=', 'indigo')
                      ->where('color', '!=', 'slate')
                      ->whereRaw('LOWER(type) NOT LIKE ?', ['%rest%']);
            }
        }

        $perPage = isset($params['perPage']) ? (int)$params['perPage'] : 10;
        $paginated = $query->orderBy('id', 'desc')->paginate($perPage);

        // Pre-count employee assignments per shift
        $assignments = AccountJob::select('wshift', \DB::raw('count(*) as total'))
            ->whereNotNull('wshift')
            ->groupBy('wshift')
            ->pluck('total', 'wshift')
            ->toArray();

        $data = collect($paginated->items())->map(function ($shift) use ($assignments) {
            $breakMinutes = $shift->break_minutes;
            if (!$breakMinutes && $shift->breakin && $shift->breakout) {
                // Calculate from break times
                $start = strtotime($shift->breakin);
                $end = strtotime($shift->breakout);
                $breakMinutes = (int)round(abs($end - $start) / 60);
            }

            return [
                'id' => 'SH-' . str_pad($shift->id, 3, '0', STR_PAD_LEFT),
                'db_id' => $shift->id,
                'code' => $shift->code ?? strtoupper(substr($shift->type, 0, 4)),
                'name' => $shift->type,
                'startTime' => $shift->stime ? substr($shift->stime, 0, 5) : '00:00',
                'endTime' => $shift->ftime ? substr($shift->ftime, 0, 5) : '00:00',
                'regularHours' => (float)$shift->reghrs,
                'breakStart' => $shift->breakin ? substr($shift->breakin, 0, 5) : '00:00',
                'breakEnd' => $shift->breakout ? substr($shift->breakout, 0, 5) : '00:00',
                'breakMinutes' => (int)$breakMinutes,
                'color' => $shift->color ?? 'emerald',
                'isNightShift' => (bool)$shift->is_night_shift,
                'status' => $shift->status === 1 ? 'active' : 'inactive',
                'assignedEmployees' => $assignments[$shift->id] ?? 0,
                'updatedAt' => $shift->updated_at ? $shift->updated_at->toIso8601String() : now()->toIso8601String(),
            ];
        });

        return [
            'success' => true,
            'data' => $data,
            'pagination' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'total' => $paginated->total(),
                'per_page' => $paginated->perPage(),
                'from' => $paginated->firstItem() ?? 0,
                'to' => $paginated->lastItem() ?? 0,
            ]
        ];
    }
}
