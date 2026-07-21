// types.alphalist_schedule_1.ts — BIR Alphalist Schedule 1 Types
// Field names map to:
//   ytd_details (annualization figures: gross_amount, nontaxincome, totaltaxcompincome, tax_due, wtax, tax_refund, tax_payable, etc.)
//   vw_accounts_details (identity: empid, fullname, tin_no, address, civil_status, dependents, unit, position)

export interface AlphalistSchedule1Employee {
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

  // Present Employer compensation
  gross_amount: number;
  nontaxincome: number;
  bs250kbelow: number;
  max90k: number;
  deminimis: number;
  nontaxsof: number;
  gov_contri: number;
  taxbasicsalary: number;
  excess90k: number;
  taxsof: number;
  totaltaxcompincome: number;

  // Previous Employer compensation
  prev_employername: string | null;
  prev_tin: string | null;
  prev_gross_amount: number;
  prev_nontaxincome: number;
  prev_taxincome: number;
  prev_wtax: number;

  // Combined totals
  total_taxable_combined: number;
  substituted_filing: 'Yes' | 'No';

  // Tax adjustments
  tax_due: number;
  wtaxjannov: number;
  wtaxdec: number;
  wtax: number;
  tax_refund: number;
  tax_payable: number;
}

export interface AlphalistSchedule1Totals {
  gross_amount: number;
  nontaxincome: number;
  bs250kbelow: number;
  max90k: number;
  deminimis: number;
  nontaxsof: number;
  gov_contri: number;
  taxbasicsalary: number;
  excess90k: number;
  taxsof: number;
  totaltaxcompincome: number;

  prev_gross_amount: number;
  prev_nontaxincome: number;
  prev_taxincome: number;
  prev_wtax: number;

  total_taxable_combined: number;

  tax_due: number;
  wtaxjannov: number;
  wtaxdec: number;
  wtax: number;
  tax_refund: number;
  tax_payable: number;
}

export interface AlphalistSchedule1Stats {
  headcount: number;
  totalGross: number;
  totalTaxDue: number;
  totalTaxWithheld: number;
}

export interface AlphalistSchedule1Response {
  year: number;
  years: number[];
  employees: AlphalistSchedule1Employee[];
  totals: AlphalistSchedule1Totals;
  count: number;
}
