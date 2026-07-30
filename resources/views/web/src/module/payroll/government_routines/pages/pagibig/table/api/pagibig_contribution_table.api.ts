import http from '@/app/axios/axiosInstance';
import type { PagibigContributionRule, PagibigLookupResult } from '../types/types.pagibig_contribution';

export const pagibigContributionTableApi = {
  // GET /api/payroll/pagibig-contribution-table
  getTable: async (year?: number | string): Promise<PagibigContributionRule[]> => {
    const params: Record<string, any> = {};
    if (year && year !== 'all') {
      params.year = year;
    }
    const response = await http.get('api/payroll/pagibig-contribution-table', { params });
    const res = response.data;
    const items = res.rules || (res.paginated ? res.paginated.data : []) || res.data || [];
    return items.map((r: any) => ({
      id: r.id,
      description: r.description,
      effective_year: Number(r.effective_year),
      effective_date: r.effective_date ? String(r.effective_date).split('T')[0] : '',
      monthly_compensation_from: Number(r.monthly_compensation_from),
      monthly_compensation_to: r.monthly_compensation_to !== null && r.monthly_compensation_to !== undefined ? Number(r.monthly_compensation_to) : null,
      ee_rate: Number(r.ee_rate),
      er_rate: Number(r.er_rate),
      max_monthly_compensation: Number(r.max_monthly_compensation),
      max_ee_contribution: Number(r.max_ee_contribution),
      max_er_contribution: Number(r.max_er_contribution),
      is_active: Boolean(r.is_active),
      notes: r.notes || '',
      created_at: r.created_at,
      updated_at: r.updated_at,
    }));
  },

  // GET /api/payroll/pagibig-contribution-table/lookup
  lookupSalary: async (salary: number, voluntaryEe: number = 0, year: number = 2026): Promise<PagibigLookupResult> => {
    const response = await http.get('api/payroll/pagibig-contribution-table/lookup', {
      params: { salary, voluntary_ee: voluntaryEe, year },
    });
    const data = response.data.data;
    return {
      salary: Number(data.salary),
      salary_basis: Number(data.salary_basis),
      ee_rate: Number(data.ee_rate),
      er_rate: Number(data.er_rate),
      mandatory_ee: Number(data.mandatory_ee),
      mandatory_er: Number(data.mandatory_er),
      voluntary_ee: Number(data.voluntary_ee),
      total_ee: Number(data.total_ee),
      total_er: Number(data.total_er),
      total_contribution: Number(data.total_contribution),
      max_monthly_compensation: Number(data.max_monthly_compensation),
      rule_applied: data.rule_applied,
    };
  },

  // POST / PUT /api/payroll/pagibig-contribution-table
  saveRule: async (rule: Partial<PagibigContributionRule>): Promise<PagibigContributionRule> => {
    if (rule.id) {
      const response = await http.put(`api/payroll/pagibig-contribution-table/${rule.id}`, rule);
      return response.data.data;
    } else {
      const response = await http.post('api/payroll/pagibig-contribution-table', rule);
      return response.data.data;
    }
  },

  // DELETE /api/payroll/pagibig-contribution-table/:id
  deleteRule: async (id: number): Promise<void> => {
    await http.delete(`api/payroll/pagibig-contribution-table/${id}`);
  },
};
