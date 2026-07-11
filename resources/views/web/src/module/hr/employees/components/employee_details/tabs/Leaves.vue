<template>
    <div class="leaves-tab-container">
        <div class="space-y-6">
            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100 dark:border-slate-700/50">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <div
                            class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                            <i class="fa fa-calendar-alt text-indigo-600 dark:text-indigo-400"></i>
                        </div>
                        Leaves Entitlement
                    </h2>
                    <button @click="openLeaveModal('new')"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors shadow-sm">
                        <i class="far fa-plus w-4 h-4"></i>
                        <span class="hidden lg:inline">Add Leaves</span>
                    </button>
                </div>

                <div v-if="isLoading || processing" class="space-y-3">
                    <!-- Skeleton Cards -->
                    <div v-for="i in data?.leaves?.data.length" :key="i"
                        class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800 animate-pulse">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-center gap-2">
                                <div class="h-4 w-24 bg-slate-200 dark:bg-slate-600 rounded"></div>
                                <div class="h-4 w-16 bg-slate-100 dark:bg-slate-800 rounded"></div>
                            </div>
                            <div class="h-4 w-12 bg-slate-100 dark:bg-slate-800 rounded"></div>
                        </div>
                        <div class="h-1.5 w-full bg-slate-200 dark:bg-slate-700 rounded-full mb-3"></div>
                        <div class="flex items-center gap-4 pt-2 border-t border-slate-100 dark:border-slate-700/50">
                            <div class="h-3 w-20 bg-slate-100 dark:bg-slate-800 rounded"></div>
                            <div class="h-3 w-20 bg-slate-100 dark:bg-slate-800 rounded"></div>
                        </div>
                    </div>
                </div>
                <div v-else class="space-y-3">
                    <div v-for="(leave, index) in data?.leaves?.data || []" :key="index"
                        class="group relative p-4 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-800 hover:shadow-md hover:border-indigo-200 dark:hover:border-indigo-800/50 transition-all">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-tight">{{
                                    leave.leavetype }}</p>
                                <span
                                    class="px-2 py-0.5 rounded text-[10px] font-black bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 border border-indigo-100/50 uppercase italic tracking-tighter">
                                    {{ leave.entitle }} Days Total
                                </span>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center gap-0.5">
                                    <span class="text-[9px] font-bold text-slate-400 uppercase">Usage</span>
                                    <p class="text-xs font-black text-slate-900 dark:text-white font-mono">
                                        {{ Math.round((leave.used / leave.entitle) * 100) }}%
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="h-1.5 w-full bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden mb-3">
                            <div class="h-full bg-indigo-500 transition-all duration-1000 ease-out shadow-[0_0_8px_rgba(99,102,241,0.5)]"
                                :style="{ width: (leave.used / leave.entitle) * 100 + '%' }"></div>
                        </div>

                        <div
                            class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/50">
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-1.5">
                                    <div class="w-1.5 h-1.5 rounded-full bg-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.4)]">
                                    </div>
                                    <span
                                        class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide">
                                        Used: <span class="text-rose-600 dark:text-rose-400 font-black italic">{{ leave.used
                                            }}d</span>
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <div
                                        class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.4)]">
                                    </div>
                                    <span
                                        class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide">
                                        Balance: <span class="text-emerald-600 dark:text-emerald-400 font-black italic">{{
                                            leave.balance }}d</span>
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 action-menu-container relative">
                                <span v-if="leave.balance <= 2 && leave.balance > 0 && leave.entitle > 2"
                                    class="px-2 py-0.5 rounded bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 text-[9px] font-black uppercase italic tracking-tighter animate-pulse">Running
                                    Low</span>

                                <!-- Action Menu Trigger -->
                                <button @click.stop="toggleLeaveActionMenu(index)"
                                    class="opacity-100 lg:opacity-0 lg:group-hover:opacity-100 w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-all duration-200 translate-y-0 lg:translate-y-1 lg:group-hover:translate-y-0">
                                    <i class="fa fa-ellipsis-v text-xs"></i>
                                </button>

                                <!-- Dropdown Menu -->
                                <div v-if="activeLeaveActionMenu === index"
                                    class="absolute right-0 top-full mt-1 w-32 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-1.5 z-50 animate-in fade-in zoom-in duration-200 origin-top-right">
                                    <button @click="openLeaveModal(index)"
                                        class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-indigo-600 flex items-center gap-2 transition-colors">
                                        <i class="fa fa-pencil-alt text-[9px]"></i>
                                        Update
                                    </button>
                                    <div class="h-px bg-slate-50 dark:bg-slate-700 my-1 mx-2"></div>
                                    <button @click="deleteLeave(index)"
                                        class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 flex items-center gap-2 transition-colors">
                                        <i class="fa fa-trash-alt text-[9px]"></i>
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="!data?.leaves?.data?.length"
                        class="py-12 text-center border-2 border-dashed border-slate-100 dark:border-slate-800 rounded-2xl">
                        <p class="text-xs font-medium text-slate-400">No leave entitlements added yet.</p>
                    </div>
                </div>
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
import { ref, onMounted, onUnmounted, toRefs } from 'vue';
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
const emit = defineEmits(['delete-leave']);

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

const toggleLeaveActionMenu = (index) => {
    activeLeaveActionMenu.value = activeLeaveActionMenu.value === index ? null : index;
};

const openLeaveModal = (index) => {
    editingLeaveIndex.value = index;
    if (index === 'new') {
        tempLeaves.value = { idleave: null, entitle: 0, used: 0 };
    } else {
        const leave = data.value?.leaves?.data?.[index];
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
    
    if (prevIndex === 'new') {
        const res = await handleSubmitTableRow('leaves', value, data.value?.employee?.id);
        if (res) data.value.leaves = res;
    } else if (prevIndex !== null) {
        const res = await handleUpdateTableRow('leaves', value, data.value?.employee?.id);
        if (res) data.value.leaves = res;
    }
    
    closeLeaveModal();
};

const deleteLeave = async (index) => {
    const leave = data.value?.leaves?.data?.[index];
    if (!leave) return;
    const res = await handleDeleteTableRow('leaves', leave.id, data.value?.employee?.id, leave.leavetype || leave.type);
    if (res) {
        data.value.leaves = res;
    }
    activeLeaveActionMenu.value = null;
};

// Close menu when clicking outside
const handleClickOutside = (event) => {
    if (!event.target.closest('.action-menu-container')) {
        activeLeaveActionMenu.value = null;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>