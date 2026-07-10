import { ref, computed, watch, onMounted } from 'vue';
import { useYearToDateApi } from '../api/year_to_date.api';
import * as XLSX from "xlsx";
import jsPDF from "jspdf";
import html2canvas from "html2canvas";

// Number formatter helper
export const fmt = (n) =>
    Number(n || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

export function useYearToDate() {
    const api = useYearToDateApi();
    const selectedYear = ref('2026');
    const isLoading = ref(false);
    const searchQuery = ref('');
    const sortBy = ref('monthIndex');
    const sortDesc = ref(false);

    const ytdData = ref({
        summary: { gross: 0, deductions: 0, net: 0, taxes: 0, sss: 0, philhealth: 0, pagibig: 0, loans: 0 },
        monthly: [],
        earningsBreakdown: [],
        deductionsBreakdown: []
    });

    async function loadYtdData() {
        isLoading.value = true;
        try {
            const data = await api.getYtdData(selectedYear.value);
            ytdData.value = data;
        } catch (err) {
            console.error('Error loading YTD data:', err);
        } finally {
            isLoading.value = false;
        }
    }

    watch(selectedYear, () => {
        loadYtdData();
    });

    onMounted(() => {
        loadYtdData();
    });

    // Filtering & Sorting of monthly table rows
    const filteredMonthlyData = computed(() => {
        let list = [...ytdData.value.monthly];

        // Apply search query filter
        if (searchQuery.value.trim() !== '') {
            const q = searchQuery.value.toLowerCase();
            list = list.filter(item => 
                item.month.toLowerCase().includes(q) ||
                item.status.toLowerCase().includes(q) ||
                fmt(item.gross).includes(q) ||
                fmt(item.net).includes(q)
            );
        }

        // Apply sorting
        list.sort((a, b) => {
            let valA = a[sortBy.value];
            let valB = b[sortBy.value];

            if (typeof valA === 'string') {
                return sortDesc.value 
                    ? valB.localeCompare(valA) 
                    : valA.localeCompare(valB);
            } else {
                return sortDesc.value 
                    ? (valB - valA) 
                    : (valA - valB);
            }
        });

        return list;
    });

    function toggleSort(field) {
        if (sortBy.value === field) {
            sortDesc.value = !sortDesc.value;
        } else {
            sortBy.value = field;
            sortDesc.value = false;
        }
    }

    // Export & Print Actions
    function printTable() {
        window.print();
    }

    function exportToExcel() {
        const table = document.getElementById("ytdMonthlyTable");
        if (table) {
            const workbook = XLSX.utils.table_to_book(table, { sheet: "YTD Monthly Details" });
            XLSX.writeFile(workbook, `YTD_Monthly_Details_${selectedYear.value}.xlsx`);
        } else {
            console.error("Table element #ytdMonthlyTable not found!");
        }
    }

    function exportToPDF() {
        const table = document.getElementById("ytdMonthlyTable");
        if (!table) {
            console.error("Table element #ytdMonthlyTable not found!");
            return;
        }

        isLoading.value = true;
        html2canvas(table, { scale: 2 }).then(canvas => {
            const imgData = canvas.toDataURL("image/png");
            const pdf = new jsPDF('p', 'pt', 'a4');
            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();

            const imgWidth = pageWidth - 40; // 20pt margin left/right
            const imgHeight = (canvas.height * imgWidth) / canvas.width;

            pdf.setFontSize(16);
            pdf.text(`Year to Date Monthly Details - ${selectedYear.value}`, 20, 30);
            pdf.addImage(imgData, 'PNG', 20, 45, imgWidth, imgHeight);
            pdf.save(`YTD_Monthly_Details_${selectedYear.value}.pdf`);
            isLoading.value = false;
        }).catch(err => {
            console.error('Error generating PDF:', err);
            isLoading.value = false;
        });
    }

    return {
        selectedYear,
        isLoading,
        searchQuery,
        sortBy,
        sortDesc,
        ytdData,
        filteredMonthlyData,
        toggleSort,
        printTable,
        exportToExcel,
        exportToPDF,
        loadYtdData
    };
}
