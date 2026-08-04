import type { ReportConfig } from '../../shared/types/types.timesheet_reports';
import { formatHours, sumFields } from '../../shared/utils/timesheet_reports.utils';

const NP_FIELDS = ['np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd'];
const NPOT_FIELDS = ['npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd'];

export const nightPremiumConfig: ReportConfig = {
  type: 'night-premium',
  endpoint: 'night-premium',
  title: 'Night Premium Report',
  description: 'Monitors shifts falling within night premium schedules and night differential pay credits across the pay period.',
  icon: 'mdi-sun-clock-outline',
  accent: 'sky',
  toggleFilterKey: 'onlyNightPremium',
  toggleFilterLabel: 'NP Earners Only',
  toggleFilterPredicate: (row) => sumFields(row, NP_FIELDS) > 0 || sumFields(row, NPOT_FIELDS) > 0,
  columns: [
    { key: 'np_total', label: 'Total NP Hours', accent: 'sky', value: (row) => sumFields(row, NP_FIELDS), format: (row) => formatHours(sumFields(row, NP_FIELDS)) },
    { key: 'npot_total', label: 'Total NPOT Hours', accent: 'teal', value: (row) => sumFields(row, NPOT_FIELDS), format: (row) => formatHours(sumFields(row, NPOT_FIELDS)) },
  ],
  columnGroups: [
    {
      key: 'np_breakdown',
      label: 'Night Premium Breakdown (Hours)',
      accent: 'sky',
      columns: [
        { key: 'np_npreg', label: 'Reg', title: 'Regular Night Premium', hideWhenAllZero: true },
        { key: 'np_rd', label: 'RD', title: 'Rest Day Night Premium', hideWhenAllZero: true },
        { key: 'np_sh', label: 'SH', title: 'Special Holiday Night Premium', hideWhenAllZero: true },
        { key: 'np_shrd', label: 'SHRD', title: 'Special Holiday Rest Day Night Premium', hideWhenAllZero: true },
        { key: 'np_lh', label: 'LH', title: 'Regular Holiday Night Premium', hideWhenAllZero: true },
        { key: 'np_lhrd', label: 'LHRD', title: 'Regular Holiday Rest Day Night Premium', hideWhenAllZero: true },
        { key: 'np_lsh', label: 'LSH', title: 'Double Holiday Night Premium', hideWhenAllZero: true },
        { key: 'np_lshrd', label: 'LSHRD', title: 'Double Holiday Rest Day Night Premium', hideWhenAllZero: true },
      ],
    },
    {
      key: 'npot_breakdown',
      label: 'Night Premium OT Breakdown (Hours)',
      accent: 'teal',
      columns: [
        { key: 'npot_npot', label: 'Reg', title: 'Regular Night Premium OT', hideWhenAllZero: true },
        { key: 'npot_rd', label: 'RD', title: 'Rest Day Night Premium OT', hideWhenAllZero: true },
        { key: 'npot_sh', label: 'SH', title: 'Special Holiday Night Premium OT', hideWhenAllZero: true },
        { key: 'npot_shrd', label: 'SHRD', title: 'Special Holiday Rest Day Night Premium OT', hideWhenAllZero: true },
        { key: 'npot_lh', label: 'LH', title: 'Regular Holiday Night Premium OT', hideWhenAllZero: true },
        { key: 'npot_lhrd', label: 'LHRD', title: 'Regular Holiday Rest Day Night Premium OT', hideWhenAllZero: true },
        { key: 'npot_lsh', label: 'LSH', title: 'Double Holiday Night Premium OT', hideWhenAllZero: true },
        { key: 'npot_lshrd', label: 'LSHRD', title: 'Double Holiday Rest Day Night Premium OT', hideWhenAllZero: true },
      ],
    },
  ],
  metrics: [
    { key: 'headcount', label: 'Total Headcount', icon: 'mdi-account-group', accent: 'blue', compute: (rows) => rows.length },
    { key: 'np_earners', label: 'NP Earners', icon: 'mdi-weather-night', accent: 'sky', compute: (rows) => rows.filter((r) => sumFields(r, NP_FIELDS) > 0 || sumFields(r, NPOT_FIELDS) > 0).length },
    { key: 'total_np_hrs', label: 'Total NP Hours', icon: 'mdi-sun-clock-outline', accent: 'sky', suffix: 'hrs', compute: (rows) => rows.reduce((s, r) => s + sumFields(r, NP_FIELDS), 0) },
    { key: 'total_npot_hrs', label: 'Total NPOT Hours', icon: 'mdi-clock-alert-outline', accent: 'teal', suffix: 'hrs', compute: (rows) => rows.reduce((s, r) => s + sumFields(r, NPOT_FIELDS), 0) },
  ],
  exportFileLabel: 'Night Premium',
  exportButtonLabel: 'Premiums',
};
