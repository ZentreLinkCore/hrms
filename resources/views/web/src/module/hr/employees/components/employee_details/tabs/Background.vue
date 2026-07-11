<template>
    <div class="space-y-6">
        <!-- Work History -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100 dark:border-slate-700/50">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                        <i class="fa fa-building text-indigo-600 dark:text-indigo-400"></i>
                    </div>
                    Work History
                </h2>
                <button @click="openEmploymentModal('new')"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors shadow-sm">
                    <i class="far fa-plus w-4 h-4"></i>
                    <span class="hidden lg:inline">Add Work</span>
                </button>
            </div>

            <!-- Loading Skeleton -->
            <div v-if="isLoading || processing" class="space-y-4">
                <div v-for="i in 2" :key="'skel-work-'+i" class="relative flex gap-4 animate-pulse">
                    <div class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-700 flex-shrink-0"></div>
                    <div class="flex-1 space-y-2 py-1">
                        <div class="h-4 w-40 bg-slate-200 dark:bg-slate-700 rounded"></div>
                        <div class="h-3 w-28 bg-slate-100 dark:bg-slate-800 rounded"></div>
                    </div>
                </div>
            </div>

            <!-- Empty state -->
            <div v-else-if="!workHistoryData.length" class="flex flex-col items-center justify-center py-10 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center mb-3 text-slate-400">
                    <i class="fa fa-inbox text-2xl"></i>
                </div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest italic">No work history recorded</p>
            </div>

            <!-- Timeline -->
            <div v-else class="relative">
                <div class="absolute left-5 top-0 bottom-0 w-px bg-slate-200 dark:bg-slate-700"></div>
                <div class="space-y-6">
                    <div v-for="(job, index) in workHistoryData" :key="'work'+index" class="relative flex gap-4 group">
                        <div class="relative z-10 w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center transition-all group-hover:scale-110" :class="index === 0 ? 'bg-indigo-100 dark:bg-indigo-900/40' : 'bg-slate-100 dark:bg-slate-700'">
                            <i class="fa fa-briefcase transition-colors" :class="index === 0 ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-400 dark:text-slate-500'"></i>
                        </div>
                        <div class="flex-1 pb-2 border border-transparent rounded-xl px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/40 hover:border-slate-100 dark:hover:border-slate-700 transition-all">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1">
                                <div class="flex-1">
                                    <p class="text-sm font-black text-slate-900 dark:text-white">{{ job.position || '—' }}</p>
                                    <p class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-tight">{{ job.company || '—' }}</p>
                                    <p v-if="job.address" class="text-[10px] text-slate-400 mt-0.5">{{ job.address }}</p>
                                </div>
                                <div class="flex items-center gap-2 self-start">
                                    <span class="inline-flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-full whitespace-nowrap border border-slate-200 dark:border-slate-700 uppercase italic tracking-tighter shadow-sm">
                                        <i class="fa fa-calendar-alt"></i>
                                        {{ job.from || '?' }} — {{ job.to || 'Present' }}
                                    </span>
                                    <div class="flex items-center gap-0.5 action-menu-container relative">
                                        <button @click.stop="toggleWorkActionMenu(index)"
                                            class="opacity-100 lg:opacity-0 lg:group-hover:opacity-100 w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-all duration-200">
                                            <i class="fa fa-ellipsis-v text-xs"></i>
                                        </button>
                                        <div v-if="activeWorkActionMenu === index"
                                            class="absolute right-0 top-full mt-1 w-32 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-1.5 z-50 animate-in fade-in zoom-in duration-200 origin-top-right">
                                            <button @click="openEmploymentModal(index)"
                                                class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-indigo-600 flex items-center gap-2 transition-colors">
                                                <i class="fa fa-pencil-alt text-[9px]"></i>
                                                Update
                                            </button>
                                            <div class="h-px bg-slate-50 dark:bg-slate-700 my-1 mx-2"></div>
                                            <button @click="deleteWorkHistory(index)"
                                                class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 flex items-center gap-2 transition-colors">
                                                <i class="fa fa-trash-alt text-[9px]"></i>
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination: Work History -->
            <div v-if="workHistoryPagination?.last_page > 1" class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-slate-700/50 mt-4">
                <p class="text-xs text-slate-500">
                    Showing {{ workHistoryPagination.from }} to {{ workHistoryPagination.to }} of {{ workHistoryPagination.total }}
                </p>
                <div class="flex gap-2">
                    <button @click="goToPage('employment', workHistoryPagination.current_page - 1)"
                        :disabled="workHistoryPagination.current_page === 1"
                        class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 disabled:opacity-50 disabled:pointer-events-none transition-colors">
                        Previous
                    </button>
                    <button @click="goToPage('employment', workHistoryPagination.current_page + 1)"
                        :disabled="workHistoryPagination.current_page === workHistoryPagination.last_page"
                        class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 disabled:opacity-50 disabled:pointer-events-none transition-colors">
                        Next
                    </button>
                </div>
            </div>
        </div>

        <!-- Educational Background -->
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100 dark:border-slate-700/50">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                        <i class="fa fa-graduation-cap text-emerald-600 dark:text-emerald-400"></i>
                    </div>
                    Educational Background
                </h2>
                <button @click="openEducationModal('new')"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-sm font-medium text-white bg-cyan-600 hover:bg-cyan-700 rounded-xl transition-colors shadow-sm">
                    <i class="far fa-plus w-4 h-4"></i>
                    <span class="hidden lg:inline">Add Education</span>
                </button>
            </div>

            <!-- Loading Skeleton -->
            <div v-if="isLoading || processing" class="space-y-4">
                <div v-for="i in 2" :key="'skel-edu-'+i" class="relative flex gap-4 animate-pulse">
                    <div class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-700 flex-shrink-0"></div>
                    <div class="flex-1 space-y-2 py-1">
                        <div class="h-4 w-36 bg-slate-200 dark:bg-slate-700 rounded"></div>
                        <div class="h-3 w-48 bg-slate-100 dark:bg-slate-800 rounded"></div>
                    </div>
                </div>
            </div>

            <!-- Empty state -->
            <div v-else-if="!educationData.length" class="flex flex-col items-center justify-center py-10 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center mb-3 text-slate-400">
                    <i class="fa fa-graduation-cap text-2xl"></i>
                </div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest italic">No educational background recorded</p>
            </div>

            <!-- Timeline -->
            <div v-else class="relative">
                <div class="absolute left-5 top-0 bottom-0 w-px bg-slate-200 dark:bg-slate-700"></div>
                <div class="space-y-6">
                    <div v-for="(edu, index) in educationData" :key="'edu'+index" class="relative flex gap-4 group">
                        <div class="relative z-10 w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center transition-all group-hover:scale-110" :class="index === 0 ? 'bg-emerald-100 dark:bg-emerald-900/40' : 'bg-slate-100 dark:bg-slate-700'">
                            <i class="fa fa-graduation-cap transition-colors" :class="index === 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 dark:text-slate-500'"></i>
                        </div>
                        <div class="flex-1 pb-2 border border-transparent rounded-xl px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/40 hover:border-slate-100 dark:hover:border-slate-700 transition-all">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1">
                                <div class="flex-1">
                                    <p class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ edu.lvl || '—' }}</p>
                                    <p class="text-xs font-bold text-emerald-600 dark:text-emerald-400 uppercase">{{ edu.school || '—' }}</p>
                                </div>
                                <div class="flex items-center gap-2 self-start">
                                    <span class="inline-flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-full whitespace-nowrap border border-slate-200 dark:border-slate-700 uppercase italic tracking-tighter shadow-sm">
                                        <i class="fa fa-calendar-alt"></i>
                                        {{ edu.from || '?' }} — {{ edu.to || '?' }}
                                    </span>
                                    <div class="flex items-center gap-0.5 action-menu-container relative">
                                        <button @click.stop="toggleEduActionMenu(index)"
                                            class="opacity-100 lg:opacity-0 lg:group-hover:opacity-100 w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition-all duration-200">
                                            <i class="fa fa-ellipsis-v text-xs"></i>
                                        </button>
                                        <div v-if="activeEduActionMenu === index"
                                            class="absolute right-0 top-full mt-1 w-32 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-1.5 z-50 animate-in fade-in zoom-in duration-200 origin-top-right">
                                            <button @click="openEducationModal(index)"
                                                class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-emerald-600 flex items-center gap-2 transition-colors">
                                                <i class="fa fa-pencil-alt text-[9px]"></i>
                                                Update
                                            </button>
                                            <div class="h-px bg-slate-50 dark:bg-slate-700 my-1 mx-2"></div>
                                            <button @click="deleteEducation(index)"
                                                class="w-full px-3 py-1.5 text-left text-[11px] font-bold text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 flex items-center gap-2 transition-colors">
                                                <i class="fa fa-trash-alt text-[9px]"></i>
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination: Education -->
            <div v-if="educationPagination?.last_page > 1" class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-slate-700/50 mt-4">
                <p class="text-xs text-slate-500">
                    Showing {{ educationPagination.from }} to {{ educationPagination.to }} of {{ educationPagination.total }}
                </p>
                <div class="flex gap-2">
                    <button @click="goToPage('education', educationPagination.current_page - 1)"
                        :disabled="educationPagination.current_page === 1"
                        class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 disabled:opacity-50 disabled:pointer-events-none transition-colors">
                        Previous
                    </button>
                    <button @click="goToPage('education', educationPagination.current_page + 1)"
                        :disabled="educationPagination.current_page === educationPagination.last_page"
                        class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 disabled:opacity-50 disabled:pointer-events-none transition-colors">
                        Next
                    </button>
                </div>
            </div>
        </div>

        <!-- Modals -->
        <EmploymentModal 
            v-if="showEmploymentModal"
            v-model:show="showEmploymentModal"
            :editing-index="editingWorkIndex"
            :temp-data="tempWork"
            :is-processing="processing"
            @save="saveWorkHistory"
        />

        <EducationalModal 
            v-if="showEducationalModal"
            v-model:show="showEducationalModal"
            :editing-index="editingEduIndex"
            :temp-data="tempEducation"
            :is-processing="processing"
            @save="saveEducation"
        />
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, toRefs } from 'vue';
import EmploymentModal from "../modals/EmploymentModal.vue";
import EducationalModal from "../modals/EducationalModal.vue";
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
    changePage,
    isProcessing: processing,
    showEducationalModal,
    showEmploymentModal
} = useEmployeesDetails();

