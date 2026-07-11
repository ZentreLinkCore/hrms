import type { DeviceManagementItem, DeviceManagementFilters } from '../types/types.device_management';
import { computed, onMounted, ref, watch } from "vue";
import * as XLSX from "xlsx";
import { jsPDF } from "jspdf";
import html2canvas from "html2canvas";
import { useDeviceManagementApi } from "../api/device_management.api";

export function useDeviceManagement() {
    const apiRequest = useDeviceManagementApi();

    const isLoading = ref<boolean>(false);
    const devices = ref<any[]>([]);
    const searchQuery = ref("");
    const statusFilter = ref("all");
    const entriesPerPage = ref("10");
    const currentPage = ref(1);
    const totalEntries = ref(0);
    const totalPages = ref(1);

    const stats = ref({
        total: 0,
        online: 0,
        offline: 0,
    });

    const fetchDevices = async () => {
        isLoading.value = true;
        try {
            const data = await apiRequest.getDevices({
                search: searchQuery.value,
                status: statusFilter.value,
                entries: entriesPerPage.value,
                page: currentPage.value,
            });
            if (data) {
                if (data.devices && data.devices.data) {
                    devices.value = data.devices.data;
                    totalEntries.value = data.devices.total;
                    totalPages.value = data.devices.last_page;
                } else if (data.devices) {
                    devices.value = data.devices;
                    totalEntries.value = data.devices.length;
                    totalPages.value = 1;
                }
                if (data.stats) {
                    stats.value = data.stats;
                }
            }
        } catch (error) {
            console.error("Failed to fetch devices:", error);
        } finally {
            isLoading.value = false;
        }
    };

    // Watch filters and entries. If they change, we set currentPage = 1.
    // If it was already 1, we call fetchDevices() directly.
    watch([searchQuery, statusFilter, entriesPerPage], () => {
        if (currentPage.value === 1) {
            fetchDevices();
        } else {
            currentPage.value = 1;
        }
    });

    // Fetch when page changes
    watch(currentPage, () => {
        fetchDevices();
    });

    onMounted(() => {
        fetchDevices();
    });

    const filteredDevices = computed(() => devices.value);
    const paginatedDevices = computed(() => devices.value);

    const paginationFrom = computed(() => {
        if (!totalEntries.value) return 0;
        if (entriesPerPage.value === "all") return 1;
        return (currentPage.value - 1) * Number(entriesPerPage.value) + 1;
    });

    const paginationTo = computed(() => {
        if (!totalEntries.value) return 0;
        if (entriesPerPage.value === "all") return totalEntries.value;
        return Math.min(currentPage.value * Number(entriesPerPage.value), totalEntries.value);
    });

    const pageNumbers = computed(() => {
        const pages: number[] = [];
        const maxVisible = 5;
        let start = Math.max(1, currentPage.value - Math.floor(maxVisible / 2));
        let end = Math.min(totalPages.value, start + maxVisible - 1);

        if (end - start + 1 < maxVisible) {
            start = Math.max(1, end - maxVisible + 1);
        }

        for (let i = start; i <= end; i++) {
            pages.push(i);
        }

        return pages;
    });

    const updateEntries = () => {
        currentPage.value = 1;
    };

    const goToPage = (page: number) => {
        if (page < 1 || page > totalPages.value) return;
        currentPage.value = page;
    };

    const printTable = () => {
        window.print();
    };

    const exportTable = () => {
        const table = document.getElementById("deviceListTable");

        if (table) {
            const workbook = XLSX.utils.table_to_book(table, { sheet: "Device List" });
            XLSX.writeFile(workbook, "device_list.xlsx");
        } else {
            console.error("Table element not found!");
        }
    };

    const exportToPDF = () => {
        const table = document.getElementById("deviceListTable");

        if (!table) return;

        html2canvas(table).then((canvas) => {
            const imgData = canvas.toDataURL("image/png");
            const pdf = new jsPDF("p", "pt", "a4");
            const pageWidth = pdf.internal.pageSize.getWidth();
            const imgHeight = (canvas.height * pageWidth) / canvas.width;

            pdf.addImage(imgData, "PNG", 0, 0, pageWidth, imgHeight);
            pdf.save("device_list.pdf");
        });
    };

    return {
        isLoading,
        devices,
        searchQuery,
        statusFilter,
        entriesPerPage,
        currentPage,
        filteredDevices,
        paginatedDevices,
        totalEntries,
        totalPages,
        paginationFrom,
        paginationTo,
        stats,
        pageNumbers,
        updateEntries,
        goToPage,
        printTable,
        exportTable,
        exportToPDF,
    };
}
