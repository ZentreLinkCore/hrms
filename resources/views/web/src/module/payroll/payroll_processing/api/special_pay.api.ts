// api/special_pay.api.ts — DESIGN-FIRST: hard-coded data, no live calls yet.
// TODO(backend): /webkit.backend-implement replaces these with http.get/post("api/payroll/special-pay/...").
import http from '@/app/axios/axiosInstance';
import type { SpecialPayEmployee, SpecialPayGates, SpecialPayPeriod } from '../types/types.special_pay';

export function useSpecialPayApi() {
  return {
    /**
     * Fetch special pay roster for a given cutoff period.
     * Returns: { period, gates, employees[], count }
     * TODO(backend): GET api/payroll/special-pay/roster or api/payroll/payroll-processing/roster?cycle=special
     */
    getRoster: async (params: Record<string, any> = {}): Promise<{
      period: SpecialPayPeriod;
      gates: SpecialPayGates;
      employees: SpecialPayEmployee[];
      count: number;
    }> => {
      // Synchronous mock delay simulation wrapped in resolved promise
      const mockEmployees: SpecialPayEmployee[] = [
        {
          empid: 'EMP-1001',
          fullname: 'Juan Dela Cruz',
          profile: null,
          position: 'Senior Software Engineer',
          unit: 'Information Technology',
          entry_source: 'Bonus',
          special_items_count: 2,
          special_items: [
            { id: 1, description: 'Mid-Year Performance Bonus', kind: 'earning', amount: 25000, source: 'bonus', taxable: true },
            { id: 2, description: 'Project Milestone Incentive', kind: 'earning', amount: 5000, source: 'incentive', taxable: false },
          ],
          gross_pay: 30000,
          statutory_deductions: 0,
          special_deductions: 0,
          total_deductions: 0,
          net_pay: 30000,
          payroll_status: 'Pending',
          contribution_bearing: false,
        },
        {
          empid: 'EMP-1002',
          fullname: 'Maria Clara Santos',
          profile: null,
          position: 'HR Operations Manager',
          unit: 'Human Resources',
          entry_source: 'Incentive',
          special_items_count: 1,
          special_items: [
            { id: 3, description: 'Q2 Performance Award', kind: 'earning', amount: 15000, source: 'incentive', taxable: true },
          ],
          gross_pay: 15000,
          statutory_deductions: 0,
          special_deductions: 500,
          total_deductions: 500,
          net_pay: 14500,
          payroll_status: 'Processed',
          contribution_bearing: false,
        },
        {
          empid: 'EMP-1003',
          fullname: 'Jose Rizal Mercado',
          profile: null,
          position: 'Finance Specialist',
          unit: 'Finance & Accounting',
          entry_source: 'Allowance',
          special_items_count: 2,
          special_items: [
            { id: 4, description: 'Special Representation Allowance', kind: 'earning', amount: 8000, source: 'allowance', taxable: false },
            { id: 5, description: 'Equipment Reimbursement Adjustment', kind: 'earning', amount: 3500, source: 'manual', taxable: false },
          ],
          gross_pay: 11500,
          statutory_deductions: 0,
          special_deductions: 0,
          total_deductions: 0,
          net_pay: 11500,
          payroll_status: 'Pending',
          contribution_bearing: false,
        },
        {
          empid: 'EMP-1004',
          fullname: 'Andres Bonifacio',
          profile: null,
          position: 'Logistics Supervisor',
          unit: 'Operations & Logistics',
          entry_source: 'Correction',
          special_items_count: 2,
          special_items: [
            { id: 6, description: 'Overtime Rate Retroactive Correction', kind: 'earning', amount: 4800, source: 'correction', taxable: true },
            { id: 7, description: 'Unreturned Equipment Deduction', kind: 'deduction', amount: 1200, source: 'manual', taxable: false },
          ],
          gross_pay: 4800,
          statutory_deductions: 0,
          special_deductions: 1200,
          total_deductions: 1200,
          net_pay: 3600,
          payroll_status: 'Processed',
          contribution_bearing: false,
        },
        {
          empid: 'EMP-1005',
          fullname: 'Gabriela Silang',
          profile: null,
          position: 'Marketing Strategist',
          unit: 'Marketing & Sales',
          entry_source: 'Bonus',
          special_items_count: 1,
          special_items: [
            { id: 8, description: 'Special Campaign Bonus', kind: 'earning', amount: 18000, source: 'bonus', taxable: true },
          ],
          gross_pay: 18000,
          statutory_deductions: 0,
          special_deductions: 0,
          total_deductions: 0,
          net_pay: 18000,
          payroll_status: 'Closed',
          contribution_bearing: false,
        },
      ];

      return {
        period: {
          id: params.idperiod || 15,
          period_start: params.from || '2026-07-01',
          period_end: params.to || '2026-07-15',
          tk_process_status: params.tk_open ? 0 : 1,
          pay_process_status: params.pay_closed ? 1 : 0,
        },
        gates: {
          tk_closed: params.tk_open ? false : true,
          pay_processed: params.pay_closed ? true : false,
          statutory_enabled: params.statutory_enabled ? true : false,
        },
        employees: mockEmployees,
        count: mockEmployees.length,
      };
    },

    /**
     * Trigger special pay batch calculations for selected employee IDs.
     * Returns: { success, processed, total_gross, total_net, message }
     * TODO(backend): POST api/payroll/special-pay/process or api/payroll/payroll-processing/process (with cycle='special')
     */
    processSpecialPay: async (empIds: (string | number)[], period: Record<string, any> = {}): Promise<any> => {
      // Mock API delay simulation
      await new Promise((resolve) => setTimeout(resolve, 300));
      return {
        success: true,
        processed: empIds.length,
        message: `Successfully computed special pay run (cycle='special') for ${empIds.length} employee(s).`,
      };
    },

    /**
     * Fetch list of periods for dropdown filter.
     * GET api/payroll/payroll-closing/periods
     */
    getPeriodsList: async (): Promise<any> => {
      try {
        const response = await http.get('api/payroll/payroll-closing/periods', {
          params: { for_processing: 1 },
        });
        return response.data;
      } catch {
        // Fallback mock periods for design-first mode
        return {
          periods: [
            { id: 15, period_start: '2026-07-01', period_end: '2026-07-15' },
            { id: 14, period_start: '2026-06-16', period_end: '2026-06-30' },
            { id: 13, period_start: '2026-06-01', period_end: '2026-06-15' },
          ],
        };
      }
    },
  };
}
