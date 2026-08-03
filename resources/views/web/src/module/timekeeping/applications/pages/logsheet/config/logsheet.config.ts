import type { ReportConfig } from '../../shared/types/types.applications';

export const logsheetConfig: ReportConfig = {
  type: 'logsheet',
  title: 'Logsheet Adjustment Report',
  description: 'Auditable log of biometric time-log correction requests (missed/incorrect logs) and approvals.',
  icon: 'mdi-clock-edit-outline',
  docPrefix: 'AA',
  columns: [
    { key: 'docnumber', label: 'Doc #', width: '130px' },
    { key: 'employee', label: 'Employee' },
    { key: 'date', label: 'Log Date', width: '110px' },
    {
      key: 'shift_name',
      label: 'Assigned Shift',
      format: (row) => row.shift_name || 'Regular Day Shift',
    },
    { key: 'time_range', label: 'Corrected Log', width: '150px' },
    {
      key: 'hrs',
      label: 'Hrs',
      width: '80px',
      format: (row) => `${row.hrs || 8} hrs`,
    },
    { key: 'status', label: 'Status', width: '120px' },
    {
      key: 'remarks',
      label: 'Reason / Remarks',
      format: (row) => row.remarks || '—',
    },
    { key: 'actions', label: 'Actions', width: '70px', align: 'right' },
  ],
  metricLabels: {
    total: 'Total Log Adjustments',
    pending: 'Pending Review',
    approved: 'Approved Logsheets',
    disapproved: 'Disapproved Logsheets',
  },
};
