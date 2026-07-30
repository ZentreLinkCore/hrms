<?php

namespace App\Queries\Company;

use App\Queries\Query;
use Illuminate\Support\Facades\DB;

/**
 * GetEmployerDetailsQuery
 *
 * Reads the primary employer record and returns the shape consumed by the
 * payroll Government Routines employer-details pages (BIR / SSS / PhilHealth /
 * Pag-IBIG).
 *
 * Response shape:
 *   { company: {...}, lookups: { employees: [...] } }
 *
 * NOTE: this is deliberately NOT the same payload as the HR portal's
 * CompanyProfileController@index — that endpoint keeps its own legacy shape
 * (flat addr_* columns + filter + attachment) and its own consumers.
 */
class GetEmployerDetailsQuery extends Query
{
    /**
     * Position keywords that qualify an employee as an authorized statutory
     * signatory. Government returns require an officer/head-level signatory, so
     * rank-and-file employees are filtered out of the picker.
     */
    private const SIGNATORY_KEYWORDS = [
        'manager', 'director', 'head', 'chief', 'president', 'vp',
        'vice president', 'officer', 'supervisor', 'lead', 'administrator',
        'executive', 'superintendent', 'partner', 'owner', 'ceo', 'cfo', 'coo',
    ];

    public static function execute($params = []): array
    {
        $row = DB::table('company')->first();

        if (! $row) {
            return ['company' => null, 'lookups' => ['employees' => []]];
        }

        // The signatory position is stored denormalised on `company`; resolve the
        // position id from the positions table when only the label was saved.
        $signatoryPos   = $row->signatory_position ?? '';
        $signatoryPosId = $row->signatory_pos_id ?? null;

        if (! $signatoryPosId && $signatoryPos !== '') {
            $signatoryPosId = self::resolvePositionId($signatoryPos);
        }

        $addressParts = array_filter([
            $row->addr_bldg, $row->addr_street, $row->addr_brgy,
            $row->addr_city, $row->addr_prov, $row->addr_code,
        ]);

        return [
            'company' => [
                'id'                 => (int) $row->id,
                'companyname'        => $row->companyname ?? '',
                'trade_name'         => $row->trade_name ?? '',
                'employername'       => $row->employername ?? '',
                'signatory_position' => $signatoryPos,
                'signatory_pos_id'   => $signatoryPosId ? (int) $signatoryPosId : null,
                'rdo'                => $row->rdo ?? '',
                'unittype'           => $row->unittype ?? null,
                'profile'            => $row->profile ?? '',
                // Logos are moved to public/assets/images/profile/ by
                // CompanyProfileController@updateProfileImage — keep both in sync.
                'logo_url'           => ! empty($row->profile)
                    ? asset('assets/images/profile/' . ltrim($row->profile, '/'))
                    : null,
                'cnumber'            => $row->cnumber ?? '',
                'fnumber'            => $row->fnumber ?? '',
                'email'              => $row->email ?? '',
                'website'            => $row->website ?? '',
                'idbir'              => $row->idbir ?? '',
                'idsss'              => $row->idsss ?? '',
                'idhealth'           => $row->idhealth ?? '',
                'idibig'             => $row->idibig ?? '',
                'address' => [
                    'bldg'         => $row->addr_bldg ?? '',
                    'street'       => $row->addr_street ?? '',
                    'brgy'         => $row->addr_brgy ?? '',
                    'city'         => $row->addr_city ?? '',
                    'prov'         => $row->addr_prov ?? '',
                    'zip'          => $row->addr_code ?? '',
                    'full_address' => implode(', ', $addressParts),
                ],
                'idind'   => $row->idind ?? null,
                'idsize'  => $row->idsize ?? null,
                'mission' => $row->mission ?? '',
                'vision'  => $row->vision ?? '',
                'status'  => $row->status ?? 1,
            ],
            'lookups' => [
                'employees' => self::signatoryEmployees(),
            ],
        ];
    }

    /**
     * Officer/head-level employees eligible to sign statutory returns.
     * Falls back to the full roster when no position matches the keyword list,
     * so the picker is never empty on a freshly seeded database.
     *
     * @return array<int, array{id:int, empid:string, name:string, pos_id:int|null, position:string}>
     */
    private static function signatoryEmployees(): array
    {
        $employees = DB::table('vw_accounts_details')
            ->select('id', 'empid', 'fullname', 'fname', 'lname', 'pos_id', 'position')
            ->orderBy('fullname', 'asc')
            ->get()
            ->map(function ($emp) {
                $fullName = trim(($emp->fname ?? '') . ' ' . ($emp->lname ?? ''));

                return [
                    'id'       => (int) $emp->id,
                    'empid'    => $emp->empid ?? '',
                    'name'     => $fullName ?: ($emp->fullname ?? ''),
                    'pos_id'   => $emp->pos_id ? (int) $emp->pos_id : null,
                    'position' => $emp->position ?? '',
                ];
            })
            ->filter(fn ($emp) => $emp['name'] !== '')
            ->values()
            ->toArray();

        $signatories = array_values(array_filter($employees, function ($emp) {
            $position = mb_strtolower($emp['position']);

            foreach (self::SIGNATORY_KEYWORDS as $keyword) {
                if (str_contains($position, $keyword)) {
                    return true;
                }
            }

            return false;
        }));

        return $signatories ?: $employees;
    }

    /** Resolve a positions.id from a stored position label (case-insensitive). */
    private static function resolvePositionId(string $positionName): ?int
    {
        $id = DB::table('positions')
            ->where('status', 1)
            ->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($positionName))])
            ->value('id');

        return $id ? (int) $id : null;
    }
}
