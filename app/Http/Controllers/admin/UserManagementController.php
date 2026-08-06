<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserAccountRequest;
use App\Handlers\Admin\CreateUserAccountHandler;
use App\Handlers\AccountDetail\HandleAccountDetails;
use App\Queries\AccountDetail\HandleAccountDetailsQuery;
use App\Handlers\HandleGlobal;
use App\Models\Account;
use App\Models\TransLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserManagementController extends Controller
{
    private function checkPermission()
    {
        $user = auth()->user();
        if (!$user || !in_array((int)$user->role_access, [1, 7])) {
            abort(403, 'Unauthorized. Administrative privileges required.');
        }
    }

    public function index(Request $request)
    {
        $this->checkPermission();

        $users = HandleAccountDetailsQuery::handleQueryAccountDetails($request->all());

        return response()->json([
            'users' => $users,
            'filter' => [
                'access_types' => HandleGlobal::getFilterAccType(),
                'units' => HandleGlobal::getFilterUnits(),
            ],
        ], 200);
    }

    public function store(StoreUserAccountRequest $request)
    {
        $this->checkPermission();

        try {
            $result = CreateUserAccountHandler::execute($request->validated(), $request);

            return response()->json([
                'success' => true,
                'message' => 'User account created successfully.',
                'data' => $result,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $e->getCode() >= 400 ? $e->getCode() : 400);
        }
    }

    public function update(Request $request, $id)
    {
        $this->checkPermission();

        $account = Account::find($id);
        if (!$account) {
            return response()->json(['success' => false, 'message' => 'Account not found.'], 404);
        }
        if ((int)$account->id === 1) {
            return response()->json(['success' => false, 'message' => 'This account cannot be modified.'], 403);
        }

        $type = $request->input('type');
        $handlerMap = [
            'identity' => 'account_identity_update',
            'status' => 'status_update',
            'role' => 'account_type_update',
        ];

        if (!isset($handlerMap[$type])) {
            return response()->json(['success' => false, 'message' => 'Invalid update type.'], 400);
        }

        $oldValues = $account->only(['empid', 'fname', 'lname', 'email', 'status', 'role_access']);

        $req = array_merge($request->all(), ['id' => $id, 'type' => $handlerMap[$type]]);
        $result = HandleAccountDetails::updateEmployeeDetails($req);

        if (($result['status'] ?? 500) === 200) {
            $newValues = Account::find($id)->only(['empid', 'fname', 'lname', 'email', 'status', 'role_access']);
            $userName = trim(optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname);
            $description = "{$userName} updated user account: {$account->fname} {$account->lname} ({$account->empid}) — {$type}";
            TransLog::logAction($description, $oldValues, $newValues, TransLog::MODULE_ADMIN_ACCESS, $request, TransLog::ACTION_UPDATE);
        }

        return response()->json($result, $result['status'] ?? 200);
    }

    public function resetPassword(Request $request, $id)
    {
        $this->checkPermission();

        $account = Account::find($id);
        if (!$account) {
            return response()->json(['success' => false, 'message' => 'Account not found.'], 404);
        }

        $generate = (bool) $request->input('generate_password', false);
        $newPassword = $generate ? Str::random(12) : $request->input('password');

        if (empty($newPassword) || (!$generate && strlen($newPassword) < 8)) {
            return response()->json(['success' => false, 'message' => 'Password must be at least 8 characters.'], 422);
        }

        $account->update(['password' => Hash::make($newPassword)]);

        $userName = trim(optional(Auth::user())->fname . ' ' . optional(Auth::user())->lname);
        $description = "{$userName} reset the password for user account: {$account->fname} {$account->lname} ({$account->empid})";
        TransLog::logAction($description, null, null, TransLog::MODULE_ADMIN_ACCESS, $request, TransLog::ACTION_UPDATE);

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully.',
            'generated_password' => $generate ? $newPassword : null,
        ], 200);
    }
}
