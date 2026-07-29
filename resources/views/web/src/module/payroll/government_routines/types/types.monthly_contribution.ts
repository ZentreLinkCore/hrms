export type GovernmentAgencyType = 'all' | 'sss' | 'philhealth' | 'pagibig';
export type PeriodFilterMode = 'monthly' | 'period';

export interface SssContributionBreakdown {
  msc: number;
  ee: number;
  er: number;
  ec: number;
  wisp_ee: number;
  wisp_er: number;
  total: number;
}

export interface PhilhealthContributionBreakdown {
  msc: number;
  ee: number;
  er: number;
  total: number;
}

export interface PagibigContributionBreakdown {
  msc: number;
  ee: number;
  er: number;
  total: number;
}

export interface MonthlyContributionEmployee {
  idacct: number;
  empid: string;
  fullname: string;
  unit: string;
  position: string;
  gov_ids: {
    sss_no: string | null;
    philhealth_no: string | null;
    pagibig_no: string | null;
  };
  contributable_gross: number;
  sss: SssContributionBreakdown;
  philhealth: PhilhealthContributionBreakdown;
  pagibig: PagibigContributionBreakdown;
  total_employee_deduction: number;
  total_employer_liability: number;
  total_remittance: number;
  missing_id_warning: boolean;
}

export interface MonthlyContributionSummaryStats {
  agency: GovernmentAgencyType;
  period_mode: PeriodFilterMode;
  year: number;
  month: number;
  total_headcount: number;
  total_contributable_gross: number;
  total_ee_share: number;
  total_er_share: number;
  total_ec_share: number;
  total_wisp_ee: number;
  total_wisp_er: number;
  grand_total_remittance: number;
}

export interface AgencySummaryTotals {
  ee: number;
  er: number;
  ec?: number;
  wisp?: number;
  total: number;
}

export interface MonthlyContributionResponse {
  summary: MonthlyContributionSummaryStats;
  agency_breakdowns: {
    sss: AgencySummaryTotals;
    philhealth: AgencySummaryTotals;
    pagibig: AgencySummaryTotals;
  };
  employees: MonthlyContributionEmployee[];
  departments: string[];
  total: number;
  per_page: number;
  page: number;
}

export interface MonthlyContributionParams {
  agency?: GovernmentAgencyType;
  period_mode?: PeriodFilterMode;
  year?: number;
  month?: number;
  period_id?: number | null;
  department?: string;
  search?: string;
  include_draft?: boolean;
  page?: number;
  per_page?: number;
}
