export interface PagibigContributionRule {
  id?: number;
  description: string;
  effective_year: number;
  effective_date: string;
  monthly_compensation_from: number;
  monthly_compensation_to: number | null;
  ee_rate: number; // Decimal rate e.g. 0.0100 for 1%, 0.0200 for 2%
  er_rate: number; // Decimal rate e.g. 0.0200 for 2%
  max_monthly_compensation: number; // Maximum monthly compensation limit (e.g. 10000)
  max_ee_contribution: number; // Maximum mandatory EE contribution cap (e.g. 200)
  max_er_contribution: number; // Maximum mandatory ER contribution cap (e.g. 200)
  is_active: boolean;
  notes?: string;
  created_at?: string;
  updated_at?: string;
}

export interface PagibigLookupResult {
  salary: number;
  salary_basis: number;
  ee_rate: number;
  er_rate: number;
  mandatory_ee: number;
  mandatory_er: number;
  voluntary_ee: number;
  total_ee: number;
  total_er: number;
  total_contribution: number;
  max_monthly_compensation: number;
  rule_applied: string;
}

export interface PagibigTableStats {
  effective_year: number;
  max_monthly_compensation: number;
  max_ee_contribution: number;
  max_er_contribution: number;
  total_rules: number;
  active_rules: number;
}
