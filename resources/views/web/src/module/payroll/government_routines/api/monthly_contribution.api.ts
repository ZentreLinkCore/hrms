import http from '@/app/axios/axiosInstance';
import type {
  MonthlyContributionParams,
  MonthlyContributionResponse,
  MonthlyContributionEmployee,
} from '../types/types.monthly_contribution';

// Hard-coded mock data matching the Spec contract for Design-First Gate 1
// Real field names mirror existing models: `PayrollRunDetail`, `AccountDetailVW`, `PayPeriod`
// TODO(backend): /webkit.backend-implement replaces these with http.get("api/payroll/payroll-reports/monthly-contribution").

const MOCK_EMPLOYEES: MonthlyContributionEmployee[] = [
  {
    idacct: 101,
    empid: 'EMP-2024-001',
    fullname: 'Dela Cruz, Juan',
    unit: 'Engineering',
    position: 'Senior Software Engineer',
    gov_ids: {
      sss_no: '34-1234567-8',
      philhealth_no: '12-345678901-2',
      pagibig_no: '1234-5678-9012',
    },
    contributable_gross: 30000.00,
    sss: {
      msc: 30000.00,
      ee: 900.00,
      er: 1900.00,
      ec: 30.00,
      wisp_ee: 450.00,
      wisp_er: 950.00,
      total: 4230.00,
    },
    philhealth: {
      msc: 30000.00,
      ee: 750.00,
      er: 750.00,
      total: 1500.00,
    },
    pagibig: {
      msc: 30000.00,
      ee: 200.00,
      er: 200.00,
      total: 400.00,
    },
    total_employee_deduction: 2300.00,
    total_employer_liability: 3830.00,
    total_remittance: 6130.00,
    missing_id_warning: false,
  },
  {
    idacct: 102,
    empid: 'EMP-2024-002',
    fullname: 'Santos, Maria Clara',
    unit: 'Human Resources',
    position: 'HR Specialist',
    gov_ids: {
      sss_no: '34-9876543-2',
      philhealth_no: '12-987654321-0',
      pagibig_no: '9876-5432-1098',
    },
    contributable_gross: 25000.00,
    sss: {
      msc: 25000.00,
      ee: 900.00,
      er: 1900.00,
      ec: 30.00,
      wisp_ee: 225.00,
      wisp_er: 475.00,
      total: 3530.00,
    },
    philhealth: {
      msc: 25000.00,
      ee: 625.00,
      er: 625.00,
      total: 1250.00,
    },
    pagibig: {
      msc: 25000.00,
      ee: 200.00,
      er: 200.00,
      total: 400.00,
    },
    total_employee_deduction: 1950.00,
    total_employer_liability: 3230.00,
    total_remittance: 5180.00,
    missing_id_warning: false,
  },
  {
    idacct: 103,
    empid: 'EMP-2024-003',
    fullname: 'Rizal, Jose P.',
    unit: 'Finance & Accounting',
    position: 'Payroll Officer',
    gov_ids: {
      sss_no: '34-5554443-1',
      philhealth_no: null, // Missing PhilHealth ID for warning state test
      pagibig_no: '5555-4444-3333',
    },
    contributable_gross: 15000.00,
    sss: {
      msc: 15000.00,
      ee: 675.00,
      er: 1425.00,
      ec: 30.00,
      wisp_ee: 0.00,
      wisp_er: 0.00,
      total: 2130.00,
    },
    philhealth: {
      msc: 15000.00,
      ee: 375.00,
      er: 375.00,
      total: 750.00,
    },
    pagibig: {
      msc: 15000.00,
      ee: 200.00,
      er: 200.00,
      total: 400.00,
    },
    total_employee_deduction: 1250.00,
    total_employer_liability: 2030.00,
    total_remittance: 3280.00,
    missing_id_warning: true,
  },
  {
    idacct: 104,
    empid: 'EMP-2024-004',
    fullname: 'Bonifacio, Andres',
    unit: 'Operations',
    position: 'Operations Supervisor',
    gov_ids: {
      sss_no: '34-7778889-0',
      philhealth_no: '12-777888999-0',
      pagibig_no: '7777-8888-9999',
    },
    contributable_gross: 35000.00,
    sss: {
      msc: 35000.00,
      ee: 900.00,
      er: 1900.00,
      ec: 30.00,
      wisp_ee: 675.00,
      wisp_er: 1425.00,
      total: 4930.00,
    },
    philhealth: {
      msc: 35000.00,
      ee: 875.00,
      er: 875.00,
      total: 1750.00,
    },
    pagibig: {
      msc: 35000.00,
      ee: 200.00,
      er: 200.00,
      total: 400.00,
    },
    total_employee_deduction: 2650.00,
    total_employer_liability: 4430.00,
    total_remittance: 7080.00,
    missing_id_warning: false,
  },
  {
    idacct: 105,
    empid: 'EMP-2024-005',
    fullname: 'Mabini, Apolinario',
    unit: 'Legal & Compliance',
    position: 'Legal Officer',
    gov_ids: {
      sss_no: null, // Missing SSS ID for warning state test
      philhealth_no: '12-111222333-4',
      pagibig_no: '1111-2222-3333',
    },
    contributable_gross: 20000.00,
    sss: {
      msc: 20000.00,
      ee: 900.00,
      er: 1900.00,
      ec: 30.00,
      wisp_ee: 0.00,
      wisp_er: 0.00,
      total: 2830.00,
    },
    philhealth: {
      msc: 20000.00,
      ee: 500.00,
      er: 500.00,
      total: 1000.00,
    },
    pagibig: {
      msc: 20000.00,
      ee: 200.00,
      er: 200.00,
      total: 400.00,
    },
    total_employee_deduction: 1600.00,
    total_employer_liability: 2630.00,
    total_remittance: 4230.00,
    missing_id_warning: true,
  },
];

