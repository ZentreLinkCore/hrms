import { ref, watch, onMounted, computed } from "vue";
import { useApiRequest } from "./useApiRequest";
import * as XLSX from "xlsx";
import jsPDF from "jspdf";
import html2canvas from "html2canvas";

export function useMyTeamAttendance() {
  const apiRequest = useApiRequest();

  // Reactive States
  const isLoading = ref(false);
  const attendanceList = ref([]);
  const totalItems = ref(0);
  const statistics = ref({
    total: 0,
    present: 0,
    late: 0,
    absent: 0,
    leave: 0
  });

  // Filter States
  const searchQuery = ref("");
  const statusFilter = ref("all");
  const currentPage = ref(1);
  const entriesPerPage = ref(10);

  // Computed totals page calculation
  const totalPages = computed(() => {
    if (entriesPerPage.value === "all") return 1;
    const limit = parseInt(entriesPerPage.value, 10);
    return Math.max(1, Math.ceil(totalItems.value / limit));
  });

  // Pagination bounds metadata helper for UI displays
  const showingFrom = computed(() => {
    if (totalItems.value === 0) return 0;
    if (entriesPerPage.value === "all") return 1;
    const limit = parseInt(entriesPerPage.value, 10);
    return (currentPage.value - 1) * limit + 1;
  });

  const showingTo = computed(() => {
    if (entriesPerPage.value === "all") return totalItems.value;
    const limit = parseInt(entriesPerPage.value, 10);
    return Math.min(totalItems.value, currentPage.value * limit);
  });

  const paginationData = computed(() => ({
    from: showingFrom.value,
    to: showingTo.value,
    total: totalItems.value
  }));

  // Fetch Logic
  async function fetchAttendance() {
    isLoading.value = true;
    try {
      const response = await apiRequest.getAttendanceToday({
        search: searchQuery.value,
        status: statusFilter.value,
        page: currentPage.value,
        limit: entriesPerPage.value
      });

      attendanceList.value = response.data || [];
      totalItems.value = response.total || 0;
      if (response.statistics) {
        statistics.value = response.statistics;
      }
    } catch (error) {
      console.error("Error fetching team attendance:", error);
    } finally {
      isLoading.value = false;
    }
  }

  // Watch for filter/pagination changes to refetch
  watch([searchQuery, statusFilter, entriesPerPage], () => {
    currentPage.value = 1; // Reset to page 1 on filter modifications
    fetchAttendance();
  });

  watch(currentPage, () => {
    fetchAttendance();
  });

  // Refresh helper
  function refresh() {
    fetchAttendance();
  }

  // Action: Print
  function print() {
    window.print();
  }

  // Action: Excel Export
  function exportToExcel(tableId = "attendanceTable", filename = "MyTeamAttendance.xlsx") {
    const table = document.getElementById(tableId);
    if (!table) {
      console.error(`Table with ID ${tableId} not found.`);
      return;
    }
    const workbook = XLSX.utils.table_to_book(table, { sheet: "Team Attendance" });
    XLSX.writeFile(workbook, filename);
  }

  // Action: PDF Export
  async function exportToPDF(tableId = "attendanceTable", filename = "MyTeamAttendance.pdf") {
    const table = document.getElementById(tableId);
    if (!table) {
      console.error(`Table with ID ${tableId} not found.`);
      return;
    }

    isLoading.value = true;
    try {
      const canvas = await html2canvas(table, {
        scale: 2, // High resolution capture
        useCORS: true
      });
      const imgData = canvas.toDataURL("image/png");
      const pdf = new jsPDF("p", "pt", "a4");
      const pageWidth = pdf.internal.pageSize.getWidth();
      const pageHeight = pdf.internal.pageSize.getHeight();

      // Fit table within A4 bounds
      const padding = 20;
      const imgWidth = pageWidth - padding * 2;
      const imgHeight = (canvas.height * imgWidth) / canvas.width;

      pdf.text("My Team Attendance Today", padding, 30);
      pdf.addImage(imgData, "PNG", padding, 50, imgWidth, imgHeight);
      pdf.save(filename);
    } catch (error) {
      console.error("Failed to export PDF:", error);
    } finally {
      isLoading.value = false;
    }
  }

  onMounted(() => {
    fetchAttendance();
  });

  return {
    isLoading,
    attendanceList,
    totalItems,
    statistics,
    searchQuery,
    statusFilter,
    currentPage,
    entriesPerPage,
    totalPages,
    paginationData,
    refresh,
    print,
    exportToExcel,
    exportToPDF
  };
}
