<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Models\AccountDetailVW;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrgStructureController extends Controller
{
    /**
     * Build and return the full org structure hierarchy.
     *
     * Uses the vw_accounts_details view (same as EmployeeController) for
     * employee data, and the units table for the department tree.
     *
     * Returned hierarchy:
     *   Unit (top-level, idunder = 0/null)
     *     └── Sub-unit
     *         └── Employees (from vw_accounts_details where unit_id matches)
     */
    public function index(Request $request)
    {
        // ── 1. All active units ───────────────────────────────────────────────
        $units = DB::table('units')
            ->leftJoin('unittype', 'units.unittype', '=', 'unittype.id')
            ->leftJoin('accounts as head_acct', 'units.idhead', '=', 'head_acct.id')
            ->where('units.status', 1)
            ->select(
                'units.id',
                'units.name',
                'unittype.type as unit_type',
                'units.idunder',
                'units.idhead',
                DB::raw("CONCAT(head_acct.fname, ' ', head_acct.lname) as head_name")
            )
            ->orderBy('units.idunder')
            ->orderBy('units.name')
            ->get();

        // ── 2. All active employees from the shared view ───────────────────────
        $employees = AccountDetailVW::select(
                'id',
                'empid',
                'fullname as name',
                'profile as avatar',
                'pos_id',
                'position',
                'unit_id',
                'unit as department',
                'idlvl'   // job level id
            )
            ->where('status', 1)  // active
            ->whereNotNull('unit_id')
            ->orderByRaw("fullname ASC")
            ->get();

        // ── 3. Assign a color palette per unit ───────────────────────────────
        $palette = ['indigo', 'emerald', 'orange', 'cyan', 'purple', 'rose', 'amber', 'slate'];
        $unitColors = [];
        foreach ($units as $i => $unit) {
            $unitColors[$unit->id] = $palette[$i % count($palette)];
        }

        // ── 4. Group employees by their unit_id ───────────────────────────────
        $empsByUnit = $employees->groupBy('unit_id');
        $empById    = $employees->keyBy('id');

        // ── 5. Job level → hierarchy level label ──────────────────────────────
        $joblvlMap = DB::table('joblvl')
            ->select('id', 'type')
            ->get()
            ->keyBy('id');

        $levelKeywords = [
            'executive' => 'executive',
            'c-level'   => 'c-level',
            'vp'        => 'c-level',
            'vice'      => 'c-level',
            'director'  => 'c-level',
            'manager'   => 'manager',
            'supervisor'=> 'manager',
            'lead'      => 'manager',
            'staff'     => 'staff',
            'officer'   => 'staff',
            'associate' => 'staff',
        ];

        $resolveLevel = function (?int $idlvl) use ($joblvlMap, $levelKeywords) {
            if (!$idlvl || !$joblvlMap->has($idlvl)) return 'staff';
            $name = strtolower($joblvlMap[$idlvl]->type ?? '');
            foreach ($levelKeywords as $kw => $lvl) {
                if (str_contains($name, $kw)) return $lvl;
            }
            return 'staff';
        };

        // ── 6. Recursive builder ──────────────────────────────────────────────
        $buildUnitNode = function ($unit) use (
            &$buildUnitNode, $units, $empsByUnit, $empById, $unitColors, $resolveLevel
        ) {
            $color = $unitColors[$unit->id] ?? 'slate';
            $head  = $unit->idhead ? $empById->get($unit->idhead) : null;
            $headName = trim($unit->head_name ?? '');

            // Employee leaf nodes
            $empChildren = [];
            foreach ($empsByUnit->get($unit->id, collect()) as $emp) {
                $empChildren[] = [
                    'id'              => $emp->id,
                    'empid'           => $emp->empid,
                    'name'            => $emp->name,
                    'position'        => $emp->position ?? 'N/A',
                    'department'      => $emp->department ?? $unit->name,
                    'departmentColor' => $color,
                    'level'           => $resolveLevel($emp->idlvl),
                    'avatar'          => $emp->avatar,
                    'unit_id'         => $emp->unit_id,
                    'pos_id'          => $emp->pos_id,
                    'children'        => [],
                ];
            }

            // Sub-unit nodes (recursive)
            $subChildren = [];
            foreach ($units->where('idunder', $unit->id) as $sub) {
                $subChildren[] = $buildUnitNode($sub);
            }

            return [
                'id'              => 'unit_' . $unit->id,
                'unit_id'         => $unit->id,
                'name'            => $unit->name,
                'position'        => $unit->unit_type ?? 'Unit',
                'department'      => $unit->name,
                'departmentColor' => $color,
                'level'           => $this->unitTypeToLevel($unit->unit_type),
                'avatar'          => null,
                'head_id'         => $unit->idhead ?: null,
                'head_name'       => $headName !== '' ? $headName : null,
                'head_avatar'     => $head?->avatar,
                'children'        => array_merge($subChildren, $empChildren),
            ];
        };

        // ── 7. Top-level units (no parent) ────────────────────────────────────
        $topUnits = $units->filter(fn($u) => empty($u->idunder) || $u->idunder == 0)->values();
        $tree = $topUnits->map(fn($u) => $buildUnitNode($u))->values()->toArray();

        // ── 8. Stats ──────────────────────────────────────────────────────────
        return response()->json([
            'data'  => $tree,
            'stats' => [
                'total_employees' => $employees->count(),
                'total_units'     => $units->count(),
                'top_level_units' => $topUnits->count(),
            ],
        ], 200);
    }

    /**
     * Move an employee (leaf node) to a different unit.
     * Updates accountjob.idunit for the given employee.
     */
    public function moveNode(Request $request)
    {
        $request->validate([
            'employee_id'    => 'required|integer',
            'target_unit_id' => 'required|integer',
        ]);

        $updated = DB::table('accountjob')
            ->where('idacct', $request->employee_id)
            ->update(['idunit' => $request->target_unit_id]);

        if (!$updated) {
            // Insert if no accountjob row exists yet
            DB::table('accountjob')->insert([
                'idacct'  => $request->employee_id,
                'idunit'  => $request->target_unit_id,
            ]);
        }

        return response()->json(['message' => 'Employee moved successfully.'], 200);
    }

    /**
     * Update an employee's position (job title).
     */
    public function updatePosition(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer',
            'pos_id'      => 'required|integer',
        ]);

        DB::table('accountjob')
            ->where('idacct', $request->employee_id)
            ->update(['idposition' => $request->pos_id]);

        return response()->json(['message' => 'Position updated successfully.'], 200);
    }

    /** Convert unit type string to frontend level identifier. */
    private function unitTypeToLevel(?string $type): string
    {
        if (!$type) return 'manager';
        $t = strtolower($type);
        if (str_contains($t, 'division'))   return 'c-level';
        if (str_contains($t, 'department')) return 'manager';
        if (str_contains($t, 'section'))    return 'staff';
        return 'manager';
    }
}
