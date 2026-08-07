/**
 * Real interfaces matching the backend response shapes from:
 *   - GetCalendarScheduleQuery (days, assignments, departments, matrix)
 *   - GetCalendarScheduleStatsQuery (stats KPIs)
 */

/** One day-summary entry from the calendar grid. */
export interface ScheduleDay {
  date: string;        // 'YYYY-MM-DD'
  label: string;       // Short day label, e.g. 'Mon'
  day: string;         // Day-of-month, e.g. '07'
  shift: string;       // Dominant shift name for the day
  coverage: string;    // Coverage %, e.g. '83%'
  count: number;       // Employees on the dominant shift
  highlight: boolean;  // true if this is today
  color: string;       // Tailwind color slug, e.g. 'emerald'
}

/** A shift-change request visible on the calendar. */
export interface Assignment {
  id: number | string;
  employee: string;    // Full name
  role: string;        // Position / job title
  shift: string;       // New shift type name
  date: string;        // 'YYYY-MM-DD'
  status: number;      // 0=Pending, 1=Approved, 2=Disapproved (raw int — Decision 3)
}

/** Weekly Schedule Matrix row (Sun Shift -> Sat Shift breakdown per item). */
export interface WeeklyMatrixRow {
  id: number | string;
  name: string;
  code: string;
  position?: string;
  unit?: string;
  sunShift: string;
  monShift: string;
  tueShift: string;
  wedShift: string;
  thuShift: string;
  friShift: string;
  satShift: string;
}

/** KPI cards fed by the /stats endpoint. */
export interface CalendarStats {
  activeSchedules: number;
  coverageRate: string;    // e.g. '87%'
  pendingSwaps: number;
  nextPublish: string;     // e.g. '08:00 AM'
}

/** Department option returned by the schedule endpoint (Decision 4). */
export interface DepartmentOption {
  value: string;  // 'all' sentinel or the unit name
  label: string;
}

/** Full response shape of GET /api/timekeeping/calendar-schedule */
export interface CalendarScheduleResponse {
  success: boolean;
  data: {
    days: ScheduleDay[];
    assignments: Assignment[];
    departments: DepartmentOption[];
    matrix: WeeklyMatrixRow[];
  };
}

/** Full response shape of GET /api/timekeeping/calendar-schedule/stats */
export interface CalendarStatsResponse {
  success: boolean;
  data: CalendarStats;
}

// Legacy aliases kept so existing imports in composables don't break
/** @deprecated Use ScheduleDay instead */
export type CalendarScheduleItem = ScheduleDay;

/** @deprecated Use CalendarScheduleResponse instead */
export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
