<?php

namespace App\Http\Controllers\hr;

use App\Http\Controllers\Controller;
use App\Queries\MasterFileReport\GetMasterFileReportQuery;
use Exception;
use Illuminate\Http\Request;

class MasterFileReportController extends Controller
{
    /**
     * Hired Dates Report
     *
     * GET api/hr/masterFileReports/hireDate
     *
     * Params: sort (ASC|DESC), search (string), entries (int), page (int)
     * Response: { hiredate: PaginatedResult }
     */
    public function hireDate(Request $request)
    {
        try {
            $hiredate = GetMasterFileReportQuery::getHireDate($request->all());

            return response()->json([
                'hiredate' => $hiredate,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Birthday Report
     *
     * GET api/hr/masterFileReports/birthDate
     *
     * Params: sort (ASC|DESC), search (string), entries (int), page (int)
     * Response: { birthdate: PaginatedResult }
     */
    public function birthDate(Request $request)
    {
        try {
            $birthdate = GetMasterFileReportQuery::getBirthDate($request->all());

            return response()->json([
                'birthdate' => $birthdate,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Contacts Report
     *
     * GET api/hr/masterFileReports/contacts
     *
     * Params: sort (ASC|DESC), search (string), entries (int), page (int)
     * Response: { contacts: PaginatedResult }
     */
    public function empContacts(Request $request)
    {
        try {
            $contacts = GetMasterFileReportQuery::getContacts($request->all());

            return response()->json([
                'contacts' => $contacts,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Classifications / Business Units Report
     *
     * GET api/hr/masterFileReports/bUnits
     *
     * Params: sort (ASC|DESC), search (string), entries (int), page (int)
     * Response: { classification: PaginatedResult }
     */
    public function empClassifications(Request $request)
    {
        try {
            $classification = GetMasterFileReportQuery::getClassifications($request->all());

            return response()->json([
                'classification' => $classification,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Compensation & Benefits Report
     *
     * GET api/hr/masterFileReports/compBenefits
     *
     * Params: sort (ASC|DESC), search (string), entries (int), page (int)
     * Response: { compbenefits: PaginatedResult }
     */
    public function empCompBen(Request $request)
    {
        try {
            $compbenefits = GetMasterFileReportQuery::getCompensationBenefits($request->all());

            return response()->json([
                'compbenefits' => $compbenefits,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Resigned Employees Report
     *
     * GET api/hr/masterFileReports/resignee
     *
     * Params: sort (ASC|DESC), search (string), entries (int), page (int)
     * Response: { resignee: PaginatedResult }
     */
    public function resignedEmp(Request $request)
    {
        try {
            $resignee = GetMasterFileReportQuery::getResignedEmployees($request->all());

            return response()->json([
                'resignee' => $resignee,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
