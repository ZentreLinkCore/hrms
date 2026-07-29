import http from '@/app/axios/axiosInstance';
import type {
  SssContributionBracket,
  SssContributionTableFilter,
  SssContributionSummaryStats,
  SssBracketLookupResult,
} from '../types/types.sss_contribution_table';

export function useSssContributionTableApi() {
  return {
    getBrackets: async (filters: SssContributionTableFilter = {}): Promise<{
      data: SssContributionBracket[];
      total: number;
      stats: SssContributionSummaryStats;
    }> => {
      const response = await http.get('api/payroll/sss-contribution-table', {
        params: {
          search: filters.search,
          year: filters.effective_year,
          status: filters.is_active,
          page: filters.page || 1,
          entries: filters.per_page || 10,
        },
      });

      const res = response.data;
      const paginated = res.paginated || res.data || {};

      return {
        data: paginated.data || [],
        total: paginated.total || 0,
        stats: res.stats || {
          effective_year: 2026,
          active_brackets_count: paginated.total || 0,
          min_msc: 4000.00,
          max_msc: 35000.00,
          regular_rate_label: '14.0% (9.5% ER / 4.5% EE)',
          wisp_threshold_label: 'MSC > ₱20,000.00 Cap',
          last_updated: '2026-01-01',
        },
      };
    },

    createBracket: async (payload: Partial<SssContributionBracket>): Promise<{ success: boolean; data: SssContributionBracket; message: string }> => {
      const response = await http.post('api/payroll/sss-contribution-table', payload);
      return {
        success: true,
        data: response.data.data,
        message: response.data.message || 'SSS Contribution Bracket saved successfully.',
      };
    },

    updateBracket: async (id: number, payload: Partial<SssContributionBracket>): Promise<{ success: boolean; data: SssContributionBracket; message: string }> => {
      const response = await http.put(`api/payroll/sss-contribution-table/${id}`, payload);
      return {
        success: true,
        data: response.data.data,
        message: response.data.message || 'SSS Contribution Bracket updated successfully.',
      };
    },

    deleteBracket: async (id: number): Promise<{ success: boolean; message: string }> => {
      const response = await http.delete(`api/payroll/sss-contribution-table/${id}`);
      return {
        success: true,
        message: response.data.message || 'SSS Contribution Bracket deleted successfully.',
      };
    },

    lookupBracket: async (salary: number, year: number = 2026): Promise<SssBracketLookupResult> => {
      const response = await http.get('api/payroll/sss-contribution-table/lookup', {
        params: { salary, year },
      });
      const data = response.data.data;
      return {
        salary: data.salary_input || salary,
        effective_year: data.effective_year || year,
        matched_bracket: data.found ? data : undefined,
        msc: data.msc,
        ee_regular: data.ee_regular,
        er_regular: data.er_regular,
        ec_share: data.ec_share,
        wisp_ee: data.wisp_ee,
        wisp_er: data.wisp_er,
        total_ee: data.total_ee,
        total_er: data.total_er,
        total_contribution: data.total_contribution,
        is_wisp_applicable: data.msc > 20000,
        notes: data.msc > 20000
          ? `MSC ₱${Number(data.msc).toLocaleString('en-US', { minimumFractionDigits: 2 })} exceeds ₱20,000.00 cap. Mandatory WISP Provident Fund split applied (EE 4.5%, ER 9.5%).`
          : `Standard SSS regular contribution schedule under RA 11199.`,
      };
    },

    importSchedule: async (file: File, year: number): Promise<{ success: boolean; imported_count: number; message: string }> => {
      const formData = new FormData();
      formData.append('file', file);
      formData.append('year', year.toString());

      const response = await http.post('api/payroll/sss-contribution-table/import', formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
      });

      return {
        success: true,
        imported_count: response.data.imported_count || 0,
        message: response.data.message || `Successfully imported schedule for year ${year}.`,
      };
    },
  };
}
