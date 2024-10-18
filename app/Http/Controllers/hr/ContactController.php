<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Http\Controllers\global\GlobalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index(Request $request) {
        $id = $request->input('id');
        $position = $request->input('position');
        $unit = $request->input('units');
        $entries = $request->input('entries', 10);

        $query = DB::table('vw_users_details')
                    ->select('empid', 'fullname', 'idlvl', 'unit_id', 'pos_id', 'address', 'contact_number', 'email')
                    ->where('id', '!=', 1);;
        if (isset($id)) {
            $query->where('id', $id);
        }
        if (isset($position)) {
            $query->where('pos_id', $position);
        }
        if (isset($unit)) {
            $query->where('unit_id', $unit);
        }

        $contacts = $query->paginate($entries);

        $columnNames = ['empid', 'fullname', 'idlvl', 'unit_id', 'pos_id', 'address', 'contact_number', 'email'];

        $joblvl = GlobalController::getFilterJoblvl();
        $classifications = GlobalController::getFilterUnits();
        $positions = GlobalController::getFilterPosition();

        foreach($contacts as $contact) {
            if (isset($contact->idlvl)) {
                $contact->joblvl = $joblvl[$contact->idlvl];
            }
            if (isset($contact->unit_id)) {
                $contact->bunit = $classifications[$contact->unit_id];
            }
            if (isset($contact->pos_id)) {
                $contact->position = $positions[$contact->pos_id];
            }
        }

        $filter['employees'] = GlobalController::getFilterEmployees();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['units'] = GlobalController::getFilterUnits();

        return response()->json([
            'list' => $contacts->total(),
            'contact' => $contacts,
            'filter' => $filter,
            'column' => count($columnNames),
        ]);
    }
}
