import { defineStore } from "pinia";
import { computed, ref, watch } from "vue";
import type { PayslipYearSummary, PayslipPeriod } from "../types/types.payslip";
import { useEmployeePayslipApi } from "../api/payslip.api";
import { PAYSLIP_PERIODS } from "../utils/payslip.utils";

export const usePayslipStore = defineStore("employeePayslip", () => {
    const api = useEmployeePayslipApi();
    const selectedYear = ref("2026");
    const selectedPayPeriod = ref("");
    const searchQuery = ref("");
    const periods = ref<PayslipPeriod[]>([]);
    const isLoading = ref(false);

    const yearOptions = ref([
        { value: "2026", label: "Year 2026" },
        { value: "2025", label: "Year 2025" },
        { value: "2024", label: "Year 2024" },
    ]);

    const payPeriodOptions = computed(() => {
        const opts = [{ value: "", label: "All Pay Periods" }];
        periods.value.forEach(p => {
            opts.push({
                value: p.id,
                label: p.label,
            });
        });
        return opts;
    });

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

    watch(selectedYear, () => {
        selectedPayPeriod.value = "";
        fetchPeriods();
    }, { immediate: true });

    const filteredPeriods = computed(() => {
        let result = periods.value;

        if (selectedPayPeriod.value) {
            result = result.filter(p => p.id === selectedPayPeriod.value);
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
        selectedPayPeriod.value = "";
    }

    return {
        selectedYear,
        selectedPayPeriod,
        searchQuery,
        yearOptions,
        payPeriodOptions,
        periods,
        filteredPeriods,
        ytd,
        isLoading,
        fetchPeriods,
        resetFilters,
    };
});