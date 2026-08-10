import { defineStore } from "pinia";
import { computed, ref, watch } from "vue";
import type { PayslipYearSummary, PayslipPeriod } from "../types/types.payslip";
import { useEmployeePayslipApi } from "../api/payslip.api";
import { PAYSLIP_PERIODS } from "../utils/payslip.utils";

export const usePayslipStore = defineStore("employeePayslip", () => {
    const api = useEmployeePayslipApi();
    const selectedYear = ref("2026");
    const searchQuery = ref("");
    const statusFilter = ref("all");
    const periods = ref<PayslipPeriod[]>([]);
    const isLoading = ref(false);

    const yearOptions = [
        { value: "2026", label: "Year 2026" },
        { value: "2025", label: "Year 2025" },
        { value: "2024", label: "Year 2024" },
    ];

    const statusOptions = [
        { value: "all", label: "All Statuses" },
        { value: "released", label: "Released" },
        { value: "pending", label: "Pending" },
        { value: "processing", label: "Processing" },
    ];

    async function fetchPeriods() {
        isLoading.value = true;
        try {
            const data = await api.getPayslips({ year: selectedYear.value });
            if (Array.isArray(data) && data.length > 0) {
                periods.value = data;
            } else {
                // Fallback to mock data matching year when API has no records
                periods.value = PAYSLIP_PERIODS.filter(p => p.year === selectedYear.value);
            }
        } catch (e) {
            console.warn("Failed to fetch employee payslips from API, using fallback data:", e);
            periods.value = PAYSLIP_PERIODS.filter(p => p.year === selectedYear.value);
        } finally {
            isLoading.value = false;
        }
    }

    watch(selectedYear, fetchPeriods, { immediate: true });

    const filteredPeriods = computed(() => {
        let result = periods.value;

        if (statusFilter.value && statusFilter.value !== "all") {
            result = result.filter(p => (p.status || "").toLowerCase() === statusFilter.value.toLowerCase());
        }

        if (searchQuery.value.trim()) {
            const q = searchQuery.value.toLowerCase().trim();
            result = result.filter(p =>
                (p.label || "").toLowerCase().includes(q) ||
                (p.coverage || "").toLowerCase().includes(q) ||
                (p.date_issued || "").toLowerCase().includes(q)
            );
        }

        return result;
    });

    const ytd = computed<PayslipYearSummary>(() => {
        const rows = filteredPeriods.value;
        return {
            gross: rows.reduce((sum, row) => sum + (row.gross || 0), 0),
            deductions: rows.reduce((sum, row) => sum + (row.deductions || 0), 0),
            net: rows.reduce((sum, row) => sum + (row.net || 0), 0),
        };
    });

    function resetFilters() {
        searchQuery.value = "";
        statusFilter.value = "all";
    }

    return {
        selectedYear,
        searchQuery,
        statusFilter,
        yearOptions,
        statusOptions,
        periods,
        filteredPeriods,
        ytd,
        isLoading,
        fetchPeriods,
        resetFilters,
    };
});