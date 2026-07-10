import { defineStore } from "pinia";
import { computed, ref } from "vue";
import type { PayslipYearSummary } from "../types/types.payslip";
import { PAYSLIP_PERIODS } from "../utils/payslip.utils";

export const usePayslipStore = defineStore("employeePayslip", () => {
    const selectedYear = ref("2026");

    const filteredPeriods = computed(() =>
        PAYSLIP_PERIODS.filter((period) => period.year === selectedYear.value)
    );

    const ytd = computed<PayslipYearSummary>(() => {
        const rows = filteredPeriods.value;
        return {
            gross: rows.reduce((sum, row) => sum + row.gross, 0),
            deductions: rows.reduce((sum, row) => sum + row.deductions, 0),
            net: rows.reduce((sum, row) => sum + row.net, 0),
        };
    });

    return {
        selectedYear,
        filteredPeriods,
        ytd,
    };
});