// ── Work History ──────────────────────────────────────────────────────────
const activeWorkActionMenu = ref(null);
const tempWork = ref(null);
const editingWorkIndex = ref(null);

const workHistoryData = computed(() => data.value?.background?.experience?.data || []);
const workHistoryPagination = computed(() => data.value?.background?.experience || null);

const toggleWorkActionMenu = (index) => {
    activeWorkActionMenu.value = activeWorkActionMenu.value === index ? null : index;
};

const openEmploymentModal = (index) => {
    editingWorkIndex.value = index;
    if (index === 'new') {
        tempWork.value = { company: '', position: '', address: '', from: '', to: '' };
    } else {
        const job = workHistoryData.value?.[index];
        tempWork.value = { ...job };
    }
    showEmploymentModal.value = true;
    activeWorkActionMenu.value = null;
};

const closeEmploymentModal = () => {
    showEmploymentModal.value = false;
    tempWork.value = null;
    editingWorkIndex.value = null;
};

const saveWorkHistory = async (value) => {
    const prevIndex = editingWorkIndex.value;
    
    if (prevIndex === 'new') {
        const res = await handleSubmitTableRow('employment', value, data.value?.employee?.id);
        if (res) data.value.background.experience = res;
    } else if (prevIndex !== null) {
        const res = await handleUpdateTableRow('employment', value, data.value?.employee?.id);
        if (res) data.value.background.experience = res;
    }
    
    closeEmploymentModal();
};

