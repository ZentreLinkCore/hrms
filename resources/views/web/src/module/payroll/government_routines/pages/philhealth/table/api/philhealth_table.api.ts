import http from '@/app/axios/axiosInstance';
import type {
  PhilhealthContributionSchedule,
  PhilhealthTableFilter,
  PhilhealthSummaryStats,
  PhilhealthCalculationResult,
} from '../types/types.philhealth_contribution';

export function usePhilhealthContributionTableApi() {
  return {
    getSchedules: async (filters: PhilhealthTableFilter = {}): Promise<{
      data: PhilhealthContributionSchedule[];
      total: number;
      stats: PhilhealthSummaryStats;
    }> => {
      const response = await http.get('api/payroll/philhealth-contribution-table', {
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
      const items: PhilhealthContributionSchedule[] = (paginated.data || []).map((item: any) => ({
        id: item.id,
        description: item.description,
        effective_year: Number(item.effective_year),
        effective_date: item.effective_date,
        salary_floor: Number(item.salary_floor),
        salary_ceiling: Number(item.salary_ceiling),
        contribution_rate: Number(item.contribution_rate),
        ee_share_ratio: Number(item.ee_share_ratio),
        er_share_ratio: Number(item.er_share_ratio),
        is_active: item.is_active ? 1 : 0,
        notes: item.notes,
        created_by: item.created_by,
        updated_by: item.updated_by,
        created_at: item.created_at,
        updated_at: item.updated_at,
      }));

      const rawStats = res.stats || {};
      const stats: PhilhealthSummaryStats = {
        effective_year: Number(rawStats.effective_year || 2026),
        active_schedules_count: Number(rawStats.active_schedules_count || 0),
        salary_floor: Number(rawStats.salary_floor || 10000.00),
        salary_ceiling: Number(rawStats.salary_ceiling || 100000.00),
        contribution_rate: Number(rawStats.contribution_rate || 5.00),
        max_total_contribution: Number(rawStats.max_total_contribution || 5000.00),
        max_ee_share: Number(rawStats.max_ee_share || 2500.00),
        max_er_share: Number(rawStats.max_er_share || 2500.00),
        last_updated: rawStats.last_updated || '2026-01-01',
      };

      return {
        data: items,
        total: Number(paginated.total || 0),
        stats,
      };
    },

    createSchedule: async (payload: Partial<PhilhealthContributionSchedule>): Promise<{
      success: boolean;
      data: PhilhealthContributionSchedule;
      message: string;
    }> => {
      const response = await http.post('api/payroll/philhealth-contribution-table', payload);
      return {
        success: true,
        data: response.data.data,
        message: response.data.message || 'PhilHealth Contribution Schedule created successfully.',
      };
    },

    updateSchedule: async (id: number, payload: Partial<PhilhealthContributionSchedule>): Promise<{
      success: boolean;
      data: PhilhealthContributionSchedule;
      message: string;
    }> => {
      const response = await http.put(`api/payroll/philhealth-contribution-table/${id}`, payload);
      return {
        success: true,
        data: response.data.data,
        message: response.data.message || 'PhilHealth Contribution Schedule updated successfully.',
      };
    },

    deleteSchedule: async (id: number): Promise<{ success: boolean; message: string }> => {
      const response = await http.delete(`api/payroll/philhealth-contribution-table/${id}`);
      return {
        success: true,
        message: response.data.message || 'PhilHealth Contribution Schedule deleted successfully.',
      };
    },

    calculateContribution: async (
      monthlyBasicSalary: number,
      year: number = 2026
    ): Promise<PhilhealthCalculationResult> => {
      const response = await http.get('api/payroll/philhealth-contribution-table/lookup', {
        params: { salary: monthlyBasicSalary, year },
      });
      const data = response.data.data;
      return {
        monthly_basic_salary: Number(data.monthly_basic_salary),
        effective_year: Number(data.effective_year),
        salary_floor: Number(data.salary_floor),
        salary_ceiling: Number(data.salary_ceiling),
        contribution_rate: Number(data.contribution_rate),
        ee_share_ratio: Number(data.ee_share_ratio),
        er_share_ratio: Number(data.er_share_ratio),
        contributable_salary: Number(data.contributable_salary),
        salary_basis: Number(data.salary_basis),
        total_contribution: Number(data.total_contribution),
        ee_share: Number(data.ee_share),
        er_share: Number(data.er_share),
        threshold_status: data.threshold_status,
        notes: data.notes,
      };
    },
  };
}
