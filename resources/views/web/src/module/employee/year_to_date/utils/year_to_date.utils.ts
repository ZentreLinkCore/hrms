import type { YtdData, YtdMonthlyRecord, YtdSortField } from "../types/types.year_to_date";

export const fmt = (value: number | string) =>
    Number(value || 0).toLocaleString("en-PH", { minimumFractionDigits: 2, maximumFractionDigits: 2 });

export function createEmptyYtdData(): YtdData {
    return {
        summary: { gross: 0, deductions: 0, net: 0, taxes: 0, sss: 0, philhealth: 0, pagibig: 0, loans: 0 },
        monthly: [],
        earningsBreakdown: [],
        deductionsBreakdown: [],
    };
}

export function filterAndSortMonthlyData(
    monthly: YtdMonthlyRecord[],
    searchQuery: string,
    sortBy: YtdSortField,
    sortDesc: boolean,
): YtdMonthlyRecord[] {
    let list = [...monthly];

    if (searchQuery.trim() !== "") {
        const query = searchQuery.toLowerCase();
        list = list.filter((item) =>
            item.month.toLowerCase().includes(query) ||
            item.status.toLowerCase().includes(query) ||
            fmt(item.gross).includes(query) ||
            fmt(item.net).includes(query)
        );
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