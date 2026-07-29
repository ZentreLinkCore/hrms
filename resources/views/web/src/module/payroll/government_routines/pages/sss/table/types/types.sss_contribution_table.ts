export interface SssContributionBracket {
  id: number;
  effective_year: number;
  effective_date: string;
  salary_min: number;
  salary_max: number | null; // null represents highest bracket ("and above")
  msc: number;
  ee_regular: number;
  er_regular: number;
  ec_share: number;
  wisp_ee: number;
  wisp_er: number;
  total_ee: number;
  total_er: number;
  total_contribution: number;
  is_active: boolean;
  created_by?: string | null;
  updated_by?: string | null;
  created_at?: string;
  updated_at?: string;
}

export interface SssContributionTableFilter {
  search?: string;
  effective_year?: number | string;
  is_active?: string | boolean;
  page?: number;
  per_page?: number;
}

export interface SssContributionSummaryStats {
  effective_year: number;
  active_brackets_count: number;
  min_msc: number;
  max_msc: number;
  regular_rate_label: string;
  wisp_threshold_label: string;
  last_updated: string;
}

export interface SssBracketLookupResult {
  salary: number;
  effective_year: number;
  matched_bracket: SssContributionBracket | null;
  msc: number;
  ee_regular: number;
  er_regular: number;
  ec_share: number;
  wisp_ee: number;
  wisp_er: number;
  total_ee: number;
  total_er: number;
  total_contribution: number;
  is_wisp_applicable: boolean;
  notes: string;
}

export interface SssBracketFormData {
  id?: number;
  effective_year: number;
  effective_date: string;
  salary_min: number;
  salary_max: number | null;
  is_top_bracket: boolean;
  msc: number;
  ee_regular: number;
  er_regular: number;
  ec_share: number;
  wisp_ee: number;
  wisp_er: number;
  is_active: boolean;
}
