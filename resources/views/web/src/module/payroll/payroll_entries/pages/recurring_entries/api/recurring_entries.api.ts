import type {
  PayrollRecurringEntry,
  TransactionTypeOption,
  EmployeeOption,
  PayPeriodOption,
  GenerateResult,
  RecurringEntriesFilter,
} from '../types/types.recurring_entries';

// DESIGN-FIRST: Hard-coded placeholder data with real field names.
// TODO(backend): /webkit.backend-implement replaces these with http.get/post("api/payroll/recurring-entries/...").

const MOCK_TRANSACTION_TYPES: TransactionTypeOption[] = [
  { id: 101, code: 'RICE_ALLOW', description: 'Monthly Rice Allowance', kind: 'earning' },
  { id: 102, code: 'COMM_ALLOW', description: 'Communication Allowance', kind: 'earning' },
  { id: 103, code: 'UNIFORM_DED', description: 'Uniform Cost Deduction', kind: 'deduction' },
  { id: 104, code: 'HMO_PREM', description: 'HMO Dependent Premium', kind: 'deduction' },
  { id: 105, code: 'LAUNDRY_ALLOW', description: 'Laundry Allowance', kind: 'earning' },
  { id: 106, code: 'MEAL_ALLOW', description: 'Meal Subsidy', kind: 'earning' },
  { id: 107, code: 'PARKING_DED', description: 'Monthly Parking Fee', kind: 'deduction' },
];

const MOCK_EMPLOYEES: EmployeeOption[] = [
  { id: 1, empid: 'EMP-00101', full_name: 'Juan Dela Cruz', department: 'Software Engineering' },
  { id: 2, empid: 'EMP-00102', full_name: 'Maria Clara Santos', department: 'Human Resources' },
  { id: 3, empid: 'EMP-00103', full_name: 'Antonio Luna', department: 'Finance & Accounting' },
  { id: 4, empid: 'EMP-00104', full_name: 'Gabriela Silang', department: 'Operations' },
  { id: 5, empid: 'EMP-00105', full_name: 'Jose Rizal', department: 'Executive Management' },
  { id: 6, empid: 'EMP-00106', full_name: 'Andres Bonifacio', department: 'Logistics' },
];

const MOCK_PAY_PERIODS: PayPeriodOption[] = [
  {
    id: 12,
    period_name: 'July 1 - July 15, 2026 (1st Half)',
    period_start: '2026-07-01',
    period_end: '2026-07-15',
    period_type: 'first_half',
    pay_process_status: 0,
  },
  {
    id: 13,
    period_name: 'July 16 - July 31, 2026 (2nd Half)',
    period_start: '2026-07-16',
    period_end: '2026-07-31',
    period_type: 'second_half',
    pay_process_status: 0,
  },
  {
    id: 11,
    period_name: 'June 16 - June 30, 2026 (2nd Half)',
    period_start: '2026-06-16',
    period_end: '2026-06-30',
    period_type: 'second_half',
    pay_process_status: 1, // Closed
  },
];

