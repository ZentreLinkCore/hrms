<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccessTypeRequest;
use App\Models\AccessType;
use App\Models\Account;
use App\Models\TransLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AccessTypeController extends Controller
{
    private function checkPermission()
    {
        $user = auth()->user();
        if (!$user || !in_array((int)$user->role_access, [1, 7])) {
            abort(403, 'Unauthorized. Administrative privileges required.');
        }
    }

    public function index()
    {
        $this->checkPermission();

        $accessTypes = AccessType::orderBy('id')->get();
        $counts = Account::selectRaw('role_access, COUNT(*) as total')->groupBy('role_access')->pluck('total', 'role_access');

        $accessTypes->each(function ($item) use ($counts) {
            $item->accounts_count = (int) ($counts[$item->id] ?? 0);
        });

        return response()->json(['access_types' => $accessTypes], 200);
    }

    public function store(StoreAccessTypeRequest $request)
    {
        $this->checkPermission();

        $validated = $request->validated();

        $accessType = DB::transaction(function () use ($validated, $request) {
            $accessType = AccessType::create($validated);

            $userName = trim(optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname);
            $description = "{$userName} created role: {$accessType->type}";
            TransLog::logAction($description, null, $accessType->toArray(), TransLog::MODULE_ADMIN_ACCESS, $request, TransLog::ACTION_INSERT);

            return $accessType;
        });

        return response()->json([
            'success' => true,
            'message' => 'Role created successfully.',
            'data' => $accessType,
        ], 200);
    }

    public function update(StoreAccessTypeRequest $request, $id)
    {
        $this->checkPermission();

        $accessType = AccessType::find($id);
        if (!$accessType) {
            return response()->json(['success' => false, 'message' => 'Role not found.'], 404);
        }
        if ((int)$accessType->id === 1) {
            return response()->json(['success' => false, 'message' => 'System role cannot be modified.'], 403);
        }

        $validated = $request->validated();
        $oldValues = $accessType->toArray();

        DB::transaction(function () use ($accessType, $validated, $request, $oldValues) {
            $accessType->update($validated);

            $userName = trim(optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname);
            $description = "{$userName} updated role: {$accessType->type}";
            TransLog::logAction($description, $oldValues, $accessType->toArray(), TransLog::MODULE_ADMIN_ACCESS, $request, TransLog::ACTION_UPDATE);
        });

        return response()->json([
            'success' => true,
            'message' => 'Role updated successfully.',
            'data' => $accessType,
        ], 200);
    }

    public function destroy(\Illuminate\Http\Request $request, $id)
    {
        $this->checkPermission();

        $accessType = AccessType::find($id);
        if (!$accessType) {
            return response()->json(['success' => false, 'message' => 'Role not found.'], 404);
        }
        if ((int)$accessType->id === 1) {
            return response()->json(['success' => false, 'message' => 'System role cannot be modified.'], 403);
        }

        $inUseCount = Account::where('role_access', $id)->count();
        if ($inUseCount > 0) {
            return response()->json([
                'success' => false,
                'message' => "This role is assigned to {$inUseCount} account(s) and cannot be deleted.",
            ], 409);
        }

        DB::transaction(function () use ($accessType, $request) {
            $oldValues = $accessType->toArray();
            $accessType->delete();

            $userName = trim(optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname);
            $description = "{$userName} deleted role: {$oldValues['type']}";
            TransLog::logAction($description, $oldValues, null, TransLog::MODULE_ADMIN_ACCESS, $request, TransLog::ACTION_DELETE);
        });

        return response()->json([
            'success' => true,
            'message' => 'Role deleted successfully.',
        ], 200);
    }
}
