import type { ReportConfig } from '@/src/module/timekeeping/applications/shared/types/types.applications';

export const overtimeConfig: ReportConfig = {
  type: 'overtime',
  title: {
    timekeeping: 'Overtime (OT) Applications Report',
    employee: 'Overtime Status',
  },
  description: {
    timekeeping: 'Auditable log of overtime requests, planned vs. actual hours, ETO status, and supervisor approvals.',
    employee: 'Track and monitor the status of your filed overtime claims, rendered hours, and approval stages.',
  },
  icon: 'mdi-clock-fast',
  docPrefix: 'OT',
  extraFilterKey: 'eto_stat',
  extraFilterLabel: 'ETO / Paid OT',
  extraFilterOptions: [
    { value: 'all', label: 'All OT Filings' },
    { value: '1', label: 'ETO Active' },
    { value: '0', label: 'Paid Overtime' },
  ],
  columns: [
    { key: 'docnumber', label: 'Doc #', width: '130px' },
    { key: 'employee', label: 'Employee' },
    { key: 'date', label: 'Date', width: '110px' },
    {
      key: 'planhrs',
      label: 'Planned',
      width: '90px',
      format: (row) => `${row.planhrs || 0} hrs`,
    },
    {
      key: 'hrs',
      label: 'Actual',
      width: '90px',
      format: (row) => `${row.hrs || 0} hrs`,
    },
    { key: 'time_range', label: 'Time Window', width: '140px' },
    { key: 'eto_stat', label: 'Type', width: '100px' },
    { key: 'status', label: 'Status', width: '120px' },
    {
      key: 'remarks',
      label: 'Reason / Purpose',
      format: (row) => row.remarks || '—',
    },
    { key: 'actions', label: 'Actions', width: '70px', align: 'right' },
  ],
  metricLabels: {
    total: 'Total OT Filings',
    pending: 'Pending Review',
    approved: 'Approved OT',
    disapproved: 'Disapproved OT',
  },
};
