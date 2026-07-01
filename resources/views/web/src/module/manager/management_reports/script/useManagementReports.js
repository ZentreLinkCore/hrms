import { ref, watch, computed } from "vue";
import { useApiRequest } from "./useApiRequest";
import * as XLSX from "xlsx";
import jsPDF from "jspdf";
import html2canvas from "html2canvas";

export function useManagementReports() {
  const apiRequest = useApiRequest();

  // Reactive States
  const isLoading = ref(false);
  const dataList = ref([]);
  const totalItems = ref(0);
  const statistics = ref({});
  const ytdData = ref(null);
  
  // Pay Period States
  const payPeriods = ref([]);
  const selectedPeriodId = ref("");

  // Filter States
  const searchQuery = ref("");
  const departmentFilter = ref("");
  const statusFilter = ref("all");
  const typeFilter = ref("all"); // Specially for Absences Report
  const currentPage = ref(1);
  const entriesPerPage = ref(10);

  // Pagination Bounds
  const totalPages = computed(() => {
    if (entriesPerPage.value === "all") return 1;
    const limit = parseInt(entriesPerPage.value, 10);
    return Math.max(1, Math.ceil(totalItems.value / limit));
  });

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

  // Watch filters to reset page to 1
  watch([searchQuery, departmentFilter, statusFilter, typeFilter, entriesPerPage, selectedPeriodId], () => {
    currentPage.value = 1;
  });

  // Fetch Pay Periods helper
  async function fetchPayPeriods() {
    try {
      const response = await apiRequest.getPayPeriods();
      payPeriods.value = (response.payrollperiod?.data || []).map(p => {
        let label = `${p.period_start} to ${p.period_end}`;
        try {
          const start = new Date(p.period_start);
          const end = new Date(p.period_end);
          const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
          label = `${months[start.getMonth()]} ${start.getDate()} - ${months[end.getMonth()]} ${end.getDate()}, ${end.getFullYear()}`;
        } catch (e) {
          // fallback
        }
        return {
          id: p.id,
          label: label,
          start: p.period_start,
          end: p.period_end,
          status: p.status
        };
      });

      // Default to the current/active period (status == 0)
      const active = payPeriods.value.find(p => p.status === 0);
      if (active) {
        selectedPeriodId.value = active.id;
      } else if (payPeriods.value.length > 0) {
        selectedPeriodId.value = payPeriods.value[0].id;
      }
    } catch (err) {
      console.error("Error fetching pay periods:", err);
    }
  }

  // Fetch functions for each report
  async function fetchTardiness() {
    isLoading.value = true;
    try {
      const response = await apiRequest.getTardinessData({
        search: searchQuery.value,
        department: departmentFilter.value,
        status: statusFilter.value,
        page: currentPage.value,
        limit: entriesPerPage.value,
        idperiod: selectedPeriodId.value
      });
      dataList.value = response.data || [];
      totalItems.value = response.total || 0;
      statistics.value = response.statistics || {};
    } catch (err) {
      console.error("Error fetching tardiness data:", err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchUndertime() {
    isLoading.value = true;
    try {
      const response = await apiRequest.getUndertimeData({
        search: searchQuery.value,
        department: departmentFilter.value,
        status: statusFilter.value,
        page: currentPage.value,
        limit: entriesPerPage.value,
        idperiod: selectedPeriodId.value
      });
      dataList.value = response.data || [];
      totalItems.value = response.total || 0;
      statistics.value = response.statistics || {};
    } catch (err) {
      console.error("Error fetching undertime data:", err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchAbsences() {
    isLoading.value = true;
    try {
      const response = await apiRequest.getAbsencesData({
        search: searchQuery.value,
        department: departmentFilter.value,
        type: typeFilter.value,
        page: currentPage.value,
        limit: entriesPerPage.value,
        idperiod: selectedPeriodId.value
      });
      dataList.value = response.data || [];
      totalItems.value = response.total || 0;
      statistics.value = response.statistics || {};
    } catch (err) {
      console.error("Error fetching absences data:", err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchResolutions() {
    isLoading.value = true;
    try {
      const response = await apiRequest.getResolutionsData({
        search: searchQuery.value,
        status: statusFilter.value,
        page: currentPage.value,
        limit: entriesPerPage.value,
        idperiod: selectedPeriodId.value
      });
      dataList.value = response.data || [];
      totalItems.value = response.total || 0;
      statistics.value = response.statistics || {};
    } catch (err) {
      console.error("Error fetching resolutions data:", err);
    } finally {
      isLoading.value = false;
    }
  }

  async function fetchYTD() {
    isLoading.value = true;
    try {
      const response = await apiRequest.getYTDData();
      ytdData.value = response;
    } catch (err) {
      console.error("Error fetching YTD data:", err);
    } finally {
      isLoading.value = false;
    }
  }

  // Action: Resolve ticket
  async function resolveTicket(ticketId, status, comments) {
    try {
      const res = await apiRequest.resolveTicket(ticketId, status, comments);
      return res;
    } catch (err) {
      console.error("Error resolving ticket:", err);
      throw err;
    }
  }

  // Action: File Waiver
  async function fileWaiver(payload) {
    try {
      const res = await apiRequest.fileWaiver(payload);
      return res;
    } catch (err) {
      console.error("Error filing waiver:", err);
      throw err;
    }
  }

  // Export Utilities
  function exportToExcel(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) {
      console.error(`Table with ID ${tableId} not found.`);
      return;
    }
    const workbook = XLSX.utils.table_to_book(table, { sheet: "Sheet1" });
    XLSX.writeFile(workbook, filename);
  }

  async function exportToPDF(tableId, title, filename) {
    const table = document.getElementById(tableId);
    if (!table) {
      console.error(`Table with ID ${tableId} not found.`);
      return;
    }
    isLoading.value = true;
    try {
      const canvas = await html2canvas(table, {
        scale: 2,
        useCORS: true
      });
      const imgData = canvas.toDataURL("image/png");
      const pdf = new jsPDF("p", "pt", "a4");
      const pageWidth = pdf.internal.pageSize.getWidth();
      
      const padding = 20;
      const imgWidth = pageWidth - padding * 2;
      const imgHeight = (canvas.height * imgWidth) / canvas.width;

      pdf.setFontSize(14);
      pdf.text(title, padding, 30);
      pdf.addImage(imgData, "PNG", padding, 50, imgWidth, imgHeight);
      pdf.save(filename);
    } catch (error) {
      console.error("Failed to export PDF:", error);
    } finally {
      isLoading.value = false;
    }
  }

  function print() {
    window.print();
  }

  return {
    isLoading,
    dataList,
    totalItems,
    statistics,
    ytdData,
    payPeriods,
    selectedPeriodId,
    searchQuery,
    departmentFilter,
    statusFilter,
    typeFilter,
    currentPage,
    entriesPerPage,
    totalPages,
    paginationData,
    fetchPayPeriods,
    fetchTardiness,
    fetchUndertime,
    fetchAbsences,
    fetchResolutions,
    fetchYTD,
    resolveTicket,
    fileWaiver,
    exportToExcel,
    exportToPDF,
    print
  };
}
