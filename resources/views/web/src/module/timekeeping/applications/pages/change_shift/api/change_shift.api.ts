// api/change_shift.api.ts — DESIGN-FIRST: hard-coded data, no live calls yet.
// Field names match the app_shift table and spec data contract.
// READ-ONLY report: this page only reads applications; filing/approval endpoints are intentionally absent.
// TODO(backend): /webkit.backend-implement replaces these with http.get("api/timekeeping/applications/change-shift/...").

import type {
  ChangeShiftRecord,
  ChangeShiftMetrics,
  DepartmentOption,
  PayPeriodOption,
} from '../types/types.change_shift';

export function useChangeShiftApi() {
  return {
    // TODO(backend): http.get('api/timekeeping/applications/change-shift', { params })
    getApplications: async (params: Record<string, any> = {}): Promise<{ data: ChangeShiftRecord[]; total: number; page: number; limit: number }> => {
      const allRecords: ChangeShiftRecord[] = [
        {
          id: 101,
          docnumber: 'CS-202608-0001',
          idacct: 1001,
          emp_num: 'EMP-1001',
          employee_name: 'Juan Dela Cruz',
          department_name: 'Engineering & Development',
          oldshiftid: 1,
          old_shift_code: 'REG-DAY',
          old_shift_name: 'Regular Day Shift',
          old_shift_time: '08:00 AM - 05:00 PM',
          newshiftid: 2,
          new_shift_code: 'MID-SHIFT',
          new_shift_name: 'Mid Day Shift',
          new_shift_time: '12:00 PM - 09:00 PM',
          date: '2026-08-05',
          remarks: 'Requested schedule adjustment for system deployment supervision.',
          idpayperiod: 15,
          payperiod_code: '2026-08-A',
          status: 0,
          status_label: 'Pending',
          created_at: '2026-08-03 09:15 AM',
        },
        {
          id: 102,
          docnumber: 'CS-202608-0002',
          idacct: 1002,
          emp_num: 'EMP-1002',
          employee_name: 'Maria Santos',
          department_name: 'Human Resources',
          oldshiftid: 1,
          old_shift_code: 'REG-DAY',
          old_shift_name: 'Regular Day Shift',
          old_shift_time: '08:00 AM - 05:00 PM',
          newshiftid: 3,
          new_shift_code: 'NIGHT-NSD',
          new_shift_name: 'Night Differential Shift',
          new_shift_time: '10:00 PM - 07:00 AM',
          date: '2026-08-06',
          remarks: 'Covering night audit monitoring for global onboarding.',
          idpayperiod: 15,
          payperiod_code: '2026-08-A',
          status: 1,
          status_label: 'Approved',
          date_approve: '2026-08-03 11:30 AM',
          created_at: '2026-08-02 02:45 PM',
        },
        {
          id: 103,
          docnumber: 'CS-202608-0003',
          idacct: 1003,
          emp_num: 'EMP-1003',
          employee_name: 'Ramon Garcia',
          department_name: 'Operations & Support',
          oldshiftid: 2,
          old_shift_code: 'MID-SHIFT',
          old_shift_name: 'Mid Day Shift',
          old_shift_time: '12:00 PM - 09:00 PM',
          newshiftid: 1,
          new_shift_code: 'REG-DAY',
          new_shift_name: 'Regular Day Shift',
          new_shift_time: '08:00 AM - 05:00 PM',
          date: '2026-08-07',
          remarks: 'Attending mandatory client strategy workshop.',
          idpayperiod: 15,
          payperiod_code: '2026-08-A',
          status: 2,
          status_label: 'Disapproved',
          date_approve: '2026-08-03 01:20 PM',
          cancel_reason: 'Conflict with core ops coverage requirements.',
          created_at: '2026-08-01 10:10 AM',
        },
        {
          id: 105,
          docnumber: 'CS-202608-0005',
          idacct: 1005,
          emp_num: 'EMP-1005',
          employee_name: 'Christian Tan',
          department_name: 'Engineering & Development',
          oldshiftid: 4,
          old_shift_code: 'FLEXI-EARLY',
          old_shift_name: 'Early Morning Flexi',
          old_shift_time: '06:00 AM - 03:00 PM',
          newshiftid: 2,
          new_shift_code: 'MID-SHIFT',
          new_shift_name: 'Mid Day Shift',
          new_shift_time: '12:00 PM - 09:00 PM',
          date: '2026-08-09',
          remarks: 'Shift swap agreement with team lead for maintenance patch.',
          idpayperiod: 15,
          payperiod_code: '2026-08-A',
          status: 0,
          status_label: 'Pending',
          created_at: '2026-08-03 08:00 AM',
        },
      ];

      // Filtering logic in mock
      let filtered = [...allRecords];

      if (params.search) {
        const q = String(params.search).toLowerCase();
        filtered = filtered.filter(
          r =>
            r.employee_name.toLowerCase().includes(q) ||
            r.emp_num.toLowerCase().includes(q) ||
            r.docnumber.toLowerCase().includes(q) ||
            r.remarks.toLowerCase().includes(q) ||
            r.department_name.toLowerCase().includes(q)
        );
      }

      if (params.status !== undefined && params.status !== '' && params.status !== 'all') {
        const statusCode = Number(params.status);
        filtered = filtered.filter(r => r.status === statusCode);
      }

      if (params.department_id) {
        // filter mock
      }

      const limit = Number(params.limit || 10);
      const page = Number(params.page || 1);

      return {
        data: filtered,
        total: filtered.length,
        page,
        limit,
      };
    },

    // TODO(backend): http.get('api/timekeeping/applications/change-shift/metrics', { params })
    getMetrics: async (_params: Record<string, any> = {}): Promise<ChangeShiftMetrics> => ({
      total: 4,
      pending: 2,
      approved: 1,
      disapproved: 1,
    }),

    // Filter dropdown options
    getDepartments: async (): Promise<DepartmentOption[]> => [
      { id: 1, dept_name: 'Engineering & Development' },
      { id: 2, dept_name: 'Human Resources' },
      { id: 3, dept_name: 'Operations & Support' },
      { id: 4, dept_name: 'Finance & Accounting' },
    ],

    getPayPeriods: async (): Promise<PayPeriodOption[]> => [
      { id: 15, period_code: '2026-08-A', period_start: '2026-08-01', period_end: '2026-08-15', status: 0 },
      { id: 14, period_code: '2026-07-B', period_start: '2026-07-16', period_end: '2026-07-31', status: 1 },
    ],
  };
}
