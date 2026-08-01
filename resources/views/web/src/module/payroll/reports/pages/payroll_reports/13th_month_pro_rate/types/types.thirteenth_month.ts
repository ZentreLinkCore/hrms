export interface ThirteenthMonthMonthlyDetail {
  basic_salary: number;
  add: number;
  less: number;
  pro_rate: number; // (basic_salary + add - less) / 12
}

export interface ThirteenthMonthRow {
  empid: string;
  fullname: string;
  position?: string;
  unit: string;
  paygroup?: string;
  hire_date: string | null;
  status: string; // Active | Resigned | Terminated
  months: {
    [key: number]: ThirteenthMonthMonthlyDetail; // keys 1 to 12 for Jan to Dec
  };
  total_net: number; // sum of pro_rate across months
}

export interface ThirteenthMonthTotals {
  headcount: number;
  total_basic: number;
  total_add: number;
  total_less: number;
  total_net: number;
}

export interface ThirteenthMonthResponse {
  year: number;
  years: number[];
  employees: ThirteenthMonthRow[];
  totals: ThirteenthMonthTotals;
  count: number;
}
