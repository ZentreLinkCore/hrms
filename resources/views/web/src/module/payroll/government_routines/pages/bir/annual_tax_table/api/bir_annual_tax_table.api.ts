import type {
  BirAnnualTaxBracket,
  BirAnnualTaxFormData,
  AnnualTaxLookupPayload,
  AnnualTaxLookupResult,
} from '../types/bir_annual_tax_table.types';

// Gate 1 (Design-First): Hardcoded static TRAIN Law RR 2-2023 annual tax brackets.
// TODO(backend): /webkit.backend-implement replaces these with live http.get/post/put/delete calls.
const sampleBrackets: BirAnnualTaxBracket[] = [
  {
    id: 1,
    effective_date: '2023-01-01',
    taxable_income_from: 0.0,
    taxable_income_to: 250000.0,
    fixed_tax_amount: 0.0,
    tax_rate_percent: 0.0,
    excess_over_amount: 0.0,
    is_active: true,
  },
  {
    id: 2,
    effective_date: '2023-01-01',
    taxable_income_from: 250000.01,
    taxable_income_to: 400000.0,
    fixed_tax_amount: 0.0,
    tax_rate_percent: 15.0,
    excess_over_amount: 250000.0,
    is_active: true,
  },
  {
    id: 3,
    effective_date: '2023-01-01',
    taxable_income_from: 400000.01,
    taxable_income_to: 800000.0,
    fixed_tax_amount: 22500.0,
    tax_rate_percent: 20.0,
    excess_over_amount: 400000.0,
    is_active: true,
  },
  {
    id: 4,
    effective_date: '2023-01-01',
    taxable_income_from: 800000.01,
    taxable_income_to: 2000000.0,
    fixed_tax_amount: 102500.0,
    tax_rate_percent: 25.0,
    excess_over_amount: 800000.0,
    is_active: true,
  },
  {
    id: 5,
    effective_date: '2023-01-01',
    taxable_income_from: 2000000.01,
    taxable_income_to: 8000000.0,
    fixed_tax_amount: 402500.0,
    tax_rate_percent: 30.0,
    excess_over_amount: 2000000.0,
    is_active: true,
  },
  {
    id: 6,
    effective_date: '2023-01-01',
    taxable_income_from: 8000000.01,
    taxable_income_to: null,
    fixed_tax_amount: 2202500.0,
    tax_rate_percent: 35.0,
    excess_over_amount: 8000000.0,
    is_active: true,
  },
];

export function useBirAnnualTaxTableApi() {
  return {
    /**
     * Gate 1: Mock fetch for BIR annual tax brackets.
     * TODO(backend): Swap to http.get('api/payroll/bir-annual-tax-table', { params })
     */
    getBrackets: async (_params: Record<string, any> = {}): Promise<{ data: BirAnnualTaxBracket[]; total: number }> => {
      return new Promise((resolve) => {
        setTimeout(() => {
          resolve({
            data: [...sampleBrackets],
            total: sampleBrackets.length,
          });
        }, 150);
      });
    },

    /**
     * Gate 1: Mock save (create/update) for annual bracket.
     * TODO(backend): Swap to http.post/put('api/payroll/bir-annual-tax-table', payload)
     */
    saveBracket: async (payload: BirAnnualTaxFormData): Promise<{ message: string; data: BirAnnualTaxBracket }> => {
      return new Promise((resolve) => {
        setTimeout(() => {
          const bracket: BirAnnualTaxBracket = {
            id: payload.id || Math.floor(Math.random() * 1000) + 10,
            effective_date: payload.effective_date,
            taxable_income_from: payload.taxable_income_from,
            taxable_income_to: payload.taxable_income_to,
            fixed_tax_amount: payload.fixed_tax_amount,
            tax_rate_percent: payload.tax_rate_percent,
            excess_over_amount: payload.excess_over_amount,
            is_active: payload.is_active,
          };
          resolve({
            message: payload.id ? 'Annual tax bracket updated successfully.' : 'Annual tax bracket created successfully.',
            data: bracket,
          });
        }, 200);
      });
    },

    /**
     * Gate 1: Mock delete for annual bracket.
     * TODO(backend): Swap to http.delete(`api/payroll/bir-annual-tax-table/${id}`)
     */
    deleteBracket: async (id: number): Promise<{ message: string }> => {
      return new Promise((resolve) => {
        setTimeout(() => {
          resolve({ message: `Annual tax bracket #${id} deleted successfully.` });
        }, 150);
      });
    },

    /**
     * Gate 1: Interactive annual tax reconciliation calculator sandbox.
     * TODO(backend): Swap to http.get('api/payroll/bir-annual-tax-table/lookup', { params })
     */
    lookupTax: async (payload: AnnualTaxLookupPayload): Promise<AnnualTaxLookupResult> => {
      return new Promise((resolve) => {
        setTimeout(() => {
          const income = payload.annual_taxable_income || 0;
          const withheld = payload.ytd_tax_withheld || 0;

          let matched: BirAnnualTaxBracket | null = null;
          for (const b of sampleBrackets) {
            if (income >= b.taxable_income_from && (b.taxable_income_to === null || income <= b.taxable_income_to)) {
              matched = b;
              break;
            }
          }

          let annualTaxDue = 0;
          if (matched) {
            const excess = Math.max(0, income - matched.excess_over_amount);
            annualTaxDue = matched.fixed_tax_amount + excess * (matched.tax_rate_percent / 100);
          }

          annualTaxDue = Math.round(annualTaxDue * 100) / 100;
          const diff = Math.round((annualTaxDue - withheld) * 100) / 100;

          let adjustment_type: 'REFUND' | 'COLLECTIBLE' | 'NEUTRAL' | 'NONE' = 'NEUTRAL';
          if (diff < 0) adjustment_type = 'REFUND';
          else if (diff > 0) adjustment_type = 'COLLECTIBLE';
          else if (diff === 0 && income > 0) adjustment_type = 'NEUTRAL';
          else adjustment_type = 'NONE';

          resolve({
            annual_taxable_income: income,
            annual_tax_due: annualTaxDue,
            ytd_tax_withheld: withheld,
            tax_adjustment: Math.abs(diff),
            adjustment_type,
            matched_bracket: matched,
          });
        }, 200);
      });
    },
  };
}
