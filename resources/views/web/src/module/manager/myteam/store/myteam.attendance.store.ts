import { defineStore } from 'pinia';
import { ref, computed, watch } from 'vue';
import { useMyTeamApi } from '../api/myteam.api';
import type { AttendanceRecord, AttendanceStatistics, PaginationData } from '../types/types.myteam';
import * as XLSX from 'xlsx';
import jsPDF from 'jspdf';
import html2canvas from 'html2canvas';

export const useMyTeamAttendanceStore = defineStore('managerMyTeamAttendance', () => {
    const api = useMyTeamApi();

    // State
    const isLoading = ref(false);
    const attendanceList = ref<AttendanceRecord[]>([]);
    const totalItems = ref(0);
    const statistics = ref<AttendanceStatistics>({
        total: 0, present: 0, late: 0, absent: 0, leave: 0,
    });

    // Departments list for the filter dropdown
    const departmentsList = ref<{ id: number; name: string }[]>([]);

    // Filter State
    const searchQuery = ref('');
    const statusFilter = ref('all');
    const unitFilter = ref<number | 'all'>('all');
    const currentPage = ref(1);
    const entriesPerPage = ref<number | 'all'>(10);

    // Computed
    const totalPages = computed(() => {
        if (entriesPerPage.value === 'all') return 1;
        const limit = Number(entriesPerPage.value);
        return Math.max(1, Math.ceil(totalItems.value / limit));
    });

    const showingFrom = computed(() => {
        if (totalItems.value === 0) return 0;
        if (entriesPerPage.value === 'all') return 1;
        return (currentPage.value - 1) * Number(entriesPerPage.value) + 1;
    });

    const showingTo = computed(() => {
        if (entriesPerPage.value === 'all') return totalItems.value;
        return Math.min(totalItems.value, currentPage.value * Number(entriesPerPage.value));
    });

    const hasActiveFilters = computed(() => {
        return searchQuery.value.trim() !== '' || statusFilter.value !== 'all' || unitFilter.value !== 'all' || entriesPerPage.value !== 10;
    });

    const paginationData = computed<PaginationData>(() => ({
        from: showingFrom.value,
        to: showingTo.value,
        total: totalItems.value,
    }));

    // Actions
    function resetFilters(): void {
        searchQuery.value = '';
        statusFilter.value = 'all';
        unitFilter.value = 'all';
        entriesPerPage.value = 10;
        currentPage.value = 1;
    }

    async function fetchDepartments(): Promise<void> {
        try {
            const res = await api.getDepartments();
            departmentsList.value = res.departments ?? [];
        } catch {
            departmentsList.value = [];
        }
    }

    async function fetchAttendance(): Promise<void> {
        isLoading.value = true;
        try {
            const response = await api.getAttendanceToday({
                search: searchQuery.value,
                status: statusFilter.value,
                unit_id: unitFilter.value,
                page: currentPage.value,
                limit: entriesPerPage.value,
            });
            attendanceList.value = response.data || [];
            totalItems.value = response.total || 0;
            if (response.statistics) statistics.value = response.statistics;
        } catch (error) {
            console.error('Error fetching team attendance:', error);
        } finally {
            isLoading.value = false;
        }
    }

    // Watchers
    watch([searchQuery, statusFilter, unitFilter, entriesPerPage], () => {
        currentPage.value = 1;
        fetchAttendance();
    });

    watch(currentPage, () => fetchAttendance());

    function refresh(): void { fetchAttendance(); }
    function print(): void { window.print(); }

    function exportToExcel(tableId = 'attendanceTable', filename = 'MyTeamAttendance.xlsx'): void {
        const table = document.getElementById(tableId);
        if (!table) { console.error(`Table with ID ${tableId} not found.`); return; }
        const workbook = XLSX.utils.table_to_book(table, { sheet: 'Team Attendance' });
        XLSX.writeFile(workbook, filename);
    }

    async function exportToPDF(tableId = 'attendanceTable', filename = 'MyTeamAttendance.pdf'): Promise<void> {
        const table = document.getElementById(tableId);
        if (!table) { console.error(`Table with ID ${tableId} not found.`); return; }
        isLoading.value = true;
        try {
            const canvas = await html2canvas(table, { scale: 2, useCORS: true });
            const imgData = canvas.toDataURL('image/png');
            const pdf = new jsPDF('p', 'pt', 'a4');
            const pageWidth = pdf.internal.pageSize.getWidth();
            const padding = 20;
            const imgWidth = pageWidth - padding * 2;
            const imgHeight = (canvas.height * imgWidth) / canvas.width;
            pdf.text('My Team Attendance Today', padding, 30);
            pdf.addImage(imgData, 'PNG', padding, 50, imgWidth, imgHeight);
            pdf.save(filename);
        } catch (error) {
            console.error('Failed to export PDF:', error);
        } finally {
            isLoading.value = false;
        }
    }

    return {
        isLoading, attendanceList, totalItems, statistics,
        departmentsList,
        searchQuery, statusFilter, unitFilter, currentPage, entriesPerPage,
        totalPages, paginationData, hasActiveFilters,
        fetchAttendance, fetchDepartments, resetFilters, refresh, print, exportToExcel, exportToPDF,
    };
});

