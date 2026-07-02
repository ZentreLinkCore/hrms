<?php

namespace App\Domain\Queries\tk;

use App\Domain\Queries\Query;
use App\Models\Holiday;

class GetHolidaysQuery extends Query
{
    public static function execute($params = [])
    {
        $query = Holiday::leftJoin('holiday_type', 'holidays.idtype', '=', 'holiday_type.id')
            ->select('holidays.*', 'holiday_type.type as type_name');

        if (!empty($params['year'])) {
            $year = (int)$params['year'];
            $query->whereYear('holidays.date', $year);
        }

        if (!empty($params['search'])) {
            $search = strtolower($params['search']);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(holidays.name) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(holidays.details) LIKE ?', ["%{$search}%"]);
            });
        }

        if (!empty($params['type']) && $params['type'] !== 'All') {
            $idtype = Holiday::getTypeId($params['type']);
            $query->where('holidays.idtype', $idtype);
        }

        $holidays = $query->orderBy('holidays.date', 'asc')->get();

        return $holidays->map(function ($holiday) {
            return [
                'id' => 'HOL-' . str_pad($holiday->id, 3, '0', STR_PAD_LEFT),
                'db_id' => $holiday->id,
                'name' => $holiday->name,
                'date' => $holiday->date ? $holiday->date->format('Y-m-d') : null,
                'type' => Holiday::getTypeString($holiday->idtype),
                'rate' => (float)$holiday->rate,
                'description' => $holiday->details ?? '',
            ];
        });
    }
}
