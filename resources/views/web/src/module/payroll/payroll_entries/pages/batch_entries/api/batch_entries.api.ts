import http from '@/app/axios/axiosInstance';
import type {
  PayrollEntryBatch,
  PayrollEntry,
  PayPeriodOption,
  TransactionTypeOption,
  BatchEntriesFilterParams,
  BatchUploadResponse,
  BatchPreviewRow,
} from '../types/types.batch_entries';

// DESIGN-FIRST MODE: hard-coded data with real model field names matching batch_entries.md spec.
// TODO(backend): /webkit.backend-implement will replace these mock responses with live http.get/post/delete calls.

const MOCK_PAY_PERIODS: PayPeriodOption[] = [
  {
    id: 101,
    period_name: 'July 1 - July 15, 2026',
    period_start: '2026-07-01',
    period_end: '2026-07-15',
    is_closed: false,
    pay_process_status: 0,
  },
  {
    id: 102,
    period_name: 'July 16 - July 31, 2026',
    period_start: '2026-07-16',
    period_end: '2026-07-31',
    is_closed: false,
    pay_process_status: 0,
  },
  {
    id: 100,
    period_name: 'June 16 - June 30, 2026',
    period_start: '2026-06-16',
    period_end: '2026-06-30',
    is_closed: true,
    pay_process_status: 1,
  },
];

const MOCK_TRANSACTION_TYPES: TransactionTypeOption[] = [
  { id: 1, name: 'Overtime Adjustment', code: 'OT_ADJ', kind: 'earning', taxable: true },
  { id: 2, name: 'Meal Allowance', code: 'ALLOW_MEAL', kind: 'earning', taxable: false },
  { id: 3, name: 'Uniform Deduction', code: 'DED_UNIFORM', kind: 'deduction', taxable: false },
  { id: 4, name: 'Late Penalty Adjustment', code: 'LATE_ADJ', kind: 'deduction', taxable: false },
  { id: 5, name: 'Performance Bonus', code: 'BONUS_PERF', kind: 'earning', taxable: true },
];

let MOCK_BATCHES: PayrollEntryBatch[] = [
  {
    id: 1,
    idpayperiod: 101,
    payperiod_name: 'July 1 - July 15, 2026',
    filename: 'July_Period1_Overtime_Adjustments.xlsx',
    total_rows: 15,
    posted_rows: 15,
    valid_rows_count: 15,
    invalid_rows_count: 0,
    total_amount: 48500.00,
    status: 'committed',
    created_by_name: 'Maria Santos (HR Admin)',
    created_at: '2026-07-12 11:20:00',
    updated_at: '2026-07-12 11:25:00',
  },
  {
    id: 2,
    idpayperiod: 101,
    payperiod_name: 'July 1 - July 15, 2026',
    filename: 'Q2_Meal_Allowances_Batch.xlsx',
    total_rows: 25,
    posted_rows: 25,
    valid_rows_count: 25,
    invalid_rows_count: 0,
    total_amount: 37500.00,
    status: 'committed',
    created_by_name: 'Juan Dela Cruz (Payroll Lead)',
    created_at: '2026-07-08 14:45:00',
    updated_at: '2026-07-08 14:50:00',
  },
  {
    id: 3,
    idpayperiod: 100,
    payperiod_name: 'June 16 - June 30, 2026',
    filename: 'June_Uniform_Deductions_Final.xlsx',
    total_rows: 10,
    posted_rows: 10,
    valid_rows_count: 10,
    invalid_rows_count: 0,
    total_amount: 15000.00,
    status: 'committed',
    created_by_name: 'Juan Dela Cruz (Payroll Lead)',
    created_at: '2026-06-25 09:15:00',
    updated_at: '2026-06-25 09:18:00',
  },
];

