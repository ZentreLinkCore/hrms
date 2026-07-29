import { ref, watch, onMounted, onUnmounted } from 'vue';
import { useOvertimeRatesApi } from '../api/overtime_rates.api';
import type { OvertimeRateItem, OvertimeRateFormData, PaginationMeta, OptionItem } from '../types/types.overtime_rates';
import { debounce } from '@/src/utils/debounce';
import * as XLSX from 'xlsx';

export function useOvertimeRates() {
    const api = useOvertimeRatesApi();

    const isLoading = ref(false);
    const overtimeRatesList = ref<OvertimeRateItem[]>([]);
    const pagination = ref<PaginationMeta>({
        current_page: 1,
        last_page: 1,
        from: 0,
        to: 0,
        total: 0
    });

    const searchQuery = ref('');
    const selectedStatus = ref<string | number | null>('');
    const entriesPerPage = ref<number>(10);

    const transactionClassOptions = ref<OptionItem[]>([
        { id: 1, text: 'Regular Overtime' },
        { id: 2, text: 'Rest Day Overtime' },
        { id: 3, text: 'Special Holiday Overtime' },
        { id: 4, text: 'Regular Holiday Overtime' }
    ]);

    const coaOptions = ref<OptionItem[]>([
        { id: 1, text: '5010-01 Overtime Expense' },
        { id: 2, text: '5010-02 Holiday Pay' }
    ]);

    const isSaving = ref(false);
    const isFormModalOpen = ref(false);
    const isUploadModalOpen = ref(false);
    const selectedItem = ref<OvertimeRateItem | null>(null);

    const debouncedFetch = debounce(() => {
        fetchOvertimeRates(1);
    }, 300);

    watch(searchQuery, () => {
        debouncedFetch();
    });

    watch([selectedStatus, entriesPerPage], () => {
        fetchOvertimeRates(1);
    });

    async function fetchOvertimeRates(page = 1) {
        isLoading.value = true;
        try {
            const res = await api.getOvertimeRates({
                search: searchQuery.value,
                status: selectedStatus.value !== '' && selectedStatus.value !== null ? selectedStatus.value : undefined,
                page,
                per_page: entriesPerPage.value
            });

            const paginatedData = res?.overtimerates || res;

            if (paginatedData && paginatedData.data) {
                overtimeRatesList.value = paginatedData.data;
                pagination.value = {
                    current_page: paginatedData.current_page || page,
                    last_page: paginatedData.last_page || 1,
                    from: paginatedData.from || 0,
                    to: paginatedData.to || 0,
                    total: paginatedData.total || paginatedData.data.length
                };
            } else if (Array.isArray(paginatedData)) {
                overtimeRatesList.value = paginatedData;
                pagination.value = {
                    current_page: 1,
                    last_page: 1,
                    from: 1,
                    to: paginatedData.length,
                    total: paginatedData.length
                };
            }

            if (res?.filter) {
                if (res.filter.tclassdesc && Array.isArray(res.filter.tclassdesc)) {
                    transactionClassOptions.value = res.filter.tclassdesc;
                }
                if (res.filter.coadesc && Array.isArray(res.filter.coadesc)) {
                    coaOptions.value = res.filter.coadesc;
                }
            }
        } catch (error) {
            console.error('Failed to fetch overtime rates:', error);
        } finally {
            isLoading.value = false;
        }
    }

    function openCreateModal() {
        selectedItem.value = null;
        isFormModalOpen.value = true;
    }

    function openEditModal(item: OvertimeRateItem) {
        selectedItem.value = item;
        isFormModalOpen.value = true;
    }

    function openUploadModal() {
        isUploadModalOpen.value = true;
    }

    async function saveOvertimeRate(formData: OvertimeRateFormData) {
        isSaving.value = true;
        try {
            if (formData.id) {
                await api.updateOvertimeRate(formData.id, formData);
            } else {
                await api.createOvertimeRate(formData);
            }
            isFormModalOpen.value = false;
            await fetchOvertimeRates(pagination.value.current_page);
        } catch (error) {
            console.error('Failed to save overtime rate:', error);
            throw error;
        } finally {
            isSaving.value = false;
        }
    }

    async function deleteOvertimeRate(id: number) {
        isLoading.value = true;
        try {
            await api.deleteOvertimeRate(id);
            await fetchOvertimeRates(pagination.value.current_page);
        } catch (error) {
            console.error('Failed to delete overtime rate:', error);
            throw error;
        } finally {
            isLoading.value = false;
        }
    }

    function exportToExcel() {
        const exportData = overtimeRatesList.value.map(item => ({
            'Code': item.code,
            'Description': item.desc,
            'Rate': item.rate,
            'Transaction Class': item.tclassdesc || item.tclass || 'N/A',
            'Chart of Account': item.coadesc || 'N/A',
            'Status': item.statname || (item.status === 1 ? 'Active' : 'Disabled')
        }));

        const worksheet = XLSX.utils.json_to_sheet(exportData);
        const workbook = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(workbook, worksheet, 'Overtime Rates');
        XLSX.writeFile(workbook, `Overtime_Rates_${new Date().toISOString().slice(0, 10)}.xlsx`);
    }

    function printTable() {
        window.print();
    }

    onMounted(() => {
        fetchOvertimeRates(1);
    });

    onUnmounted(() => {
        debouncedFetch.cancel();
    });

    return {
        isLoading,
        isSaving,
        overtimeRatesList,
        pagination,
        searchQuery,
        selectedStatus,
        entriesPerPage,
        transactionClassOptions,
        coaOptions,
        isFormModalOpen,
        isUploadModalOpen,
        selectedItem,
        fetchOvertimeRates,
        openCreateModal,
        openEditModal,
        openUploadModal,
        saveOvertimeRate,
        deleteOvertimeRate,
        exportToExcel,
        printTable
    };
}
