export type ReportType = 'absences' | 'tardiness' | 'undertime' | 'overtime' | 'night-premium';

export type ProcessingStatus = 'Locked' | 'Processed' | 'Pending';

export interface LeaveBreakdownEntry {
  idleave?: number | string;
  leave_alias?: string;
  leave_type?: string;
  days?: number;
  is_carryover?: number | boolean;
}

export interface EmployeeReportRow {
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  employee_type: string;
  status: number;
  reg_hrs: number;
  worked_hrs: number;
  ot_hrs: number;
  late_hrs: number;
  ut_hrs: number;
  leaves: number;
  absents: number;
  leave_breakdown: LeaveBreakdownEntry[];
  has_carryover_leaves: boolean;
  processing_status: ProcessingStatus;
  last_processed: string | null;
  // Overtime breakdown
  ot_reg: number; ot_rd: number; ot_sh: number; ot_shrd: number;
  ot_lh: number; ot_lhrd: number; ot_lsh: number; ot_lshrd: number;
  // Night Premium breakdown
  np_npreg: number; np_rd: number; np_sh: number; np_shrd: number;
  np_lh: number; np_lhrd: number; np_lsh: number; np_lshrd: number;
  // Night Premium OT breakdown
  npot_npot: number; npot_rd: number; npot_sh: number; npot_shrd: number;
  npot_lh: number; npot_lhrd: number; npot_lsh: number; npot_lshrd: number;
  [key: string]: any;
}

export interface ReportPeriod {
  id?: number | string;
  period_start: string;
  period_end: string;
  check_period_flag?: boolean;
  tk_process_status?: number;
  [key: string]: any;
}

export interface FilterOption {
  value: string;
  label: string;
}

/** Tailwind accent keyword driving header/cell tint — see utils' ACCENT_CLASSES map. */
export type AccentColor = 'rose' | 'blue' | 'amber' | 'orange' | 'purple' | 'sky' | 'teal' | 'slate';

export interface ColumnDef {
  key: string;
  label: string;
  /** Long-form description shown as a title/tooltip — used on grouped sub-columns. */
  title?: string;
  accent?: AccentColor;
  /** Numeric accessor for hide-when-empty checks and emphasis; defaults to `row[key]`. */
  value?: (row: EmployeeReportRow) => number;
  /** Display string; defaults to the formatted numeric value ("-" when zero/empty). */
  format?: (row: EmployeeReportRow) => string;
  /** Hide this column when every row in the current filtered set is zero/empty for it. */
  hideWhenAllZero?: boolean;
}

export interface ColumnGroup {
  key: string;
  label: string;
  accent: AccentColor;
  columns: ColumnDef[];
}

export interface MetricConfig {
  key: string;
  label: string;
  icon: string;
  accent: AccentColor;
  compute: (rows: EmployeeReportRow[]) => number;
  suffix?: string;
}

export interface ReportConfig {
  type: ReportType;
  /** URL segment under api/timekeeping/timesheet-reports/{endpoint}. */
  endpoint: string;
  title: string;
  description: string;
  icon: string;
  accent: AccentColor;
  toggleFilterKey: string;
  toggleFilterLabel: string;
  toggleFilterPredicate: (row: EmployeeReportRow) => boolean;
  /** Plain leading metric column(s) rendered before any breakdown group. */
  columns: ColumnDef[];
  /** Fixed breakdown groups (e.g. Overtime's 8-field OT breakdown). */
  columnGroups?: ColumnGroup[];
  /** Data-derived breakdown group (Absences' leave-type columns) — only known once rows arrive. */
  deriveDynamicColumns?: (rows: EmployeeReportRow[]) => ColumnGroup | null;
  metrics: MetricConfig[];
  /** Human-readable label used for the .xlsx filename and sheet name, e.g. "Night Premium". */
  exportFileLabel: string;
  /** Word shown on the export button, e.g. "Export {exportButtonLabel} (N rows)" — can differ from exportFileLabel (Night Premium's button reads "Premiums"). */
  exportButtonLabel: string;
}

export interface TimesheetReportResponse {
  period: ReportPeriod | null;
  employees: EmployeeReportRow[];
  count: number;
}

export interface FlatColumn {
  key: string;
  label: string;
  format?: (row: EmployeeReportRow) => string;
}
