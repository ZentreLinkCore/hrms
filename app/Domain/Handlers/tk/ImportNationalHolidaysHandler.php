<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\Holiday;
use Illuminate\Support\Facades\DB;

class ImportNationalHolidaysHandler extends Handler
{
    public static function execute($params = [])
    {
        $year = isset($params['year']) ? (int)$params['year'] : (int)date('Y');

        $defaults = [
            ['name' => "New Year's Day", 'date' => "{$year}-01-01", 'idtype' => 1, 'rate' => 200.0, 'details' => 'National regular holiday'],
            ['name' => "Chinese New Year", 'date' => "{$year}-02-12", 'idtype' => 2, 'rate' => 130.0, 'details' => 'National special holiday'],
            ['name' => "Good Friday", 'date' => "{$year}-04-02", 'idtype' => 1, 'rate' => 200.0, 'details' => 'National regular holiday'],
            ['name' => "Labor Day", 'date' => "{$year}-05-01", 'idtype' => 1, 'rate' => 200.0, 'details' => 'National regular holiday'],
            ['name' => "Independence Day", 'date' => "{$year}-06-12", 'idtype' => 1, 'rate' => 200.0, 'details' => 'National regular holiday'],
            ['name' => "Ninoy Aquino Day", 'date' => "{$year}-08-21", 'idtype' => 2, 'rate' => 130.0, 'details' => 'National special holiday'],
            ['name' => "All Saints' Day", 'date' => "{$year}-11-01", 'idtype' => 2, 'rate' => 130.0, 'details' => 'National special holiday'],
            ['name' => "Christmas Day", 'date' => "{$year}-12-25", 'idtype' => 1, 'rate' => 200.0, 'details' => 'National regular holiday'],
        ];

        return DB::transaction(function () use ($defaults) {
            $addedCount = 0;

            foreach ($defaults as $item) {
                $exists = Holiday::where('name', $item['name'])
                    ->where('date', $item['date'])
                    ->exists();

                if (!$exists) {
                    Holiday::create($item);
                    $addedCount++;
                }
            }

            return [
                'success' => true,
                'added' => $addedCount,
                'message' => "Successfully imported {$addedCount} standard holidays."
            ];
        });
    }
}
