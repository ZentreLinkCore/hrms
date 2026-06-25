<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\IncidentReport;
use App\Models\AccountDetailVW;
use App\Domain\Queries\hr\GetIncidentReportQuery;

class IncidentReportController extends Controller
{
    public function index(Request $request)
    {
        $results = GetIncidentReportQuery::execute($request->all());
        
        $stats = [
            'total' => IncidentReport::count(),
            'open' => IncidentReport::where('status', 'open')->count(),
            'investigating' => IncidentReport::where('status', 'investigating')->count(),
            'critical' => IncidentReport::where('severity', 'critical')->count(),
            'resolved' => IncidentReport::whereIn('status', ['resolved', 'closed'])->count(),
        ];

        return response()->json([
            'incidents' => $results,
            'stats' => $stats,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'severity' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $user = Auth::user();
        
        // Find current user's department/unit and full name
        $detail = AccountDetailVW::where('id', $user->id)->first();
        $fullname = $detail ? $detail->fullname : ($user->fname . ' ' . $user->lname);
        $department = $detail ? $detail->unit : null;

        // Generate IR number
        $year = date('Y');
        $count = IncidentReport::whereYear('created_at', $year)->count();
        $irNumber = 'IR-' . $year . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        $incident = IncidentReport::create([
            'ir_number' => $irNumber,
            'title' => $request->title,
            'category' => $request->category,
            'severity' => $request->severity,
            'status' => 'open',
            'reported_by' => $fullname,
            'idacct' => $user->id,
            'department' => $department,
            'location' => $request->location,
            'reported_at' => now(),
            'assignee' => 'Unassigned',
            'description' => $request->description,
            'witnesses' => [],
            'actions' => ['Report logged', 'Pending assignment'],
        ]);

        return response()->json([
            'success' => true,
            'incident' => $incident,
        ]);
    }
}
