export interface PhilhealthContributionSchedule {
  id: number;
  description: string;
  effective_year: number;
  effective_date: string; // YYYY-MM-DD
  salary_floor: number;
  salary_ceiling: number;
  contribution_rate: number; // e.g. 5.00 (%)
  ee_share_ratio: number; // e.g. 50.00 (%)
  er_share_ratio: number; // e.g. 50.00 (%)
  is_active: boolean | number;
  notes?: string | null;
  created_by?: string | null;
  updated_by?: string | null;
  created_at?: string;
  updated_at?: string;
}

export interface PhilhealthTableFilter {
  search?: string;
  effective_year?: number | string | null;
  is_active?: number | string | boolean | null;
  page?: number;
  per_page?: number;
}

export interface PhilhealthSummaryStats {
  effective_year: number;
  active_schedules_count: number;
  salary_floor: number;
  salary_ceiling: number;
  contribution_rate: number;
  max_total_contribution: number;
  max_ee_share: number;
  max_er_share: number;
  last_updated: string;
}

export interface PhilhealthCalculationInput {
  monthly_basic_salary: number;
  effective_year?: number;
  schedule_id?: number;
}

export interface PhilhealthCalculationResult {
  monthly_basic_salary: number;
  effective_year: number;
  salary_floor: number;
  salary_ceiling: number;
  contribution_rate: number;
  ee_share_ratio: number;
  er_share_ratio: number;
  contributable_salary: number;
  salary_basis: number;
  total_contribution: number;
  ee_share: number;
  er_share: number;
  threshold_status: 'below_floor' | 'standard' | 'above_ceiling';
  notes: string;
}
