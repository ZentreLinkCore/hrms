import http from '@/app/axios/axiosInstance';
import type {
  PayrollRecurringEntry,
  TransactionTypeOption,
  EmployeeOption,
  PayPeriodOption,
  GenerateResult,
  RecurringEntriesFilter,
} from '../types/types.recurring_entries';

export function useRecurringEntriesApi() {
  return {
    /**
     * GET api/payroll/recurring-entries
     * Fetch paginated list of recurring entry templates with server-computed metrics.
     */
    getRecurringEntries: async (params: Partial<RecurringEntriesFilter> = {}): Promise<{
      data: PayrollRecurringEntry[];
      total: number;
      metrics?: {
        totalTemplatesCount: number;
        activeEarningsCount: number;
        activeDeductionsCount: number;
        totalActiveMonthlyAmount: number;
      };
    }> => {
      const response = await http.get('api/payroll/recurring-entries', { params });
      return response.data;
    },

    /**
     * POST api/payroll/recurring-entries / PUT api/payroll/recurring-entries/{id}
     * Save (create or update) a recurring entry template.
     */
    saveRecurringEntry: async (
      payload: Partial<PayrollRecurringEntry>
    ): Promise<PayrollRecurringEntry> => {
      if (payload.id) {
        const response = await http.put(`api/payroll/recurring-entries/${payload.id}`, payload);
        return response.data.data || response.data;
      } else {
        const response = await http.post('api/payroll/recurring-entries', payload);
        return response.data.data || response.data;
      }
    },

    /**
     * DELETE api/payroll/recurring-entries/{id}
     * Delete a recurring entry template.
     */
    deleteRecurringEntry: async (id: number): Promise<{ success: boolean }> => {
      const response = await http.delete(`api/payroll/recurring-entries/${id}`);
      return response.data;
    },

    /**
     * PUT api/payroll/recurring-entries/{id} (toggle active status)
     * Toggle the active status flag (1 | 0) of a template.
     */
    toggleActiveStatus: async (id: number, active: number): Promise<{ success: boolean }> => {
      const response = await http.put(`api/payroll/recurring-entries/${id}`, { active });
      return response.data;
    },

    /**
     * POST api/payroll/recurring-entries/generate
     * Materialize active templates into canonical payroll_entry rows for the given pay period.
     */
    generateRecurringEntries: async (idperiod: number): Promise<GenerateResult> => {
      const response = await http.post('api/payroll/recurring-entries/generate', { idperiod });
      return response.data;
    },

    /**
     * GET api/payroll/batch-entries/transaction-types
     * Dropdown options for transaction items.
     */
    getTransactionTypes: async (): Promise<TransactionTypeOption[]> => {
      const response = await http.get('api/payroll/batch-entries/transaction-types');
      return response.data;
    },

    /**
     * GET api/payroll/recurring-entries/employees
     * Dropdown options for active employees.
     */
    getEmployees: async (): Promise<EmployeeOption[]> => {
      const response = await http.get('api/payroll/recurring-entries/employees');
      return response.data;
    },

    /**
     * GET api/payroll/batch-entries/pay-periods
     * Dropdown options for pay periods.
     */
    getPeriods: async (): Promise<PayPeriodOption[]> => {
      const response = await http.get('api/payroll/batch-entries/pay-periods');
      return response.data;
    },
  };
}
