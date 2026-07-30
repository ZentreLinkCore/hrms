<?php

namespace App\Handlers\Company;

use App\Handlers\Handler;
use App\Handlers\HandleGlobal;
use App\Models\Company;
use App\Models\TransLog;
use Illuminate\Support\Facades\DB;

/**
 * UpdateEmployerDetailsHandler
 *
 * Updates the primary employer record and writes one field-level audit entry
 * into `translog` for every changed value.
 */
class UpdateEmployerDetailsHandler extends Handler
{
    /** Fields accepted from the request payload. */
    private const UPDATABLE_FIELDS = [
        'companyname', 'trade_name', 'email', 'cnumber', 'fnumber', 'website',
        'idind', 'idsize', 'unittype',
        'idbir', 'idsss', 'idhealth', 'idibig',
        'rdo', 'employername', 'signatory_position', 'signatory_pos_id',
        'addr_bldg', 'addr_street', 'addr_brgy', 'addr_city', 'addr_prov', 'addr_code',
        'mission', 'vision',
    ];

    /** Human-readable audit log labels per field. */
    private const FIELD_LOG_MAP = [
        'companyname'        => 'Company Name Updated',
        'trade_name'         => 'Company Trade Name Updated',
        'email'              => 'Company Email Updated',
        'cnumber'            => 'Company Contact Number Updated',
        'fnumber'            => 'Company Fax Number Updated',
        'website'            => 'Company Website Updated',
        'idind'              => 'Company Industry Updated',
        'idsize'             => 'Company Size Updated',
        'unittype'           => 'Company Unit Type Updated',
        'idbir'              => 'Company BIR TIN Updated',
        'idsss'              => 'Company SSS Employer ID Updated',
        'idhealth'           => 'Company PhilHealth PEN Updated',
        'idibig'             => 'Company Pag-IBIG MID Updated',
        'rdo'                => 'Company BIR RDO Updated',
        'employername'       => 'Authorized Signatory Name Updated',
        'signatory_position' => 'Authorized Signatory Position Updated',
        'signatory_pos_id'   => 'Authorized Signatory Position ID Updated',
        // NOTE: keep the substring "add" out of these labels — TransLog::resolveActionType()
        // sniffs the description and would classify "...Address Updated" as an INSERT.
        'addr_bldg'          => 'Company Building Updated',
        'addr_street'        => 'Company Street Updated',
        'addr_brgy'          => 'Company Barangay Updated',
        'addr_city'          => 'Company City Updated',
        'addr_prov'          => 'Company Province Updated',
        'addr_code'          => 'Company Zip Code Updated',
        'mission'            => 'Company Mission Updated',
        'vision'             => 'Company Vision Updated',
    ];

    /**
     * @param  array    $data    Validated payload from the request.
     * @param  int|null $userId  Authenticated user ID (auth()->id()).
     */
    public static function execute(array $data = [], ?int $userId = null): Company
    {
        return DB::transaction(function () use ($data, $userId) {
            $company = Company::first() ?? new Company();

            $payload = self::buildPayload($data);

            // Snapshot before the write so the audit trail can diff old vs new.
            $oldValues = $company->only(array_keys($payload));

            $company->fill($payload)->save();
            $company->refresh();

            foreach ($oldValues as $field => $oldValue) {
                $newValue = $company->{$field};

                if ((string) $oldValue === (string) $newValue) {
                    continue;
                }

                TransLog::logAction(
                    self::FIELD_LOG_MAP[$field] ?? "Company {$field} Updated",
                    self::displayValue($field, $oldValue),
                    self::displayValue($field, $newValue),
                    TransLog::MODULE_HR_ACCESS,
                    null,
                    TransLog::ACTION_UPDATE,
                    $userId
                );
            }

            return $company;
        });
    }

    /** Reduce the request payload to writable company columns. */
    private static function buildPayload(array $data): array
    {
        return array_intersect_key($data, array_flip(self::UPDATABLE_FIELDS));
    }

    /**
     * Resolve a lookup id to its human-readable label so the audit trail reads
     * as "Private" rather than "2".
     */
    private static function displayValue(string $field, mixed $value): string
    {
        return match ($field) {
            'idind'    => self::industryLabel($value),
            'idsize'   => Company::COMPANY_SIZES[$value] ?? (string) $value,
            'unittype' => Company::UNIT_TYPES[$value] ?? (string) $value,
            default    => (string) $value,
        };
    }

    private static function industryLabel(mixed $id): string
    {
        $industries = HandleGlobal::getFilterCompanyIndustry();
        $index      = array_search($id, array_column($industries, 'id'));

        return $index !== false ? $industries[$index]['text'] : (string) $id;
    }
}
