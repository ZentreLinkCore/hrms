import { defineStore } from "pinia";
import { computed, ref, watch } from "vue";
import type { PayslipYearSummary, PayslipPeriod } from "../types/types.payslip";
import { useEmployeePayslipApi } from "../api/payslip.api";

export const usePayslipStore = defineStore("employeePayslip", () => {
    const api = useEmployeePayslipApi();
    const selectedYear = ref("2026");
    const periods = ref<PayslipPeriod[]>([]);
    const isLoading = ref(false);

    async function fetchPeriods() {
        isLoading.value = true;
        try {
            periods.value = await api.getPayslips({ year: selectedYear.value });
        } catch (e) {
            console.error("Failed to fetch employee payslips:", e);
        } finally {
            isLoading.value = false;
        }
    }

    watch(selectedYear, fetchPeriods, { immediate: true });

    const filteredPeriods = computed(() => periods.value);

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
        isLoading,
        fetchPeriods,
    };
});