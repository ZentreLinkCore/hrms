export type PayrollFrequency = 'DAILY' | 'WEEKLY' | 'BI_WEEKLY' | 'SEMI_MONTHLY' | 'MONTHLY' | 'ANNUAL';

export interface BirPeriodicTaxBracket {
  id: number;
  effective_date: string;
  payroll_frequency: PayrollFrequency;
  taxable_compensation_from: number;
  taxable_compensation_to: number | null;
  fixed_tax_amount: number;
  tax_rate_percent: number;
  excess_over_amount: number;
  is_active: boolean;
  created_at?: string;
  updated_at?: string;
}

export interface TaxLookupPayload {
  payroll_frequency: PayrollFrequency;
  taxable_compensation: number;
  effective_date?: string;
}

export interface TaxLookupResult {
  taxable_compensation: number;
  payroll_frequency: PayrollFrequency;
  matched_bracket: BirPeriodicTaxBracket | null;
  excess_amount: number;
  percentage_tax: number;
  fixed_tax: number;
  total_withholding_tax: number;
}

export interface BirPeriodicTaxFilter {
  payroll_frequency?: PayrollFrequency;
  status?: string;
  search?: string;
  effective_date?: string;
}

export interface BirPeriodicTaxSummaryStats {
  total_brackets: number;
  active_frequency: PayrollFrequency;
  exemption_threshold: number;
  top_rate: number;
  effective_date: string;
}

export interface BirPeriodicTaxFormData {
  id?: number;
  effective_date: string;
  payroll_frequency: PayrollFrequency;
  taxable_compensation_from: number;
  taxable_compensation_to: number | null;
  fixed_tax_amount: number;
  tax_rate_percent: number;
  excess_over_amount: number;
  is_active: boolean;
}
