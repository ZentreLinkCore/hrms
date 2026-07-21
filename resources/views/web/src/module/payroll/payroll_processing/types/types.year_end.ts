export interface YearEndEmployee {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  employee_type: string;
  profile?: string | null;

  // YTD aggregation & BIR fields (Σ payroll_run_detail across the year)
  ytd_gross: number;
  thirteenth_pay?: number;
  max90k?: number;
  excess90k?: number;
  taxsof?: number;
  nontaxincome?: number;
  taxbasicsalary?: number;
  totaltaxcompincome?: number;
  ytd_sss: number;
  ytd_philhealth: number;
  ytd_pagibig: number;
  ytd_taxable: number;          // ytd_gross − Σ(SSS + PhilHealth + Pag-IBIG) − non-taxable allocations
  ytd_tax_withheld: number;     // Σ withholding_tax across the year

  // Annualization (BIR annual tax table applied to ytd_taxable)
  annual_tax_due: number;
  adjustment: number;           // annual_tax_due − ytd_tax_withheld; negative = refund, positive = collectible
  resulting_net: number;        // -adjustment; amount added to (refund) or deducted from (collectible) final net pay

  payroll_status: 'Pending' | 'Processed' | 'Closed';
  last_processed: string | null;
  breakdown_json?: YearEndBreakdown | null;
}

export interface YearEndBreakdown {
  ytd_gross: number;
  ytd_sss: number;
  ytd_philhealth: number;
  ytd_pagibig: number;
  ytd_taxable: number;
  annual_tax_due: number;
  ytd_tax_withheld: number;
  adjustment: number;
  resulting_net: number;
}

export interface YearEndPeriod {
  year: number;
  tk_process_status: number;  // 1 = closed/locked, 0 = open
  pay_process_status: number; // 1 = closed/locked, 0 = open
}

export interface YearEndGates {
  tk_closed: boolean;
  pay_processed: boolean;
}
