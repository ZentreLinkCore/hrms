export interface RosterEmployee {
  id: number;
  empid: string;
  fullname: string;
  unit_id: number;
  department: string;
  position: string;
  site?: string;
  profile?: string;
  is_locked?: boolean;
}

export interface RosterShiftHistory {
  action: string;
  user: string;
  timestamp: string;
  comments?: string;
}

export interface RosterCell {
  id?: number;
  shiftCode: string;
  shiftName: string;
  timeRange: string;
  location?: string;
  status: string;
  supervisor?: string;
  notes?: string;
  is_locked?: boolean;
  lock_source?: 'manual' | 'auto' | null;
  history?: RosterShiftHistory[];
}

export interface RosterUnitLockRow {
  id: number;
  name: string;
  idunder: number | null;
  headcount: number;
  is_locked: boolean;
  lock_source: 'manual' | 'auto' | null;
  locked_by_name: string | null;
  locked_at: string | null;
  comments: string | null;
  inherited_from: string | null;
}

export interface RosterLockStats {
  unitsLocked: number;
  unitsOpen: number;
  employeesCovered: number;
  pendingApproval: number;
  unsubmittedDrafts: number;
}

export interface RosterLockHistoryRow {
  id: number;
  idunit?: number | null;
  unit: string;
  period_start: string;
  period_end: string;
  action: string;
  user: string;
  comments: string | null;
  timestamp: string;
}

export interface PayPeriodOption {
  id: number;
  period_start: string;
  period_end: string;
  tk_process_status: number;
  paydate?: string;
  label?: string;
}

export interface DutyRosterFilters {
  search?: string;
  department?: string | number;
  startDate?: string;
  endDate?: string;
  page?: number;
  entries?: number;
}

export interface PaginationInfo {
  current_page: number;
  last_page: number;
  total: number;
  per_page: number;
  from?: number;
  to?: number;
}

export interface DutyRosterResponse {
  employees: RosterEmployee[];
  roster: Record<string, Record<string, RosterCell>>;
  pagination: PaginationInfo;
}

export interface LockStatusResponse {
  period: PayPeriodOption;
  units: RosterUnitLockRow[];
  stats: RosterLockStats;
}

export interface ShiftOption {
  id: number;
  name: string;
  code: string;
  time?: string;
}

export interface UnitOption {
  id: number;
  name: string;
  idunder?: number | null;
  headcount?: number;
}

export interface ApiResponse<T = any> {
  success: boolean;
  message?: string;
  data?: T;
  locked?: number;
  unlocked?: number;
}
