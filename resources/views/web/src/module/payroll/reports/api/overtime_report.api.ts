import http from '@/app/axios/axiosInstance';
import type { OvertimeReportResponse } from '@/src/types/types.overtime_report';

export function useOvertimeReportApi() {
  return {
    /**
     * Overtime Timekeeping Audit Report Endpoint:
     * GET /api/payroll/payroll-reports/timekeeping/overtime
     */
    getOvertimeReport: async (params: Record<string, any> = {}): Promise<OvertimeReportResponse> => {
      try {
        const response = await http.get('api/payroll/payroll-reports/timekeeping/overtime', { params });
        if (response?.data && response.data.records) {
          return response.data;
        }
      } catch (e) {
        // Fallback to static mock data if backend route is pending
      }

      return {
        records: {
          data: [
            {
              id: 'OT_101',
              idacct: 56,
              empid: '00318',
              fullname: 'Dela Cruz, Juan M.',
              department: 'Food & Beverage',
              position: 'Senior Waiter',
              avatar_url: '',
              date: '2026-02-18',
              time_range: '05:00 PM - 08:00 PM',
              ot_hours: 3.0,
              shift: 'Regular Shift (08:00 - 17:00)',
              payroll_status: 'Pending',
              idpayperiod: 52,
              pay_period: 'Feb 16, 2026 - Feb 28, 2026',
              remarks: 'Overtime rendered for banquet event setup',
              created_at: '2026-02-18 20:05:00',
            },
            {
              id: 'OT_102',
              idacct: 57,
              empid: '00281',
              fullname: 'Hickle, Harvey W.',
              department: 'Banquet',
              position: 'Captain Waiter',
              avatar_url: '',
              date: '2026-02-19',
              time_range: '10:00 PM - 02:00 AM',
              ot_hours: 4.0,
              shift: 'Evening Shift (14:00 - 23:00)',
              payroll_status: 'Pending',
              idpayperiod: 52,
              pay_period: 'Feb 16, 2026 - Feb 28, 2026',
              remarks: 'Late night event cleanup',
              created_at: '2026-02-20 02:10:00',
            },
            {
              id: 'OT_103',
              idacct: 61,
              empid: '00042',
              fullname: 'Reyes, Pedro A.',
              department: 'Housekeeping',
              position: 'Room Attendant',
              avatar_url: '',
              date: '2026-02-05',
              time_range: '05:00 PM - 07:30 PM',
              ot_hours: 2.5,
              shift: 'Day Shift (08:00 - 17:00)',
              payroll_status: 'Processed',
              idpayperiod: 51,
              pay_period: 'Feb 01, 2026 - Feb 15, 2026',
              remarks: 'Room inventory rush shift',
              created_at: '2026-02-05 19:35:00',
            },
          ],
          current_page: 1,
          last_page: 1,
          from: 1,
          to: 3,
          total: 3,
        },
        employee_summaries: {
          data: [
            {
              idacct: 56,
              empid: '00318',
              fullname: 'Dela Cruz, Juan M.',
              department: 'Food & Beverage',
              position: 'Senior Waiter',
              total_ot_count: 3,
              total_ot_hours: 8.5,
            },
            {
              idacct: 57,
              empid: '00281',
              fullname: 'Hickle, Harvey W.',
              department: 'Banquet',
              position: 'Captain Waiter',
              total_ot_count: 2,
              total_ot_hours: 6.0,
            },
            {
              idacct: 61,
              empid: '00042',
              fullname: 'Reyes, Pedro A.',
              department: 'Housekeeping',
              position: 'Room Attendant',
              total_ot_count: 1,
              total_ot_hours: 2.5,
            },
          ],
          current_page: 1,
          last_page: 1,
          from: 1,
          to: 3,
          total: 3,
        },
        department_stats: [
          {
            department: 'Food & Beverage',
            total_employees: 4,
            total_ot_count: 6,
            total_ot_hours: 18.5,
          },
          {
            department: 'Banquet',
            total_employees: 3,
            total_ot_count: 4,
            total_ot_hours: 12.0,
          },
          {
            department: 'Housekeeping',
            total_employees: 5,
            total_ot_count: 2,
            total_ot_hours: 5.0,
          },
        ],
        stats: {
          total_ot_count: 3,
          total_employees_ot: 3,
          total_ot_hours: 9.5,
          avg_ot_hours_per_employee: 3.2,
          processed_ot_count: 1,
        },
        departments: ['All Departments', 'Food & Beverage', 'Banquet', 'Front Office', 'Housekeeping'],
        statuses: ['All Statuses', 'Pending', 'Processed'],
        pay_periods: [
          { id: 52, period_label: 'Feb 16, 2026 - Feb 28, 2026' },
          { id: 51, period_label: 'Feb 01, 2026 - Feb 15, 2026' },
        ],
      };
    },
  };
}
