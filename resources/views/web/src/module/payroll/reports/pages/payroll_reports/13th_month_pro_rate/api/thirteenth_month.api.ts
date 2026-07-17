import type { ThirteenthMonthResponse, ThirteenthMonthRow, ThirteenthMonthMonthlyDetail } from '../types/types.thirteenth_month';

/**
 * DESIGN-FIRST (Gate 1): hard-coded data, no live HTTP calls yet.
 * Month-by-month structure matches the user request for January to December.
 */
const MOCK_EMPLOYEES_RAW = [
  { empid: 'EMP001', fullname: 'Dela Cruz, Juan P.',      unit: 'Finance',          hire_date: '2019-03-15', status: 'Active',          monthly_base: 30000 },
  { empid: 'EMP002', fullname: 'Santos, Maria L.',        unit: 'Human Resources',  hire_date: '2020-06-01', status: 'Active',          monthly_base: 26000 },
  { empid: 'EMP003', fullname: 'Reyes, Antonio B.',       unit: 'Operations',       hire_date: '2018-01-10', status: 'Active',          monthly_base: 24000 },
  { empid: 'EMP004', fullname: 'Garcia, Angelica M.',     unit: 'Finance',          hire_date: '2025-07-01', status: 'Active',          monthly_base: 25000 },
  { empid: 'EMP005', fullname: 'Mendoza, Roberto C.',     unit: 'IT',               hire_date: '2021-11-22', status: 'Active',          monthly_base: 35000 },
  { empid: 'EMP006', fullname: 'Torres, Katrina D.',      unit: 'Sales',            hire_date: '2022-02-14', status: 'Active',          monthly_base: 22000 },
  { empid: 'EMP007', fullname: 'Aquino, Miguel F.',       unit: 'Operations',       hire_date: '2017-09-05', status: 'Active',          monthly_base: 25000 },
  { empid: 'EMP008', fullname: 'Villanueva, Sofia G.',    unit: 'Human Resources',  hire_date: '2023-04-18', status: 'Active',          monthly_base: 20000 },
  { empid: 'EMP009', fullname: 'Ramos, Daniel H.',        unit: 'IT',               hire_date: '2020-08-30', status: 'Active',          monthly_base: 33000 },
  { empid: 'EMP010', fullname: 'Cruz, Isabel J.',         unit: 'Sales',            hire_date: '2019-12-01', status: 'Active',          monthly_base: 23000 },
  { empid: 'EMP011', fullname: 'Fernandez, Paolo K.',     unit: 'Marketing',        hire_date: '2025-10-15', status: 'Active',          monthly_base: 28000 },
  { empid: 'EMP012', fullname: 'Domingo, Camille N.',     unit: 'Finance',          hire_date: '2021-05-20', status: 'Active',          monthly_base: 29000 },
  { empid: 'EMP013', fullname: 'Bautista, Enrique O.',    unit: 'Operations',       hire_date: '2016-07-11', status: 'Active',          monthly_base: 38000 },
  { empid: 'EMP014', fullname: 'Navarro, Patricia Q.',    unit: 'Marketing',        hire_date: '2025-09-01', status: 'Active',          monthly_base: 24000 },
];

function buildYear(year: number): ThirteenthMonthResponse {
  const employees: ThirteenthMonthRow[] = MOCK_EMPLOYEES_RAW.map((e) => {
    const hireMonth = new Date(e.hire_date).getFullYear() === year 
      ? new Date(e.hire_date).getMonth() + 1 
      : 1;

    const months: { [key: number]: ThirteenthMonthMonthlyDetail } = {};
    let total_net = 0;

    for (let m = 1; m <= 12; m++) {
      if (m < hireMonth) {
        months[m] = { basic_salary: 0, add: 0, less: 0, pro_rate: 0 };
      } else {
        // Generate some slightly varying mock basic salary, adds, lesses
        const basic = e.monthly_base;
        const add = m === 12 ? 2000 : (m % 4 === 0 ? 500 : 0);
        const less = m % 6 === 0 ? 200 : 0;
        const net = basic + add - less;
        const pro_rate = Math.round((net / 12) * 100) / 100;

        months[m] = {
          basic_salary: basic,
          add,
          less,
          pro_rate,
        };
        total_net += pro_rate;
      }
    }

    return {
      empid: e.empid,
      fullname: e.fullname,
      unit: e.unit,
      hire_date: e.hire_date,
      status: e.status,
      months,
      total_net: Math.round(total_net * 100) / 100,
    };
  });

  // Calculate totals
  let total_basic = 0;
  let total_add = 0;
  let total_less = 0;
  let total_net = 0;

  employees.forEach((emp) => {
    for (let m = 1; m <= 12; m++) {
      total_basic += emp.months[m].basic_salary;
      total_add += emp.months[m].add;
      total_less += emp.months[m].less;
    }
    total_net += emp.total_net;
  });

  return {
    year,
    years: [2026, 2025, 2024, 2023],
    employees,
    totals: {
      headcount: employees.length,
      total_basic: Math.round(total_basic * 100) / 100,
      total_add: Math.round(total_add * 100) / 100,
      total_less: Math.round(total_less * 100) / 100,
      total_net: Math.round(total_net * 100) / 100,
    },
    count: employees.length,
  };
}

export function useThirteenthMonthApi() {
  return {
    getThirteenthMonth: async (params: Record<string, any> = {}): Promise<ThirteenthMonthResponse> => {
      const year = Number(params.year) || 2026;
      return buildYear(year);
    },
  };
}
