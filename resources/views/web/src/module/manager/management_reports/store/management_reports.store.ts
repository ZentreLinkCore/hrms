import { defineStore } from 'pinia';
import { ref, computed, watch } from 'vue';
import { useManagementReportsApi } from '../api/management_reports.api';
import type {
    PayPeriod,
    ReportRecord,
    TardinessRecord,
    ReportStatistics,
    YTDData,
    ReportFilterParams,
    WaiverPayload,
    ResolveTicketResult,
    WaiverResult,
    PaginationData,
} from '../types/types.management_reports';
import * as XLSX from 'xlsx';
import jsPDF from 'jspdf';
import html2canvas from 'html2canvas';

export const useManagementReportsStore = defineStore('managerManagementReports', () => {
    const api = useManagementReportsApi();

    // State
    const isLoading = ref(false);
    const dataList = ref<TardinessRecord[] | any[]>([]);
    const totalItems = ref(0);
    const statistics = ref<ReportStatistics>({});
    const ytdData = ref<YTDData | null>(null);

    // Pay Period State
    const payPeriods = ref<PayPeriod[]>([]);
    const selectedPeriodId = ref<number | string>('');

    // Managed Units & Team Scoping State
    const departments = ref<Array<{ id: number; name: string }>>([]);
    const teamEmployees = ref<Array<{ empid: string; fullname: string; position: string; unit: string; db_id: number }>>([]);

    // Filter State
    const searchQuery = ref('');
    const departmentFilter = ref('');
    const statusFilter = ref('all');
    const typeFilter = ref('all');
    const currentPage = ref(1);
    const entriesPerPage = ref<number | string>(10);

    // Computed
    const departmentOptions = computed(() => {
        const list = departments.value.map((d) => ({
            value: d.id,
            label: d.name,
        }));
        return [{ value: '', label: 'All Departments' }, ...list];
    });

    const employeeOptions = computed(() => {
        if (teamEmployees.value.length > 0) {
            return teamEmployees.value.map((e) => ({
                value: e.empid,
                label: `${e.fullname} (${e.empid})`,
            }));
        }
        const map = new Map<string, string>();
        dataList.value.forEach((item: any) => {
            if (item.emp_id && item.name) {
                map.set(item.emp_id, `${item.name} (${item.emp_id})`);
            }
        });
        return Array.from(map.entries()).map(([value, label]) => ({ value, label }));
    });

    const totalPages = computed(() => {
        if (entriesPerPage.value === 'all') return 1;
        const limit = parseInt(String(entriesPerPage.value), 10);
        return Math.max(1, Math.ceil(totalItems.value / limit));
    });

    const showingFrom = computed(() => {
        if (totalItems.value === 0) return 0;
        if (entriesPerPage.value === 'all') return 1;
        return (currentPage.value - 1) * parseInt(String(entriesPerPage.value), 10) + 1;
    });

    const showingTo = computed(() => {
        if (entriesPerPage.value === 'all') return totalItems.value;
        return Math.min(totalItems.value, currentPage.value * parseInt(String(entriesPerPage.value), 10));
    });

    const paginationData = computed<PaginationData>(() => ({
        from: showingFrom.value,
        to: showingTo.value,
        total: totalItems.value,
    }));

    // Watch filters → reset page
    watch([searchQuery, departmentFilter, statusFilter, typeFilter, entriesPerPage, selectedPeriodId], () => {
        currentPage.value = 1;
    });

    // Helpers
    function buildParams(): ReportFilterParams {
        return {
            search: searchQuery.value,
            department: departmentFilter.value,
            status: statusFilter.value,
            type: typeFilter.value,
            page: currentPage.value,
            limit: entriesPerPage.value,
            idperiod: selectedPeriodId.value,
        };
    }

    // Actions
    async function fetchPayPeriods(force = false): Promise<void> {
        if (!force && payPeriods.value.length > 0) return;
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        try {
            const response = await api.getPayPeriods();
            payPeriods.value = (response.payrollperiod?.data || []).map((p) => {
                let label = `${p.period_start} to ${p.period_end}`;
                try {
                    const start = new Date(p.period_start);
                    const end = new Date(p.period_end);
                    label = `${months[start.getMonth()]} ${start.getDate()} - ${months[end.getMonth()]} ${end.getDate()}, ${end.getFullYear()}`;
                } catch { /* fallback */ }
                return { id: p.id, label, start: p.period_start, end: p.period_end, status: p.status };
            });
            if (!selectedPeriodId.value) {
                const active = payPeriods.value.find((p) => p.status === 0);
                if (active) selectedPeriodId.value = active.id;
                else if (payPeriods.value.length > 0) selectedPeriodId.value = payPeriods.value[0].id;
            }
        } catch (err) {
            console.error('Error fetching pay periods:', err);
        }
    }

    async function fetchTardiness(): Promise<void> {
        isLoading.value = true;
        dataList.value = [];
        try {
            const r = await api.getTardinessData(buildParams());
            dataList.value = r.data || []; totalItems.value = r.total || 0; statistics.value = r.statistics || {};
        } catch (err) { console.error(err); } finally { isLoading.value = false; }
    }

    async function fetchUndertime(): Promise<void> {
        isLoading.value = true;
        dataList.value = [];
        try {
            const r = await api.getUndertimeData(buildParams());
            dataList.value = r.data || []; totalItems.value = r.total || 0; statistics.value = r.statistics || {};
        } catch (err) { console.error(err); } finally { isLoading.value = false; }
    }

    async function fetchAbsences(): Promise<void> {
        isLoading.value = true;
        dataList.value = [];
        try {
            const r = await api.getAbsencesData(buildParams());
            dataList.value = r.data || []; totalItems.value = r.total || 0; statistics.value = r.statistics || {};
        } catch (err) { console.error(err); } finally { isLoading.value = false; }
    }

    async function fetchResolutions(): Promise<void> {
        isLoading.value = true;
        dataList.value = [];
        try {
            const r = await api.getResolutionsData(buildParams());
            dataList.value = r.data || []; totalItems.value = r.total || 0; statistics.value = r.statistics || {};
        } catch (err) { console.error(err); } finally { isLoading.value = false; }
    }

    async function fetchYTD(): Promise<void> {
        isLoading.value = true;
        try {
            ytdData.value = await api.getYTDData();
        } catch (err) { console.error(err); } finally { isLoading.value = false; }
    }

    async function resolveTicket(ticketId: number, status: number, comments?: string): Promise<ResolveTicketResult> {
        try {
            return await api.resolveTicket(ticketId, status, comments);
        } catch (err) { console.error(err); throw err; }
    }

    async function fileWaiver(payload: WaiverPayload): Promise<WaiverResult> {
        try {
            return await api.fileWaiver(payload);
        } catch (err) { console.error(err); throw err; }
    }

    function exportToExcel(tableId: string, filename: string): void {
        const table = document.getElementById(tableId);
        if (!table) { console.error(`Table with ID ${tableId} not found.`); return; }
        const workbook = XLSX.utils.table_to_book(table, { sheet: 'Sheet1' });
        XLSX.writeFile(workbook, filename);
    }

    async function exportToPDF(tableId: string, title: string, filename: string): Promise<void> {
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
            pdf.setFontSize(14);
            pdf.text(title, padding, 30);
            pdf.addImage(imgData, 'PNG', padding, 50, imgWidth, imgHeight);
            pdf.save(filename);
        } catch (error) {
            console.error('Failed to export PDF:', error);
        } finally {
            isLoading.value = false;
        }
    }

    async function fetchDepartments(force = false): Promise<void> {
        if (!force && departments.value.length > 0) return;
        try {
            const res = await api.getDepartments();
            if (res && Array.isArray(res.departments)) {
                departments.value = res.departments;
            }
        } catch (err) {
            console.error('Failed to load team departments:', err);
        }
    }

    async function fetchTeamEmployees(): Promise<void> {
        try {
            const res = await api.getTeamEmployees();
            if (res && Array.isArray(res.employees)) {
                teamEmployees.value = res.employees;
            }
        } catch (err) {
            console.error('Failed to load team employees:', err);
        }
    }

    function resetFilters(): void {
        searchQuery.value = '';
        departmentFilter.value = '';
        statusFilter.value = 'all';
        typeFilter.value = 'all';
        currentPage.value = 1;
    }

    function print(): void { window.print(); }

    return {
        isLoading, dataList, totalItems, statistics, ytdData,
        payPeriods, selectedPeriodId,
        departments, teamEmployees, departmentOptions, employeeOptions,
        searchQuery, departmentFilter, statusFilter, typeFilter,
        currentPage, entriesPerPage, totalPages, paginationData,
        fetchPayPeriods, fetchDepartments, fetchTeamEmployees,
        fetchTardiness, fetchUndertime, fetchAbsences, fetchResolutions, fetchYTD,
        resolveTicket, fileWaiver, exportToExcel, exportToPDF, print, resetFilters,
    };
});

