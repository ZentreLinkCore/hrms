import type { YtdData, YtdMonthlyRecord, YtdSortField } from "../types/types.year_to_date";

/**
 * Format numeric value as Philippine Peso currency string
 */
export const fmt = (value: number | string | null | undefined): string => {
    const num = Number(value || 0);
    return isNaN(num)
        ? "0.00"
        : num.toLocaleString("en-PH", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
};

/**
 * Format percent representation
 */
export const fmtPct = (value: number | string | null | undefined): string => {
    const num = Number(value || 0);
    return isNaN(num) ? "0.0%" : `${num.toFixed(1)}%`;
};

/**
 * Factory for clean empty YTD data state
 */
export function createEmptyYtdData(year: string = "2026"): YtdData {
    return {
        year,
        summary: {
            gross: 0,
            deductions: 0,
            net: 0,
            taxes: 0,
            sss: 0,
            philhealth: 0,
            pagibig: 0,
            loans: 0,
            otherDeductions: 0,
            basicPay: 0,
            allowances: 0,
            bonuses: 0,
            nonTaxable: 0,
            thirteenthMonth: 0,
        },
        monthly: [],
        earningsBreakdown: [],
        deductionsBreakdown: [],
    };
}

/**
 * Filter and sort monthly pay period records
 */
export function filterAndSortMonthlyData(
    monthly: YtdMonthlyRecord[],
    searchQuery: string,
    sortBy: YtdSortField,
    sortDesc: boolean
): YtdMonthlyRecord[] {
    let list = [...monthly];

    if (searchQuery && searchQuery.trim() !== "") {
        const query = searchQuery.trim().toLowerCase();
        list = list.filter((item) => {
            const monthMatch = item.month.toLowerCase().includes(query);
            const periodMatch = item.periodLabel ? item.periodLabel.toLowerCase().includes(query) : false;
            const statusMatch = item.status.toLowerCase().includes(query);
            const grossMatch = fmt(item.gross).includes(query);
            const netMatch = fmt(item.net).includes(query);
            const taxMatch = fmt(item.tax).includes(query);
            return monthMatch || periodMatch || statusMatch || grossMatch || netMatch || taxMatch;
        });
    }

    list.sort((a, b) => {
        const valueA = a[sortBy];
        const valueB = b[sortBy];

        if (typeof valueA === "string" && typeof valueB === "string") {
            return sortDesc ? valueB.localeCompare(valueA) : valueA.localeCompare(valueB);
        }

        const numericA = Number(valueA || 0);
        const numericB = Number(valueB || 0);
        return sortDesc ? numericB - numericA : numericA - numericB;
    });

    return list;
}