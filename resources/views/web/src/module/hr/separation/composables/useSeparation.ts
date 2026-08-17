import type { SeparationItem, SeparationForm } from "../types/types.separation";
import { computed, onMounted, ref } from "vue";
import { useToast } from "vue-toastification";
import { useSeparationApi } from "../api/separation.api";

declare const Swal: any;

const emptyForm = (): SeparationForm => ({
    idacct: null,
    separation_type: null,
    reason: "",
    filed_date: "",
    last_working_day: "",
    effective_date: "",
    remarks: "",
});

export function useSeparation() {
    const toast = useToast();
    const api = useSeparationApi();

    const isLoading = ref<boolean>(false);
    const separations = ref<Record<string, any>>({ data: [] });
    const options = ref<any>({ types: [], statuses: [], departments: [], employees: [] });

    const filter = ref({ entries: 10, sort: "", search: "", type: "All", status: "All", department: "All" });
    const entriesPerPage = ref("10");
    const activeParams = ref<Record<string, any>>({});

    const add = ref<SeparationForm>(emptyForm());
    const edit = ref<SeparationForm>(emptyForm());
    const isCreateModalOpen = ref<boolean>(false);
    const isEditModalOpen = ref<boolean>(false);

    // Clearance board
    const isClearanceOpen = ref<boolean>(false);
    const activeSeparation = ref<SeparationItem | null>(null);

    const inputClass =
        "w-full px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-2xs";

    async function getSeparations(params: Record<string, any> = {}) {
        isLoading.value = true;
        try {
            const merged = { ...activeParams.value, ...params, entries: filter.value.entries };
            activeParams.value = merged;
            const res = await api.getSeparations(merged);
            separations.value = res.separations;
            options.value = res.filter;
        } catch (err) {
            console.error("Error fetching separations:", err);
        } finally {
            isLoading.value = false;
        }
    }

    onMounted(() => getSeparations());

    const stats = computed(() => {
        const rows: SeparationItem[] = separations.value?.data ?? [];
        const total = separations.value?.total ?? rows.length;
        return {
            total,
            pending: rows.filter((r) => r.status === "Filed" || r.status === "Approved" || r.status === "For Clearance").length,
            cleared: rows.filter((r) => r.status === "Cleared" || r.status === "Endorsed").length,
            completed: rows.filter((r) => r.status === "Completed").length,
        };
    });



    async function changePage(page: number) {
        await getSeparations({ page });
    }

    const applyFilter = async (value: any, type: string) => {
        (filter.value as any)[type] = value;
        if (type === "entries") filter.value.entries = Number(value);
        await getSeparations({ [type]: value, page: 1 });
    };

    function clearanceProgress(row: SeparationItem) {
        const total = row.clearance?.length ?? 0;
        const done = row.clearance?.filter((c) => c.status !== "Pending").length ?? 0;
        return { done, total };
    }

    // ── Create / Edit ──────────────────────────────────────────────
    function openCreateModal() {
        add.value = emptyForm();
        isCreateModalOpen.value = true;
    }
    function closeCreateModal() {
        isCreateModalOpen.value = false;
    }
    function openEditModal(row: SeparationItem) {
        edit.value = {
            id: row.id,
            idacct: row.empid,
            separation_type: row.separation_type,
            reason: row.reason ?? "",
            filed_date: row.filed_date,
            last_working_day: row.last_working_day,
            effective_date: row.effective_date,
            remarks: row.remarks ?? "",
        };
        isEditModalOpen.value = true;
    }
    function closeEditModal() {
        isEditModalOpen.value = false;
    }

    const notify = (detail: string) => toast.success(detail);

    const fileSeparation = async () => {
        try {
            await api.createSeparation(add.value);
            closeCreateModal();
            await getSeparations();
            notify("Separation filed successfully.");
        } catch (err) {
            console.error("Error filing separation:", err);
        }
    };

    const updateSeparation = async () => {
        try {
            if (!edit.value.id) return;
            await api.updateSeparation(edit.value.id, edit.value);
            closeEditModal();
            await getSeparations();
            notify("Separation updated successfully.");
        } catch (err) {
            console.error("Error updating separation:", err);
        }
    };

    const cancelSeparation = async (row: SeparationItem) => {
        const result = await Swal.fire({
            title: "Cancel separation?",
            text: `This will reverse the separation for ${row.fullname}.`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#e11d48",
            cancelButtonColor: "#64748b",
            confirmButtonText: "Yes, cancel it",
            cancelButtonText: "Keep",
        });
        if (result.isConfirmed) {
            await api.deleteSeparation(row.id);
            await getSeparations();
            notify("Separation cancelled.");
        }
    };

    const approveSeparation = async (row: SeparationItem) => {
        const result = await Swal.fire({
            title: "Approve separation?",
            html: `Approving sets <b>${row.fullname}</b> as separated (effective ${row.effective_date}) and starts clearance.`,
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#059669",
            cancelButtonColor: "#64748b",
            confirmButtonText: "Approve",
            cancelButtonText: "Cancel",
        });
        if (result.isConfirmed) {
            await api.approveSeparation(row.id);
            await getSeparations();
            notify(`${row.fullname}'s separation approved.`);
        }
    };

    // ── Clearance board ────────────────────────────────────────────
    function openClearance(row: SeparationItem) {
        activeSeparation.value = JSON.parse(JSON.stringify(row));
        isClearanceOpen.value = true;
    }
    function closeClearance() {
        isClearanceOpen.value = false;
        activeSeparation.value = null;
    }
    const signClearance = async (area: string, payload: Record<string, any>) => {
        try {
            if (!activeSeparation.value) return;
            await api.signClearance(activeSeparation.value.id, area, payload);
            // reflect locally for immediate feedback (cleared_by comes from the payload;
            // the resolved HR encoder + progress refresh on the next fetch)
            const item = activeSeparation.value.clearance.find((c) => c.area === area);
            if (item) Object.assign(item, payload, { signed_date: new Date().toISOString().slice(0, 10) });
            notify(`${area} clearance updated.`);
            await getSeparations(); // refresh the table's clearance progress
        } catch (err) {
            console.error("Error signing clearance:", err);
        }
    };

    return {
        isLoading,
        separations,
        options,
        filter,
        entriesPerPage,
        add,
        edit,
        inputClass,
        stats,
        isCreateModalOpen,
        isEditModalOpen,
        isClearanceOpen,
        activeSeparation,
        getSeparations,
        changePage,
        applyFilter,
        clearanceProgress,
        openCreateModal,
        closeCreateModal,
        openEditModal,
        closeEditModal,
        fileSeparation,
        updateSeparation,
        cancelSeparation,
        approveSeparation,
        openClearance,
        closeClearance,
        signClearance,
    };
}
