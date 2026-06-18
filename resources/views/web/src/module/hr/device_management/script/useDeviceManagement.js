import { computed, onMounted, ref } from "vue";
import * as XLSX from "xlsx";
import jsPDF from "jspdf";
import html2canvas from "html2canvas";

const MOCK_DEVICES = [
    { id: 1, location: "SUB Software Solutions Entrance", serialNo: "TEST123456789", lastUpdate: "2026-06-18 09:41 AM", status: "online" },
    { id: 2, location: "SUB Software Solutions Exit", serialNo: "TEST987654321", lastUpdate: "2026-06-18 09:38 AM", status: "online" },
    { id: 3, location: "Main Office Lobby", serialNo: "DEV-2024-00112", lastUpdate: "2026-06-17 04:15 PM", status: "offline" },
    { id: 4, location: "Warehouse Gate A", serialNo: "WH-GATE-A-0044", lastUpdate: "2026-06-17 11:22 AM", status: "online" },
    { id: 5, location: "Warehouse Gate B", serialNo: "WH-GATE-B-0045", lastUpdate: "2026-06-16 08:05 AM", status: "offline" },
    { id: 6, location: "Cafeteria Entrance", serialNo: "CAF-ENT-7781", lastUpdate: "2026-06-18 07:30 AM", status: "online" },
    { id: 7, location: "Parking Level 2", serialNo: "PKG-L2-3309", lastUpdate: "2026-06-15 06:12 PM", status: "online" },
    { id: 8, location: "Server Room Access", serialNo: "SRV-RM-9901", lastUpdate: "2026-06-18 10:02 AM", status: "online" },
    { id: 9, location: "HR Department", serialNo: "HR-DPT-1120", lastUpdate: "2026-06-14 02:44 PM", status: "offline" },
    { id: 10, location: "Executive Floor", serialNo: "EXE-FLR-5500", lastUpdate: "2026-06-18 08:55 AM", status: "online" },
];

export function useDeviceManagement() {
    const isLoading = ref(false);
    const devices = ref([]);
    const searchQuery = ref("");
    const statusFilter = ref("all");
    const entriesPerPage = ref("10");
    const currentPage = ref(1);

    const fetchDevices = async () => {
        isLoading.value = true;
        try {
            await new Promise((resolve) => setTimeout(resolve, 400));
            devices.value = [...MOCK_DEVICES];
        } finally {
            isLoading.value = false;
        }
    };

    onMounted(() => {
        fetchDevices();
    });

    const filteredDevices = computed(() => {
        const query = searchQuery.value.trim().toLowerCase();

        return devices.value.filter((device) => {
            const matchesSearch =
                !query ||
                device.location.toLowerCase().includes(query) ||
                device.serialNo.toLowerCase().includes(query);

            const matchesStatus = statusFilter.value === "all" || device.status === statusFilter.value;

            return matchesSearch && matchesStatus;
        });
    });

    const totalEntries = computed(() => filteredDevices.value.length);

    const totalPages = computed(() => {
        if (entriesPerPage.value === "all") return 1;
        return Math.max(1, Math.ceil(totalEntries.value / Number(entriesPerPage.value)));
    });

    const paginatedDevices = computed(() => {
        if (entriesPerPage.value === "all") return filteredDevices.value;

        const perPage = Number(entriesPerPage.value);
        const start = (currentPage.value - 1) * perPage;

        return filteredDevices.value.slice(start, start + perPage);
    });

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

    const stats = computed(() => ({
        total: devices.value.length,
        online: devices.value.filter((d) => d.status === "online").length,
        offline: devices.value.filter((d) => d.status === "offline").length,
    }));

    const pageNumbers = computed(() => {
        const pages = [];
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

    const goToPage = (page) => {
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
