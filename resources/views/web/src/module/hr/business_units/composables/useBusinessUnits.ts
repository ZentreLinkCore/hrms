import type { BusinessUnitsItem, BusinessUnitsFilters } from '../types/types.business_units';
import { computed, onMounted, ref } from "vue";
import { useToast } from "primevue/usetoast";
import { useBusinessUnitsApi } from "../api/business_units.api";

declare const Swal: any;

const emptyUnit = () => ({
    unittype: null as number | string | null,
    name: "",
    idhead: null as number | string | null,
    idunder: null as number | string | null,
    site: null as number | string | null,
    status: null as number | string | null,
    unitid: undefined as number | string | undefined,
});

export function useBusinessUnits() {
    const toast = useToast();
    const api = useBusinessUnitsApi();
    const isLoading = ref<boolean>(false);
    const units = ref<Record<string, any>>({ data: [] });
    const options = ref<any>({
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
    const filterUnit = ref<Record<string, any>>({});
    const edit = ref<any>({});
    const add = ref(emptyUnit());
    const isCreateModalOpen = ref<boolean>(false);
    const isEditModalOpen = ref<boolean>(false);

    const inputClass =
        "w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700 rounded-xl text-xs sm:text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-3 focus:ring-emerald-500/15 transition-all outline-none shadow-2xs";

    const statusOptions = [
        { id: 1, text: "Active" },
        { id: 2, text: "Inactive" },
    ];

    async function getBusinessUnit(params: Record<string, any> = {}) {
        isLoading.value = true;
        try {
            const res = await api.getBusinessUnit(params);
            units.value = res.units;
            options.value = res.filter;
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
            active: rows.filter((u: any) => u.status === 1).length,
            inactive: rows.filter((u: any) => u.status !== 1).length,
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

    async function changePage(page: number) {
        await getBusinessUnit({ page, ...filterUnit.value });
    }

    const filterUnits = async (filterVal: any, type: string) => {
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

    function openEditModal(row: any) {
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
            await api.createBusinessUnit(add.value);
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
            if (edit.value.unitid) {
                await api.updateBusinessUnit(edit.value.unitid, edit.value);
                closeEditModal();
                await getBusinessUnit({ ...filterUnit.value });
                toast.add({
                    severity: "success",
                    summary: "Success",
                    detail: "Business Unit Updated Successfully",
                    life: 3000,
                });
            }
        } catch (err) {
            console.error("Error updating business unit:", err);
        }
    };

    const deleteRowType = async (id: string | number) => {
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
            await api.deleteBusinessUnit(id);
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
