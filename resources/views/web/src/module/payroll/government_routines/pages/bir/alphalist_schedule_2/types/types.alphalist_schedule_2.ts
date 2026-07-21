// types.alphalist_schedule_2.ts — BIR Alphalist Schedule 2 Types
// Field names map to identity parameters, SMW setup, and exempt pay components.

export interface AlphalistSchedule2Employee {
  id: number;
  empid: string;
  fullname: string;
  tin_no: string | null;
  address: string | null;
  civil_status: string | null;
  dependents: number;
  unit: string;
  position: string;
  emp_status: string;
  sdate: string | null;
  edate: string | null;

  // SMW Specific Rate Settings
  smw_day: number;
  smw_month: number;
  smw_year: number;
  factor: number;

  // Present Employer Exempt Compensation Items (RA 9504)
  basic_pay_exempt: number;
  holiday_pay_exempt: number;
  ot_pay_exempt: number;
  night_diff_exempt: number;
  hazard_pay_exempt: number;
  max90k: number;
  deminimis: number;
  gov_contri: number;
  nontaxsof: number;
  nontaxincome: number; // Total non-taxable present

  // Present Employer Taxable Items (e.g. commission / excess of limits)
  excess90k: number;
  taxsof: number;
  totaltaxcompincome: number; // Total taxable present
  gross_amount: number;

  // Previous Employer Compensation (if MWE previously)
  prev_employername: string | null;
  prev_tin: string | null;
  prev_gross_amount: number;
  prev_nontaxincome: number;
  prev_taxincome: number;
  prev_wtax: number;

  // Combined totals & adjustments
  total_taxable_combined: number;
  substituted_filing: 'Yes' | 'No';
  tax_due: number;
  wtaxjannov: number;
  wtaxdec: number;
  wtax: number;
  tax_refund: number;
  tax_payable: number;
}

export interface AlphalistSchedule2Totals {
  basic_pay_exempt: number;
  holiday_pay_exempt: number;
  ot_pay_exempt: number;
  night_diff_exempt: number;
  hazard_pay_exempt: number;
  max90k: number;
  deminimis: number;
  gov_contri: number;
  nontaxsof: number;
  nontaxincome: number;

  excess90k: number;
  taxsof: number;
  totaltaxcompincome: number;
  gross_amount: number;

  prev_gross_amount: number;
  prev_nontaxincome: number;
  prev_taxincome: number;
  prev_wtax: number;

  total_taxable_combined: number;
  tax_due: number;
  wtaxjannov: number;
  wtax: number;
  tax_refund: number;
  tax_payable: number;
}

export interface AlphalistSchedule2Stats {
  headcount: number;
  totalExemptCompensation: number;
}

export interface AlphalistSchedule2Response {
  year: number;
  years: number[];
  employees: AlphalistSchedule2Employee[];
  totals: AlphalistSchedule2Totals;
  count: number;
}
