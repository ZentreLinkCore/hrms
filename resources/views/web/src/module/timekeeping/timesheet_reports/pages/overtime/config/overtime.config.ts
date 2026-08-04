import type { ReportConfig } from '../../shared/types/types.timesheet_reports';
import { formatHours } from '../../shared/utils/timesheet_reports.utils';

export const overtimeConfig: ReportConfig = {
  type: 'overtime',
  endpoint: 'overtime',
  title: 'Overtime (OT) Report',
  description: 'Audit breakdown of pre-approved overtime hours, rest-day OT, and holiday OT across the pay period.',
  icon: 'mdi-file-clock-outline',
  accent: 'purple',
  toggleFilterKey: 'onlyOvertime',
  toggleFilterLabel: 'Overtime Only',
  toggleFilterPredicate: (row) => (row.ot_hrs || 0) > 0,
  columns: [
    { key: 'ot_hrs', label: 'Total OT Hours', accent: 'purple', format: (row) => formatHours(row.ot_hrs) },
  ],
  columnGroups: [
    {
      key: 'ot_breakdown',
      label: 'Overtime Breakdown (Hours)',
      accent: 'purple',
      columns: [
        { key: 'ot_reg', label: 'Reg', title: 'Regular OT', hideWhenAllZero: true },
        { key: 'ot_rd', label: 'RD', title: 'Rest Day OT', hideWhenAllZero: true },
        { key: 'ot_sh', label: 'SH', title: 'Special Holiday OT', hideWhenAllZero: true },
        { key: 'ot_shrd', label: 'SHRD', title: 'Special Holiday Rest Day OT', hideWhenAllZero: true },
        { key: 'ot_lh', label: 'LH', title: 'Regular Holiday OT', hideWhenAllZero: true },
        { key: 'ot_lhrd', label: 'LHRD', title: 'Regular Holiday Rest Day OT', hideWhenAllZero: true },
        { key: 'ot_lsh', label: 'LSH', title: 'Double Holiday OT', hideWhenAllZero: true },
        { key: 'ot_lshrd', label: 'LSHRD', title: 'Double Holiday Rest Day OT', hideWhenAllZero: true },
      ],
    },
  ],
  metrics: [
    { key: 'headcount', label: 'Total Headcount', icon: 'mdi-account-group', accent: 'blue', compute: (rows) => rows.length },
    { key: 'ot_earners', label: 'OT Earners', icon: 'mdi-clock-fast', accent: 'purple', compute: (rows) => rows.filter((r) => (r.ot_hrs || 0) > 0).length },
    { key: 'total_ot_hrs', label: 'Total OT Hours', icon: 'mdi-file-clock-outline', accent: 'purple', suffix: 'hrs', compute: (rows) => rows.reduce((s, r) => s + (r.ot_hrs || 0), 0) },
    { key: 'reg_ot_hrs', label: 'Regular OT Hours', icon: 'mdi-clock-check-outline', accent: 'purple', suffix: 'hrs', compute: (rows) => rows.reduce((s, r) => s + (r.ot_reg || 0), 0) },
  ],
  exportFileLabel: 'Overtime',
  exportButtonLabel: 'Overtime',
};
