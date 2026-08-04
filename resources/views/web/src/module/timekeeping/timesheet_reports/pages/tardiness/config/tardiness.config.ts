import type { ReportConfig } from '../../shared/types/types.timesheet_reports';

export const tardinessConfig: ReportConfig = {
  type: 'tardiness',
  endpoint: 'tardiness',
  title: 'Tardiness Report',
  description: 'Logs late clock-ins, total late hours, and frequency of late arrivals across the pay period.',
  icon: 'mdi-account-alert-outline',
  accent: 'amber',
  toggleFilterKey: 'onlyLate',
  toggleFilterLabel: 'Late Only',
  toggleFilterPredicate: (row) => (row.late_hrs || 0) > 0,
  columns: [
    { key: 'reg_hrs', label: 'Regular Hours', hideWhenAllZero: true },
    { key: 'worked_hrs', label: 'Worked Hours', hideWhenAllZero: true },
    { key: 'late_hrs', label: 'Late Hours', accent: 'amber', hideWhenAllZero: true },
  ],
  metrics: [
    { key: 'headcount', label: 'Total Headcount', icon: 'mdi-account-group', accent: 'blue', compute: (rows) => rows.length },
    { key: 'late_employees', label: 'Late Employees', icon: 'mdi-account-alert-outline', accent: 'amber', compute: (rows) => rows.filter((r) => (r.late_hrs || 0) > 0).length },
    { key: 'total_late_hrs', label: 'Total Late Hours', icon: 'mdi-timer-alert-outline', accent: 'amber', suffix: 'hrs', compute: (rows) => rows.reduce((s, r) => s + (r.late_hrs || 0), 0) },
    {
      key: 'avg_late_hrs',
      label: 'Avg Late Hours / Employee',
      icon: 'mdi-chart-line',
      accent: 'amber',
      suffix: 'hrs',
      compute: (rows) => {
        const late = rows.filter((r) => (r.late_hrs || 0) > 0);
        if (!late.length) return 0;
        return late.reduce((s, r) => s + (r.late_hrs || 0), 0) / late.length;
      },
    },
  ],
  exportFileLabel: 'Tardiness',
  exportButtonLabel: 'Tardiness',
};
