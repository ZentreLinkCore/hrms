import { prepareRequestData } from '@/src/utils/useFileUpload';
import http from "@/app/axios/axiosInstance";

/**
 * Timekeeping Applications API Service
 * 
 * GATE 2 (Backend Integration): Dynamic live HTTP calls connected to Laravel API endpoints.
 */
export function useTimekeepingApplicationsApi() {
  const isMockMode = false; // Gate 2: Live API mode active

  return {
    getShiftSchedule: async () => {
      if (!isMockMode) {
        const response = await http.get("api/employee/shift_schedule");
        return response.data;
      }

      // TODO(backend): Live route GET api/employee/shift_schedule
      const todayStr = new Date().toISOString().split('T')[0];
      return {
        cutoff_period: {
          idpayperiod: 101,
          period_start: '2026-08-01',
          period_end: '2026-08-15',
          status: 1,
          tk_process_status: 0
        },
        options: {
          shift: [
            { idshift: 1, shift_name: 'Regular Shift (08:00 - 17:00)' },
            { idshift: 2, shift_name: 'Morning Shift (07:00 - 16:00)' },
            { idshift: 3, shift_name: 'Night Shift (22:00 - 07:00)' },
          ]
        },
        holidays: [
          { idholiday: 1, title: 'Ninoy Aquino Day', date: '2026-08-21', day: '21', monthname: 'AUG', dayname: 'Friday', type: 'Special Non-Working' },
          { idholiday: 2, title: 'National Heroes Day', date: '2026-08-31', day: '31', monthname: 'AUG', dayname: 'Monday', type: 'Regular Holiday' },
        ],
        app_stat: [
          { type: 'cs', text: 'Change Shift', total: 3, pending: 1, approved: 2, declined: 0 },
          { type: 'aa', text: 'Attendance Adjustment', total: 2, pending: 1, approved: 1, declined: 0 },
          { type: 'ot', text: 'Overtime Request', total: 5, pending: 2, approved: 2, declined: 1 },
          { type: 'obt', text: 'Official Business Trip', total: 1, pending: 0, approved: 1, declined: 0 },
          { type: 'leave', text: 'Leave Filing', total: 4, pending: 1, approved: 3, declined: 0 }
        ],
        leaves: {
          data: [
            { idleave: 1, leavetype: 'Vacation Leave', entitle: 15, used: 5, pending: 1, balance: 9, color: '#3b82f6' },
            { idleave: 2, leavetype: 'Sick Leave', entitle: 15, used: 3, pending: 0, balance: 12, color: '#10b981' },
            { idleave: 3, leavetype: 'Leave Without Pay (LWOP)', entitle: 0, used: 2, pending: 0, balance: 0, color: '#64748b' },
            { idleave: 4, leavetype: 'Emergency Leave', entitle: 5, used: 1, pending: 0, balance: 4, color: '#f59e0b' },
          ]
        },
        schedule: [
          { id: 'sch-1', title: 'Regular Shift (08:00 - 17:00)', start: `${todayStr}T08:00:00`, end: `${todayStr}T17:00:00`, backgroundColor: '#6366f1' },
          { id: 'sch-2', title: 'Regular Shift (08:00 - 17:00)', start: '2026-08-10T08:00:00', end: '2026-08-10T17:00:00', backgroundColor: '#6366f1' },
        ],
        application: [
          { id: 101, title: 'OT: 3.5 hrs (Pending)', start: '2026-08-11T17:00:00', end: '2026-08-11T20:30:00', backgroundColor: '#f59e0b', extendedProps: { isApplication: true, type: 'ot', id: 101, status: 0, icon: 'mdi-clock-outline' } },
          { id: 102, title: 'VL: 1.0 Day (Approved)', start: '2026-08-14', end: '2026-08-14', backgroundColor: '#10b981', allDay: true, extendedProps: { isApplication: true, type: 'leave', id: 102, status: 1, icon: 'mdi-calendar-check' } },
        ]
      };
    },

    viewApplication: async (params: Record<string, any> = {}) => {
      if (!isMockMode) {
        const response = await http.post("api/employee/view_application", params);
        return response.data;
      }

      // TODO(backend): Live route POST api/employee/view_application
      const type = params.type || 'cs';
      const mockItems: Record<string, any[]> = {
        cs: [
          { id: 1, docnumber: 'CS-202608-001', date: '2026-08-05', current_shift: '08:00 - 17:00', new_shift: '07:00 - 16:00', remarks: 'Client sync in early timezone', status: 1, approver: 'Jane Smith', date_approve: '2026-08-05 10:30:00' },
          { id: 2, docnumber: 'CS-202608-002', date: '2026-08-12', current_shift: '08:00 - 17:00', new_shift: '13:00 - 22:00', remarks: 'Late afternoon server maintenance', status: 0, approver: 'Jane Smith', date_approve: null },
        ],
        aa: [
          { id: 11, docnumber: 'AA-202608-001', date: '2026-08-03', adjustment_type: 'Time In & Time Out', time_in: '08:02', time_out: '17:05', remarks: 'Biometrics device breakdown', status: 1, approver: 'Jane Smith', date_approve: '2026-08-04 09:00:00' },
          { id: 12, docnumber: 'AA-202608-002', date: '2026-08-09', adjustment_type: 'Time In Only', time_in: '08:00', time_out: null, remarks: 'Forgot RFID card on morning entry', status: 0, approver: 'Jane Smith', date_approve: null },
        ],
        ot: [
          { id: 101, docnumber: 'OT-202608-001', date: '2026-08-11', ot_hours: 3.5, ot_type: 'Regular Overtime', remarks: 'Sprint release deployment support', status: 0, approver: 'Jane Smith', date_approve: null },
          { id: 103, docnumber: 'OT-202608-002', date: '2026-08-06', ot_hours: 2.0, ot_type: 'Rest Day Overtime', remarks: 'Database migration verification', status: 1, approver: 'Jane Smith', date_approve: '2026-08-07 11:15:00' },
        ],
        obt: [
          { id: 21, docnumber: 'OBT-202608-001', date: '2026-08-07', destination: 'BGC Office Taguig', purpose: 'Onsite Client Presentation & Signoff', status: 1, approver: 'Jane Smith', date_approve: '2026-08-06 16:00:00' },
        ],
        leave: [
          { id: 102, docnumber: 'LV-202608-001', date: '2026-08-14', leave_type: 'Vacation Leave', days: 1, remarks: 'Family personal event', status: 1, approver: 'Jane Smith', date_approve: '2026-08-02 14:20:00' },
          { id: 104, docnumber: 'LV-202608-002', date: '2026-08-18', leave_type: 'Sick Leave', days: 1, remarks: 'Medical checkup', status: 0, approver: 'Jane Smith', date_approve: null },
        ]
      };

      const selectedList = mockItems[type] || [];
      const singleApp = params.app_id ? selectedList.find(i => i.id === params.app_id) || selectedList[0] : null;

      return {
        data: {
          current_page: params.page || 1,
          last_page: 1,
          from: 1,
          to: selectedList.length,
          total: selectedList.length,
          data: selectedList
        },
        ...(singleApp && { app_details: singleApp })
      };
    },

    generateSchedule: async (params = {}) => {
      if (!isMockMode) {
        const response = await http.post("api/employee/generate_schedule", params);
        return response.data;
      }
      // TODO(backend): Live route POST api/employee/generate_schedule
      return { success: true, message: 'Schedule re-generated successfully.' };
    },

    submitApplication: async (params = {}) => {
      if (!isMockMode) {
        const requestData = prepareRequestData(params);
        const response = await http.post("api/employee/submit_application", requestData);
        return response.data;
      }
      // TODO(backend): Live route POST api/employee/submit_application
      return { success: true, message: 'Application submitted successfully for approval.' };
    },

    cancelApplication: async (
      id: string | number | { type: any; id: any } | null | undefined,
      type?: any
    ) => {
      if (!isMockMode) {
        if (typeof id === 'object' && id !== null) {
          type = id.type;
          id = id.id;
        }
        const response = await http.post("api/employee/cancel_application", { id, type });
        return response.data;
      }
      // TODO(backend): Live route POST api/employee/cancel_application
      return { success: true, message: 'Application was cancelled successfully.' };
    },

    checkExistingLogs: async (params = {}) => {
      if (!isMockMode) {
        const response = await http.post("api/employee/checkExistingLogs", params);
        return response.data;
      }
      // TODO(backend): Live route POST api/employee/checkExistingLogs
      return { status: 0, message: 'No existing conflict found.' };
    },

    leavesCredit: async (params = {}) => {
      if (!isMockMode) {
        const response = await http.post("api/employee/getLeavesCredit", params);
        return response.data;
      }
      // TODO(backend): Live route POST api/employee/getLeavesCredit
      return {
        from: 1,
        to: 4,
        total: 4,
        data: [
          { idleave: 1, leavetype: 'Vacation Leave', entitle: 15, used: 5, pending: 1, balance: 9, color: '#3b82f6' },
          { idleave: 2, leavetype: 'Sick Leave', entitle: 15, used: 3, pending: 0, balance: 12, color: '#10b981' },
          { idleave: 3, leavetype: 'Leave Without Pay (LWOP)', entitle: 0, used: 2, pending: 0, balance: 0, color: '#64748b' },
          { idleave: 4, leavetype: 'Emergency Leave', entitle: 5, used: 1, pending: 0, balance: 4, color: '#f59e0b' },
        ]
      };
    },

    getApplicationStatus: async (params = {}) => {
      if (!isMockMode) {
        const response = await http.get("api/employee/application-status", { params });
        return response.data;
      }
      // TODO(backend): Live route GET api/employee/application-status
      return [
        { type: 'cs', text: 'Change Shift', total: 3, pending: 1, approved: 2, declined: 0 },
        { type: 'aa', text: 'Attendance Adjustment', total: 2, pending: 1, approved: 1, declined: 0 },
        { type: 'ot', text: 'Overtime Request', total: 5, pending: 2, approved: 2, declined: 1 },
        { type: 'obt', text: 'Official Business Trip', total: 1, pending: 0, approved: 1, declined: 0 },
        { type: 'leave', text: 'Leave Filing', total: 4, pending: 1, approved: 3, declined: 0 }
      ];
    },

    getApplicationDetails: async (id: any, type: any) => {
      if (!isMockMode) {
        const response = await http.post("api/employee/application-details", { app_id: id, type });
        return response.data;
      }
      // TODO(backend): Live route POST api/employee/application-details
      return {
        id,
        docnumber: `APP-202608-${id}`,
        date: '2026-08-11',
        remarks: 'Sample design-first application details',
        status: 0,
        approver: 'Jane Smith',
        date_approve: null,
        cancel_at: null
      };
    },
  };
}