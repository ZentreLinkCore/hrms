<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Queries\EmploymentRecord\GetEmploymentRecordQuery;
use Exception;
use Illuminate\Http\Request;

class DisciplinaryActionController extends Controller
{
    public function index(Request $request)
    {
        try {
            $disciplinary = GetEmploymentRecordQuery::getDisciplinaryActions($request->all());

            return response()->json([
                'disciplinary' => $disciplinary
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function store(Request $request)
    {
        try {
            $idacct = (int) $request->input('idacct');
            $action = \App\Models\DisciplinaryActionModel::create([
                'idacct' => $idacct,
                'discip_action' => $request->input('discip_action'),
                'penalty' => $request->input('penalty'),
                'sdate' => $request->input('sdate'),
                'edate' => $request->input('edate'),
            ]);

            \App\Actions\Notifications\CreateNotificationAction::execute(
                $idacct,
                'hr.disciplinary_action',
                'hr_lifecycle',
                'Formal Disciplinary Notice',
                "A formal disciplinary notice ({$action->discip_action}) has been issued regarding your record.",
                [
                    'priority' => 'critical',
                    'resource_type' => 'disciplinary_action',
                    'resource_id' => $action->id ?? null,
                    'is_actionable' => true,
                    'is_mandatory' => true,
                ]
            );

            return response()->json([
                'success' => true,
                'disciplinary' => $action
            ], 201);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}