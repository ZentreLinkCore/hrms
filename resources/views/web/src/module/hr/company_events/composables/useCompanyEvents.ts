import type { CompanyEventsItem, CompanyEventsFilters } from '../types/types.company_events';
import { computed, onMounted, ref } from "vue";
import { useToast } from "primevue/usetoast";
import { useCompanyEventsApi } from "../api/company_events.api";

declare const Swal: any;

export function useCompanyEvents() {
    const toast = useToast();
    const api = useCompanyEventsApi();
    const isLoading = ref<boolean>(false);
    const data = ref<Record<string, any>>({ data: [] });
    const entriesPerPage = ref("10");
    const isCreateModalOpen = ref<boolean>(false);
    const selectedEvent = ref<CompanyEventsItem | null>(null);
    const isEditMode = ref<boolean>(false);
    const editView = ref<any>({});
    const editFile = ref<File | null>(null);
    const fileInput = ref<HTMLInputElement | null>(null);

    const filter = ref({
        search: "",
        start_date: "",
        end_date: "",
    });

    const add = ref({
        title: "",
        description: "",
        start_date: "",
        end_date: "",
        time_start: "",
        organizer: "",
        location: "",
        file: null as File | null,
    });

    const inputClass =
        "w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm";

    async function getActivityorEvents(params: Record<string, any> = {}) {
        isLoading.value = true;
        try {
            const res = await api.getActivityorEvents(params);
            data.value = res.activities_events;
        } catch (err) {
            console.error("Error fetching events:", err);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        getActivityorEvents({ entries: entriesPerPage.value, page: 1 });
    });

    const events = computed(() => data.value?.data ?? []);

    const stats = computed(() => {
        const now = new Date();
        const month = now.getMonth();
        const year = now.getFullYear();

        return {
            total: data.value?.total ?? events.value.length,
            upcoming: events.value.filter((e: any) => e.start_date && new Date(e.start_date) >= now).length,
            thisMonth: events.value.filter((e: any) => {
                if (!e.start_date) return false;
                const d = new Date(e.start_date);
                return d.getMonth() === month && d.getFullYear() === year;
            }).length,
        };
    });

    const pageNumbers = computed(() => {
        const total = data.value?.last_page || 1;
        const current = data.value?.current_page || 1;
        const pages = [];
        const maxVisible = 5;
        let start = Math.max(1, current - Math.floor(maxVisible / 2));
        let end = Math.min(total, start + maxVisible - 1);
        if (end - start + 1 < maxVisible) start = Math.max(1, end - maxVisible + 1);
        for (let i = start; i <= end; i++) pages.push(i);
        return pages;
    });

    async function updateEntries(entries: string | number) {
        await getActivityorEvents({ ...filter.value, entries, page: 1 });
    }

    async function changePage(page: number) {
        await getActivityorEvents({
            ...filter.value,
            entries: entriesPerPage.value,
            page,
        });
    }

    async function applyFilter() {
        await getActivityorEvents({
            ...filter.value,
            entries: entriesPerPage.value,
            page: 1,
        });
    }

    function resetFilter() {
        filter.value = { search: "", start_date: "", end_date: "" };
        getActivityorEvents({ entries: entriesPerPage.value, page: 1 });
    }

    function openDetails(event: any) {
        selectedEvent.value = event;
        view.value = event;
        editView.value = { ...event };
        isEditMode.value = false;
    }

    function closeDetails() {
        selectedEvent.value = null;
        isEditMode.value = false;
        editFile.value = null;
    }

    const view = ref<any>({});

    function openCreateModal() {
        isCreateModalOpen.value = true;
    }

    function closeCreateModal() {
        resetAddForm();
        isCreateModalOpen.value = false;
    }

    function cancelCreate() {
        closeCreateModal();
    }

    function resetAddForm() {
        add.value = {
            title: "",
            description: "",
            start_date: "",
            end_date: "",
            time_start: "",
            organizer: "",
            location: "",
            file: null,
        };
    }

    const handleFileChange = (event: any) => {
        add.value.file = event.target.files[0] ?? null;
    };

    const handleEditFileChange = (event: any) => {
        const file = event.target.files[0];
        editFile.value = file;
        if (file) editView.value.file = file;
    };

    const handleUpdateClick = () => {
        isEditMode.value = true;
    };

    const handleCancelEdit = () => {
        isEditMode.value = false;
        editView.value = { ...view.value };
        editFile.value = null;
    };

    const showAlert = (icon: string, title: string, text: string) => {
        Swal.fire({
            icon,
            title,
            text,
            width: "250px",
            timer: 3000,
            didOpen: () =>
                Object.assign(Swal.getPopup().style, {
                    position: "fixed",
                    top: "175px",
                    borderRadius: "8px",
                    fontSize: "12px",
                    zIndex: "9999",
                }),
        });
    };

    const addActorEvents = async () => {
        const formData = new FormData();
        const addObj = add.value as Record<string, any>;
        for (const key in addObj) {
            if (addObj[key] != null && addObj[key] !== "") {
                formData.append(key, addObj[key]);
            }
        }

        try {
            const res = await api.createActivityorEvent(formData);
            if (res.success) {
                toast.add({
                    severity: "success",
                    summary: "Success",
                    detail: "Activity/Events Created Successfully",
                    life: 3000,
                });
                resetAddForm();
                isCreateModalOpen.value = false;
                getActivityorEvents({ entries: entriesPerPage.value, page: 1 });
            }
        } catch (error: any) {
            const errorMsg = error?.response?.data?.message ?? error?.original?.response?.data?.message ?? "Create failed";
            showAlert("warning", "Warning!", errorMsg);
        }
    };

    const handleSaveEdit = async () => {
        const formData = new FormData();
        for (const key in editView.value) {
            if (key === "file" && !editFile.value) continue;
            formData.append(key, editView.value[key]);
        }
        if (editFile.value) {
            formData.append("file", editFile.value);
        }

        try {
            await api.updateActivityorEvent(editView.value.id, formData);
            view.value = { ...editView.value };
            isEditMode.value = false;
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Activity/Events Updated Successfully",
                life: 3000,
            });
            getActivityorEvents({ entries: entriesPerPage.value, page: 1 });
        } catch (error: any) {
            const errorMsg = error?.response?.data?.message ?? error?.original?.response?.data?.message ?? "Update failed";
            showAlert("warning", "Warning!", errorMsg);
        }
    };

    const deleteRowType = async (id: string | number) => {
        const result = await Swal.fire({
            title: "Are you sure",
            text: "You want to delete this Event?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel",
        });

        if (result.isConfirmed) {
            try {
                await api.deleteActivityorEvent(id);
                toast.add({
                    severity: "success",
                    summary: "Success",
                    detail: "Event Deleted Successfully",
                    life: 3000,
                });
                getActivityorEvents({ entries: entriesPerPage.value, page: 1 });
            } catch (err) {
                console.error("Delete event failed:", err);
            }
        }
    };

    return {
        isLoading,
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
        inputClass,
        events,
        stats,
        pageNumbers,
        updateEntries,
        changePage,
        applyFilter,
        resetFilter,
        openDetails,
        closeDetails,
        view,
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
    };
}
