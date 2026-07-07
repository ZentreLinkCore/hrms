<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domain\Queries\Admin\GetMigrationsAndSeedersQuery;
use App\Domain\Handlers\Admin\RunMigrationsHandler;
use App\Domain\Handlers\Admin\RunSeederHandler;

class MigrationController extends Controller
{
    /**
     * Verify that the user has administrative privileges.
     *
     * @return void
     */
    private function checkPermission()
    {
        $user = auth()->user();
        if (!$user || !in_array((int)$user->role_access, [1, 7])) {
            abort(403, 'Unauthorized. Administrative privileges required.');
        }
    }

    /**
     * Display a listing of database migrations and seeders.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $this->checkPermission();

        try {
            $data = GetMigrationsAndSeedersQuery::execute();
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Execute all pending migrations.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function migrate()
    {
        $this->checkPermission();

        try {
            $result = RunMigrationsHandler::execute();
            return response()->json([
                'success' => $result['success'],
                'message' => $result['success'] ? 'Migrations run successfully.' : 'Migration execution encountered errors.',
                'data' => $result
            ], $result['success'] ? 200 : 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Execute a specific database seeder.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function seed(Request $request)
    {
        $this->checkPermission();

        try {
            $class = $request->input('class', 'DatabaseSeeder');
            $result = RunSeederHandler::execute(['class' => $class]);
            return response()->json([
                'success' => $result['success'],
                'message' => $result['success'] ? "Seeder {$class} executed successfully." : "Seeder execution encountered errors.",
                'data' => $result
            ], $result['success'] ? 200 : 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
