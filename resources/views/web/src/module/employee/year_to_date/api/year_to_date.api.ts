// useApiRequest.js
// Mock API request layer utilizing global http or returning static data for the frontend phase.

const MOCK_YTD_DATA = {
  '2026': {
    summary: {
      gross: 237500,
      deductions: 45440,
      net: 192060,
      taxes: 23340,
      sss: 6750,
      philhealth: 5250,
      pagibig: 1200,
      loans: 8900
    },
    monthly: [
      {
        month: 'January',
        monthIndex: 0,
        gross: 37500,
        deductions: 7240,
        net: 30260,
        basic: 35000,
        allowances: 2500,
        bonuses: 0,
        tax: 3640,
        sss: 1125,
        philhealth: 875,
        pagibig: 200,
        loans: 1400,
        status: 'Processed'
      },
      {
        month: 'February',
        monthIndex: 1,
        gross: 39000,
        deductions: 7540,
        net: 31460,
        basic: 35000,
        allowances: 4000,
        bonuses: 0,
        tax: 3840,
        sss: 1125,
        philhealth: 875,
        pagibig: 200,
        loans: 1500,
        status: 'Processed'
      },
      {
        month: 'March',
        monthIndex: 2,
        gross: 39000,
        deductions: 7540,
        net: 31460,
        basic: 35000,
        allowances: 4000,
        bonuses: 0,
        tax: 3840,
        sss: 1125,
        philhealth: 875,
        pagibig: 200,
        loans: 1500,
        status: 'Processed'
      },
      {
        month: 'April',
        monthIndex: 3,
        gross: 44000,
        deductions: 8040,
        net: 35960,
        basic: 35000,
        allowances: 4000,
        bonuses: 5000,
        tax: 4340,
        sss: 1125,
        philhealth: 875,
        pagibig: 200,
        loans: 1500,
        status: 'Processed'
      },
      {
        month: 'May',
        monthIndex: 4,
        gross: 39000,
        deductions: 7540,
        net: 31460,
        basic: 35000,
        allowances: 4000,
        bonuses: 0,
        tax: 3840,
        sss: 1125,
        philhealth: 875,
        pagibig: 200,
        loans: 1500,
        status: 'Processed'
      },
      {
        month: 'June',
        monthIndex: 5,
        gross: 39000,
        deductions: 7540,
        net: 31460,
        basic: 35000,
        allowances: 4000,
        bonuses: 0,
        tax: 3840,
        sss: 1125,
        philhealth: 875,
        pagibig: 200,
        loans: 1500,
        status: 'Processed'
      }
    ],
    earningsBreakdown: [
      { label: 'Basic Salary', amount: 210000, percentage: 88.4 },
      { label: 'Rice Allowance', amount: 11500, percentage: 4.8 },
      { label: 'Transportation Allowance', amount: 8500, percentage: 3.6 },
      { label: 'Mobile Allowance', amount: 2500, percentage: 1.1 },
      { label: 'Performance Bonus', amount: 5000, percentage: 2.1 }
    ],
    deductionsBreakdown: [
      { label: 'Withholding Tax', amount: 23340, percentage: 51.4 },
      { label: 'SSS Contribution', amount: 6750, percentage: 14.9 },
      { label: 'PhilHealth Contribution', amount: 5250, percentage: 11.6 },
      { label: 'Pag-IBIG Contribution', amount: 1200, percentage: 2.6 },
      { label: 'Loan Repayments', amount: 8900, percentage: 19.5 }
    ]
  },
  '2025': {
    summary: {
      gross: 494500,
      deductions: 93300,
      net: 401200,
      taxes: 47800,
      sss: 13500,
      philhealth: 10500,
      pagibig: 2400,
      loans: 19100
    },
    monthly: Array.from({ length: 12 }, (_, i) => {
      const months = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
      ];
      const isDec = i === 11;
      const isBonus = i === 3 || i === 8;
      const bonus = isDec ? 31000 : (isBonus ? 4000 : 0);
      const gross = 38000 + bonus;
      const tax = isDec ? 5540 : (isBonus ? 4140 : 3740);
      const loans = isDec ? 1700 : 1500;
      const deductions = 1125 + 875 + 200 + tax + loans;
      return {
        month: months[i],
        monthIndex: i,
        gross: gross,
        deductions: deductions,
        net: gross - deductions,
        basic: 35000,
        allowances: 3000,
        bonuses: bonus,
        tax: tax,
        sss: 1125,
        philhealth: 875,
        pagibig: 200,
        loans: loans,
        status: 'Processed'
      };
    }),
    earningsBreakdown: [
      { label: 'Basic Salary', amount: 420000, percentage: 84.9 },
      { label: 'Allowances', amount: 35000, percentage: 7.1 },
      { label: '13th Month & Bonuses', amount: 39500, percentage: 8.0 }
    ],
    deductionsBreakdown: [
      { label: 'Withholding Tax', amount: 47800, percentage: 51.2 },
      { label: 'SSS Contribution', amount: 13500, percentage: 14.5 },
      { label: 'PhilHealth Contribution', amount: 10500, percentage: 11.3 },
      { label: 'Pag-IBIG Contribution', amount: 2400, percentage: 2.6 },
      { label: 'Loan Repayments', amount: 19100, percentage: 20.4 }
    ]
  },
  '2024': {
    summary: {
      gross: 468000,
      deductions: 86400,
      net: 381600,
      taxes: 44400,
      sss: 13500,
      philhealth: 10500,
      pagibig: 2400,
      loans: 15600
    },
    monthly: Array.from({ length: 12 }, (_, i) => {
      const months = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
      ];
      const isDec = i === 11;
      const bonus = isDec ? 25000 : 0;
      const gross = 36000 + bonus;
      const tax = isDec ? 5000 : 3500;
      const loans = 1300;
      const deductions = 1125 + 875 + 200 + tax + loans;
      return {
        month: months[i],
        monthIndex: i,
        gross: gross,
        deductions: deductions,
        net: gross - deductions,
        basic: 33000,
        allowances: 3000,
        bonuses: bonus,
        tax: tax,
        sss: 1125,
        philhealth: 875,
        pagibig: 200,
        loans: loans,
        status: 'Processed'
      };
    }),
    earningsBreakdown: [
      { label: 'Basic Salary', amount: 396000, percentage: 84.6 },
      { label: 'Allowances', amount: 36000, percentage: 7.7 },
      { label: '13th Month & Bonuses', amount: 36000, percentage: 7.7 }
    ],
    deductionsBreakdown: [
      { label: 'Withholding Tax', amount: 44400, percentage: 51.4 },
      { label: 'SSS Contribution', amount: 13500, percentage: 15.6 },
      { label: 'PhilHealth Contribution', amount: 10500, percentage: 12.2 },
      { label: 'Pag-IBIG Contribution', amount: 2400, percentage: 2.8 },
      { label: 'Loan Repayments', amount: 15600, percentage: 18.0 }
    ]
  }
};

export function useYearToDateApi() {
  return {
    getYtdData: async (year = '2026') => {
      // Simulate network request duration
      await new Promise(resolve => setTimeout(resolve, 350));
      return MOCK_YTD_DATA[year] || {
        summary: { gross: 0, deductions: 0, net: 0, taxes: 0, sss: 0, philhealth: 0, pagibig: 0, loans: 0 },
        monthly: [],
        earningsBreakdown: [],
        deductionsBreakdown: []
      };
    }
  };
}