let MOCK_ENTRIES: Record<number, PayrollEntry[]> = {
  1: [
    { id: 101, idpayperiod: 101, idtranstype: 1, transtype_name: 'Overtime Adjustment', transtype_code: 'OT_ADJ', empid: 'EMP-001', employee_name: 'Juan Dela Cruz', department: 'Sales', kind: 'earning', amount: 4500.00, taxable: true, source: 'batch', source_ref: 1, remarks: 'Rendered weekend OT approval', status: 1, created_at: '2026-07-12 11:25:00' },
    { id: 102, idpayperiod: 101, idtranstype: 1, transtype_name: 'Overtime Adjustment', transtype_code: 'OT_ADJ', empid: 'EMP-002', employee_name: 'Maria Santos', department: 'Marketing', kind: 'earning', amount: 3200.00, taxable: true, source: 'batch', source_ref: 1, remarks: 'Campaign launch OT', status: 1, created_at: '2026-07-12 11:25:00' },
    { id: 103, idpayperiod: 101, idtranstype: 1, transtype_name: 'Overtime Adjustment', transtype_code: 'OT_ADJ', empid: 'EMP-003', employee_name: 'Carlos Reyes', department: 'Engineering', kind: 'earning', amount: 5800.00, taxable: true, source: 'batch', source_ref: 1, remarks: 'Server migration OT', status: 1, created_at: '2026-07-12 11:25:00' },
  ],
  2: [
    { id: 201, idpayperiod: 101, idtranstype: 2, transtype_name: 'Meal Allowance', transtype_code: 'ALLOW_MEAL', empid: 'EMP-004', employee_name: 'Ana Ramos', department: 'Sales', kind: 'earning', amount: 1500.00, taxable: false, source: 'batch', source_ref: 2, remarks: 'Field work meal sub', status: 1, created_at: '2026-07-08 14:50:00' },
    { id: 202, idpayperiod: 101, idtranstype: 2, transtype_name: 'Meal Allowance', transtype_code: 'ALLOW_MEAL', empid: 'EMP-005', employee_name: 'Mark Fernandez', department: 'Operations', kind: 'earning', amount: 1500.00, taxable: false, source: 'batch', source_ref: 2, remarks: 'Field work meal sub', status: 1, created_at: '2026-07-08 14:50:00' },
  ],
};

