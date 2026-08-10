import type { ReportConfig } from '@/src/module/timekeeping/applications/shared/types/types.applications';

export const changeShiftConfig: ReportConfig = {
  type: 'change-shift',
  title: {
    timekeeping: 'Change Shift Applications Report',
    employee: 'Change Shift Status',
  },
  description: {
    timekeeping: 'Auditable log of employee shift change requests, original vs. new shift schedules, and manager approvals.',
    employee: 'Track and monitor the approval progress of your submitted shift change schedule requests.',
  },
  icon: 'mdi-calendar-sync-outline',
  docPrefix: 'CS',
  columns: [
    { key: 'docnumber', label: 'Doc #', width: '130px' },
    { key: 'employee', label: 'Employee' },
    { key: 'date', label: 'Shift Date', width: '110px' },
    { key: 'old_shift', label: 'Previous Shift' },
    { key: 'new_shift', label: 'New Shift' },
    { key: 'status', label: 'Status', width: '120px' },
    {
      key: 'remarks',
      label: 'Remarks',
      format: (row) => row.remarks || '—',
    },
    { key: 'actions', label: 'Actions', width: '70px', align: 'right' },
  ],
  metricLabels: {
    total: 'Total Shift Changes',
    pending: 'Pending Review',
    approved: 'Approved Shifts',
    disapproved: 'Disapproved Shifts',
  },
};
