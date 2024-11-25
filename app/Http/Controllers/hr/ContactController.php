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

        $selectedColumns = ['empid', 'fullname', 'idlvl', 'unit_id', 'pos_id', 'address', 'contact_number', 'email'];

        $query = DB::table('vw_accounts_details')
                    ->select($selectedColumns)
                    ->where('id', '!=', 1)
                    ->orderBy('fullname', 'asc');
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

        $joblvl = GlobalController::getFilterJoblvl();
        $filter['units'] = GlobalController::getFilterUnits();
        $filter['positions'] = GlobalController::getFilterPosition();
        $filter['employees'] = GlobalController::getFilterEmployees();

        foreach ($contacts as $contact) {
            if (isset($contact->idlvl)) {
                $values = array_column($joblvl, 'value');
                $index = array_search($contact->idlvl, $values);
                $contact->joblvl = $joblvl[$index]['label'];
            }
            if (isset($contact->unit_id)) {
                $values = array_column($filter['units'], 'value');
                $index = array_search($contact->unit_id, $values);
                $contact->unit = $filter['units'][$index]['label'];

            }
            if (isset($contact->pos_id)) {
                $values = array_column($filter['positions'], 'value');
                $index = array_search($contact->pos_id, $values);
                $contact->position = $filter['positions'][$index]['label'];
            }
        }

        return response()->json([
            'list' => $contacts->total(),
            'contact' => $contacts,
            'filter' => $filter,
            'column' => count($selectedColumns),
        ]);
    }
}
