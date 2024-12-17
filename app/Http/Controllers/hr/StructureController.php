<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StructureController extends Controller
{
    public function index1(){
        $data = [
            [
                'key' => '0',
                'label' => 'Corporate',
                'children' => [
                    [
                        'key' => '0-0',
                        'label' => 'Finance',
                        'children' => [
                            ['key' => '0-0-0', 'label' => 'Accounting'],
                            ['key' => '0-0-1', 'label' => 'Payroll'],
                        ],
                    ],
                    [
                        'key' => '0-1',
                        'label' => 'Human Resources',
                        'children' => [
                            ['key' => '0-1-0', 'label' => 'Recruitment'],
                            ['key' => '0-1-1', 'label' => 'Employee Relations'],
                        ],
                    ],
                ],
            ],
        ];

        return response()->json($data);
    }

    public function index(){
        $query = DB::table('units')
                ->select('name', 'idunder', 'unitype');

        return response()->json([
            'structure' => $query
        ]);
    }    
}
