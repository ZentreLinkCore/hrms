import type { ReportConfig, ColumnGroup } from '../../shared/types/types.timesheet_reports';
import { formatDays } from '../../shared/utils/timesheet_reports.utils';

export const absencesConfig: ReportConfig = {
  type: 'absences',
  endpoint: 'absences',
  title: 'Absences Report',
  description: 'Tracks active absences, missing shift logs, unexcused leaves, and approved leave usage across the pay period.',
  icon: 'mdi-account-minus-outline',
  accent: 'rose',
  toggleFilterKey: 'onlyAbsentsOrLeaves',
  toggleFilterLabel: 'Absents / Leaves Only',
  toggleFilterPredicate: (row) => (row.absents || 0) > 0 || (row.leaves || 0) > 0,
  columns: [
    { key: 'absents', label: 'Absent Days', accent: 'rose', format: (row) => formatDays(row.absents) },
    { key: 'leaves', label: 'Total Leaves', accent: 'blue', format: (row) => formatDays(row.leaves) },
  ],
  deriveDynamicColumns: (rows): ColumnGroup | null => {
    const seen = new Map<string, { idleave?: any; leave_alias?: string; leave_type?: string }>();
    rows.forEach((emp) => {
      (emp.leave_breakdown || []).forEach((lb) => {
        const key = String(lb.idleave ?? lb.leave_alias ?? '');
        if (key && !seen.has(key)) {
          seen.set(key, { idleave: lb.idleave, leave_alias: lb.leave_alias, leave_type: lb.leave_type });
        }
      });
    });
    const leaveTypes = Array.from(seen.values()).sort((a, b) => (a.leave_alias || '').localeCompare(b.leave_alias || ''));
    if (leaveTypes.length === 0) return null;

    return {
      key: 'leave_breakdown',
      label: 'Leave Breakdown (Days)',
      accent: 'blue',
      columns: leaveTypes.map((lt) => ({
        key: `leave_${lt.idleave ?? lt.leave_alias}`,
        label: lt.leave_alias || 'LV',
        title: lt.leave_type,
        hideWhenAllZero: true,
        value: (row) => {
          const match = (row.leave_breakdown || []).find(
            (lb) => (lb.idleave && lb.idleave === lt.idleave) || (lb.leave_alias && lb.leave_alias === lt.leave_alias)
          );
          return match ? Number(match.days) || 0 : 0;
        },
        format: (row) => {
          const match = (row.leave_breakdown || []).find(
            (lb) => (lb.idleave && lb.idleave === lt.idleave) || (lb.leave_alias && lb.leave_alias === lt.leave_alias)
          );
          return formatDays(match ? match.days : 0);
        },
      })),
    };
  },
  metrics: [
    { key: 'headcount', label: 'Processed Headcount', icon: 'mdi-account-group', accent: 'blue', compute: (rows) => rows.length },
    { key: 'absent_employees', label: 'Absent Employees', icon: 'mdi-account-alert-outline', accent: 'rose', compute: (rows) => rows.filter((r) => (r.absents || 0) > 0).length },
    { key: 'total_absent_days', label: 'Total Absents', icon: 'mdi-calendar-remove', accent: 'rose', suffix: 'days', compute: (rows) => rows.reduce((s, r) => s + (r.absents || 0), 0) },
    { key: 'total_leave_days', label: 'Total Approved Leaves', icon: 'mdi-briefcase-clock-outline', accent: 'blue', suffix: 'days', compute: (rows) => rows.reduce((s, r) => s + (r.leaves || 0), 0) },
  ],
  exportFileLabel: 'Absences',
  exportButtonLabel: 'Absences',
};
