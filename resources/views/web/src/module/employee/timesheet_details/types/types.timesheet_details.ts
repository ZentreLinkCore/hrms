export interface TimesheetParams {
  empid?: string | number;
  from?: string | null;
  to?: string | null;
  portal?: string;
}

export interface EmployeeApplicationItem {
  id?: string;
  type?: string;
  typeName?: string;
  date?: string;
  info?: string;
  status?: number;
  statusStr?: string;
  statusClass?: string;
  hrs?: string;
  newshift_str?: string;
  stime?: string;
  etime?: string;
  planhrs?: string;
  obt_type?: string;
}

export interface EmployeeApplicationMap {
  leave?: EmployeeApplicationItem;
  cs?: EmployeeApplicationItem;
  aa?: EmployeeApplicationItem;
  ot?: EmployeeApplicationItem;
  obt?: EmployeeApplicationItem;
}

export interface HoursObject {
  hrs?: string | number;
}

export interface RawTimesheetRecord {
  date: string;
  dayname?: string;
  daynum?: string;
  monthstr?: string;
  status?: string;
  shift?: string;
  whrs?: HoursObject;
  timein?: string | null;
  timeout?: string | null;
  acthrs?: HoursObject;
  excess?: HoursObject;
  late?: HoursObject;
  ut?: HoursObject;
  np?: HoursObject;
  npot?: HoursObject;
  ot?: HoursObject;
  absent?: string | number;
  application?: EmployeeApplicationMap;
}

export interface TimesheetRecord {
  date: string;
  dayName: string;
  dayNum: string;
  monthStr: string;
  status: string;
  shift: string;
  shiftHours: string;
  timeIn: string | null;
  timeOut: string | null;
  actualHours: string;
  excess: string;
  late: string;
  undertime: string;
  nightPremium: string;
  nightPremiumOT: string;
  overtime: string;
  absent: string | number;
  application: EmployeeApplicationMap;
}

export interface GrandTotalSummary {
  reghrs: string;
  acthrs: string;
  excess: string;
  late: string;
  ut: string;
  np: string;
  npot: string;
  ot: string;
  absent: string;
}

export interface CutoffPeriod {
  id?: number;
  period_start: string;
  period_end: string;
  check_period_flag?: string;
}

export interface TimesheetResponseData {
  period?: CutoffPeriod;
  timesheets?: {
    timesheet_records?: RawTimesheetRecord[];
    employee?: Record<string, any>;
    grandtotal?: GrandTotalSummary;
  };
}


