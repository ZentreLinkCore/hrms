import http from '@/app/axios/axiosInstance';
import type {
  TimesheetAdjustmentFilterParams,
  TimesheetAdjustmentMetrics,
  TimesheetAdjustmentRecord,
  FilterOption,
} from '../types/types.timesheet_adjustment';

// Gate 1 (Design-First): Hard-coded static dataset for UI design validation
// TODO(backend): /webkit.backend-implement will replace static stubs with live HTTP calls to api/timekeeping/timesheet-adjustments
const MOCK_ADJUSTMENT_RECORDS: TimesheetAdjustmentRecord[] = [
  {
    id: 101,
    docnumber: 'ADJ-000101',
    idacct: 1001,
    fullname: 'Juan Dela Cruz',
    empid: 'EMP-001',
    unit: 'Software Engineering',
    position: 'Senior Developer',
    date: '2026-07-10',
    remarks: 'Forgot to punch out after late night deployment sync.',
    status: 0,
    status_label: 'Pending',
    category: 'logsheet',
    category_label: 'Logsheet Correction',
    stime: '08:00 AM',
    etime: '07:00 PM',
    hrs: 9,
    shift_name: 'Regular Day Shift',
    created_at: '2026-07-11 08:30:00',
    approvers: [
      { id: 1, order: 1, approver: 50, approver_name: 'Maria Santos (Manager)', status: 0 }
    ]
  },
  {
    id: 102,
    docnumber: 'ADJ-000102',
    idacct: 1002,
    fullname: 'Maria Santos',
    empid: 'EMP-002',
    unit: 'Human Resources',
    position: 'HR Operations Lead',
    date: '2026-07-12',
    remarks: 'Emergency shift swap due to weekend client audit.',
    status: 1,
    status_label: 'Approved',
    category: 'change-shift',
    category_label: 'Change Shift',
    old_shift_name: 'Regular Day Shift',
    old_shift_time: '08:00 AM - 05:00 PM',
    new_shift_name: 'Mid Shift',
    new_shift_time: '01:00 PM - 10:00 PM',
    date_approve: '2026-07-12 14:20:00',
    created_at: '2026-07-12 09:15:00',
    approvers: [
      { id: 2, order: 1, approver: 60, approver_name: 'Roberto Cruz (Director)', status: 1, date_approve: '2026-07-12 14:20:00' }
    ]
  },
  {
    id: 103,
    docnumber: 'ADJ-000103',
    idacct: 1003,
    fullname: 'Carlos Mendoza',
    empid: 'EMP-003',
    unit: 'Quality Assurance',
    position: 'QA Analyst',
    date: '2026-07-14',
    remarks: 'Sprint release deployment support overtime.',
    status: 1,
    status_label: 'Approved',
    category: 'overtime',
    category_label: 'Overtime Claim',
    stime: '05:00 PM',
    etime: '09:00 PM',
    hrs: 4,
    planhrs: 4,
    eto_stat: 0,
    date_approve: '2026-07-14 17:00:00',
    created_at: '2026-07-13 16:45:00',
    approvers: [
      { id: 3, order: 1, approver: 50, approver_name: 'Maria Santos (Manager)', status: 1, date_approve: '2026-07-14 17:00:00' }
    ]
  },
  {
    id: 104,
    docnumber: 'ADJ-000104',
    idacct: 1004,
    fullname: 'Ana Reyes',
    empid: 'EMP-004',
    unit: 'Finance & Accounting',
    position: 'Senior Accountant',
    date: '2026-07-15',
    remarks: 'Client site audit visit at BGC branch.',
    status: 0,
    status_label: 'Pending',
    category: 'obt',
    category_label: 'Official Business Trip',
    obt_type: 'Client Site Audit',
    stime: '09:00 AM',
    etime: '06:00 PM',
    created_at: '2026-07-14 11:00:00',
    approvers: [
      { id: 4, order: 1, approver: 70, approver_name: 'Elena Ramos (Finance Head)', status: 0 }
    ]
  },
  {
    id: 105,
    docnumber: 'ADJ-000105',
    idacct: 1005,
    fullname: 'Ramon Garcia',
    empid: 'EMP-005',
    unit: 'Software Engineering',
    position: 'Frontend Developer',
    date: '2026-07-16',
    remarks: 'Fever and medical consultation leave.',
    status: 2,
    status_label: 'Disapproved',
    category: 'leaves',
    category_label: 'Leave Filing',
    leave_type: 'Sick Leave',
    leave_alias: 'SL',
    leave_color: '#EF4444',
    idtimeleavetype: 1,
    hrs: 8,
    days: 1,
    date_approve: '2026-07-16 10:00:00',
    created_at: '2026-07-16 07:30:00',
    approvers: [
      { id: 5, order: 1, approver: 50, approver_name: 'Maria Santos (Manager)', status: 2, date_approve: '2026-07-16 10:00:00', remarks: 'Insufficient leave balance.' }
    ]
  }
];

