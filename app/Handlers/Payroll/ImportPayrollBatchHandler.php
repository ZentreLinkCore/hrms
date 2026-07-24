<?php

namespace App\Handlers\Payroll;

use App\Handlers\Handler;
use App\Models\PayPeriod;
use App\Models\AccountDetailVW;
use App\Models\TransactionTypes;
use App\Models\TransactionClass;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\UploadedFile;
use Exception;

class ImportPayrollBatchHandler extends Handler
{
    /**
     * Parse and validate an uploaded batch Excel/CSV file against a pay period.
     * Does NOT write to the database — returns a preview response.
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = [])
    {
        $idpayperiod = $params['idpayperiod'] ?? null;
        /** @var UploadedFile|null $file */
        $file        = $params['file'] ?? null;

        if (!$idpayperiod) {
            throw new Exception("Pay period ID is required.");
        }

        if (!$file || !($file instanceof UploadedFile)) {
            throw new Exception("Valid file upload is required.");
        }

        // 1. Validate Pay Period status
        $period = PayPeriod::find($idpayperiod);
        if (!$period) {
            throw new Exception("Pay period #{$idpayperiod} not found.");
        }
        if ((int)$period->pay_process_status === 1) {
            throw new Exception("Pay period '{$period->period}' is closed for payroll processing.");
        }

        // 2. Load lookups for fast in-memory validation
        $accounts = AccountDetailVW::all()->keyBy(function ($item) {
            return strtolower(trim($item->empid ?? ''));
        });

        $classes = TransactionClass::all()->keyBy('id');

        $transactionTypes = TransactionTypes::where('status', 1)->get()->keyBy(function ($item) {
            return strtolower(trim($item->code ?? ''));
        });

        // 3. Read sheet rows using Excel facade
        $sheets = Excel::toArray(new class {}, $file);
        if (empty($sheets) || empty($sheets[0])) {
            throw new Exception("The uploaded file contains no data rows.");
        }

        $rawRows = $sheets[0];
        if (count($rawRows) < 2) {
            throw new Exception("The uploaded file must contain a header row and at least one data row.");
        }

        // Parse header
        $headerRow = array_map(fn($h) => strtolower(trim((string)$h)), $rawRows[0]);
        $colIndexMap = [
            'empid'            => self::findHeaderIndex($headerRow, ['empid', 'employee_id', 'emp_id', 'id', 'employee id']),
            'transaction_type' => self::findHeaderIndex($headerRow, ['transaction_type', 'transaction_code', 'transtype', 'code', 'type', 'trans_type']),
            'amount'           => self::findHeaderIndex($headerRow, ['amount', 'value', 'total', 'amt']),
            'remarks'          => self::findHeaderIndex($headerRow, ['remarks', 'description', 'notes', 'comment', 'remark']),
        ];

        if ($colIndexMap['empid'] === null || $colIndexMap['transaction_type'] === null || $colIndexMap['amount'] === null) {
            throw new Exception("File header must contain 'empid', 'transaction_type' (code), and 'amount' columns.");
        }

        $previewRows = [];
        $totalValidAmount = 0.0;
        $validCount = 0;
        $invalidCount = 0;

        // 4. Iterate data rows starting at row 2 (index 1)
        for ($i = 1; $i < count($rawRows); $i++) {
            $row = $rawRows[$i];
            $rowNum = $i + 1; // 1-indexed row number matching Excel row number

            $empidRaw = trim((string)($row[$colIndexMap['empid']] ?? ''));
            $ttypeRaw = trim((string)($row[$colIndexMap['transaction_type']] ?? ''));
            $amountRaw = trim((string)($row[$colIndexMap['amount']] ?? ''));
            $remarksRaw = $colIndexMap['remarks'] !== null ? trim((string)($row[$colIndexMap['remarks']] ?? '')) : '';

            // Skip completely empty rows
            if ($empidRaw === '' && $ttypeRaw === '' && $amountRaw === '') {
                continue;
            }

            $errors = [];
            $account = null;
            $ttype = null;

            // Validate employee
            if ($empidRaw === '') {
                $errors[] = "Employee ID is missing";
            } else {
                $account = $accounts->get(strtolower($empidRaw));
                if (!$account) {
                    $errors[] = "Employee ID \"{$empidRaw}\" does not exist in masterlist";
                }
            }

            // Validate transaction type
            if ($ttypeRaw === '') {
                $errors[] = "Transaction type code is missing";
            } else {
                $ttype = $transactionTypes->get(strtolower($ttypeRaw));
                if (!$ttype) {
                    $errors[] = "Transaction type \"{$ttypeRaw}\" is unrecognised or disabled";
                }
            }

            // Validate amount
            $amount = null;
            if ($amountRaw === '' || !is_numeric($amountRaw)) {
                $errors[] = "Amount must be a valid numeric value";
            } else {
                $amount = (float)$amountRaw;
                if ($amount <= 0) {
                    $errors[] = "Amount must be a positive numeric value";
                }
            }

            $isValid = empty($errors);
            if ($isValid) {
                $validCount++;
                $totalValidAmount += $amount;
            } else {
                $invalidCount++;
            }

            // Determine kind from transaction class
            $kind = 'earning';
            if ($ttype) {
                $tclass = $classes->get($ttype->idclass);
                if ($tclass && !empty($tclass->transtype)) {
                    $kind = strtolower($tclass->transtype) === 'deduction' ? 'deduction' : 'earning';
                }
            }

            $previewRows[] = [
                'row_number'       => $rowNum,
                'empid'            => $empidRaw,
                'employee_name'    => $account ? trim("{$account->fname} {$account->lname}") : null,
                'department'       => $account->unit_name ?? 'General',
                'transaction_type' => $ttypeRaw,
                'transtype_name'   => $ttype->desc ?? null,
                'kind'             => $kind,
                'amount'           => $amount ?? 0.0,
                'remarks'          => $remarksRaw ?: null,
                'is_valid'         => $isValid,
                'errors'           => $errors,
            ];
        }

        return [
            'filename'           => $file->getClientOriginalName(),
            'total_rows'         => count($previewRows),
            'valid_rows_count'   => $validCount,
            'invalid_rows_count' => $invalidCount,
            'total_valid_amount' => round($totalValidAmount, 2),
            'rows'               => $previewRows,
        ];
    }

    private static function findHeaderIndex(array $headerRow, array $possibleNames): ?int
    {
        foreach ($headerRow as $index => $colName) {
            if (in_array($colName, $possibleNames)) {
                return $index;
            }
        }
        return null;
    }
}