let mockRecurringEntries: PayrollRecurringEntry[] = [
  {
    id: 1,
    idacct: 1,
    employee_name: 'Juan Dela Cruz',
    empid: 'EMP-00101',
    department_name: 'Software Engineering',
    idtranstype: 101,
    transtype_name: 'Monthly Rice Allowance',
    transtype_code: 'RICE_ALLOW',
    kind: 'earning',
    amount: 2500.00,
    frequency: 'monthly',
    start_period: 12,
    start_period_name: 'July 1 - July 15, 2026',
    end_period: null,
    end_period_name: null,
    active: 1,
    remarks: 'Standard monthly rice subsidy',
    created_at: '2026-07-01 08:30:00',
    updated_at: '2026-07-01 08:30:00',
  },
  {
    id: 2,
    idacct: 2,
    employee_name: 'Maria Clara Santos',
    empid: 'EMP-00102',
    department_name: 'Human Resources',
    idtranstype: 104,
    transtype_name: 'HMO Dependent Premium',
    transtype_code: 'HMO_PREM',
    kind: 'deduction',
    amount: 1250.00,
    frequency: 'every',
    start_period: 12,
    start_period_name: 'July 1 - July 15, 2026',
    end_period: null,
    end_period_name: null,
    active: 1,
    remarks: 'Deducted per pay period for 1 dependent',
    created_at: '2026-07-02 09:15:00',
    updated_at: '2026-07-02 09:15:00',
  },
  {
    id: 3,
    idacct: 3,
    employee_name: 'Antonio Luna',
    empid: 'EMP-00103',
    department_name: 'Finance & Accounting',
    idtranstype: 102,
    transtype_name: 'Communication Allowance',
    transtype_code: 'COMM_ALLOW',
    kind: 'earning',
    amount: 1500.00,
    frequency: 'first_half',
    start_period: 12,
    start_period_name: 'July 1 - July 15, 2026',
    end_period: 13,
    end_period_name: 'July 16 - July 31, 2026',
    active: 1,
    remarks: '1st cutoff only subsidy',
    created_at: '2026-07-03 10:00:00',
    updated_at: '2026-07-03 10:00:00',
  },
  {
    id: 4,
    idacct: 4,
    employee_name: 'Gabriela Silang',
    empid: 'EMP-00104',
    department_name: 'Operations',
    idtranstype: 103,
    transtype_name: 'Uniform Cost Deduction',
    transtype_code: 'UNIFORM_DED',
    kind: 'deduction',
    amount: 500.00,
    frequency: 'second_half',
    start_period: 12,
    start_period_name: 'July 1 - July 15, 2026',
    end_period: null,
    end_period_name: null,
    active: 1,
    remarks: '4 tranches total, 2nd cutoff only',
    created_at: '2026-07-04 11:20:00',
    updated_at: '2026-07-04 11:20:00',
  },
  {
    id: 5,
    idacct: 5,
    employee_name: 'Jose Rizal',
    empid: 'EMP-00105',
    department_name: 'Executive Management',
    idtranstype: 105,
    transtype_name: 'Laundry Allowance',
    transtype_code: 'LAUNDRY_ALLOW',
    kind: 'earning',
    amount: 800.00,
    frequency: 'every',
    start_period: null,
    start_period_name: null,
    end_period: null,
    end_period_name: null,
    active: 1,
    remarks: 'Executive allowance',
    created_at: '2026-07-05 14:00:00',
    updated_at: '2026-07-05 14:00:00',
  },
  {
    id: 6,
    idacct: 6,
    employee_name: 'Andres Bonifacio',
    empid: 'EMP-00106',
    department_name: 'Logistics',
    idtranstype: 107,
    transtype_name: 'Monthly Parking Fee',
    transtype_code: 'PARKING_DED',
    kind: 'deduction',
    amount: 1000.00,
    frequency: 'monthly',
    start_period: 12,
    start_period_name: 'July 1 - July 15, 2026',
    end_period: null,
    end_period_name: null,
    active: 0,
    remarks: 'Temporarily suspended parking slot',
    created_at: '2026-07-06 16:45:00',
    updated_at: '2026-07-06 16:45:00',
  },
];