export function useMonthlyContributionApi() {
  return {
    // TODO(backend): replace with http.get("api/payroll/payroll-reports/monthly-contribution", { params })
    getReport: async (params: MonthlyContributionParams = {}): Promise<MonthlyContributionResponse> => {
      let filtered = [...MOCK_EMPLOYEES];

      if (params.department) {
        filtered = filtered.filter((e) => e.unit === params.department);
      }

      if (params.search) {
        const q = params.search.trim().toLowerCase();
        filtered = filtered.filter(
          (e) =>
            e.fullname.toLowerCase().includes(q) ||
            e.empid.toLowerCase().includes(q) ||
            e.unit.toLowerCase().includes(q)
        );
      }

      const totalHeadcount = filtered.length;
      const page = params.page || 1;
      const perPage = params.per_page || 15;
      const paginated = filtered.slice((page - 1) * perPage, page * perPage);

      const totalGross = filtered.reduce((acc, e) => acc + e.contributable_gross, 0);
      const totalEe = filtered.reduce((acc, e) => acc + e.total_employee_deduction, 0);
      const totalEr = filtered.reduce((acc, e) => acc + e.total_employer_liability, 0);
      const totalEc = filtered.reduce((acc, e) => acc + e.sss.ec, 0);
      const totalWispEe = filtered.reduce((acc, e) => acc + e.sss.wisp_ee, 0);
      const totalWispEr = filtered.reduce((acc, e) => acc + e.sss.wisp_er, 0);
      const grandTotal = totalEe + totalEr;

      const response: MonthlyContributionResponse = {
        summary: {
          agency: params.agency || 'all',
          period_mode: params.period_mode || 'monthly',
          year: params.year || 2026,
          month: params.month || 7,
          total_headcount: totalHeadcount,
          total_contributable_gross: totalGross,
          total_ee_share: totalEe,
          total_er_share: totalEr,
          total_ec_share: totalEc,
          total_wisp_ee: totalWispEe,
          total_wisp_er: totalWispEr,
          grand_total_remittance: grandTotal,
        },
        agency_breakdowns: {
          sss: {
            ee: filtered.reduce((acc, e) => acc + e.sss.ee, 0),
            er: filtered.reduce((acc, e) => acc + e.sss.er, 0),
            ec: totalEc,
            wisp: totalWispEe + totalWispEr,
            total: filtered.reduce((acc, e) => acc + e.sss.total, 0),
          },
          philhealth: {
            ee: filtered.reduce((acc, e) => acc + e.philhealth.ee, 0),
            er: filtered.reduce((acc, e) => acc + e.philhealth.er, 0),
            total: filtered.reduce((acc, e) => acc + e.philhealth.total, 0),
          },
          pagibig: {
            ee: filtered.reduce((acc, e) => acc + e.pagibig.ee, 0),
            er: filtered.reduce((acc, e) => acc + e.pagibig.er, 0),
            total: filtered.reduce((acc, e) => acc + e.pagibig.total, 0),
          },
        },
        employees: paginated,
        departments: ['Engineering', 'Human Resources', 'Finance & Accounting', 'Operations', 'Legal & Compliance'],
        total: totalHeadcount,
        per_page: perPage,
        page,
      };

      return new Promise((resolve) => {
        setTimeout(() => resolve(response), 150);
      });
    },

    // TODO(backend): replace with http.get("api/payroll/payroll-reports/monthly-contribution/export", { params, responseType: 'blob' })
    exportReport: async (params: MonthlyContributionParams & { format: string }): Promise<Blob> => {
      const formatName = params.format || 'csv';
      const dummyContent = `Agency,Year,Month,Employee,Total\nSSS,2026,7,Sample Data,1000.00`;
      const blob = new Blob([dummyContent], { type: 'text/csv;charset=utf-8' });

      return new Promise((resolve) => {
        setTimeout(() => resolve(blob), 300);
      });
    },
  };
}
