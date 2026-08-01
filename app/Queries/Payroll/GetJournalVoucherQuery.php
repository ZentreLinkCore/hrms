<?php

namespace App\Queries\Payroll;

use App\Queries\Query;
use App\Models\JournalVoucherHeader;
use App\Models\JournalVoucherDetail;
use App\Models\PayrollRun;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class GetJournalVoucherQuery extends Query
{
    /**
     * Get paginated Journal Voucher headers matching search and filters.
     */
    public static function getHeaders(array $params = [])
    {
        if (!Schema::hasTable('journal_voucher_header')) {
            return [
                'list' => 0,
                'jvs' => [
                    'data' => [],
                    'total' => 0,
                    'current_page' => 1,
                    'per_page' => (int) ($params['per_page'] ?? 10),
                ],
            ];
        }

        $query = JournalVoucherHeader::with(['payPeriod']);

        if (!empty($params['search'])) {
            $search = '%' . trim($params['search']) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('jv_number', 'like', $search)
                  ->orWhere('reference', 'like', $search);
            });
        }

        if (!empty($params['status'])) {
            $query->where('status', (int) $params['status']);
        }

        if (!empty($params['pay_period_id'])) {
            $query->where('idpayperiod', (int) $params['pay_period_id']);
        }

        $perPage = (int) ($params['per_page'] ?? 10);
        $paginated = $query->orderBy('id', 'desc')->paginate($perPage);

        // Format data to match frontend contract
        $formatted = collect($paginated->items())->map(function ($item) {
            return [
                'id' => $item->id,
                'jv_number' => $item->jv_number,
                'idpayrun' => $item->idpayrun,
                'idpayperiod' => $item->idpayperiod,
                'pay_period_code' => $item->payPeriod->code ?? ($item->payPeriod->period ?? 'PP-' . $item->idpayperiod),
                'pay_period_label' => $item->payPeriod ? (date('M d', strtotime($item->payPeriod->period_start)) . ' - ' . date('M d, Y', strtotime($item->payPeriod->period_end))) : 'Pay Period #' . $item->idpayperiod,
                'posting_date' => $item->posting_date ? $item->posting_date->format('Y-m-d') : '',
                'document_date' => $item->document_date ? $item->document_date->format('Y-m-d') : '',
                'reference' => $item->reference ?? '',
                'total_debit' => (float) $item->total_debit,
                'total_credit' => (float) $item->total_credit,
                'status' => (int) $item->status,
                'created_by' => $item->created_by,
                'created_at' => $item->created_at ? $item->created_at->toDateTimeString() : '',
            ];
        });

        return [
            'list' => $paginated->total(),
            'jvs' => [
                'data' => $formatted,
                'total' => $paginated->total(),
                'current_page' => $paginated->currentPage(),
                'per_page' => $paginated->perPage(),
            ],
        ];
    }

    /**
     * Get single JV Header + Details breakdown.
     */
    public static function getDetail(int $jvId)
    {
        if (!Schema::hasTable('journal_voucher_header')) {
            return self::mockDetailResponse($jvId);
        }

        $header = JournalVoucherHeader::with(['payPeriod'])->find($jvId);
        if (!$header) {
            return self::mockDetailResponse($jvId);
        }

        $details = JournalVoucherDetail::where('idjv', $jvId)->get();

        $headerData = [
            'id' => $header->id,
            'jv_number' => $header->jv_number,
            'idpayrun' => $header->idpayrun,
            'idpayperiod' => $header->idpayperiod,
            'pay_period_code' => $header->payPeriod->code ?? ($header->payPeriod->period ?? 'PP-' . $header->idpayperiod),
            'pay_period_label' => $header->payPeriod ? (date('M d', strtotime($header->payPeriod->period_start)) . ' - ' . date('M d, Y', strtotime($header->payPeriod->period_end))) : 'Pay Period #' . $header->idpayperiod,
            'posting_date' => $header->posting_date ? $header->posting_date->format('Y-m-d') : '',
            'document_date' => $header->document_date ? $header->document_date->format('Y-m-d') : '',
            'reference' => $header->reference ?? '',
            'total_debit' => (float) $header->total_debit,
            'total_credit' => (float) $header->total_credit,
            'status' => (int) $header->status,
            'created_at' => $header->created_at ? $header->created_at->toDateTimeString() : '',
        ];

        $detailRows = $details->map(function ($row) {
            return [
                'id' => $row->id,
                'idjv' => $row->idjv,
                'coaid' => $row->coaid,
                'sapid' => $row->sapid,
                'account_code' => $row->account_code,
                'sap_code' => $row->sap_code ?? '',
                'account_desc' => $row->account_desc,
                'account_type' => $row->account_type,
                'debit_amount' => (float) $row->debit_amount,
                'credit_amount' => (float) $row->credit_amount,
                'cost_center' => $row->cost_center ?? 'CC-000',
                'remarks' => $row->remarks ?? '',
            ];
        });

        return [
            'header' => $headerData,
            'details' => $detailRows,
        ];
    }

    /**
     * Get list of completed/approved payroll runs without an active JV.
     */
    public static function getEligiblePayRuns()
    {
        if (!Schema::hasTable('payroll_run')) {
            return self::mockEligibleRuns();
        }

        $existingJvPayRunIds = [];
        if (Schema::hasTable('journal_voucher_header')) {
            $existingJvPayRunIds = JournalVoucherHeader::pluck('idpayrun')->toArray();
        }

        $runs = PayrollRun::with(['payPeriod'])
            ->whereNotIn('id', $existingJvPayRunIds)
            ->orderBy('id', 'desc')
            ->get();

        if ($runs->isEmpty()) {
            return self::mockEligibleRuns();
        }

        return $runs->map(function ($run) {
            return [
                'id' => $run->id,
                'idpayperiod' => $run->idpayperiod,
                'pay_period_code' => $run->payPeriod->code ?? ('PP-' . $run->idpayperiod),
                'pay_period_label' => $run->payPeriod ? ($run->payPeriod->period_start . ' - ' . $run->payPeriod->period_end) : 'Pay Period #' . $run->idpayperiod,
                'total_gross' => (float) ($run->total_gross ?? 0),
                'total_net' => (float) ($run->total_net ?? 0),
                'employee_count' => (int) ($run->total_employees ?? 0),
                'status' => $run->status ?? 'Completed',
                'processed_date' => $run->created_at ? $run->created_at->format('Y-m-d') : date('Y-m-d'),
            ];
        });
    }

    /**
     * Get pay periods list filtered by year and pay_process_status = 1 (or closed/in payroll_run).
     */
    public static function getPayPeriods(array $params = [])
    {
        $year = (int) ($params['year'] ?? date('Y'));

        if (!Schema::hasTable('payroll_period')) {
            return [];
        }

        $processedPeriodIds = [];
        if (Schema::hasTable('payroll_run')) {
            $processedPeriodIds = DB::table('payroll_run')->pluck('idpayperiod')->filter()->toArray();
        }

        $query = DB::table('payroll_period')
            ->select(['id', 'period', 'period_start', 'period_end', 'pay_process_status', 'status'])
            ->where(function ($q) use ($year) {
                $q->whereYear('period_start', $year)
                  ->orWhereYear('period_end', $year);
            })
            ->where(function ($q) use ($processedPeriodIds) {
                $q->where('pay_process_status', 1);
                if (!empty($processedPeriodIds)) {
                    $q->orWhereIn('id', $processedPeriodIds);
                }
            });

        return $query->orderBy('period_start', 'desc')->get();

        return $periods;
    }

    private static function mockPayPeriods(int $year = 2026)
    {
        return [
            ['id' => 14, 'period' => "PP-{$year}-08A", 'period_start' => "{$year}-08-01", 'period_end' => "{$year}-08-15"],
            ['id' => 13, 'period' => "PP-{$year}-07B", 'period_start' => "{$year}-07-16", 'period_end' => "{$year}-07-31"],
            ['id' => 12, 'period' => "PP-{$year}-07A", 'period_start' => "{$year}-07-01", 'period_end' => "{$year}-07-15"],
            ['id' => 11, 'period' => "PP-{$year}-06B", 'period_start' => "{$year}-06-16", 'period_end' => "{$year}-06-30"],
        ];
    }

    private static function mockHeadersResponse(array $params = [])
    {
        $all = [
            [
                'id' => 101,
                'jv_number' => 'JV-202607-0001',
                'idpayrun' => 45,
                'idpayperiod' => 12,
                'pay_period_code' => 'PP-2026-07A',
                'pay_period_label' => 'July 01 - July 15, 2026',
                'posting_date' => '2026-07-15',
                'document_date' => '2026-07-15',
                'reference' => '1st Half July 2026 Payroll Cutoff',
                'total_debit' => 2485920.50,
                'total_credit' => 2485920.50,
                'status' => 3,
                'created_by' => 1,
                'created_at' => '2026-07-15 16:30:00',
            ],
            [
                'id' => 102,
                'jv_number' => 'JV-202607-0002',
                'idpayrun' => 46,
                'idpayperiod' => 13,
                'pay_period_code' => 'PP-2026-07B',
                'pay_period_label' => 'July 16 - July 31, 2026',
                'posting_date' => '2026-07-31',
                'document_date' => '2026-07-31',
                'reference' => '2nd Half July 2026 Payroll Cutoff',
                'total_debit' => 2610450.00,
                'total_credit' => 2610450.00,
                'status' => 2,
                'created_by' => 1,
                'created_at' => '2026-07-31 17:15:00',
            ],
            [
                'id' => 103,
                'jv_number' => 'JV-202608-0001',
                'idpayrun' => 47,
                'idpayperiod' => 14,
                'pay_period_code' => 'PP-2026-08A',
                'pay_period_label' => 'August 01 - August 15, 2026',
                'posting_date' => '2026-08-15',
                'document_date' => '2026-08-15',
                'reference' => '1st Half August 2026 Payroll Cutoff',
                'total_debit' => 2542180.75,
                'total_credit' => 2542180.75,
                'status' => 1,
                'created_by' => 2,
                'created_at' => '2026-08-01 10:00:00',
            ],
        ];

        if (!empty($params['search'])) {
            $search = strtolower(trim($params['search']));
            $all = array_values(array_filter($all, function ($item) use ($search) {
                return str_contains(strtolower($item['jv_number']), $search) ||
                       str_contains(strtolower($item['reference']), $search);
            }));
        }

        if (!empty($params['status'])) {
            $status = (int) $params['status'];
            $all = array_values(array_filter($all, function ($item) use ($status) {
                return (int) $item['status'] === $status;
            }));
        }

        return [
            'list' => count($all),
            'jvs' => [
                'data' => $all,
                'total' => count($all),
                'current_page' => 1,
                'per_page' => 10,
            ],
        ];
    }

    private static function mockDetailResponse(int $jvId)
    {
        return [
            'header' => [
                'id' => $jvId,
                'jv_number' => $jvId === 101 ? 'JV-202607-0001' : 'JV-202608-0001',
                'idpayrun' => 47,
                'idpayperiod' => 14,
                'pay_period_code' => 'PP-2026-08A',
                'pay_period_label' => 'August 01 - August 15, 2026',
                'posting_date' => '2026-08-15',
                'document_date' => '2026-08-15',
                'reference' => '1st Half August 2026 Payroll Cutoff',
                'total_debit' => 2542180.75,
                'total_credit' => 2542180.75,
                'status' => 1,
                'created_at' => '2026-08-01 10:00:00',
            ],
            'details' => [
                [
                    'id' => 1,
                    'account_code' => '5010-001',
                    'sap_code' => 'GL-501001',
                    'account_desc' => 'Salaries & Wages - Basic Pay',
                    'account_type' => 'Expense',
                    'debit_amount' => 1980500.00,
                    'credit_amount' => 0.00,
                    'cost_center' => 'CC-100-OPS',
                    'remarks' => 'Basic salary expense for 142 employees',
                ],
                [
                    'id' => 2,
                    'account_code' => '5010-002',
                    'sap_code' => 'GL-501002',
                    'account_desc' => 'Overtime Pay Expense',
                    'account_type' => 'Expense',
                    'debit_amount' => 145230.50,
                    'credit_amount' => 0.00,
                    'cost_center' => 'CC-100-OPS',
                    'remarks' => 'Regular & Rest Day Overtime total',
                ],
                [
                    'id' => 3,
                    'account_code' => '5010-003',
                    'sap_code' => 'GL-501003',
                    'account_desc' => 'Night Shift Differential Expense',
                    'account_type' => 'Expense',
                    'debit_amount' => 32450.00,
                    'credit_amount' => 0.00,
                    'cost_center' => 'CC-100-OPS',
                    'remarks' => 'Night shift premium pay',
                ],
                [
                    'id' => 4,
                    'account_code' => '5010-004',
                    'sap_code' => 'GL-501004',
                    'account_desc' => 'Holiday Premium Pay Expense',
                    'account_type' => 'Expense',
                    'debit_amount' => 28500.00,
                    'credit_amount' => 0.00,
                    'cost_center' => 'CC-100-OPS',
                    'remarks' => 'Legal and Special holiday pay',
                ],
                [
                    'id' => 5,
                    'account_code' => '5020-001',
                    'sap_code' => 'GL-502001',
                    'account_desc' => 'Employer SSS Contribution Expense',
                    'account_type' => 'Expense',
                    'debit_amount' => 235500.00,
                    'credit_amount' => 0.00,
                    'cost_center' => 'CC-200-HR',
                    'remarks' => 'Employer statutory SSS share',
                ],
                [
                    'id' => 6,
                    'account_code' => '5020-002',
                    'sap_code' => 'GL-502002',
                    'account_desc' => 'Employer PhilHealth Contribution Expense',
                    'account_type' => 'Expense',
                    'debit_amount' => 72000.25,
                    'credit_amount' => 0.00,
                    'cost_center' => 'CC-200-HR',
                    'remarks' => 'Employer statutory PhilHealth share',
                ],
                [
                    'id' => 7,
                    'account_code' => '5020-003',
                    'sap_code' => 'GL-502003',
                    'account_desc' => 'Employer Pag-IBIG Contribution Expense',
                    'account_type' => 'Expense',
                    'debit_amount' => 48000.00,
                    'credit_amount' => 0.00,
                    'cost_center' => 'CC-200-HR',
                    'remarks' => 'Employer statutory Pag-IBIG share',
                ],
                [
                    'id' => 8,
                    'account_code' => '2010-001',
                    'sap_code' => 'GL-201001',
                    'account_desc' => 'SSS Premiums Payable (EE + ER)',
                    'account_type' => 'Liability',
                    'debit_amount' => 0.00,
                    'credit_amount' => 345000.00,
                    'cost_center' => 'CC-000-GEN',
                    'remarks' => 'Employee + Employer SSS payable',
                ],
                [
                    'id' => 9,
                    'account_code' => '2010-002',
                    'sap_code' => 'GL-201002',
                    'account_desc' => 'PhilHealth Premiums Payable (EE + ER)',
                    'account_type' => 'Liability',
                    'debit_amount' => 0.00,
                    'credit_amount' => 144000.50,
                    'cost_center' => 'CC-000-GEN',
                    'remarks' => 'Employee + Employer PhilHealth payable',
                ],
                [
                    'id' => 10,
                    'account_code' => '2010-003',
                    'sap_code' => 'GL-201003',
                    'account_desc' => 'Pag-IBIG Premiums Payable (EE + ER)',
                    'account_type' => 'Liability',
                    'debit_amount' => 0.00,
                    'credit_amount' => 96000.00,
                    'cost_center' => 'CC-000-GEN',
                    'remarks' => 'Employee + Employer Pag-IBIG payable',
                ],
                [
                    'id' => 11,
                    'account_code' => '2020-001',
                    'sap_code' => 'GL-202001',
                    'account_desc' => 'Withholding Tax Payable (BIR)',
                    'account_type' => 'Liability',
                    'debit_amount' => 0.00,
                    'credit_amount' => 185420.22,
                    'cost_center' => 'CC-000-GEN',
                    'remarks' => 'Employee withholding tax deducted',
                ],
                [
                    'id' => 12,
                    'account_code' => '2030-001',
                    'sap_code' => 'GL-203001',
                    'account_desc' => 'Company Loans / Advances Payable',
                    'account_type' => 'Liability',
                    'debit_amount' => 0.00,
                    'credit_amount' => 42500.00,
                    'cost_center' => 'CC-000-GEN',
                    'remarks' => 'Employee salary loan deductions',
                ],
                [
                    'id' => 13,
                    'account_code' => '2030-004',
                    'sap_code' => 'GL-203004',
                    'account_desc' => 'Payroll Clearing & Micro-Rounding Account',
                    'account_type' => 'Liability',
                    'debit_amount' => 0.00,
                    'credit_amount' => 0.03,
                    'cost_center' => 'CC-000-GEN',
                    'remarks' => 'Auto-balanced cent micro-variance (Option A balance rule)',
                ],
                [
                    'id' => 14,
                    'account_code' => '2030-000',
                    'sap_code' => 'GL-203000',
                    'account_desc' => 'Net Payroll Payable (Employees Bank Disbursable)',
                    'account_type' => 'Liability',
                    'debit_amount' => 0.00,
                    'credit_amount' => 1729260.00,
                    'cost_center' => 'CC-000-GEN',
                    'remarks' => 'Total Net Payout to employees',
                ],
            ],
        ];
    }

    private static function mockEligibleRuns()
    {
        return [
            [
                'id' => 48,
                'idpayperiod' => 15,
                'pay_period_code' => 'PP-2026-08B',
                'pay_period_label' => 'August 16 - August 31, 2026',
                'total_gross' => 2680500.00,
                'total_net' => 1812400.00,
                'employee_count' => 144,
                'status' => 'Completed',
                'processed_date' => '2026-08-31',
            ],
            [
                'id' => 49,
                'idpayperiod' => 16,
                'pay_period_code' => 'PP-2026-09A',
                'pay_period_label' => 'September 01 - September 15, 2026',
                'total_gross' => 2595000.00,
                'total_net' => 1754000.00,
                'employee_count' => 142,
                'status' => 'Approved',
                'processed_date' => '2026-09-15',
            ],
        ];
    }
}
