export type SeparationType =
  | "Resignation"
  | "Termination"
  | "Retirement"
  | "End of Contract"
  | "AWOL";

export type SeparationStatus =
  | "Filed"
  | "Approved"
  | "For Clearance"
  | "Cleared"
  | "Endorsed"
  | "Completed";

export type ClearanceArea = "Dept Head" | "IT" | "Finance" | "Admin" | "HR";

export type ClearanceStatus = "Pending" | "Cleared" | "With Accountability";

export interface ClearanceItem {
  id: number | string;
  area: ClearanceArea;
  status: ClearanceStatus;
  accountability?: string | null;
  amount: number;
  cleared_by?: string | null;   // departmental signatory who actually cleared the area
  signed_by?: string | null;    // HR user who encoded/recorded the sign-off
  signed_date?: string | null;
  remarks?: string | null;
}

export interface SeparationItem {
  id: number | string;
  empid: string;
  fullname: string;
  position: string;
  department: string;
  separation_type: SeparationType;
  reason?: string | null;
  filed_date: string;
  last_working_day: string;
  effective_date: string;
  status: SeparationStatus;
  approved_by?: string | null;
  approved_date?: string | null;
  remarks?: string | null;
  clearance: ClearanceItem[];
}

export interface Paginator<T> {
  data: T[];
  from: number;
  to: number;
  total: number;
  per_page: number;
  current_page: number;
  last_page: number;
}

export interface SeparationFilterOptions {
  types: Array<{ id: string; text: string }>;
  statuses: Array<{ id: string; text: string }>;
  departments: Array<{ id: string; text: string }>;
  employees: Array<{ id: string; text: string }>;
}

export interface SeparationForm {
  id?: number | string;
  idacct: string | number | null;
  separation_type: SeparationType | null;
  reason: string;
  filed_date: string;
  last_working_day: string;
  effective_date: string;
  remarks: string;
}
