<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Queries\Separation\GetSeparationsQuery;
use App\Handlers\Separation\FileSeparationHandler;
use App\Handlers\Separation\UpdateSeparationHandler;
use App\Handlers\Separation\ApproveSeparationHandler;
use App\Handlers\Separation\SignClearanceHandler;
use App\Handlers\Separation\CancelSeparationHandler;
use App\Models\TransLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class EmployeeSeparationController extends Controller
{
    public function index(Request $request)
    {
        try {
            $data = GetSeparationsQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function store(Request $request)
    {
        try {
            $separation = FileSeparationHandler::execute($request->all());

            $this->log("{$this->actor()} filed a {$separation->separation_type} separation.", null, $separation, $request, 0);

            return response()->json(['message' => 'Separation filed successfully.'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $separation = UpdateSeparationHandler::execute(array_merge($request->all(), ['id' => $id]));

            $this->log("{$this->actor()} updated a separation record.", null, $separation, $request, 1);

            return response()->json(['message' => 'Separation updated successfully.'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function approve(Request $request, $id)
    {
        try {
            $separation = ApproveSeparationHandler::execute(['id' => $id]);

            $this->log("{$this->actor()} approved a separation (employee marked resigned).", null, $separation, $request, 1);

            return response()->json(['message' => 'Separation approved successfully.'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function signClearance(Request $request, $id)
    {
        try {
            $separation = SignClearanceHandler::execute(array_merge($request->all(), ['id' => $id]));

            $area = $request->input('area');
            $this->log("{$this->actor()} signed off the {$area} clearance.", null, $separation, $request, 1);

            return response()->json(['message' => 'Clearance updated successfully.'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $result = CancelSeparationHandler::execute(['id' => $id]);

            $this->log("{$this->actor()} cancelled a separation record.", null, null, $request, 2);

            return response()->json($result, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /** Audit actor name — resolved lazily (Auth isn't reliable in the constructor). */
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
