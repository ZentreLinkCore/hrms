import type { ReportConfig } from '@/src/module/timekeeping/applications/shared/types/types.applications';

export const leavesConfig: ReportConfig = {
  type: 'leaves',
  title: {
    timekeeping: 'Leave Applications Report',
    employee: 'Leave Application Status',
  },
  description: {
    timekeeping: 'Auditable log of leave filings, leave types, durations, and approval statuses across departments.',
    employee: 'Track and monitor the status of your submitted annual, sick, and emergency leave applications.',
  },
  icon: 'mdi-calendar-multiselect',
  docPrefix: 'LV',
  extraFilterKey: 'leave_type',
  extraFilterLabel: 'Leave Type',
  extraFilterOptions: [
    { value: 'all', label: 'All Leave Types' },
    { value: 'VL', label: 'Vacation Leave (VL)' },
    { value: 'SL', label: 'Sick Leave (SL)' },
    { value: 'LWOP', label: 'Leave Without Pay (LWOP)' },
  ],
  columns: [
    { key: 'docnumber', label: 'Doc #', width: '130px' },
    { key: 'employee', label: 'Employee' },
    { key: 'leave_type', label: 'Leave Type' },
    { key: 'date', label: 'Work Date', width: '110px' },
    { key: 'day_type', label: 'Day Type', width: '110px' },
    { key: 'time_range', label: 'Time Window', width: '140px' },
    {
      key: 'hrs',
      label: 'Hrs / Days',
      width: '110px',
      format: (row) => `${row.hrs || 0} hrs (${row.days || 0}d)`,
    },
    { key: 'status', label: 'Status', width: '120px' },
    {
      key: 'remarks',
      label: 'Remarks',
      format: (row) => row.remarks || '—',
    },
    { key: 'actions', label: 'Actions', width: '70px', align: 'right' },
  ],
  metricLabels: {
    total: 'Total Leave Filings',
    pending: 'Pending Review',
    approved: 'Approved Leaves',
    disapproved: 'Disapproved Leaves',
  },
};
