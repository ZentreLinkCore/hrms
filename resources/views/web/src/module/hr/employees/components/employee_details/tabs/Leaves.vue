<template>
    <div class="leaves-tab-container space-y-6">
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100 dark:border-slate-700/60">
                <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                        <i class="mdi mdi-calendar-check-outline text-lg"></i>
                    </div>
                    Leaves Entitlement
                </h2>
                <button
                    type="button"
                    @click="openLeaveModal('new')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-all shadow-sm active:scale-95 cursor-pointer"
                >
                    <i class="mdi mdi-plus text-sm"></i>
                    Add Leaves
                </button>
            </div>

            <!-- Loading Skeleton -->
            <div v-if="isLoading || processing" class="space-y-3">
                <div
                    v-for="i in 3"
                    :key="i"
                    class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800 animate-pulse"
                >
                    <div class="flex justify-between items-start mb-3">
                        <div class="h-4 w-28 bg-slate-200 dark:bg-slate-600 rounded"></div>
                        <div class="h-4 w-16 bg-slate-200 dark:bg-slate-600 rounded"></div>
                    </div>
                    <div class="h-2 w-full bg-slate-200 dark:bg-slate-700 rounded-full mb-3"></div>
                </div>
            </div>

            <!-- Leaves List -->
            <div v-else-if="leaveList.length" class="space-y-3">
                <div
                    v-for="(leave, index) in leaveList"
                    :key="index"
                    class="group relative p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800/80 hover:shadow-md hover:border-emerald-500/30 dark:hover:border-emerald-500/30 transition-all"
                >
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex items-center gap-2">
                            <p class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-tight">
                                {{ leave.leavetype || 'Leave' }}
                            </p>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-black bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800/50 uppercase">
                                {{ leave.entitle || 0 }} Days Total
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] font-bold text-slate-400 uppercase">Usage: </span>
                            <span class="text-xs font-mono font-bold text-slate-900 dark:text-white">
                                {{ leave.entitle ? Math.round(((leave.used || 0) / leave.entitle) * 100) : 0 }}%
                            </span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="h-1.5 w-full bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden mb-3">
                        <div
                            class="h-full bg-emerald-500 transition-all duration-700 ease-out rounded-full"
                            :style="{ width: (leave.entitle ? Math.min(100, Math.round(((leave.used || 0) / leave.entitle) * 100)) : 0) + '%' }"
                        ></div>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/50">
                        <div class="flex items-center gap-4 text-xs font-bold">
                            <span class="text-slate-500 dark:text-slate-400">
                                Used: <span class="text-rose-600 dark:text-rose-400">{{ leave.used || 0 }}d</span>
                            </span>
                            <span class="text-slate-500 dark:text-slate-400">
                                Balance: <span class="text-emerald-600 dark:text-emerald-400">{{ leave.balance || 0 }}d</span>
                            </span>
                        </div>

                        <div class="flex items-center gap-1.5 action-menu-container relative">
                            <span
                                v-if="leave.balance <= 2 && leave.balance > 0 && leave.entitle > 2"
                                class="px-2 py-0.5 rounded bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 text-[9px] font-bold uppercase tracking-tight animate-pulse"
                            >
                                Running Low
                            </span>

                            <button
                                type="button"
                                @click.stop="toggleLeaveActionMenu(index)"
                                class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
                            >
                                <i class="mdi mdi-dots-vertical text-base"></i>
                            </button>

                            <!-- Dropdown -->
                            <div
                                v-if="activeLeaveActionMenu === index"
                                class="absolute right-0 top-full mt-1 w-32 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-1.5 z-50 animate-in fade-in zoom-in duration-150 origin-top-right"
                            >
                                <button
                                    type="button"
                                    @click="openLeaveModal(index)"
                                    class="w-full px-3 py-1.5 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-emerald-600 flex items-center gap-2 transition-colors cursor-pointer"
                                >
                                    <i class="mdi mdi-pencil text-xs"></i>
                                    Update
                                </button>
                                <div class="h-px bg-slate-100 dark:bg-slate-700 my-1 mx-2"></div>
                                <button
                                    type="button"
                                    @click="deleteLeave(index)"
                                    class="w-full px-3 py-1.5 text-left text-xs font-semibold text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 flex items-center gap-2 transition-colors cursor-pointer"
                                >
                                    <i class="mdi mdi-trash-can-outline text-xs"></i>
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="py-8">
                <EmptyState
                    icon="mdi mdi-calendar-blank-outline"
                    title="No Leave Entitlements"
                    description="No leave policies have been configured for this employee yet."
                />
            </div>
        </div>

        <LeaveModal
            v-if="showLeaveModal"
            v-model:show="showLeaveModal"
            :editing-leave-index="editingLeaveIndex"
            :temp-leaves="tempLeaves"
            :data="data"
            :is-processing="processing"
            @save="saveLeaves"
        />
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, toRefs } from "vue";
import LeaveModal from "../modals/LeavesModal.vue";
import { useEmployeesDetails } from "../../../composables/useEmployeesDetails";

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    isLoading: {
        type: Boolean,
        default: false
    }
});

const { data } = toRefs(props);

const {
    handleSubmitTableRow,
    handleUpdateTableRow,
    handleDeleteTableRow,
    isProcessing: processing,
    showLeaveModal
} = useEmployeesDetails();

const activeLeaveActionMenu = ref(null);
const tempLeaves = ref(null);
const editingLeaveIndex = ref(null);

const leaveList = computed(() => {
    return data.value?.leaves?.data || [];
});

const toggleLeaveActionMenu = (index) => {
    activeLeaveActionMenu.value = activeLeaveActionMenu.value === index ? null : index;
};

const openLeaveModal = (index) => {
    editingLeaveIndex.value = index;
    if (index === "new") {
        tempLeaves.value = { idleave: null, entitle: 0, used: 0 };
    } else {
        const leave = leaveList.value[index];
        tempLeaves.value = { ...leave };
    }
    showLeaveModal.value = true;
    activeLeaveActionMenu.value = null;
};

const closeLeaveModal = () => {
    showLeaveModal.value = false;
    tempLeaves.value = null;
    editingLeaveIndex.value = null;
};

const saveLeaves = async (value) => {
    const prevIndex = editingLeaveIndex.value;

    if (prevIndex === "new") {
        const res = await handleSubmitTableRow("leaves", value, data.value?.employee?.id);
        if (res) data.value.leaves = res;
    } else if (prevIndex !== null) {
        const res = await handleUpdateTableRow("leaves", value, data.value?.employee?.id);
        if (res) data.value.leaves = res;
    }

    closeLeaveModal();
};

const deleteLeave = async (index) => {
    const leave = leaveList.value[index];
    if (!leave) return;
    const res = await handleDeleteTableRow("leaves", leave.id, data.value?.employee?.id, leave.leavetype || leave.type);
    if (res) {
        data.value.leaves = res;
    }
    activeLeaveActionMenu.value = null;
};

const handleClickOutside = (event) => {
    if (!event.target.closest(".action-menu-container")) {
        activeLeaveActionMenu.value = null;
    }
};

onMounted(() => {
    document.addEventListener("click", handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener("click", handleClickOutside);
});
</script>