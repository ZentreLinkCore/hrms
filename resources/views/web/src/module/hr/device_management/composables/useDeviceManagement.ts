import type {
    DeviceItem,
    DeviceStats,
    DeviceForm,
    DeviceStatus,
} from '../types/types.device_management';
import { computed, onMounted, onBeforeUnmount, ref, watch } from 'vue';
import * as XLSX from 'xlsx';
import { jsPDF } from 'jspdf';
import html2canvas from 'html2canvas';
import { debounce } from '@/src/utils/debounce';
import { useDeviceManagementApi } from '../api/device_management.api';

declare const Swal: any;

export function useDeviceManagement() {
    const apiRequest = useDeviceManagementApi();

    // Data and Filter State
    const isLoading = ref<boolean>(false);
    const devices = ref<DeviceItem[]>([]);
    const searchQuery = ref<string>('');
    const statusFilter = ref<string>('all');
    const entriesPerPage = ref<string | number>('10');
    const currentPage = ref<number>(1);
    const totalEntries = ref<number>(0);
    const totalPages = ref<number>(1);

    const stats = ref<DeviceStats>({
        total: 0,
        online: 0,
        offline: 0,
    });

    // Form Modal State
    const isFormModalOpen = ref<boolean>(false);
    const isSubmitting = ref<boolean>(false);
    const formMode = ref<'create' | 'edit'>('create');
    const editingDeviceId = ref<number | null>(null);

    const form = ref<DeviceForm>({
        location: '',
        serial_no: '',
        status: 'online',
    });

    const formErrors = ref<Record<string, string[]>>({});

    // Fetch Devices from API (Gate 1 Hard-Coded)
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
                if (data.devices && Array.isArray(data.devices.data)) {
                    devices.value = data.devices.data;
                    totalEntries.value = data.devices.total;
                    totalPages.value = data.devices.last_page;
                } else if (Array.isArray(data.devices)) {
                    devices.value = data.devices;
                    totalEntries.value = data.devices.length;
                    totalPages.value = 1;
                }

                if (data.stats) {
                    stats.value = data.stats;
                }
            }
        } catch (error) {
            console.error('Failed to fetch devices:', error);
        } finally {
            isLoading.value = false;
        }
    };

    // Debounced search fetcher (300ms)
    const debouncedFetch = debounce(() => {
        if (currentPage.value === 1) {
            fetchDevices();
        } else {
            currentPage.value = 1;
        }
    }, 300);

    // Watch search input with debounce
    watch(searchQuery, () => {
        debouncedFetch();
    });

    // Watch filter changes (immediate reset)
    watch([statusFilter, entriesPerPage], () => {
        if (currentPage.value === 1) {
            fetchDevices();
        } else {
            currentPage.value = 1;
        }
    });

    // Watch page changes
    watch(currentPage, () => {
        fetchDevices();
    });

    onMounted(() => {
        fetchDevices();
    });

    onBeforeUnmount(() => {
        debouncedFetch.cancel();
    });

    const paginatedDevices = computed(() => devices.value);

    const paginationFrom = computed(() => {
        if (!totalEntries.value) return 0;
        if (entriesPerPage.value === 'all') return 1;
        return (currentPage.value - 1) * Number(entriesPerPage.value) + 1;
    });

    const paginationTo = computed(() => {
        if (!totalEntries.value) return 0;
        if (entriesPerPage.value === 'all') return totalEntries.value;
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

    const updateEntries = (entries: string | number) => {
        entriesPerPage.value = entries;
    };

    const goToPage = (page: number) => {
        if (page < 1 || page > totalPages.value) return;
        currentPage.value = page;
    };

    // Modal Handlers
    const openCreateModal = () => {
        formMode.value = 'create';
        editingDeviceId.value = null;
        form.value = {
            location: '',
            serial_no: '',
            status: 'online',
        };
        formErrors.value = {};
        isFormModalOpen.value = true;
    };

    const openEditModal = (device: DeviceItem) => {
        formMode.value = 'edit';
        editingDeviceId.value = device.id;
        form.value = {
            location: device.location,
            serial_no: device.serialNo || device.serial_no,
            status: device.status as DeviceStatus,
        };
        formErrors.value = {};
        isFormModalOpen.value = true;
    };

    const closeFormModal = () => {
        isFormModalOpen.value = false;
        formErrors.value = {};
        isSubmitting.value = false;
    };

    const submitForm = async () => {
        formErrors.value = {};
        isSubmitting.value = true;

        // Basic client-side validation
        const errors: Record<string, string[]> = {};
        if (!form.value.location || !form.value.location.trim()) {
            errors.location = ['Location is required.'];
        }
        if (!form.value.serial_no || !form.value.serial_no.trim()) {
            errors.serial_no = ['Serial number is required.'];
        }
        if (!form.value.status) {
            errors.status = ['Status is required.'];
        }

        if (Object.keys(errors).length > 0) {
            formErrors.value = errors;
            isSubmitting.value = false;
            return;
        }

        try {
            if (formMode.value === 'create') {
                const res = await apiRequest.createDevice(form.value);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: res.message || 'Device registered successfully.',
                        timer: 2000,
                        showConfirmButton: false,
                    });
                }
            } else if (editingDeviceId.value) {
                const res = await apiRequest.updateDevice(editingDeviceId.value, form.value);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: res.message || 'Device updated successfully.',
                        timer: 2000,
                        showConfirmButton: false,
                    });
                }
            }

            closeFormModal();
            fetchDevices();
        } catch (error: any) {
            console.error('Failed to submit device form:', error);
            if (error?.response?.data?.errors) {
                formErrors.value = error.response.data.errors;
            } else {
                const msg = error?.response?.data?.message || error.message || 'An error occurred while saving device.';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Save Failed',
                        text: msg,
                    });
                }
            }
        } finally {
            isSubmitting.value = false;
        }
    };

    const confirmDelete = async (device: DeviceItem) => {
        if (typeof Swal !== 'undefined') {
            const result = await Swal.fire({
                title: 'Remove Device?',
                html: `Are you sure you want to remove <strong>${device.location}</strong> (Serial: <code>${device.serialNo || device.serial_no}</code>)?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d9488',
                cancelButtonColor: '#e11d48',
                confirmButtonText: 'Yes, remove device',
                cancelButtonText: 'Cancel',
            });

            if (result.isConfirmed) {
                try {
                    const res = await apiRequest.deleteDevice(device.id);
                    Swal.fire({
                        icon: 'success',
                        title: 'Removed!',
                        text: res.message || 'Device removed successfully.',
                        timer: 2000,
                        showConfirmButton: false,
                    });
                    fetchDevices();
                } catch (error: any) {
                    console.error('Failed to delete device:', error);
                    const msg = error?.response?.data?.message || 'Failed to remove device.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: msg,
                    });
                }
            }
        } else {
            if (confirm(`Are you sure you want to remove device at ${device.location}?`)) {
                try {
                    await apiRequest.deleteDevice(device.id);
                    fetchDevices();
                } catch (error) {
                    console.error('Failed to delete device:', error);
                }
            }
        }
    };

    // Export utilities
    const printTable = () => {
        window.print();
    };

    const exportTable = () => {
        const table = document.getElementById('deviceListTable');
        if (table) {
            const workbook = XLSX.utils.table_to_book(table, { sheet: 'Device List' });
            XLSX.writeFile(workbook, 'device_list.xlsx');
        } else {
            console.error('Table element #deviceListTable not found!');
        }
    };

    const exportToPDF = () => {
        const table = document.getElementById('deviceListTable');
        if (!table) return;

        html2canvas(table).then((canvas) => {
            const imgData = canvas.toDataURL('image/png');
            const pdf = new jsPDF('p', 'pt', 'a4');
            const pageWidth = pdf.internal.pageSize.getWidth();
            const imgHeight = (canvas.height * pageWidth) / canvas.width;

            pdf.addImage(imgData, 'PNG', 0, 0, pageWidth, imgHeight);
            pdf.save('device_list.pdf');
        });
    };

    return {
        isLoading,
        devices,
        searchQuery,
        statusFilter,
        entriesPerPage,
        currentPage,
        totalEntries,
        totalPages,
        paginationFrom,
        paginationTo,
        stats,
        pageNumbers,
        paginatedDevices,

        // Modal & Form State
        isFormModalOpen,
        isSubmitting,
        formMode,
        editingDeviceId,
        form,
        formErrors,

        // Handlers
        updateEntries,
        goToPage,
        openCreateModal,
        openEditModal,
        closeFormModal,
        submitForm,
        confirmDelete,
        printTable,
        exportTable,
        exportToPDF,
        fetchDevices,
    };
}
