<?php

namespace App\Domain\Services\Timesheet;

use App\Domain\Services\Service;
use App\Models\Timesheet;

class TimesheetLogsService extends Service
{
    public static function getTimeLogs($idacct) {
        $timesheet = Timesheet::where('idacct', $idacct)->get();

        $today = [];
        foreach ($timesheet as $record) {
            if (!empty($record['timein'])) {
                $today[] = [
                    'date' => $record['date'],
                    'title' => 'Time In: '.date('h:i A', strtotime($record['timein']))
                ];
            }
            
            if (!empty($record['timeout'])) {
                $today[] = [
                    'date' => $record['date'],
                    'title' => 'Time Out: '.date('h:i A', strtotime($record['timeout']))
                ];
            }
        }
        
        return $today;
    }

    public static function checkTimeLogs($date, $idacct, $type = null) {
        $timelogs = Timesheet::select(
                'timesheet.idacct',
                'timesheet.day',
                'timesheet.date',
                'timesheet.date_in',
                'timesheet.date_out',
                'timesheet.timein',
                'timesheet.timeout',
                'shift.stime',
                'shift.ftime',
                'shift.break',
                'shift.reghrs'
            )
            ->leftJoin('shift', 'timesheet.idshift', '=', 'shift.id')
            ->where('timesheet.idacct', $idacct)->where('timesheet.date', $date)
            ->first();
        
        if($timelogs){

            if($type === 'aa'){
                $logs['timelogs'] = !empty($timelogs['timein']) && !empty($timelogs['timeout']) ? true : false;
            }

            if($type === 'ot'){
                $logs['timelogs'] = empty($timelogs['timein']) || empty($timelogs['timeout']) ? true : false;
                
                if((isset($timelogs['timeout']) && $timelogs['timeout'])){
                    $plannedTime = strtotime($timelogs['timeout']);
                    $actualTime = strtotime($timelogs['ftime']);
                    
                    $overtimeSeconds = $plannedTime - $actualTime;
                    $overtimeHours = (int)($overtimeSeconds / 3600);
                    
                    if($overtimeHours == 0){
                        $logs['plahrs'] = true;
                    }else{
                        $logs['plahrs'] = false;
                    }
                };

            }
            
            $logsdata = array(
                'logs' =>  $logs ?? [],
                'timelogs' => $timelogs
            );
        }
        
        return $logsdata ?? [];
    }
}
