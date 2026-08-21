import type {
    CompanyEventItem,
    CompanyEventFilters,
    CompanyEventForm,
    CompanyEventEditForm,
    CompanyEventsStats,
    Paginator,
} from '../types/types.company_events';
import { computed, onMounted, ref } from 'vue';
import { useToast } from 'primevue/usetoast';
import { format } from 'date-fns';
import { useCompanyEventsApi } from '../api/company_events.api';
import {
    formatMonth,
    formatDay,
    formatEventDate,
    truncateFilename,
    getFilePath,
} from '../utils/company_events.utils';

declare const Swal: any;

export function useCompanyEvents() {
    const toast = useToast();
    const api = useCompanyEventsApi();

    const isLoading = ref<boolean>(false);
    const isSubmitting = ref<boolean>(false);
    const isFilterModalOpen = ref<boolean>(false);

    const data = ref<Paginator<CompanyEventItem>>({
        data: [],
        current_page: 1,
        last_page: 1,
        per_page: 10,
        total: 0,
        from: 0,
        to: 0,
    });
    const entriesPerPage = ref<string>('10');
    const isCreateModalOpen = ref<boolean>(false);
    const selectedEvent = ref<CompanyEventItem | null>(null);
    const isEditMode = ref<boolean>(false);
    const editView = ref<CompanyEventEditForm>({
        title: '',
        description: '',
        start_date: '',
        end_date: '',
        time_start: '',
        organizer: '',
        location: '',
        file: null,
    });
    const editFile = ref<File | null>(null);
    const fileInput = ref<HTMLInputElement | null>(null);
    const view = ref<Partial<CompanyEventItem>>({});

    const formErrors = ref<Record<string, string[]>>({});

    const filter = ref<CompanyEventFilters>({
        search: '',
        start_date: '',
        end_date: '',
        organizer: '',
        has_file: '',
    });

    const add = ref<CompanyEventForm>({
        title: '',
        description: '',
        start_date: '',
        end_date: '',
        time_start: '',
        organizer: '',
        location: '',
        file: null,
    });

    const inputClass =
        'w-full px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:border-emerald-500 dark:focus:border-emerald-500 focus:ring-3 focus:ring-emerald-500/10 transition-all shadow-xs';

    let searchDebounceTimer: any = null;

    async function getActivityorEvents(params: Record<string, any> = {}) {
        isLoading.value = true;
        try {
            const res = await api.getActivityorEvents(params);
            if (res?.activities_events) {
                data.value = res.activities_events;
            }
        } catch (err) {
            console.error('Error fetching events:', err);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        getActivityorEvents({ entries: entriesPerPage.value, page: 1 });
    });

    const events = computed<CompanyEventItem[]>(() => data.value?.data ?? []);

    const organizerOptions = computed(() => {
        const set = new Set<string>();
        events.value.forEach((e) => {
            if (e.organizer && e.organizer.trim()) {
                set.add(e.organizer.trim());
            }
        });
        return Array.from(set).map((org) => ({ value: org, label: org }));
    });

    const activeFilterCount = computed(() => {
        let count = 0;
        if (filter.value.search) count++;
        if (filter.value.start_date) count++;
        if (filter.value.end_date) count++;
        if (filter.value.organizer) count++;
        if (filter.value.has_file) count++;
        return count;
    });

    const stats = computed<CompanyEventsStats>(() => {
        const now = new Date();
        const startOfToday = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        const month = now.getMonth();
        const year = now.getFullYear();

        return {
            total: data.value?.total ?? events.value.length,
            upcoming: events.value.filter((e) => {
                if (!e.start_date) return false;
                const d = new Date(e.start_date);
                return !isNaN(d.getTime()) && d >= startOfToday;
            }).length,
            thisMonth: events.value.filter((e) => {
                if (!e.start_date) return false;
                const d = new Date(e.start_date);
                return !isNaN(d.getTime()) && d.getMonth() === month && d.getFullYear() === year;
            }).length,
        };
    });

    const pageNumbers = computed<number[]>(() => {
        const total = data.value?.last_page || 1;
        const current = data.value?.current_page || 1;
        const pages: number[] = [];
        const maxVisible = 5;
        let start = Math.max(1, current - Math.floor(maxVisible / 2));
        let end = Math.min(total, start + maxVisible - 1);
        if (end - start + 1 < maxVisible) start = Math.max(1, end - maxVisible + 1);
        for (let i = start; i <= end; i++) pages.push(i);
        return pages;
    });

    async function updateEntries(entries: string | number) {
        entriesPerPage.value = String(entries);
        await getActivityorEvents({ ...filter.value, entries: entriesPerPage.value, page: 1 });
    }

    async function changePage(page: number) {
        await getActivityorEvents({
            ...filter.value,
            entries: entriesPerPage.value,
            page,
        });
    }

    function updateSearch(value: string) {
        filter.value.search = value;
        if (searchDebounceTimer) clearTimeout(searchDebounceTimer);
        searchDebounceTimer = setTimeout(() => {
            getActivityorEvents({ ...filter.value, entries: entriesPerPage.value, page: 1 });
        }, 300);
    }

    function updateDateRange(range: [string, string] | null) {
        if (range && range[0] && range[1]) {
            filter.value.start_date = range[0];
            filter.value.end_date = range[1];
        } else {
            filter.value.start_date = '';
            filter.value.end_date = '';
        }
        getActivityorEvents({ ...filter.value, entries: entriesPerPage.value, page: 1 });
    }

    async function applyFilterModal(newFilter: CompanyEventFilters) {
        filter.value = { ...newFilter };
        await getActivityorEvents({
            ...filter.value,
            entries: entriesPerPage.value,
            page: 1,
        });
    }

    function resetFilter() {
        filter.value = { search: '', start_date: '', end_date: '', organizer: '', has_file: '' };
        getActivityorEvents({ entries: entriesPerPage.value, page: 1 });
    }

    function openFilterModal() {
        isFilterModalOpen.value = true;
    }

    function closeFilterModal() {
        isFilterModalOpen.value = false;
    }

    function openDetails(event: CompanyEventItem) {
        selectedEvent.value = event;
        view.value = { ...event };
        editView.value = {
            id: event.id,
            title: event.title || '',
            description: event.description || '',
            start_date: event.start_date || '',
            end_date: event.end_date || event.start_date || '',
            time_start: event.time_start || '',
            organizer: event.organizer || '',
            location: event.location || '',
            file: event.file || null,
            prepared_by: event.prepared_by || null,
            formatted_time_start: event.formatted_time_start || null,
        };
        formErrors.value = {};
        isEditMode.value = false;
    }

    function closeDetails() {
        selectedEvent.value = null;
        isEditMode.value = false;
        editFile.value = null;
        formErrors.value = {};
    }

    function openCreateModal() {
        resetAddForm();
        formErrors.value = {};
        isCreateModalOpen.value = true;
    }

    function closeCreateModal() {
        resetAddForm();
        formErrors.value = {};
        isCreateModalOpen.value = false;
    }

    function cancelCreate() {
        closeCreateModal();
    }

    function resetAddForm() {
        add.value = {
            title: '',
            description: '',
            start_date: '',
            end_date: '',
            time_start: '',
            organizer: '',
            location: '',
            file: null,
        };
        formErrors.value = {};
    }

    const handleFileChange = (event: Event) => {
        const target = event.target as HTMLInputElement;
        add.value.file = target?.files?.[0] ?? null;
    };

    const handleEditFileChange = (event: Event) => {
        const target = event.target as HTMLInputElement;
        const file = target?.files?.[0] ?? null;
        editFile.value = file;
        if (file) {
            editView.value.file = file;
        }
    };

    const handleUpdateClick = () => {
        isEditMode.value = true;
        formErrors.value = {};
    };

    const handleCancelEdit = () => {
        isEditMode.value = false;
        if (selectedEvent.value) {
            editView.value = {
                id: selectedEvent.value.id,
                title: selectedEvent.value.title || '',
                description: selectedEvent.value.description || '',
                start_date: selectedEvent.value.start_date || '',
                end_date: selectedEvent.value.end_date || selectedEvent.value.start_date || '',
                time_start: selectedEvent.value.time_start || '',
                organizer: selectedEvent.value.organizer || '',
                location: selectedEvent.value.location || '',
                file: selectedEvent.value.file || null,
                prepared_by: selectedEvent.value.prepared_by || null,
                formatted_time_start: selectedEvent.value.formatted_time_start || null,
            };
        }
        editFile.value = null;
        formErrors.value = {};
    };

    const showAlert = (icon: string, title: string, text: string) => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon,
                title,
                text,
                width: '320px',
                timer: 3500,
                didOpen: () => {
                    const popup = Swal.getPopup();
                    if (popup) {
                        Object.assign(popup.style, {
                            position: 'fixed',
                            top: '175px',
                            borderRadius: '12px',
                            fontSize: '13px',
                            zIndex: '9999',
                        });
                    }
                },
            });
        }
    };

    const addActorEvents = async () => {
        isSubmitting.value = true;
        formErrors.value = {};

        const formData = new FormData();
        const addObj = add.value as Record<string, any>;
        for (const key in addObj) {
            if (addObj[key] !== null && addObj[key] !== undefined && addObj[key] !== '') {
                formData.append(key, addObj[key]);
            }
        }

        try {
            const res = await api.createActivityorEvent(formData);
            if (res.success) {
                toast.add({
                    severity: 'success',
                    summary: 'Success',
                    detail: res.message || 'Activity / Event created successfully',
                    life: 3000,
                });
                resetAddForm();
                isCreateModalOpen.value = false;
                await getActivityorEvents({ ...filter.value, entries: entriesPerPage.value, page: 1 });
            }
        } catch (error: any) {
            const status = error?.response?.status;
            const resData = error?.response?.data;

            if (status === 422 && resData?.errors) {
                formErrors.value = resData.errors;
                const firstError = Object.values(resData.errors)[0];
                const msg = Array.isArray(firstError) ? firstError[0] : (resData.message || 'Please correct the form errors.');
                showAlert('warning', 'Validation Error', msg);
            } else {
                const errorMsg = resData?.message ?? error?.message ?? 'Create failed';
                showAlert('error', 'Error', errorMsg);
            }
        } finally {
            isSubmitting.value = false;
        }
    };

    const handleSaveEdit = async () => {
        if (!editView.value.id) return;
        isSubmitting.value = true;
        formErrors.value = {};

        const formData = new FormData();
        const editObj = editView.value as Record<string, any>;
        for (const key in editObj) {
            if (key === 'file' && !editFile.value) continue;
            if (editObj[key] !== null && editObj[key] !== undefined && editObj[key] !== '') {
                formData.append(key, editObj[key]);
            }
        }
        if (editFile.value) {
            formData.append('file', editFile.value);
        }

        try {
            const res = await api.updateActivityorEvent(editView.value.id, formData);
            if (res.success) {
                if (res.activity_event) {
                    view.value = { ...res.activity_event };
                    selectedEvent.value = { ...res.activity_event };
                }
                isEditMode.value = false;
                toast.add({
                    severity: 'success',
                    summary: 'Success',
                    detail: res.message || 'Activity updated successfully',
                    life: 3000,
                });
                await getActivityorEvents({ ...filter.value, entries: entriesPerPage.value, page: data.value.current_page || 1 });
            }
        } catch (error: any) {
            const status = error?.response?.status;
            const resData = error?.response?.data;

            if (status === 422 && resData?.errors) {
                formErrors.value = resData.errors;
                const firstError = Object.values(resData.errors)[0];
                const msg = Array.isArray(firstError) ? firstError[0] : (resData.message || 'Please correct the form errors.');
                showAlert('warning', 'Validation Error', msg);
            } else {
                const errorMsg = resData?.message ?? error?.message ?? 'Update failed';
                showAlert('error', 'Error', errorMsg);
            }
        } finally {
            isSubmitting.value = false;
        }
    };

    const deleteRowType = async (id: string | number) => {
        if (typeof Swal === 'undefined') return;

        const result = await Swal.fire({
            title: 'Delete Activity / Event?',
            text: 'Are you sure you want to delete this event? This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
        });

        if (result.isConfirmed) {
            try {
                const res = await api.deleteActivityorEvent(id);
                toast.add({
                    severity: 'success',
                    summary: 'Deleted',
                    detail: res.message || 'Event deleted successfully',
                    life: 3000,
                });
                closeDetails();
                await getActivityorEvents({ ...filter.value, entries: entriesPerPage.value, page: 1 });
            } catch (err: any) {
                console.error('Delete event failed:', err);
                const errorMsg = err?.response?.data?.message ?? err?.message ?? 'Delete failed';
                showAlert('error', 'Delete Failed', errorMsg);
            }
        }
    };

    return {
        // State
        isLoading,
        isSubmitting,
        isFilterModalOpen,
        data,
        entriesPerPage,
        isCreateModalOpen,
        selectedEvent,
        isEditMode,
        editView,
        editFile,
        fileInput,
        filter,
        add,
        formErrors,
        inputClass,
        events,
        organizerOptions,
        activeFilterCount,
        stats,
        pageNumbers,
        view,

        // Actions
        updateEntries,
        changePage,
        updateSearch,
        updateDateRange,
        applyFilterModal,
        resetFilter,
        openFilterModal,
        closeFilterModal,
        openDetails,
        closeDetails,
        openCreateModal,
        closeCreateModal,
        cancelCreate,
        handleFileChange,
        handleEditFileChange,
        handleUpdateClick,
        handleCancelEdit,
        addActorEvents,
        handleSaveEdit,
        deleteRowType,

        // Utils / Helpers
        format,
        formatMonth,
        formatDay,
        formatEventDate,
        truncateFilename,
        getFilePath,
    };
}