export function useRecurringEntriesApi() {
  return {
    // TODO(backend): GET api/payroll/recurring-entries
    getRecurringEntries: async (params: Partial<RecurringEntriesFilter> = {}): Promise<{
      data: PayrollRecurringEntry[];
      total: number;
    }> => {
      await new Promise((resolve) => setTimeout(resolve, 200));

      let result = [...mockRecurringEntries];

      // Apply search filter
      if (params.search) {
        const query = params.search.toLowerCase();
        result = result.filter(
          (item) =>
            item.employee_name?.toLowerCase().includes(query) ||
            item.empid?.toLowerCase().includes(query) ||
            item.transtype_name?.toLowerCase().includes(query) ||
            item.transtype_code?.toLowerCase().includes(query) ||
            item.remarks?.toLowerCase().includes(query)
        );
      }

      // Apply transaction type filter
      if (params.idtranstype) {
        result = result.filter((item) => item.idtranstype === Number(params.idtranstype));
      }

      // Apply kind filter
      if (params.kind) {
        result = result.filter((item) => item.kind === params.kind);
      }

      // Apply frequency filter
      if (params.frequency) {
        result = result.filter((item) => item.frequency === params.frequency);
      }

      // Apply active filter
      if (params.active !== undefined && params.active !== '') {
        result = result.filter((item) => item.active === Number(params.active));
      }

      const total = result.length;

      // Pagination
      const page = params.page || 1;
      const perPage = params.per_page || 10;
      const start = (page - 1) * perPage;
      const paginatedData = result.slice(start, start + perPage);

      return {
        data: paginatedData,
        total,
      };
    },

    // TODO(backend): POST api/payroll/recurring-entries
    // TODO(backend): PUT api/payroll/recurring-entries/{id}
    saveRecurringEntry: async (
      payload: Partial<PayrollRecurringEntry>
    ): Promise<PayrollRecurringEntry> => {
      await new Promise((resolve) => setTimeout(resolve, 300));

      const emp = MOCK_EMPLOYEES.find((e) => e.id === Number(payload.idacct));
      const tt = MOCK_TRANSACTION_TYPES.find((t) => t.id === Number(payload.idtranstype));
      const startPeriodObj = MOCK_PAY_PERIODS.find((p) => p.id === Number(payload.start_period));
      const endPeriodObj = MOCK_PAY_PERIODS.find((p) => p.id === Number(payload.end_period));

      if (payload.id) {
        // Update
        const index = mockRecurringEntries.findIndex((item) => item.id === payload.id);
        if (index !== -1) {
          const updated: PayrollRecurringEntry = {
            ...mockRecurringEntries[index],
            ...payload,
            employee_name: emp?.full_name || mockRecurringEntries[index].employee_name,
            empid: emp?.empid || mockRecurringEntries[index].empid,
            department_name: emp?.department || mockRecurringEntries[index].department_name,
            transtype_name: tt?.description || mockRecurringEntries[index].transtype_name,
            transtype_code: tt?.code || mockRecurringEntries[index].transtype_code,
            kind: tt?.kind || payload.kind || 'earning',
            start_period_name: startPeriodObj?.period_name || null,
            end_period_name: endPeriodObj?.period_name || null,
            updated_at: new Date().toISOString().replace('T', ' ').substring(0, 19),
          };
          mockRecurringEntries[index] = updated;
          return updated;
        }
      }

      // Create
      const newEntry: PayrollRecurringEntry = {
        id: Math.max(...mockRecurringEntries.map((e) => e.id), 0) + 1,
        idacct: Number(payload.idacct) || 1,
        employee_name: emp?.full_name || 'Selected Employee',
        empid: emp?.empid || 'EMP-XXXXX',
        department_name: emp?.department || 'General',
        idtranstype: Number(payload.idtranstype) || 101,
        transtype_name: tt?.description || 'Recurring Item',
        transtype_code: tt?.code || 'RECUR_ITEM',
        kind: tt?.kind || payload.kind || 'earning',
        amount: Number(payload.amount) || 0,
        frequency: payload.frequency || 'every',
        start_period: payload.start_period ? Number(payload.start_period) : null,
        start_period_name: startPeriodObj?.period_name || null,
        end_period: payload.end_period ? Number(payload.end_period) : null,
        end_period_name: endPeriodObj?.period_name || null,
        active: payload.active !== undefined ? payload.active : 1,
        remarks: payload.remarks || null,
        created_at: new Date().toISOString().replace('T', ' ').substring(0, 19),
        updated_at: new Date().toISOString().replace('T', ' ').substring(0, 19),
      };

      mockRecurringEntries.unshift(newEntry);
      return newEntry;
    },

    // TODO(backend): DELETE api/payroll/recurring-entries/{id}
    deleteRecurringEntry: async (id: number): Promise<{ success: boolean }> => {
      await new Promise((resolve) => setTimeout(resolve, 200));
      mockRecurringEntries = mockRecurringEntries.filter((item) => item.id !== id);
      return { success: true };
    },

    // TODO(backend): PUT api/payroll/recurring-entries/{id} (toggle active)
    toggleActiveStatus: async (id: number, active: number): Promise<{ success: boolean }> => {
      await new Promise((resolve) => setTimeout(resolve, 200));
      const entry = mockRecurringEntries.find((item) => item.id === id);
      if (entry) {
        entry.active = active;
        entry.updated_at = new Date().toISOString().replace('T', ' ').substring(0, 19);
      }
      return { success: true };
    },

    // TODO(backend): POST api/payroll/recurring-entries/generate
    generateRecurringEntries: async (idperiod: number): Promise<GenerateResult> => {
      await new Promise((resolve) => setTimeout(resolve, 400));
      const period = MOCK_PAY_PERIODS.find((p) => p.id === idperiod);
      const activeCount = mockRecurringEntries.filter((e) => e.active === 1).length;
      return {
        generated_count: activeCount,
        skipped_count: 0,
        period_name: period?.period_name || 'Selected Pay Period',
      };
    },

    // TODO(backend): GET api/payroll/transaction-types
    getTransactionTypes: async (): Promise<TransactionTypeOption[]> => {
      return MOCK_TRANSACTION_TYPES;
    },

    // TODO(backend): GET api/payroll/employees
    getEmployees: async (): Promise<EmployeeOption[]> => {
      return MOCK_EMPLOYEES;
    },

    // TODO(backend): GET api/payroll/periods
    getPeriods: async (): Promise<PayPeriodOption[]> => {
      return MOCK_PAY_PERIODS;
    },
  };
}
