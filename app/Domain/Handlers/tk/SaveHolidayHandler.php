<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\Holiday;
use Illuminate\Support\Facades\DB;

class SaveHolidayHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'] ?? null;
        $name = $params['name'];
        $date = $params['date'];
        $type = $params['type'];
        $rate = $params['rate'];
        $description = $params['description'] ?? '';

        $idtype = Holiday::getTypeId($type);

        return DB::transaction(function () use ($id, $name, $date, $idtype, $rate, $description) {
            if ($id) {
                $cleanId = (int)str_replace('HOL-', '', $id);
                $holiday = Holiday::findOrFail($cleanId);
            } else {
                $holiday = new Holiday();
            }

            $holiday->name = $name;
            $holiday->date = $date;
            $holiday->idtype = $idtype;
            $holiday->rate = $rate;
            $holiday->details = $description;
            $holiday->save();

            return [
                'success' => true,
                'data' => [
                    'id' => 'HOL-' . str_pad($holiday->id, 3, '0', STR_PAD_LEFT),
                    'db_id' => $holiday->id,
                    'name' => $holiday->name,
                    'date' => $holiday->date ? $holiday->date->format('Y-m-d') : null,
                    'type' => Holiday::getTypeString($holiday->idtype),
                    'rate' => (float)$holiday->rate,
                    'description' => $holiday->details ?? '',
                ]
            ];
        });
    }
}
