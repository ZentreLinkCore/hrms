import { computed, onMounted, ref } from "vue";
import { useToast } from "primevue/usetoast";
import { format } from "date-fns";

export function useCompanyEvents() {
    const toast = useToast();
    const isLoading = ref(false);
    const data = ref({ data: [] });
    const entriesPerPage = ref("10");
    const isCreateModalOpen = ref(false);
    const selectedEvent = ref(null);
    const isEditMode = ref(false);
    const editView = ref({});
    const editFile = ref(null);
    const fileInput = ref(null);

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
        file: null,
    });

    const inputClass =
        "w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm";

    async function getActivityorEvents(params = {}) {
        isLoading.value = true;
        try {
            const res = await http.get("api/hr/activityorEvent", { params });
            data.value = res.data.activities_events;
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
            upcoming: events.value.filter((e) => e.start_date && new Date(e.start_date) >= now).length,
            thisMonth: events.value.filter((e) => {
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

    async function updateEntries(entries) {
        await getActivityorEvents({ ...filter.value, entries, page: 1 });
    }

    async function changePage(page) {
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

    function openDetails(event) {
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

    const view = ref({});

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

    const handleFileChange = (event) => {
        add.value.file = event.target.files[0] ?? null;
    };

    const handleEditFileChange = (event) => {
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

    const showAlert = (icon, title, text) => {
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
        for (const key in add.value) {
            if (add.value[key] != null && add.value[key] !== "") {
                formData.append(key, add.value[key]);
            }
        }

        try {
            const res = await http.post("api/hr/activityorEvent", formData, {
                headers: { "Content-Type": "multipart/form-data" },
            });
            if (res.data.success) {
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
        } catch (error) {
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
            await http.post(`api/hr/activityorEvent/${editView.value.id}?_method=PUT`, formData, {
                headers: { "Content-Type": "multipart/form-data" },
            });
            view.value = { ...editView.value };
            isEditMode.value = false;
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Event Updated Successfully",
                life: 3000,
            });
            getActivityorEvents({ entries: entriesPerPage.value, page: data.value?.current_page || 1 });
        } catch (error) {
            const errorMsg = error.response?.data?.message ?? "Update failed";
            showAlert("warning", "Warning!", errorMsg);
        }
    };

    const deleteRowType = async (id) => {
        const result = await Swal.fire({
            title: "Are you sure",
            text: "You want to delete this Activity/Event?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel",
        });

        if (result.isConfirmed) {
            await http.delete(`api/hr/activityorEvent/${id}`);
            closeDetails();
            await getActivityorEvents({ entries: entriesPerPage.value, page: 1 });
            showAlert("success", "Deleted!", "Activity/Event Deleted Successfully");
        }
    };

    const getFilePath = (filename) => `/assets/documents/activity_events/${filename}`;

    function formatMonth(dateStr) {
        if (!dateStr) return "—";
        return new Date(dateStr).toLocaleString("default", { month: "short" });
    }

    function formatDay(dateStr) {
        if (!dateStr) return "—";
        return new Date(dateStr).getDate();
    }

    function truncateFilename(filename, maxLength = 25) {
        if (!filename) return "";
        const dotIndex = filename.lastIndexOf(".");
        if (dotIndex === -1) return filename;
        const name = filename.substring(0, dotIndex);
        const ext = filename.substring(dotIndex);
        return name.length > maxLength ? name.substring(0, maxLength) + "..." + ext : filename;
    }


    return {
        format,
        isLoading,
        data,
        events,
        entriesPerPage,
        isCreateModalOpen,
        selectedEvent,
        isEditMode,
        view,
        editView,
        add,
        filter,
        inputClass,
        fileInput,
        stats,
        pageNumbers,
        getActivityorEvents,
        updateEntries,
        changePage,
        applyFilter,
        resetFilter,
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
        getFilePath,
        formatMonth,
        formatDay,
        truncateFilename,
    };
}
