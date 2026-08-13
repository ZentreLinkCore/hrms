<?php

namespace App\Handlers\Employee;

use App\Handlers\Handler;
use App\Models\EmployeeBenefitClaim;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class SubmitBenefitClaimHandler extends Handler
{
    /**
     * Submit a new benefit reimbursement claim.
     *
     * @param array $params  Keys: claim_type, amount, description, receipt (UploadedFile|null), idacct
     * @return array
     */
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $userId     = $params['idacct'] ?? Auth::id();
            $claimType  = $params['claim_type'] ?? null;
            $amount     = (float) ($params['amount'] ?? 0);
            $description = $params['description'] ?? null;
            $file       = $params['receipt_file'] ?? null; // UploadedFile instance

            if (!$claimType) {
                throw new Exception('Claim type is required.');
            }
            if ($amount <= 0) {
                throw new Exception('Claim amount must be greater than zero.');
            }

            // --- File upload (mirrors profile image pattern) ----------------
            $attachmentPath = null;
            if ($file && $file->isValid()) {
                $uploadDir      = public_path('assets/uploads/benefit_claims');
                $filename       = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
                $file->move($uploadDir, $filename);
                $attachmentPath = 'assets/uploads/benefit_claims/' . $filename;
            }

            // --- Persist claim ----------------------------------------------
            $claim = EmployeeBenefitClaim::create([
                'idacct'          => $userId,
                'claim_type'      => $claimType,
                'amount'          => $amount,
                'date_filed'      => now()->format('Y-m-d'),
                'description'     => $description,
                'attachment_path' => $attachmentPath,
                'status'          => 0, // Pending
            ]);

            return [
                'success' => true,
                'message' => 'Your benefit claim has been successfully submitted and is queued for review.',
                'data'    => [
                    'id'         => 'CLM-' . date('Y') . '-' . sprintf('%04d', $claim->id),
                    'db_id'      => $claim->id,
                    'claim_type' => $claim->claim_type,
                    'amount'     => (float) $claim->amount,
                    'date_filed' => $claim->date_filed->format('Y-m-d'),
                    'description'=> $claim->description,
                    'status'     => 0,
                    'receipt'    => $attachmentPath,
                ],
            ];
        });
    }
}
