import type { ReportConfig } from '@/src/module/timekeeping/applications/shared/types/types.applications';

export const obtConfig: ReportConfig = {
  type: 'obt',
  title: {
    timekeeping: 'Official Business Trip (OBT) Report',
    employee: 'Official Business Trip Status',
  },
  description: {
    timekeeping: 'Auditable log of field trips, client site visits, supplier audits, and official business trip approvals.',
    employee: 'Track and monitor the progress of your official business trip and travel authorization requests.',
  },
  icon: 'mdi-briefcase-outline',
  docPrefix: 'OB',
  extraFilterKey: 'obt_type',
  extraFilterLabel: 'OBT Type',
  extraFilterOptions: [
    { value: 'all', label: 'All OBT Types' },
    { value: 'Client Onsite Meeting', label: 'Client Onsite Meeting' },
    { value: 'Supplier Inspection & Audit', label: 'Supplier Inspection & Audit' },
    { value: 'Branch / Field Inspection', label: 'Branch / Field Inspection' },
  ],
  columns: [
    { key: 'docnumber', label: 'Doc #', width: '130px' },
    { key: 'employee', label: 'Employee' },
    { key: 'date', label: 'Trip Date', width: '110px' },
    {
      key: 'obt_type',
      label: 'OBT Type',
      format: (row) => row.obt_type || 'Official Business',
    },
    { key: 'time_range', label: 'Time Window', width: '140px' },
    {
      key: 'hrs',
      label: 'Hrs',
      width: '80px',
      format: (row) => `${row.hrs || 0} hrs`,
    },
    { key: 'status', label: 'Status', width: '120px' },
    {
      key: 'remarks',
      label: 'Purpose / Destination',
      format: (row) => row.remarks || '—',
    },
    { key: 'actions', label: 'Actions', width: '70px', align: 'right' },
  ],
  metricLabels: {
    total: 'Total OBT Filings',
    pending: 'Pending Review',
    approved: 'Approved Trips',
    disapproved: 'Disapproved Trips',
  },
};