export function useTimesheetAdjustmentApi() {
  return {
    getDepartments: async (): Promise<FilterOption[]> => {
      // TODO(backend): replace with http.get('api/timekeeping/timesheet-adjustments/departments')
      return [
        { value: 'all', label: 'All Departments' },
        { value: 'Software Engineering', label: 'Software Engineering' },
        { value: 'Human Resources', label: 'Human Resources' },
        { value: 'Quality Assurance', label: 'Quality Assurance' },
        { value: 'Finance & Accounting', label: 'Finance & Accounting' },
      ];
    },

    getPayPeriods: async (): Promise<FilterOption[]> => {
      // TODO(backend): replace with http.get('api/timekeeping/timesheet-adjustments/pay-periods')
      return [
        { value: 'all', label: 'All Pay Periods' },
        { value: '2026-07-1', label: 'July 1 - 15, 2026' },
        { value: '2026-07-2', label: 'July 16 - 31, 2026' },
      ];
    },

    getList: async (
      params: TimesheetAdjustmentFilterParams = {}
    ): Promise<{ data: TimesheetAdjustmentRecord[]; total: number; page: number; per_page: number }> => {
      // TODO(backend): replace static mock with http.get('api/timekeeping/timesheet-adjustments', { params })
      let filtered = [...MOCK_ADJUSTMENT_RECORDS];

      if (params.search) {
        const q = params.search.toLowerCase();
        filtered = filtered.filter(
          r => r.fullname.toLowerCase().includes(q) ||
               r.empid.toLowerCase().includes(q) ||
               r.docnumber.toLowerCase().includes(q) ||
               (r.remarks && r.remarks.toLowerCase().includes(q))
        );
      }

      if (params.status !== undefined && params.status !== 'all') {
        filtered = filtered.filter(r => String(r.status) === String(params.status));
      }

      if (params.department && params.department !== 'all') {
        filtered = filtered.filter(r => r.unit === params.department);
      }

      if (params.category && params.category !== 'all') {
        filtered = filtered.filter(r => r.category === params.category);
      }

      return {
        data: filtered,
        total: filtered.length,
        page: params.page || 1,
        per_page: params.per_page || 10,
      };
    },

    getStatistics: async (params: TimesheetAdjustmentFilterParams = {}): Promise<TimesheetAdjustmentMetrics> => {
      // TODO(backend): replace static mock with http.get('api/timekeeping/timesheet-adjustments/statistics', { params })
      const pending = MOCK_ADJUSTMENT_RECORDS.filter(r => r.status === 0).length;
      const approved = MOCK_ADJUSTMENT_RECORDS.filter(r => r.status === 1).length;
      const disapproved = MOCK_ADJUSTMENT_RECORDS.filter(r => r.status === 2).length;
      return {
        total: MOCK_ADJUSTMENT_RECORDS.length,
        pending,
        approved,
        disapproved,
      };
    },

    getDetail: async (id: number): Promise<TimesheetAdjustmentRecord | null> => {
      // TODO(backend): replace static mock with http.get(`api/timekeeping/timesheet-adjustments/${id}`)
      return MOCK_ADJUSTMENT_RECORDS.find(r => r.id === id) || null;
    },
  };
}
