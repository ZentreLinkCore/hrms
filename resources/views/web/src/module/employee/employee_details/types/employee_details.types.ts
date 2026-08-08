export interface SiteInfo {
  id?: number;
  name?: string;
  regDesc?: string;
  provDesc?: string;
  citymunDesc?: string;
}

export interface UserProfile {
  id: number;
  empid: string;
  lname: string;
  fname: string;
  mname?: string;
  fullname: string;
  salutation?: string;
  nickname?: string;
  gender?: string;
  birth_place?: string;
  bdate?: string;
  age?: number;
  civil_status?: string;
  dependents?: string; // JSON string or text summary
  profile?: string;
  spouse?: string;
  nationality?: number;
  nationalityname?: string;
  religion?: string;
  bloodtype?: string;
  height?: string;
  weight?: string;
  wshift?: string;
  laborid?: number;
  laborname?: string;
  wshifttype_id?: number;
  shifttypename?: string;
  hire_date?: string;
  email?: string;
  contact_number?: string;
  emergency_name?: string;
  emergency_number?: string;
  relationship?: string;
  tin_no?: string;
  bank_acc_no?: string;
  sss_no?: string;
  prc_licence?: string;
  hdmf_no?: string;
  driver_licence?: string;
  philhealth_no?: string;
  passport?: string;
  site?: number;
  site_info?: SiteInfo;
  salary?: number;
  idpaygrp?: number;
  paygroupname?: string;
  daysmonth?: number;
  pos_id?: number;
  position?: string;
  idlvl?: number;
  joblevel?: string;
  unit_id?: number;
  classification?: string;
  head?: string;
  emptype_id?: number;
  employee_type?: string;
  address?: string;
  status?: number;
  status_name?: string;
  addr_street?: string;
  addr_area?: string;
  addr_city?: string;
  addr_prov?: string;
  addr_code?: string;
}

export interface LeaveEntitlementItem {
  leavetype: string;
  entitle: number;
  used: number;
  pending: number;
  balance: number;
}

export interface LeaveData {
  data?: LeaveEntitlementItem[];
  length?: number;
}

export interface AllowanceItem {
  idtype: number;
  type: string;
  method: string;
  amount: number;
}

export interface AllowanceData {
  data?: AllowanceItem[];
}

export interface DependentChild {
  name: string;
  birthdate: string;
  age: number | string;
}

export interface ChangeRequestItem {
  id: number;
  docnumber: string;
  created_at_formatted: string;
  old_data: any[];
  new_data: any[];
  remarks: string;
  status: number; // 0: Pending, 1: Approved, 2: Rejected, 3: Canceled
  approver_name?: string;
  date_app_formatted?: string;
  file?: string;
}

export interface BackgroundData {
  education?: any;
  experience?: any;
  training?: any;
  exams?: any;
  award?: any;
  change_req?: any;
}

export interface EmployeeProfileResponse {
  user: UserProfile;
  background: BackgroundData;
  leave: LeaveData;
  allowance: AllowanceData;
  dependents: DependentChild[];
}
