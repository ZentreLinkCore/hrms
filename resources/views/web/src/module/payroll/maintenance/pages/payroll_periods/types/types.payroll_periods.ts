export interface PayPeriodItem {
  id: number;
  uuid?: string;
  period: number | string;
  period_start: string;
  period_end: string;
  paydate: string;
  month_end: number | boolean;
  year_end: number | boolean;
  hascontri: number | string | boolean;
  period_type: number | string;
  grace_hour: number;
  daysno: number;
  headno: number;
  tk_process_idacct?: number | null;
  tk_process_date?: string | null;
  tk_process_status: number; // 0 = Open, 1 = Closed
  pay_process_idacct?: number | null;
  pay_process_date?: string | null;
  pay_process_status: number; // 0 = Open, 1 = Closed
  status: number; // 0 = Open, 1 = Disabled/Locked
  created_at?: string;
  updated_at?: string;
}

export interface PayPeriodFilters {
  year: string;
  status: string;
  search: string;
  startdate: string;
  enddate: string;
  paydate: string;
  entries: number;
  page: number;
}

export interface PayPeriodForm {
  id?: number;
  period: number | string;
  startdate: string;
  enddate: string;
  paydate: string;
  monthend: boolean;
  yearend: boolean;
  hascontri: number | string | boolean;
  period_type: number | string;
  grace_hour: number;
  daysno: number;
  headno: number;
}

export interface PayPeriodPagination {
  currentPage: number;
  lastPage: number;
  perPage: number;
  total: number;
  from: number;
  to: number;
}

export interface PayPeriodApiResponse {
  list?: PayPeriodItem[];
  payrollperiod?: {
    data: PayPeriodItem[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
  };
  data?: PayPeriodItem[];
  success?: boolean;
  message?: string;
  payperiod?: PayPeriodItem;
}

export interface AnnualPeriodItem {
  id: number;
  uuid?: string;
  year: number;
  period_start: string;
  period_end: string;
  paydate_13th?: string | null;
  pay_process_status_13th: number; // 0 = Open, 1 = Closed
  pay_process_idacct_13th?: number | null;
  pay_process_date_13th?: string | null;
  paydate_yearend?: string | null;
  pay_process_status_yearend: number; // 0 = Open, 1 = Closed
  pay_process_idacct_yearend?: number | null;
  pay_process_date_yearend?: string | null;
  status: number; // 1 = Active, 0 = Inactive
  created_at?: string;
  updated_at?: string;
}

export interface AnnualPeriodForm {
  id?: number;
  year: number | string;
  startdate: string;
  enddate: string;
  paydate_13th?: string;
  paydate_yearend?: string;
  status?: number;
}

export interface AnnualPeriodApiResponse {
  list?: AnnualPeriodItem[];
  payrollannualperiod?: {
    data: AnnualPeriodItem[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
  };
  data?: AnnualPeriodItem[];
  success?: boolean;
  message?: string;
  annualperiod?: AnnualPeriodItem;
}
