import { ref, computed } from 'vue';

// ── Number formatter ─────────────────────────────────────
export const fmt = (n) =>
    Number(n).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

// ── Shared deduction items builder ───────────────────────
const buildDeductions = (tax, loan = 1500) => [
    { label: 'SSS Contribution',    sub: 'Social Security System',   amount: 1125 },
    { label: 'PhilHealth',          sub: 'Philippine Health Insurance', amount: 875 },
    { label: 'Pag-IBIG Fund',       sub: 'HDMF Contribution',        amount: 200  },
    { label: 'Withholding Tax',     sub: 'BIR Tax Table 2024',       amount: tax  },
    { label: 'Loan Deduction',      sub: 'SSS Salary Loan',          amount: loan },
];

// ── Static payslip periods ────────────────────────────────
export const PAYSLIP_PERIODS = [
    {
        id: '2026-06', year: '2026', label: 'June 2026',
        coverage: 'June 1 – June 30, 2026', date_issued: 'June 30, 2026',
        gross: 39000, deductions: 7540, net: 31460, status: 'released',
        earnings: [
            { label: 'Basic Salary',              amount: 35000 },
            { label: 'Rice Allowance',            amount:  2000 },
            { label: 'Transportation Allowance',  amount:  1500 },
            { label: 'Mobile Allowance',          amount:   500 },
            { label: 'Performance Bonus',         amount:     0 },
        ],
        deduction_items: buildDeductions(3840),
    },
    {
        id: '2026-05', year: '2026', label: 'May 2026',
        coverage: 'May 1 – May 31, 2026', date_issued: 'May 31, 2026',
        gross: 39000, deductions: 7540, net: 31460, status: 'released',
        earnings: [
            { label: 'Basic Salary',              amount: 35000 },
            { label: 'Rice Allowance',            amount:  2000 },
            { label: 'Transportation Allowance',  amount:  1500 },
            { label: 'Mobile Allowance',          amount:   500 },
            { label: 'Performance Bonus',         amount:     0 },
        ],
        deduction_items: buildDeductions(3840),
    },
    {
        id: '2026-04', year: '2026', label: 'April 2026',
        coverage: 'Apr 1 – Apr 30, 2026', date_issued: 'Apr 30, 2026',
        gross: 44000, deductions: 8040, net: 35960, status: 'released',
        earnings: [
            { label: 'Basic Salary',              amount: 35000 },
            { label: 'Rice Allowance',            amount:  2000 },
            { label: 'Transportation Allowance',  amount:  1500 },
            { label: 'Mobile Allowance',          amount:   500 },
            { label: 'Performance Bonus',         amount:  5000 },
        ],
        deduction_items: buildDeductions(4340),
    },
    {
        id: '2026-03', year: '2026', label: 'March 2026',
        coverage: 'Mar 1 – Mar 31, 2026', date_issued: 'Mar 31, 2026',
        gross: 39000, deductions: 7540, net: 31460, status: 'released',
        earnings: [
            { label: 'Basic Salary',              amount: 35000 },
            { label: 'Rice Allowance',            amount:  2000 },
            { label: 'Transportation Allowance',  amount:  1500 },
            { label: 'Mobile Allowance',          amount:   500 },
            { label: 'Performance Bonus',         amount:     0 },
        ],
        deduction_items: buildDeductions(3840),
    },
    {
        id: '2026-02', year: '2026', label: 'February 2026',
        coverage: 'Feb 1 – Feb 28, 2026', date_issued: 'Feb 28, 2026',
        gross: 39000, deductions: 7540, net: 31460, status: 'released',
        earnings: [
            { label: 'Basic Salary',              amount: 35000 },
            { label: 'Rice Allowance',            amount:  2000 },
            { label: 'Transportation Allowance',  amount:  1500 },
            { label: 'Mobile Allowance',          amount:   500 },
            { label: 'Performance Bonus',         amount:     0 },
        ],
        deduction_items: buildDeductions(3840),
    },
    {
        id: '2026-01', year: '2026', label: 'January 2026',
        coverage: 'Jan 1 – Jan 31, 2026', date_issued: 'Jan 31, 2026',
        gross: 37500, deductions: 7240, net: 30260, status: 'released',
        earnings: [
            { label: 'Basic Salary',              amount: 35000 },
            { label: 'Rice Allowance',            amount:  1500 },
            { label: 'Transportation Allowance',  amount:  1000 },
            { label: 'Mobile Allowance',          amount:     0 },
            { label: 'Performance Bonus',         amount:     0 },
        ],
        deduction_items: buildDeductions(3640),
    },
    {
        id: '2025-12', year: '2025', label: 'December 2025',
        coverage: 'Dec 1 – Dec 31, 2025', date_issued: 'Dec 31, 2025',
        gross: 70000, deductions: 9040, net: 60960, status: 'released',
        earnings: [
            { label: 'Basic Salary',              amount: 35000 },
            { label: 'Rice Allowance',            amount:  2000 },
            { label: 'Transportation Allowance',  amount:  1500 },
            { label: 'Mobile Allowance',          amount:   500 },
            { label: '13th Month Pay',            amount: 31000 },
        ],
        deduction_items: buildDeductions(5540),
    },
];

// ── Composable ────────────────────────────────────────────
export function usePayslip() {
    const selectedYear = ref('2026');

    const filteredPeriods = computed(() =>
        PAYSLIP_PERIODS.filter(p => p.year === selectedYear.value)
    );

    const ytd = computed(() => {
        const rows = filteredPeriods.value;
        return {
            gross:      rows.reduce((s, r) => s + r.gross, 0),
            deductions: rows.reduce((s, r) => s + r.deductions, 0),
            net:        rows.reduce((s, r) => s + r.net, 0),
        };
    });

    return { selectedYear, filteredPeriods, ytd };
}
