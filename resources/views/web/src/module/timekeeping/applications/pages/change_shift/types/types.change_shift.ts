export interface DepartmentOption {
  id: number;
  dept_name: string;
}

export interface PayPeriodOption {
  id: number;
  period_code: string;
  period_start: string;
  period_end: string;
  status: number;
}

export interface ChangeShiftRecord {
  id: number;
  docnumber: string;
  idacct: number;
  emp_num: string;
  employee_name: string;
  department_name: string;
  oldshiftid: number;
  old_shift_code: string;
  old_shift_name: string;
  old_shift_time: string;
  newshiftid: number;
  new_shift_code: string;
  new_shift_name: string;
  new_shift_time: string;
  date: string;
  remarks: string;
  file?: string | null;
  idpayperiod: number;
  payperiod_code: string;
  status: number; // app_shift.status — 0: pending, 1: approved, 2: disapproved
  status_label: 'Pending' | 'Approved' | 'Disapproved';
  date_approve?: string | null;
  cancel_reason?: string | null; // app_shift.cancel_reason — free-text reason, when present
  created_at: string;
}

export interface ChangeShiftMetrics {
  total: number;
  pending: number;
  approved: number;
  disapproved: number;
}

export interface ChangeShiftFilterParams {
  search?: string;
  status?: string | number;
  department_id?: string | number;
  payperiod_id?: string | number;
  date_from?: string;
  date_to?: string;
  page?: number;
  limit?: number;
}
