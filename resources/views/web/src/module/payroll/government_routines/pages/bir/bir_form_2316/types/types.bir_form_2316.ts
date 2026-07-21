// types/types.bir_form_2316.ts — BIR Form 2316 (Certificate of Compensation Payment / Tax Withheld)
// Field names are sourced directly from:
//   ytd_details ($fillable — YtdDetail.php)
//   vw_accounts_details (AccountDetailVW.php)
//   company (employer header, via /companyProfile)

// ------- Roster -------

export interface Bir2316Employee {
  empid: string;
  fullname: string;
  tin_no: string | null;
  unit: string;
  position: string;
  // From ytd_details (annualization figures)
  taxbasicsalary: number;          // taxable basic salary
  totaltaxcompincome?: number;     // total taxable compensation income
  tax_due: number;                 // annual tax due
  tax_refund: number;              // > 0 → refund; mutually exclusive with tax_payable
  tax_payable: number;             // > 0 → collectible; mutually exclusive with tax_refund
  wtax: number;                    // total tax withheld
  is_finalized: boolean;           // true when the underlying year_end payroll_run.status = 1
}

export interface Bir2316RosterResponse {
  year: number;
  years: number[];
  employees: Bir2316Employee[];
  count: number;
}

// ------- Certificate -------

export interface EmployerHeader {
  // From company table (id = 1)
  idbir: string | null;     // employer TIN
  rdo: string | null;
  employername: string;     // registered name for BIR filings
  addr_bldg: string | null;
  addr_street: string | null;
  addr_brgy: string | null;
  addr_city: string | null;
  addr_prov: string | null;
  addr_code: string | null;
}

export interface EmployeeHeader {
  // From vw_accounts_details
  empid: string;
  fullname: string;
  tin_no: string | null;
  tin_date: string | null;
  bdate: string | null;
  birth_place: string | null;
  civil_status: string | null;
  dependents: number;
  spouse: string | null;
  address: string | null;
  zip_code: string | null;
  hire_date: string | null;
  separation_date: string | null;
  contact_number: string | null;
}

export interface ThirteenthMonthLine {
  // From payroll_run_detail (cycle = '13th') breakdown_json
  non_taxable: number;  // exempt portion (cap ₱90,000)
  taxable: number;      // excess over ₱90,000
}

export interface PreviousEmployerBlock {
  // From ytd_details prev_* columns (substituted filing)
  prev_employername: string;
  prev_regaddr: string | null;
  prev_tin: string | null;
  prev_code: string | null;
  prev_gross_amount: number;
  prev_taxincome: number;
  prev_nontaxincome: number;
  prev_additional_exclusion: number;
  prev_13th_month_pay: number;
  prev_deminimis: number;
  prev_wtax: number;
}

export interface Bir2316Certificate {
  // === Part II — Employer ===
  employer: EmployerHeader;

  // === Part I — Employee ===
  employee: EmployeeHeader;

  // === Part IV-A — Annualization Figures (from ytd_details) ===
  year: number;
  gross_amount: number;           // YTD gross compensation
  gov_contri: number;             // SSS + PhilHealth + Pag-IBIG contributions
  nontaxincome: number;           // total non-taxable income
  bs250kbelow: number;            // basic salary ≤ ₱250k exemption
  max90k: number;                 // 13th month / other benefits ≤ ₱90k exemption
  deminimis: number;              // de minimis non-taxable
  nontaxsof: number;              // other non-taxable SOF
  taxbasicsalary: number;         // taxable basic salary
  totaltaxcompincome: number;     // total taxable compensation income
  // BIR bracket trace
  bracket_min: number;
  fixed_tax: number;
  excess: number;
  rate: number;
  tox: number;
  tax_due: number;                // annual income tax due
  wtaxjannov: number;             // tax withheld Jan–Nov
  wtaxdec: number;                // tax withheld Dec
  wtax: number;                   // total tax withheld
  tax_refund: number;             // refund (excess withholding); 0 if collectible
  tax_payable: number;            // collectible (under-withholding); 0 if refund

  // === 13th Month / Other Benefits ===
  thirteenth_month: ThirteenthMonthLine | null;

  // === Previous Employer (substituted filing) — only when prev_employername is set ===
  previous_employer: PreviousEmployerBlock | null;
}

export type AdjustmentType = 'Refund' | 'Collectible' | 'Exempt';

export function resolveAdjustmentType(emp: Pick<Bir2316Employee, 'tax_refund' | 'tax_payable'>): AdjustmentType {
  if (emp.tax_refund > 0) return 'Refund';
  if (emp.tax_payable > 0) return 'Collectible';
  return 'Exempt';
}
