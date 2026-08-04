import type { ReportConfig } from '../../shared/types/types.timesheet_reports';

export const undertimeConfig: ReportConfig = {
  type: 'undertime',
  endpoint: 'undertime',
  title: 'Undertime Report',
  description: 'Tracks check-out records occurring before shift end and early-leave logs across the pay period.',
  icon: 'mdi-account-clock-outline',
  accent: 'orange',
  toggleFilterKey: 'onlyUndertime',
  toggleFilterLabel: 'Undertime Only',
  toggleFilterPredicate: (row) => (row.ut_hrs || 0) > 0,
  columns: [
    { key: 'reg_hrs', label: 'Regular Hours', hideWhenAllZero: true },
    { key: 'worked_hrs', label: 'Worked Hours', hideWhenAllZero: true },
    { key: 'ut_hrs', label: 'Undertime Hours', accent: 'orange', hideWhenAllZero: true },
  ],
  metrics: [
    { key: 'headcount', label: 'Total Headcount', icon: 'mdi-account-group', accent: 'blue', compute: (rows) => rows.length },
    { key: 'undertime_employees', label: 'Undertime Employees', icon: 'mdi-account-clock-outline', accent: 'orange', compute: (rows) => rows.filter((r) => (r.ut_hrs || 0) > 0).length },
    { key: 'total_ut_hrs', label: 'Total UT Hours', icon: 'mdi-timer-sand', accent: 'orange', suffix: 'hrs', compute: (rows) => rows.reduce((s, r) => s + (r.ut_hrs || 0), 0) },
    {
      key: 'avg_ut_hrs',
      label: 'Avg UT Hours / Employee',
      icon: 'mdi-chart-line',
      accent: 'orange',
      suffix: 'hrs',
      compute: (rows) => {
        const ut = rows.filter((r) => (r.ut_hrs || 0) > 0);
        if (!ut.length) return 0;
        return ut.reduce((s, r) => s + (r.ut_hrs || 0), 0) / ut.length;
      },
    },
  ],
  exportFileLabel: 'Undertime',
  exportButtonLabel: 'Undertime',
};
