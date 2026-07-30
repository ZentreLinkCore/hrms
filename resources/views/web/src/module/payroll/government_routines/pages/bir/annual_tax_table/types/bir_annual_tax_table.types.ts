export interface BirAnnualTaxBracket {
  id: number;
  effective_date: string;
  taxable_income_from: number;
  taxable_income_to: number | null;
  fixed_tax_amount: number;
  tax_rate_percent: number;
  excess_over_amount: number;
  is_active: boolean;
  created_at?: string;
  updated_at?: string;
}

export interface BirAnnualTaxFormData {
  id?: number;
  effective_date: string;
  taxable_income_from: number;
  taxable_income_to: number | null;
  fixed_tax_amount: number;
  tax_rate_percent: number;
  excess_over_amount: number;
  is_active: boolean;
}

export interface AnnualTaxLookupPayload {
  annual_taxable_income: number;
  ytd_tax_withheld?: number;
  effective_date?: string;
}

export interface AnnualTaxLookupResult {
  annual_taxable_income: number;
  annual_tax_due: number;
  ytd_tax_withheld: number;
  tax_adjustment: number;
  adjustment_type: 'REFUND' | 'COLLECTIBLE' | 'NEUTRAL' | 'NONE';
  matched_bracket: BirAnnualTaxBracket | null;
}

export interface BirAnnualTaxSummaryStats {
  effective_date: string;
  total_brackets: number;
  exemption_threshold: number;
  top_rate: number;
}
