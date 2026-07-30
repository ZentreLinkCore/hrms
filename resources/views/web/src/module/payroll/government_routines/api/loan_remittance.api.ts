import http from '@/app/axios/axiosInstance';
import type { LoanRemittanceParams, LoanRemittanceResponse } from '../types/types.loan_remittance';

export function useLoanRemittanceApi() {
  return {
    // DESIGN-FIRST: Hard-coded placeholder dataset matching the spec's ground-truth data contract.
    // TODO(backend): /webkit.backend-implement replaces these with live http.get("api/payroll/payroll-reports/loan-remittance").
    getReport: async (params: LoanRemittanceParams = {}): Promise<LoanRemittanceResponse> => {
      // Simulate slight network latency for rendering testing
      await new Promise((resolve) => setTimeout(resolve, 150));

      const category = params.category || 'all';
      const search = (params.search || '').toLowerCase();
      const dept = params.department || '';

      const mockLoanTypes = [
        { id: 1, code: 'SSS-SAL', desc: 'SSS Salary Loan', type: 1 },
        { id: 2, code: 'SSS-CAL', desc: 'SSS Calamity Loan', type: 1 },
        { id: 3, code: 'HDMF-MPL', desc: 'Pag-IBIG Multi-Purpose Loan (MPL)', type: 1 },
        { id: 4, code: 'HDMF-CAL', desc: 'Pag-IBIG Calamity Loan', type: 1 },
        { id: 5, code: 'COMP-EMG', desc: 'Company Emergency Loan', type: 2 },
        { id: 6, code: 'COMP-ADV', desc: 'Salary Advance / Vale', type: 2 },
        { id: 7, code: 'COOP-REG', desc: 'Cooperative Regular Loan', type: 3 },
      ];

      const mockLoansAll = [
        {
          idloan: 101,
          idacct: 1001,
          empid: 'EMP-2024-001',
          fullname: 'Dela Cruz, Juan',
          unit: 'Engineering',
          position: 'Senior Software Engineer',
          gov_ids: { sss_no: '34-1234567-8', pagibig_no: '1234-5678-9012' },
          loan_type: { id: 1, code: 'SSS-SAL', desc: 'SSS Salary Loan', category: 'Government' as const },
          reference_no: 'SSS-SL-2025-0891',
          principal: 30000.00,
          term_count: 24,
          seq: 6,
          deduction_amount: 1450.00,
          outstanding_balance: 22550.00,
          status: 'Paid' as const,
          missing_ref_warning: false,
        },
        {
          idloan: 102,
          idacct: 1002,
          empid: 'EMP-2024-002',
          fullname: 'Santos, Maria Clara',
          unit: 'Finance & Accounting',
          position: 'Senior Payroll Specialist',
          gov_ids: { sss_no: '34-8765432-1', pagibig_no: '9876-5432-1098' },
          loan_type: { id: 3, code: 'HDMF-MPL', desc: 'Pag-IBIG Multi-Purpose Loan (MPL)', category: 'Government' as const },
          reference_no: 'HDMF-MPL-2025-1102',
          principal: 25000.00,
          term_count: 24,
          seq: 12,
          deduction_amount: 1120.00,
          outstanding_balance: 11560.00,
          status: 'Paid' as const,
          missing_ref_warning: false,
        },
        {
          idloan: 103,
          idacct: 1003,
          empid: 'EMP-2023-014',
          fullname: 'Reyes, Alexander',
          unit: 'Human Resources',
          position: 'HR Operations Manager',
          gov_ids: { sss_no: '', pagibig_no: '4567-8901-2345' },
          loan_type: { id: 2, code: 'SSS-CAL', desc: 'SSS Calamity Loan', category: 'Government' as const },
          reference_no: '', // Missing ref warning
          principal: 15000.00,
          term_count: 12,
          seq: 3,
          deduction_amount: 1350.00,
          outstanding_balance: 10950.00,
          status: 'Paid' as const,
          missing_ref_warning: true,
        },
        {
          idloan: 104,
          idacct: 1004,
          empid: 'EMP-2022-088',
          fullname: 'Bautista, Ramon',
          unit: 'Engineering',
          position: 'DevOps Engineer',
          gov_ids: { sss_no: '12-3456789-0', pagibig_no: '3456-7890-1234' },
          loan_type: { id: 5, code: 'COMP-EMG', desc: 'Company Emergency Loan', category: 'Company' as const },
          reference_no: 'COMP-EMG-2026-004',
          principal: 10000.00,
          term_count: 10,
          seq: 4,
          deduction_amount: 1000.00,
          outstanding_balance: 6000.00,
          status: 'Paid' as const,
          missing_ref_warning: false,
        },
        {
          idloan: 105,
          idacct: 1005,
          empid: 'EMP-2021-045',
          fullname: 'Garcia, Beatrice',
          unit: 'Marketing',
          position: 'Brand Strategist',
          gov_ids: { sss_no: '56-7890123-4', pagibig_no: '6789-0123-4567' },
          loan_type: { id: 7, code: 'COOP-REG', desc: 'Cooperative Regular Loan', category: 'Third-Party' as const },
          reference_no: 'COOP-LN-8832',
          principal: 50000.00,
          term_count: 36,
          seq: 18,
          deduction_amount: 1750.00,
          outstanding_balance: 18500.00,
          status: 'Paid' as const,
          missing_ref_warning: false,
        },
        {
          idloan: 106,
          idacct: 1006,
          empid: 'EMP-2025-012',
          fullname: 'Mendoza, Eduardo',
          unit: 'Logistics',
          position: 'Warehouse Supervisor',
          gov_ids: { sss_no: '77-1122334-5', pagibig_no: '1122-3344-5566' },
          loan_type: { id: 6, code: 'COMP-ADV', desc: 'Salary Advance / Vale', category: 'Company' as const },
          reference_no: 'VALE-2026-07A',
          principal: 5000.00,
          term_count: 4,
          seq: 4,
          deduction_amount: 1250.00,
          outstanding_balance: 0.00,
          status: 'Fully Paid' as const,
          missing_ref_warning: false,
        },
        {
          idloan: 107,
          idacct: 1007,
          empid: 'EMP-2024-055',
          fullname: 'Villanueva, Christine',
          unit: 'Engineering',
          position: 'Frontend Developer',
          gov_ids: { sss_no: '99-8877665-4', pagibig_no: '8877-6655-4433' },
          loan_type: { id: 1, code: 'SSS-SAL', desc: 'SSS Salary Loan', category: 'Government' as const },
          reference_no: 'SSS-SL-2025-0994',
          principal: 20000.00,
          term_count: 24,
          seq: 10,
          deduction_amount: 950.00,
          outstanding_balance: 10500.00,
          status: 'Paid' as const,
          missing_ref_warning: false,
        },
      ];

      // Filter by category
      let filtered = mockLoansAll.filter((item) => {
        if (category === 'government') return item.loan_type.category === 'Government';
        if (category === 'company') return item.loan_type.category === 'Company';
        if (category === 'third_party') return item.loan_type.category === 'Third-Party';
        return true;
      });

      // Filter by loantype_id
      if (params.loantype_id) {
        filtered = filtered.filter((item) => item.loan_type.id === Number(params.loantype_id));
      }

      // Filter by department
      if (dept) {
        filtered = filtered.filter((item) => item.unit === dept);
      }

      // Filter by search query
      if (search) {
        filtered = filtered.filter(
          (item) =>
            item.fullname.toLowerCase().includes(search) ||
            item.empid.toLowerCase().includes(search) ||
            item.reference_no.toLowerCase().includes(search)
        );
      }

      // Calculate totals
      const govTotal = mockLoansAll
        .filter((i) => i.loan_type.category === 'Government')
        .reduce((sum, i) => sum + i.deduction_amount, 0);
      const compTotal = mockLoansAll
        .filter((i) => i.loan_type.category === 'Company')
        .reduce((sum, i) => sum + i.deduction_amount, 0);
      const thirdTotal = mockLoansAll
        .filter((i) => i.loan_type.category === 'Third-Party')
        .reduce((sum, i) => sum + i.deduction_amount, 0);

      const totalDeductions = filtered.reduce((sum, i) => sum + i.deduction_amount, 0);

      return {
        summary: {
          period_mode: params.period_mode || 'monthly',
          year: params.year || 2026,
          month: params.month || 7,
          total_headcount: filtered.length,
          total_deductions: totalDeductions,
          by_category: {
            government: govTotal,
            company: compTotal,
            third_party: thirdTotal,
          },
          by_loan_type: [
            { loantype_id: 1, code: 'SSS-SAL', desc: 'SSS Salary Loan', type: 1, count: 2, amount: 2400.00 },
            { loantype_id: 2, code: 'SSS-CAL', desc: 'SSS Calamity Loan', type: 1, count: 1, amount: 1350.00 },
            { loantype_id: 3, code: 'HDMF-MPL', desc: 'Pag-IBIG MPL', type: 1, count: 1, amount: 1120.00 },
            { loantype_id: 5, code: 'COMP-EMG', desc: 'Company Emergency Loan', type: 2, count: 1, amount: 1000.00 },
            { loantype_id: 6, code: 'COMP-ADV', desc: 'Salary Advance / Vale', type: 2, count: 1, amount: 1250.00 },
            { loantype_id: 7, code: 'COOP-REG', desc: 'Cooperative Regular Loan', type: 3, count: 1, amount: 1750.00 },
          ],
        },
        loans: filtered,
        loan_types: mockLoanTypes,
        departments: ['Engineering', 'Finance & Accounting', 'Human Resources', 'Marketing', 'Logistics'],
        total: filtered.length,
        per_page: params.per_page || 15,
        page: params.page || 1,
      };
    },

    // TODO(backend): /webkit.backend-implement replaces this with live binary blob stream endpoint
    exportReport: async (params: LoanRemittanceParams & { format: string }): Promise<Blob> => {
      // Simulate file blob generation for design validation
      const content = `Loan Remittance Report (${params.format.toUpperCase()})\nExported At: ${new Date().toISOString()}`;
      return new Blob([content], { type: 'text/plain;charset=utf-8' });
    },
  };
}
