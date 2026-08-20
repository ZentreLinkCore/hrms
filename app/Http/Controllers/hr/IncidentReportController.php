<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Models\IncidentReport;
use App\Models\TransLog;
use App\Queries\Incident\GetIncidentReportQuery;
use App\Queries\Incident\GetIncidentReportStatsQuery;
use App\Handlers\Incident\FileIncidentReportHandler;
use App\Handlers\Incident\UpdateIncidentReportHandler;
use App\Handlers\Incident\AssignIncidentReportHandler;
use App\Handlers\Incident\TransitionIncidentStatusHandler;
use App\Handlers\Incident\LogIncidentActionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class IncidentReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            $data = GetIncidentReportQuery::execute($request->all());
            $stats = GetIncidentReportStatsQuery::execute();

            return response()->json([
                'incidents' => $data['incidents'],
                'stats'     => $stats,
                'filter'    => $data['filter'],
            ], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function show(Request $request, $id)
    {
        try {
            $incident = IncidentReport::with(['parties', 'actions'])->find($id);

            if (!$incident) {
                return response()->json(['message' => 'Incident report not found.'], 404);
            }

            return response()->json([
                'incident' => $incident,
            ], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'                 => 'required|string|max:255',
            'category'              => 'required|string|in:Workplace Safety,Security,HR Conduct,Environmental,Data Privacy,Facilities',
            'severity'              => 'required|string|in:low,medium,high,critical',
            'idacct'                => 'nullable',
            'unit_id'               => 'nullable|integer',
            'location'              => 'nullable|string|max:255',
            'occurred_at'           => 'nullable|date|before_or_equal:now',
            'description'           => 'nullable|string|max:65535',
            'witnesses'             => 'nullable|array',
            'witnesses.*.name'      => 'required_without:witnesses.*.idacct|nullable|string|max:255',
        ]);

        try {
            $incident = FileIncidentReportHandler::execute($request->all());

            $this->log("{$this->actor()} filed incident report {$incident->ir_number}.", null, $incident, $request, 0);

            return response()->json(['message' => 'Incident report filed successfully.'], 200);
        } catch (Exception $e) {
            $code = $e->getCode();
            $status = ($code >= 400 && $code < 600) ? $code : 400;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'            => 'sometimes|required|string|max:255',
            'category'         => 'sometimes|required|string|in:Workplace Safety,Security,HR Conduct,Environmental,Data Privacy,Facilities',
            'severity'         => 'sometimes|required|string|in:low,medium,high,critical',
            'unit_id'          => 'nullable|integer',
            'location'         => 'nullable|string|max:255',
            'occurred_at'      => 'nullable|date|before_or_equal:now',
            'description'      => 'nullable|string|max:65535',
            'witnesses'        => 'nullable|array',
        ]);

        try {
            $incident = UpdateIncidentReportHandler::execute(array_merge($request->all(), ['id' => $id]));

            $this->log("{$this->actor()} updated incident report {$incident->ir_number}.", null, $incident, $request, 1);

            return response()->json(['message' => 'Incident report updated successfully.'], 200);
        } catch (Exception $e) {
            $code = $e->getCode();
            $status = ($code >= 400 && $code < 600) ? $code : 400;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    public function assign(Request $request, $id)
    {
        $request->validate([
            'idacct' => 'required',
        ]);

        try {
            $incident = AssignIncidentReportHandler::execute([
                'id'     => $id,
                'idacct' => $request->input('idacct'),
                'notes'  => $request->input('notes'),
            ]);

            $this->log("{$this->actor()} assigned incident report {$incident->ir_number}.", null, $incident, $request, 1);

            return response()->json(['message' => 'Incident assigned successfully.'], 200);
        } catch (Exception $e) {
            $code = $e->getCode();
            $status = ($code >= 400 && $code < 600) ? $code : 422;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    public function transition(Request $request, $id)
    {
        $request->validate([
            'status'     => 'required|string|in:open,investigating,resolved,closed,cancelled',
            'resolution' => 'nullable|string',
        ]);

        try {
            $incident = TransitionIncidentStatusHandler::execute([
                'id'         => $id,
                'status'     => $request->input('status'),
                'resolution' => $request->input('resolution'),
            ]);

            $this->log("{$this->actor()} updated incident report {$incident->ir_number} status to {$incident->status}.", null, $incident, $request, 1);

            return response()->json(['message' => 'Incident status updated.'], 200);
        } catch (Exception $e) {
            $code = $e->getCode();
            $status = ($code >= 400 && $code < 600) ? $code : 422;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    public function logAction(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|string|max:255',
            'notes'  => 'nullable|string',
        ]);

        try {
            $action = LogIncidentActionHandler::execute([
                'id'     => $id,
                'action' => $request->input('action'),
                'notes'  => $request->input('notes'),
            ]);

            $this->log("{$this->actor()} logged an action on incident #{$id}.", null, $action, $request, 1);

            return response()->json(['message' => 'Action logged.'], 200);
        } catch (Exception $e) {
            $code = $e->getCode();
            $status = ($code >= 400 && $code < 600) ? $code : 400;
            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    private function actor(): string
    {
        $user = Auth::user();
        return $user ? trim($user->fname . ' ' . $user->lname) : 'Unknown User';
    }

    private function log(string $description, $old, $new, Request $request, int $action): void
    {
        TransLog::logAction($description, $old, $new, 'HR Access', $request, $action);
    }
}