const deleteWorkHistory = async (index) => {
    const job = workHistoryData.value?.[index];
    if (!job) return;
    const res = await handleDeleteTableRow('employment', job.id, data.value?.employee?.id, job.company || 'Work Experience');
    if (res) {
        data.value.background.experience = res;
    }
    activeWorkActionMenu.value = null;
};

// ── Educational Background ───────────────────────────────────────────────
const activeEduActionMenu = ref(null);
const tempEducation = ref(null);
const editingEduIndex = ref(null);

const educationData = computed(() => data.value?.background?.education?.data || []);
const educationPagination = computed(() => data.value?.background?.education || null);

const toggleEduActionMenu = (index) => {
    activeEduActionMenu.value = activeEduActionMenu.value === index ? null : index;
};

const openEducationModal = (index) => {
    editingEduIndex.value = index;
    if (index === 'new') {
        tempEducation.value = { school: '', lvl: '', from: '', to: '' };
    } else {
        const edu = educationData.value?.[index];
        tempEducation.value = { ...edu };
    }
    showEducationalModal.value = true;
    activeEduActionMenu.value = null;
};

const closeEducationModal = () => {
    showEducationalModal.value = false;
    tempEducation.value = null;
    editingEduIndex.value = null;
};

const saveEducation = async (value) => {
    const prevIndex = editingEduIndex.value;
    
    if (prevIndex === 'new') {
        const res = await handleSubmitTableRow('education', value, data.value?.employee?.id);
        if (res) data.value.background.education = res;
    } else if (prevIndex !== null) {
        const res = await handleUpdateTableRow('education', value, data.value?.employee?.id);
        if (res) data.value.background.education = res;
    }
    
    closeEducationModal();
};

const deleteEducation = async (index) => {
    const edu = educationData.value?.[index];
    if (!edu) return;
    const res = await handleDeleteTableRow('education', edu.id, data.value?.employee?.id, edu.school || 'Education Record');
    if (res) {
        data.value.background.education = res;
    }
    activeEduActionMenu.value = null;
};

// ── Pagination ───────────────────────────────────────────────────────────
const goToPage = async (type, page) => {
    try {
        const response = await changePage(page, type, data.value?.employee?.id);
        if (type === 'employment') {
            data.value.background.experience = response;
        } else if (type === 'education') {
            data.value.background.education = response;
        }
    } catch (err) {
        console.error("Pagination error:", err);
    }
};

// ── Click outside to close action menus ──────────────────────────────────
const handleClickOutside = (event) => {
    if (!event.target.closest('.action-menu-container')) {
        activeWorkActionMenu.value = null;
        activeEduActionMenu.value = null;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>
