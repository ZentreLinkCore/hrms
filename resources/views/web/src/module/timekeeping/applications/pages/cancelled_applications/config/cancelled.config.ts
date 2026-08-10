import type { ReportConfig } from '@/src/module/timekeeping/applications/shared/types/types.applications';

export const cancelledConfig: ReportConfig = {
  type: 'cancelled',
  title: {
    timekeeping: 'Cancelled Applications Audit Report',
    employee: 'Cancelled Applications',
  },
  description: {
    timekeeping: 'Auditable union log of all cancelled applications across leaves, logsheets, OBT, overtime, and shift changes.',
    employee: 'View your cancelled timekeeping applications across all categories.',
  },
  icon: 'mdi-cancel',
  docPrefix: 'CN',
  extraFilterKey: 'application_type',
  extraFilterLabel: 'Application Category',
  extraFilterOptions: [
    { value: 'all', label: 'All Categories' },
    { value: 'leaves', label: 'Leaves' },
    { value: 'logsheet', label: 'Logsheet Adjustments' },
    { value: 'obt', label: 'Official Business Trips' },
    { value: 'overtime', label: 'Overtime' },
    { value: 'change-shift', label: 'Change Shift' },
  ],
  columns: [
    { key: 'docnumber', label: 'Doc #', width: '130px' },
    { key: 'application_type', label: 'Category', width: '150px' },
    { key: 'employee', label: 'Filer' },
    { key: 'date', label: 'Affected Date', width: '110px' },
    {
      key: 'canceller_name',
      label: 'Cancelled By',
      format: (row) => row.canceller_name || 'System / Filer',
    },
    {
      key: 'cancel_at',
      label: 'Cancelled Date',
      width: '140px',
      format: (row) => row.cancel_at || '—',
    },
    { key: 'status', label: 'Status', width: '110px' },
    {
      key: 'cancel_reason',
      label: 'Cancellation Reason',
      format: (row) => row.cancel_reason || '—',
    },
    { key: 'actions', label: 'Actions', width: '70px', align: 'right' },
  ],
  metricLabels: {
    total: 'Total Cancelled Filings',
    pending: 'Leaves Cancelled',
    approved: 'Logsheets Cancelled',
    disapproved: 'Overtime Cancelled',
    cancelled: 'Total Cancelled Filings',
  },
};
