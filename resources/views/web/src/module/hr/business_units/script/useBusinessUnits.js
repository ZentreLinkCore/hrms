import { computed, onMounted, ref } from "vue";
import { useToast } from "primevue/usetoast";

const emptyUnit = () => ({
    unittype: null,
    name: "",
    idhead: null,
    idunder: null,
    site: null,
    status: null,
});

export function useBusinessUnits() {
    const toast = useToast();
    const isLoading = ref(false);
    const units = ref({ data: [] });
    const options = ref({
        units: [],
        unittype: [],
        empname: [],
        site: [],
    });

    const filter = ref({
        entries: 10,
        sort: "",
        search: "",
    });

    const entriesPerPage = ref("10");
    const filterUnit = ref({});
    const edit = ref({});
    const add = ref(emptyUnit());
    const isCreateModalOpen = ref(false);
    const isEditModalOpen = ref(false);

    const inputClass =
        "w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm";

    const statusOptions = [
        { id: 1, text: "Active" },
        { id: 2, text: "Inactive" },
    ];

    async function getBusinessUnit(params = {}) {
        isLoading.value = true;
        try {
            const res = await http.get("api/hr/businessunit", { params });
            units.value = res.data.units;
            options.value = res.data.filter;
        } catch (err) {
            console.error("Error fetching business units:", err);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => {
        getBusinessUnit();
    });

    const stats = computed(() => {
        const rows = units.value?.data ?? [];
        return {
            total: units.value?.total ?? rows.length,
            active: rows.filter((u) => u.status === 1).length,
            inactive: rows.filter((u) => u.status !== 1).length,
        };
    });

    const pageNumbers = computed(() => {
        const total = units.value?.last_page || 1;
        const current = units.value?.current_page || 1;
        const pages = [];
        const maxVisible = 5;
        let start = Math.max(1, current - Math.floor(maxVisible / 2));
        let end = Math.min(total, start + maxVisible - 1);
        if (end - start + 1 < maxVisible) start = Math.max(1, end - maxVisible + 1);
        for (let i = start; i <= end; i++) pages.push(i);
        return pages;
    });

    async function changePage(page) {
        await getBusinessUnit({ page, ...filterUnit.value });
    }

    const filterUnits = async (filterVal, type) => {
        filterUnit.value[type] = filterVal;
        if (type === "search") filter.value.search = filterVal;
        if (type === "sort") filter.value.sort = filterVal;
        await getBusinessUnit({ ...filterUnit.value });
    };

    function openCreateModal() {
        add.value = emptyUnit();
        isCreateModalOpen.value = true;
    }

    function closeCreateModal() {
        add.value = emptyUnit();
        isCreateModalOpen.value = false;
    }

    function openEditModal(row) {
        edit.value = {
            unittype: row.unittype,
            name: row.name,
            idhead: row.idhead,
            idunder: row.idunder,
            site: row.site,
            status: row.status,
            unitid: row.unitid,
        };
        isEditModalOpen.value = true;
    }

    function closeEditModal() {
        isEditModalOpen.value = false;
        edit.value = {};
    }

    const addUnit = async () => {
        try {
            await http.post("api/hr/businessunit", add.value);
            closeCreateModal();
            await getBusinessUnit({ ...filterUnit.value });
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Business Unit Created Successfully",
                life: 3000,
            });
        } catch (err) {
            console.error("Error creating business unit:", err);
        }
    };

    const updateUnit = async () => {
        try {
            await http.post(`api/hr/businessunit/${edit.value.unitid}`, {
                _method: "PUT",
                ...edit.value,
            });
            closeEditModal();
            await getBusinessUnit({ ...filterUnit.value });
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Business Unit Updated Successfully",
                life: 3000,
            });
        } catch (err) {
            console.error("Error updating business unit:", err);
        }
    };

    const deleteRowType = async (id) => {
        const result = await Swal.fire({
            title: "Are you sure",
            text: "You want to delete this Business Unit?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel",
        });

        if (result.isConfirmed) {
            await http.delete(`api/hr/businessunit/${id}`);
            await getBusinessUnit({ ...filterUnit.value });
            toast.add({
                severity: "success",
                summary: "Success",
                detail: "Business Unit Deleted Successfully",
                life: 3000,
            });
        }
    };

    return {
        isLoading,
        units,
        options,
        filter,
        entriesPerPage,
        add,
        edit,
        inputClass,
        statusOptions,
        stats,
        pageNumbers,
        isCreateModalOpen,
        isEditModalOpen,
        getBusinessUnit,
        changePage,
        filterUnits,
        openCreateModal,
        closeCreateModal,
        openEditModal,
        closeEditModal,
        addUnit,
        updateUnit,
        deleteRowType,
    };
}
