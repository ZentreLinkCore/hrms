<?php

namespace App\Http\Controllers\admin;

use App\Models\PayrollPolicySetting;
use App\Support\PayrollPolicy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PayrollPolicyController extends Controller
{
    /**
     * GET /api/admin/payroll-settings
     * Returns all policy settings as a flat { key: value } map along with
     * full setting metadata for the admin UI.
     */
    private array $defaultSettings = [
        'special_pay_mode' => [
            'value'       => 'separate',
            'label'       => 'Special Pay Processing Mode',
            'description' => 'Controls whether bonus and special pay runs are processed as a separate off-cycle run (with separate payslips) or automatically merged into regular payroll cycles.',
        ],
        'retro_pay_mode' => [
            'value'       => 'separate',
            'label'       => 'Retro Pay Processing Mode',
            'description' => 'Controls whether backdated salary adjustments are processed as a separate retro cycle (visible Retro Active tab) or automatically merged into regular payroll runs.',
        ],
        'retro_tax_method' => [
            'value'       => 'flat_10',
            'label'       => 'Retro Pay Tax Calculation',
            'description' => 'Determines the withholding tax rate applied to retroactive pay earnings.',
        ],
        'default_days_per_month' => [
            'value'       => '26',
            'label'       => 'Default Monthly Days Basis',
            'description' => 'Standard monthly working days divisor used to compute daily rates when account job settings are unspecified.',
        ],
        'statutory_deduction_timing' => [
            'value'       => 'split_equal',
            'label'       => 'Statutory Contributions Schedule',
            'description' => 'Default cutoff schedule for deducting SSS, PhilHealth, and Pag-IBIG contributions.',
        ],
    ];

    /**
     * GET /api/admin/payroll-settings
     */
    public function index(): JsonResponse
    {
        foreach ($this->defaultSettings as $key => $meta) {
            PayrollPolicySetting::firstOrCreate(
                ['key' => $key],
                [
                    'value'       => $meta['value'],
                    'label'       => $meta['label'],
                    'description' => $meta['description'],
                ]
            );
        }

        $settings = PayrollPolicySetting::orderBy('id')->get();

        return response()->json([
            'settings' => $settings,
            'map'      => $settings->pluck('value', 'key'),
        ]);
    }

    /**
     * POST /api/admin/payroll-settings
     */
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'settings'   => ['required', 'array'],
            'settings.*' => ['required', 'string', 'max:255'],
        ]);

        $updated = [];

        foreach ($data['settings'] as $key => $value) {
            $row = PayrollPolicySetting::where('key', $key)->first();
            if (!$row) {
                if (isset($this->defaultSettings[$key])) {
                    $row = new PayrollPolicySetting();
                    $row->key         = $key;
                    $row->label       = $this->defaultSettings[$key]['label'];
                    $row->description = $this->defaultSettings[$key]['description'];
                } else {
                    continue;
                }
            }

            $row->value      = $value;
            $row->updated_by = $request->user()?->id;
            $row->save();

            $updated[$key] = $value;
        }

        PayrollPolicy::bust();

        return response()->json([
            'message' => 'Policy settings updated.',
            'updated' => $updated,
        ]);
    }
}