export function useBatchEntriesApi() {
  return {
    /**
     * Fetch past batch header records with filtering and pagination
     * TODO(backend): http.get('api/payroll/batch-entries', { params })
     */
    getBatches: async (params: BatchEntriesFilterParams = {}): Promise<{ data: PayrollEntryBatch[]; total: number; page: number; per_page: number }> => {
      await new Promise((r) => setTimeout(r, 200));

      let filtered = [...MOCK_BATCHES];

      if (params.search) {
        const q = params.search.toLowerCase();
        filtered = filtered.filter(
          (b) => b.filename.toLowerCase().includes(q) || b.created_by_name?.toLowerCase().includes(q)
        );
      }

      if (params.idpayperiod) {
        filtered = filtered.filter((b) => b.idpayperiod === Number(params.idpayperiod));
      }

      if (params.status) {
        filtered = filtered.filter((b) => b.status === params.status);
      }

      const page = params.page || 1;
      const perPage = params.per_page || 10;
      const start = (page - 1) * perPage;
      const paginated = filtered.slice(start, start + perPage);

      return {
        data: paginated,
        total: filtered.length,
        page,
        per_page: perPage,
      };
    },

    /**
     * Fetch pay periods list
     * TODO(backend): http.get('api/payroll/payroll-periods')
     */
    getPayPeriods: async (): Promise<PayPeriodOption[]> => {
      await new Promise((r) => setTimeout(r, 100));
      return MOCK_PAY_PERIODS;
    },

    /**
     * Fetch transaction types
     * TODO(backend): http.get('api/payroll/transaction-types')
     */
    getTransactionTypes: async (): Promise<TransactionTypeOption[]> => {
      await new Promise((r) => setTimeout(r, 100));
      return MOCK_TRANSACTION_TYPES;
    },

    /**
     * Fetch detailed entries inside a specific committed batch
     * TODO(backend): http.get(`api/payroll/batch-entries/${id}`)
     */
    getBatchDetails: async (id: number): Promise<{ batch: PayrollEntryBatch; entries: PayrollEntry[] }> => {
      await new Promise((r) => setTimeout(r, 150));
      const batch = MOCK_BATCHES.find((b) => b.id === id);
      if (!batch) throw new Error('Batch not found');

      const entries = MOCK_ENTRIES[id] || [];
      return { batch, entries };
    },

    /**
     * Upload structured Excel file to validate and generate preview
     * TODO(backend): http.post('api/payroll/batch-entries/upload', formData)
     */
    uploadBatchFile: async (file: File, _idpayperiod: number): Promise<BatchUploadResponse> => {
      await new Promise((r) => setTimeout(r, 400));

      const mockRows: BatchPreviewRow[] = [
        {
          row_number: 2,
          empid: 'EMP-001',
          employee_name: 'Juan Dela Cruz',
          department: 'Sales',
          transaction_type: 'OT_ADJ',
          transtype_name: 'Overtime Adjustment',
          kind: 'earning',
          amount: 3500.00,
          remarks: 'Q2 Sales OT payout',
          is_valid: true,
          errors: [],
        },
        {
          row_number: 3,
          empid: 'EMP-002',
          employee_name: 'Maria Santos',
          department: 'Marketing',
          transaction_type: 'ALLOW_MEAL',
          transtype_name: 'Meal Allowance',
          kind: 'earning',
          amount: 2000.00,
          remarks: 'Client event meal allowance',
          is_valid: true,
          errors: [],
        },
        {
          row_number: 4,
          empid: 'EMP-999',
          employee_name: undefined,
          department: undefined,
          transaction_type: 'OT_ADJ',
          transtype_name: 'Overtime Adjustment',
          kind: 'earning',
          amount: 1500.00,
          remarks: 'Unknown employee test',
          is_valid: false,
          errors: ['Employee ID "EMP-999" does not exist in masterlist'],
        },
        {
          row_number: 5,
          empid: 'EMP-003',
          employee_name: 'Carlos Reyes',
          department: 'Engineering',
          transaction_type: 'INVALID_CODE',
          transtype_name: undefined,
          kind: undefined,
          amount: -500.00,
          remarks: 'Bad code and negative amount',
          is_valid: false,
          errors: [
            'Transaction type "INVALID_CODE" is unrecognised',
            'Amount must be a positive numeric value',
          ],
        },
        {
          row_number: 6,
          empid: 'EMP-004',
          employee_name: 'Ana Ramos',
          department: 'Sales',
          transaction_type: 'DED_UNIFORM',
          transtype_name: 'Uniform Deduction',
          kind: 'deduction',
          amount: 1200.00,
          remarks: 'Uniform replacement fee',
          is_valid: true,
          errors: [],
        },
      ];

      const validRows = mockRows.filter((r) => r.is_valid);
      const totalValidAmount = validRows.reduce((sum, r) => sum + r.amount, 0);

      return {
        filename: file.name,
        total_rows: mockRows.length,
        valid_rows_count: validRows.length,
        invalid_rows_count: mockRows.length - validRows.length,
        total_valid_amount: totalValidAmount,
        rows: mockRows,
      };
    },

    /**
     * Commit valid staged rows into canonical payroll_entry records
     * TODO(backend): http.post('api/payroll/batch-entries/commit', { idpayperiod, filename, entries })
     */
    commitBatch: async (payload: { idpayperiod: number; filename: string; rows: BatchPreviewRow[] }): Promise<PayrollEntryBatch> => {
      await new Promise((r) => setTimeout(r, 350));

      const validRows = payload.rows.filter((r) => r.is_valid);
      const period = MOCK_PAY_PERIODS.find((p) => p.id === payload.idpayperiod);

      const newId = Math.max(0, ...MOCK_BATCHES.map((b) => b.id)) + 1;
      const totalAmount = validRows.reduce((sum, r) => sum + r.amount, 0);

      const newBatch: PayrollEntryBatch = {
        id: newId,
        idpayperiod: payload.idpayperiod,
        payperiod_name: period?.period_name || 'Pay Period',
        filename: payload.filename,
        total_rows: validRows.length,
        posted_rows: validRows.length,
        valid_rows_count: validRows.length,
        invalid_rows_count: 0,
        total_amount: totalAmount,
        status: 'committed',
        created_by_name: 'Current User',
        created_at: new Date().toISOString().replace('T', ' ').substring(0, 19),
        updated_at: new Date().toISOString().replace('T', ' ').substring(0, 19),
      };

      MOCK_BATCHES.unshift(newBatch);

      MOCK_ENTRIES[newId] = validRows.map((r, i) => ({
        id: 5000 + i,
        idpayperiod: payload.idpayperiod,
        idtranstype: 1,
        transtype_name: r.transtype_name || r.transaction_type,
        transtype_code: r.transaction_type,
        empid: r.empid,
        employee_name: r.employee_name || r.empid,
        department: r.department || 'General',
        kind: r.kind || 'earning',
        amount: r.amount,
        taxable: true,
        source: 'batch',
        source_ref: newId,
        remarks: r.remarks,
        status: 1,
        created_at: new Date().toISOString().replace('T', ' ').substring(0, 19),
      }));

      return newBatch;
    },

    /**
     * Delete a batch header and its created payroll_entry records
     * TODO(backend): http.delete(`api/payroll/batch-entries/${id}`)
     */
    deleteBatch: async (id: number): Promise<boolean> => {
      await new Promise((r) => setTimeout(r, 200));
      MOCK_BATCHES = MOCK_BATCHES.filter((b) => b.id !== id);
      delete MOCK_ENTRIES[id];
      return true;
    },
  };
}
