<?php

namespace App\Http\Controllers\employee;

use App\Http\Controllers\Controller;
use App\Queries\Employee\GetEmployeeProfileQuery;
use App\Queries\Employee\GetEmployeeBackgroundTableQuery;
use App\Handlers\Employee\SubmitChangeRequestHandler;
use App\Handlers\Employee\UpdateProfileImageHandler;
use App\Http\Requests\StoreChangeRequest;
use Illuminate\Http\Request;
use Exception;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        try {
            $data = GetEmployeeProfileQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function store(StoreChangeRequest $request)
    {
        try {
            $result = SubmitChangeRequestHandler::execute($request);
            return response()->json($result, 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function fetchTableData(Request $request)
    {
        try {
            $data = GetEmployeeBackgroundTableQuery::execute($request->all());
            return response()->json($data, 200);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function updateProfileImage(StoreChangeRequest $request)
    {
        try {
            $result = UpdateProfileImageHandler::execute($request);
            return response()->json($result, 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
}
