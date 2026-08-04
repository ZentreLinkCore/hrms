import type { EmployeeReportRow, ProcessingStatus, AccentColor, FlatColumn, ReportPeriod } from '../types/types.timesheet_reports';

/**
 * Shared numeric formatter for hours/days cells: "-" for zero/empty, else 2dp.
 * Both `formatHours`/`formatDays` names are kept so call sites read domain-meaningful,
 * but they are the same formatting rule (matches every pre-refactor table component).
 */
export function formatNumber(val: number | string | null | undefined): string {
  const num = typeof val === 'string' ? parseFloat(val) : val;
  if (!num || Number.isNaN(num) || num === 0) return '—';
  return num.toFixed(2);
}

export const formatHours = formatNumber;
export const formatDays = formatNumber;

export function sumFields(row: EmployeeReportRow, fields: string[]): number {
  return fields.reduce((sum, field) => sum + (Number(row[field]) || 0), 0);
}

export function getColumnValue(row: EmployeeReportRow, key: string, value?: (row: EmployeeReportRow) => number): number {
  if (value) return value(row) || 0;
  const raw = row[key];
  const num = typeof raw === 'string' ? parseFloat(raw) : raw;
  return typeof num === 'number' && !Number.isNaN(num) ? num : 0;
}

export interface ProcessingStatusPresentation {
  status: 'processed' | 'pending' | 'locked';
  customLabel?: string;
  showLockIcon: boolean;
}

/** Maps the backend's `processing_status` to global StatusBadge props (Decision 4). */
export function getProcessingStatusPresentation(processingStatus: ProcessingStatus | string): ProcessingStatusPresentation {
  switch (processingStatus) {
    case 'Locked':
      return { status: 'locked', customLabel: 'Locked', showLockIcon: true };
    case 'Processed':
      return { status: 'processed', showLockIcon: false };
    case 'Pending':
    default:
      return { status: 'pending', showLockIcon: false };
  }
}

// NOTE: every value below is a complete, literal Tailwind class string (not built via
// template-literal interpolation) so the JIT content scanner can find and keep it —
// `bg-${accent}-500/10`-style interpolation would be invisible to the scanner and could
// get purged from the production build.
const ACCENT_CLASSES: Record<AccentColor, { text: string; bg: string; header: string; icon: string; border: string }> = {
  rose: {
    text: 'text-rose-600 dark:text-rose-400',
    bg: 'bg-rose-500/5',
    header: 'text-rose-600 dark:text-rose-400 bg-rose-500/5',
    icon: 'bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 border-rose-200/50 dark:border-rose-800/40',
    border: 'border-rose-300 dark:border-rose-700/60',
  },
  blue: {
    text: 'text-blue-600 dark:text-blue-400',
    bg: 'bg-blue-500/5',
    header: 'text-blue-600 dark:text-blue-400 bg-blue-500/5',
    icon: 'bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 border-blue-200/50 dark:border-blue-800/40',
    border: 'border-blue-300 dark:border-blue-700/60',
  },
  amber: {
    text: 'text-amber-600 dark:text-amber-400',
    bg: 'bg-amber-500/5',
    header: 'text-amber-600 dark:text-amber-400 bg-amber-500/5',
    icon: 'bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 border-amber-200/50 dark:border-amber-800/40',
    border: 'border-amber-300 dark:border-amber-700/60',
  },
  orange: {
    text: 'text-orange-600 dark:text-orange-400',
    bg: 'bg-orange-500/5',
    header: 'text-orange-600 dark:text-orange-400 bg-orange-500/5',
    icon: 'bg-orange-500/10 dark:bg-orange-500/20 text-orange-600 dark:text-orange-400 border-orange-200/50 dark:border-orange-800/40',
    border: 'border-orange-300 dark:border-orange-700/60',
  },
  purple: {
    text: 'text-purple-700 dark:text-purple-400',
    bg: 'bg-purple-500/5',
    header: 'text-purple-700 dark:text-purple-400 bg-purple-500/5',
    icon: 'bg-purple-500/10 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400 border-purple-200/50 dark:border-purple-800/40',
    border: 'border-purple-300 dark:border-purple-700/60',
  },
  sky: {
    text: 'text-sky-700 dark:text-sky-400',
    bg: 'bg-sky-500/5',
    header: 'text-sky-700 dark:text-sky-400 bg-sky-500/5',
    icon: 'bg-sky-500/10 dark:bg-sky-500/20 text-sky-600 dark:text-sky-400 border-sky-200/50 dark:border-sky-800/40',
    border: 'border-sky-300 dark:border-sky-700/60',
  },
  teal: {
    text: 'text-teal-700 dark:text-teal-400',
    bg: 'bg-teal-500/5',
    header: 'text-teal-700 dark:text-teal-400 bg-teal-500/5',
    icon: 'bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400 border-teal-200/50 dark:border-teal-800/40',
    border: 'border-teal-300 dark:border-teal-700/60',
  },
  slate: {
    text: 'text-slate-600 dark:text-slate-300',
    bg: 'bg-slate-500/5',
    header: 'text-slate-600 dark:text-slate-300 bg-slate-500/5',
    icon: 'bg-slate-500/10 dark:bg-slate-500/20 text-slate-600 dark:text-slate-400 border-slate-200/50 dark:border-slate-800/40',
    border: 'border-slate-300 dark:border-slate-700/60',
  },
};

export function getAccentClasses(accent?: AccentColor) {
  return ACCENT_CLASSES[accent || 'slate'];
}

export function toFilterOptions(values: string[]): { value: string; label: string }[] {
  return values.map((v) => ({ value: v, label: v }));
}

/**
 * Exports the currently-filtered rows to an .xlsx file, headers driven by the
 * same flattened column list the table renders — table and export can never drift apart.
 */
export async function exportReportToExcel(
  fileLabel: string,
  period: ReportPeriod | null,
  flatColumns: FlatColumn[],
  rows: EmployeeReportRow[]
): Promise<void> {
  const XLSX = await import('xlsx');

  const formattedData = rows.map((row) => {
    const out: Record<string, string> = {};
    flatColumns.forEach((col) => {
      out[col.label] = col.format ? col.format(row) : String(row[col.key] ?? '-');
    });
    return out;
  });

  const worksheet = XLSX.utils.json_to_sheet(formattedData);
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, `${fileLabel} Report`.slice(0, 31));

  const periodStr = period ? `${period.period_start}_to_${period.period_end}` : 'period';
  XLSX.writeFile(workbook, `${fileLabel.replace(/\s+/g, '_')}_Report_${periodStr}.xlsx`);
}
