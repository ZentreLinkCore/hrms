import { defineStore } from "pinia";
import { computed, ref } from "vue";
import { useYearToDateApi } from "../api/year_to_date.api";
import type { YtdData, YtdSortField } from "../types/types.year_to_date";
import { createEmptyYtdData, filterAndSortMonthlyData } from "../utils/year_to_date.utils";
import * as XLSX from "xlsx";
import jsPDF from "jspdf";
import html2canvas from "html2canvas";

export const useYearToDateStore = defineStore("employeeYearToDate", () => {
    const api = useYearToDateApi();

    const selectedYear = ref("2026");
    const yearOptions = ref([
        { label: "2026", value: "2026" },
        { label: "2025", value: "2025" },
        { label: "2024", value: "2024" },
        { label: "2023", value: "2023" },
    ]);

    const isLoading = ref(false);
    const searchQuery = ref("");
    const sortBy = ref<YtdSortField>("monthIndex");
    const sortDesc = ref(false);
    const hasLoaded = ref(false);
    const ytdData = ref<YtdData>(createEmptyYtdData("2026"));

    const filteredMonthlyData = computed(() =>
        filterAndSortMonthlyData(ytdData.value.monthly, searchQuery.value, sortBy.value, sortDesc.value)
    );

    async function loadYtdData(targetYear?: string) {
        if (targetYear) {
            selectedYear.value = targetYear;
        }
        isLoading.value = true;
        try {
            ytdData.value = await api.getYtdData(selectedYear.value);
            hasLoaded.value = true;
        } catch (error) {
            console.error("Error loading YTD data:", error);
        } finally {
            isLoading.value = false;
        }
    }

    function toggleSort(field: YtdSortField) {
        if (sortBy.value === field) {
            sortDesc.value = !sortDesc.value;
            return;
        }

        sortBy.value = field;
        sortDesc.value = false;
    }

    function resetFilters() {
        searchQuery.value = "";
        sortBy.value = "monthIndex";
        sortDesc.value = false;
    }

    function printTable() {
        window.print();
    }

    function exportToExcel() {
        const table = document.getElementById("ytdMonthlyTable");
        if (!table) {
            console.error("Table element #ytdMonthlyTable not found!");
            return;
        }

        const workbook = XLSX.utils.table_to_book(table, { sheet: "YTD Monthly Details" });
        XLSX.writeFile(workbook, `YTD_Summary_${selectedYear.value}.xlsx`);
    }

    function exportToPDF() {
        const table = document.getElementById("ytdMonthlyTable");
        if (!table) {
            console.error("Table element #ytdMonthlyTable not found!");
            return;
        }

        isLoading.value = true;
        html2canvas(table, { scale: 2 })
            .then((canvas) => {
                const imgData = canvas.toDataURL("image/png");
                const pdf = new jsPDF("p", "pt", "a4");
                const pageWidth = pdf.internal.pageSize.getWidth();
                const imgWidth = pageWidth - 40;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                pdf.setFontSize(16);
                pdf.text(`Year to Date Summary & Breakdown - ${selectedYear.value}`, 20, 30);
                pdf.addImage(imgData, "PNG", 20, 45, imgWidth, imgHeight);
                pdf.save(`YTD_Summary_${selectedYear.value}.pdf`);
            })
            .catch((error) => {
                console.error("Error generating PDF:", error);
            })
            .finally(() => {
                isLoading.value = false;
            });
    }

    return {
        selectedYear,
        yearOptions,
        isLoading,
        searchQuery,
        sortBy,
        sortDesc,
        hasLoaded,
        ytdData,
        filteredMonthlyData,
        loadYtdData,
        toggleSort,
        resetFilters,
        printTable,
        exportToExcel,
        exportToPDF,
    };
});