export interface TimesheetSummaryItem {
  id?: number | string;
  empid: string;
  fullname: string;
  position: string;
  unit: string;
  employee_type: string;
  paygroup?: string;
  profile?: string | null;
  reg_hrs: number;
  worked_hrs: number;
  ot_hrs: number;
  late_hrs: number;
  ut_hrs: number;
  leaves: number;
  absents: number;
  processing_status: string;
  last_processed?: string;
  leave_breakdown?: Array<{
    idleave?: number | string;
    leave_alias: string;
    leave_type?: string;
    days: number;
    is_carryover?: number;
  }>;
  [key: string]: any;
}

export interface TimesheetSummaryFilters {
  search: string;
  department: string;
  employeeType: string;
  payGroup?: string;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
}
