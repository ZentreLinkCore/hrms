<?php

namespace App\Models;

use Carbon\Carbon;
use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ActivityorEvents extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'activity_event';

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'file',
        'created_by',
        'seened_by',
        'location',
        'organizer',
        'time_start'
    ];

    public static function getActorEvents($req = array()) {
        $search = $req['search'] ?? null;
        $start_date = $req['start_date'] ?? null;
        $end_date = $req['end_date'] ?? null;
        $entries = $req['entries'] ?? 10;

        $query = self::leftJoin('vw_accounts_details', 'activity_event.created_by', '=', 'vw_accounts_details.id')
                ->select('activity_event.id', 'activity_event.title', 'activity_event.description', 'activity_event.start_date', 'activity_event.end_date',
                        'activity_event.file', 'activity_event.created_by', 'activity_event.seened_by', 'vw_accounts_details.fullname as prepared_by',
                        'activity_event.location', 'activity_event.organizer', 'activity_event.time_start',
                        DB::raw("DATE_FORMAT(activity_event.time_start, '%l:%i %p') as formatted_time_start"))
                
                ->orderBy('activity_event.start_date', 'desc');

        if (!$start_date && !$end_date) {
            $query->whereYear('activity_event.start_date', '=', Carbon::now()->year);
        }else{
            $query->whereBetween('activity_event.start_date', [$start_date, $end_date]);
        }

        if($search) {
            $query->where(function ($q) use ($search) {
                $q->where('activity_event.title', 'like', "%{$search}%")
                  ->orWhere('activity_event.description', 'like', "%{$search}%")
                  ->orWhere('activity_event.start_date', 'like', "%{$search}%")
                  ->orWhere('activity_event.end_date', 'like', "%{$search}%")
                  ->orWhere(DB::raw("DATE_FORMAT(activity_event.time_start, '%l:%i %p')"), 'like', "%{$search}%");
            });
        }

        $actorevents = $query->paginate($entries);
        return $actorevents;
    }
}
