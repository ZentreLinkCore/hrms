<?php

namespace App\Queries\Employee;

use App\Queries\Query;
use App\Handlers\SchoolBackground\HandleSchoolBackground;
use App\Handlers\WorkExperience\HandleWorkExperience;
use App\Models\TrainingModel;
use App\Models\ExamsTakenModel;
use App\Models\Awards;
use App\Models\ChangeRequest;
use Illuminate\Http\Request;

class GetEmployeeBackgroundTableQuery extends Query
{
    public static function execute($params = [])
    {
        $request = new Request($params);
        $dataTable = [];

        switch ($request->type) {
            case 'educational_background':
                $dataTable = HandleSchoolBackground::education($request);
                break;
            case 'employment_history':
                $dataTable = HandleWorkExperience::experience($request);
                break;
            case 'trainings_taken':
                $dataTable = TrainingModel::trainingsTaken($request);
                break;
            case 'exams_taken':
                $dataTable = ExamsTakenModel::exams($request);
                break;
            case 'awards':
                $dataTable = Awards::empAward($request);
                break;
            case 'change_req':
                $dataTable = ChangeRequest::changeRequest($request);
                break;
            default:
                $dataTable = [];
                break;
        }

        return ['dataTable' => $dataTable];
    }
}
