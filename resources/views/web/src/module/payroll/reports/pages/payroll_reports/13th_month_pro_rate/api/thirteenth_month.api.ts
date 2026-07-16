import type { ThirteenthMonthResponse } from '../types/types.thirteenth_month';

/**
 * DESIGN-FIRST (Gate 1): hard-coded data, no live HTTP calls yet.
 * Field names match the spec's data contract (13th_month_pro_rate.md §4.5) and the verified
 * backend columns (payroll_run_detail.basic_pay, accountjob.hdate, vw_accounts_details) — never invented.
 *
 * TODO(backend): /webkit.backend-implement replaces getThirteenthMonth with
 *   http.get('api/payroll/payroll-reports/13th-month-pro-rate', { params })
 * backed by GetThirteenthMonthProRateQuery (Domain Query/Handler pattern).
 */

// Whole-year basic totals; 13th month = round(total_basic / 12, 2). Mid-year hires
// (EMP004, EMP011, EMP014) carry fewer months_worked → a naturally smaller numerator.
const MOCK_EMPLOYEES = [
  { empid: 'EMP001', fullname: 'Dela Cruz, Juan P.',      unit: 'Finance',          hire_date: '2019-03-15', months_worked: 12, total_basic: 360000 },
  { empid: 'EMP002', fullname: 'Santos, Maria L.',        unit: 'Human Resources',  hire_date: '2020-06-01', months_worked: 12, total_basic: 312000 },
  { empid: 'EMP003', fullname: 'Reyes, Antonio B.',       unit: 'Operations',       hire_date: '2018-01-10', months_worked: 12, total_basic: 288000 },
  { empid: 'EMP004', fullname: 'Garcia, Angelica M.',     unit: 'Finance',          hire_date: '2025-07-01', months_worked: 6,  total_basic: 150000 },
  { empid: 'EMP005', fullname: 'Mendoza, Roberto C.',     unit: 'IT',               hire_date: '2021-11-22', months_worked: 12, total_basic: 420000 },
  { empid: 'EMP006', fullname: 'Torres, Katrina D.',      unit: 'Sales',            hire_date: '2022-02-14', months_worked: 12, total_basic: 264000 },
  { empid: 'EMP007', fullname: 'Aquino, Miguel F.',       unit: 'Operations',       hire_date: '2017-09-05', months_worked: 12, total_basic: 300000 },
  { empid: 'EMP008', fullname: 'Villanueva, Sofia G.',    unit: 'Human Resources',  hire_date: '2023-04-18', months_worked: 12, total_basic: 240000 },
  { empid: 'EMP009', fullname: 'Ramos, Daniel H.',        unit: 'IT',               hire_date: '2020-08-30', months_worked: 12, total_basic: 396000 },
  { empid: 'EMP010', fullname: 'Cruz, Isabel J.',         unit: 'Sales',            hire_date: '2019-12-01', months_worked: 12, total_basic: 276000 },
  { empid: 'EMP011', fullname: 'Fernandez, Paolo K.',     unit: 'Marketing',        hire_date: '2025-10-15', months_worked: 3,  total_basic: 84000 },
  { empid: 'EMP012', fullname: 'Domingo, Camille N.',     unit: 'Finance',          hire_date: '2021-05-20', months_worked: 12, total_basic: 348000 },
  { empid: 'EMP013', fullname: 'Bautista, Enrique O.',    unit: 'Operations',       hire_date: '2016-07-11', months_worked: 12, total_basic: 456000 },
  { empid: 'EMP014', fullname: 'Navarro, Patricia Q.',    unit: 'Marketing',        hire_date: '2025-09-01', months_worked: 4,  total_basic: 96000 },
];

function buildYear(year: number): ThirteenthMonthResponse {
  const employees = MOCK_EMPLOYEES.map((e) => ({
    ...e,
    thirteenth_month: Math.round((e.total_basic / 12) * 100) / 100,
  }));

  const totals = employees.reduce(
    (acc, e) => {
      acc.headcount += 1;
      acc.total_basic += e.total_basic;
      acc.thirteenth_month += e.thirteenth_month;
      return acc;
    },
    { headcount: 0, total_basic: 0, thirteenth_month: 0 },
  );

  return {
    year,
    years: [2026, 2025, 2024, 2023],
    employees,
    totals,
    count: employees.length,
  };
}

export function useThirteenthMonthApi() {
  return {
    // TODO(backend): swap for http.get('api/payroll/payroll-reports/13th-month-pro-rate', { params })
    getThirteenthMonth: async (params: Record<string, any> = {}): Promise<ThirteenthMonthResponse> => {
      const year = Number(params.year) || 2026;
      return buildYear(year);
    },
  };
}
