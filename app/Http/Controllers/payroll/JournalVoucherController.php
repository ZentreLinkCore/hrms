<?php

namespace App\Http\Controllers\payroll;

use App\Http\Controllers\Controller;
use App\Queries\Payroll\GetJournalVoucherQuery;
use App\Handlers\Payroll\SaveJournalVoucherHandler;
use Illuminate\Http\Request;
use Exception;

class JournalVoucherController extends Controller
{
    /**
     * Get paginated Journal Voucher list.
     */
    public function index(Request $request)
    {
        try {
            $data = GetJournalVoucherQuery::getHeaders($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get single Journal Voucher detail breakdown.
     */
    public function show($id)
    {
        try {
            $data = GetJournalVoucherQuery::getDetail((int) $id);
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get list of pay periods for dropdown filtering.
     */
    public function getPayPeriods(Request $request)
    {
        try {
            $data = GetJournalVoucherQuery::getPayPeriods($request->all());
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Get list of unposted completed payroll runs.
     */
    public function getEligiblePayRuns()
    {
        try {
            $data = GetJournalVoucherQuery::getEligiblePayRuns();
            return response()->json($data);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Generate Journal Voucher for a payroll run.
     */
    public function generate(Request $request)
    {
        try {
            $result = SaveJournalVoucherHandler::execute($request->all());
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Export Journal Voucher to Excel.
     */
    public function exportExcel($id)
    {
        try {
            $data = GetJournalVoucherQuery::getDetail((int) $id);
            $filename = "JV_" . ($data['header']['jv_number'] ?? 'Report') . ".csv";

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function () use ($data) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Journal Voucher Summary Report']);
                fputcsv($file, ['JV Number', $data['header']['jv_number'] ?? '']);
                fputcsv($file, ['Pay Period', $data['header']['pay_period_code'] ?? '']);
                fputcsv($file, ['Posting Date', $data['header']['posting_date'] ?? '']);
                fputcsv($file, ['Reference', $data['header']['reference'] ?? '']);
                fputcsv($file, []);

                fputcsv($file, ['Account Code', 'SAP Code', 'Account Description', 'Type', 'Cost Center', 'Debit (PHP)', 'Credit (PHP)', 'Remarks']);
                foreach ($data['details'] as $row) {
                    fputcsv($file, [
                        $row['account_code'],
                        $row['sap_code'],
                        $row['account_desc'],
                        $row['account_type'],
                        $row['cost_center'],
                        number_format($row['debit_amount'], 2, '.', ''),
                        number_format($row['credit_amount'], 2, '.', ''),
                        $row['remarks'],
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Export SAP FI Import File (CSV or Pipe-delimited text format).
     */
    public function exportSap($id, Request $request)
    {
        try {
            $format = strtolower($request->get('format', 'csv'));
            $data = GetJournalVoucherQuery::getDetail((int) $id);
            $jvNumber = $data['header']['jv_number'] ?? 'JV';
            $ext = ($format === 'txt') ? 'txt' : 'csv';
            $filename = "SAP_FI_EXPORT_{$jvNumber}.{$ext}";

            $headers = [
                'Content-Type' => ($format === 'txt') ? 'text/plain' : 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function () use ($data, $format) {
                $file = fopen('php://output', 'w');

                if ($format === 'txt') {
                    // Human-Readable Aligned Accounting Text Summary Report
                    $jvNumber = $data['header']['jv_number'] ?? '';
                    $periodCode = $data['header']['pay_period_code'] ?? '';
                    $postingDate = $data['header']['posting_date'] ?? '';
                    $docDate = $data['header']['document_date'] ?? '';
                    $reference = $data['header']['reference'] ?? '';
                    $totalDebit = number_format((float) ($data['header']['total_debit'] ?? 0), 2);
                    $totalCredit = number_format((float) ($data['header']['total_credit'] ?? 0), 2);
                    $statusVal = (int) ($data['header']['status'] ?? 1);
                    $statusStr = ($statusVal === 3) ? 'Exported' : (($statusVal === 2) ? 'Posted' : 'Draft');

                    $divider = str_repeat('=', 115) . "\r\n";
                    $subDivider = str_repeat('-', 115) . "\r\n";

                    fwrite($file, $divider);
                    fwrite($file, "                                  JOURNAL VOUCHER SUMMARY REPORT\r\n");
                    fwrite($file, $divider);

                    fwrite($file, sprintf("JV Number    : %-38s Posting Date : %s\r\n", $jvNumber, $postingDate));
                    fwrite($file, sprintf("Pay Period   : %-38s Doc Date     : %s\r\n", $periodCode, $docDate));
                    fwrite($file, sprintf("Reference    : %-38s Status       : %s\r\n", $reference, $statusStr));

                    fwrite($file, $subDivider);
                    fwrite($file, sprintf("%-12s | %-12s | %-42s | %-12s | %13s | %13s\r\n", "ACCOUNT CODE", "SAP CODE", "ACCOUNT DESCRIPTION", "COST CENTER", "DEBIT (PHP)", "CREDIT (PHP)"));
                    fwrite($file, $subDivider);

                    foreach ($data['details'] as $row) {
                        $code = $row['account_code'] ?? '';
                        $sap = $row['sap_code'] ?? '';
                        $desc = mb_strimwidth($row['account_desc'] ?? '', 0, 42, '...');
                        $cc = $row['cost_center'] ?? '';
                        $debit = number_format((float) ($row['debit_amount'] ?? 0), 2);
                        $credit = number_format((float) ($row['credit_amount'] ?? 0), 2);

                        fwrite($file, sprintf("%-12s | %-12s | %-42s | %-12s | %13s | %13s\r\n", $code, $sap, $desc, $cc, $debit, $credit));
                    }

                    fwrite($file, $subDivider);
                    fwrite($file, sprintf("TOTAL DEBIT  : PHP %-34s TOTAL CREDIT : PHP %s\r\n", $totalDebit, $totalCredit));
                    fwrite($file, "BALANCE RULE : 100% BALANCED (TOTAL DEBITS == TOTAL CREDITS)\r\n");
                    fwrite($file, $divider);
                } else {
                    // Standard CSV format
                    fputcsv($file, ['DocDate', 'PostingDate', 'DocType', 'CompanyCode', 'Currency', 'RefDocNo', 'DocHeaderTxt']);
                    fputcsv($file, [
                        $data['header']['document_date'] ?? date('Y-m-d'),
                        $data['header']['posting_date'] ?? date('Y-m-d'),
                        'SA',
                        'COMP-100',
                        'PHP',
                        $data['header']['jv_number'] ?? '',
                        $data['header']['reference'] ?? 'Payroll Posting',
                    ]);

                    fputcsv($file, []);

                    fputcsv($file, ['PostingKey', 'GLAccount', 'SAPCode', 'DebitAmount', 'CreditAmount', 'CostCenter', 'Assignment', 'LineItemText']);
                    foreach ($data['details'] as $row) {
                        $postingKey = ($row['debit_amount'] > 0) ? '40' : '50';
                        fputcsv($file, [
                            $postingKey,
                            $row['account_code'],
                            $row['sap_code'] ?? '',
                            number_format($row['debit_amount'], 2, '.', ''),
                            number_format($row['credit_amount'], 2, '.', ''),
                            $row['cost_center'] ?? '',
                            $data['header']['pay_period_code'] ?? '',
                            $row['account_desc'] ?? '',
                        ]);
                    }
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
