<template>
    <div class="space-y-6">
        <!-- Work History -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100 dark:border-slate-700/60">
                <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                        <i class="mdi mdi-office-building text-lg"></i>
                    </div>
                    Work History
                </h2>
                <button
                    type="button"
                    @click="openEmploymentModal('new')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-all shadow-sm active:scale-95 cursor-pointer"
                >
                    <i class="mdi mdi-plus text-sm"></i>
                    Add Experience
                </button>
            </div>

            <!-- Loading Skeleton -->
            <div v-if="isLoading || processing" class="space-y-4">
                <div v-for="i in 2" :key="'skel-work-' + i" class="relative flex gap-4 animate-pulse">
                    <div class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-700 flex-shrink-0"></div>
                    <div class="flex-1 space-y-2 py-1">
                        <div class="h-4 w-40 bg-slate-200 dark:bg-slate-700 rounded"></div>
                        <div class="h-3 w-28 bg-slate-100 dark:bg-slate-800 rounded"></div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else-if="!workHistoryData.length" class="py-6">
                <EmptyState
                    icon="mdi mdi-briefcase-outline"
                    title="No Work History"
                    description="No previous employment or work history records have been added yet."
                />
            </div>

            <!-- Timeline -->
            <div v-else class="relative">
                <div class="absolute left-5 top-0 bottom-0 w-px bg-slate-200 dark:bg-slate-700"></div>
                <div class="space-y-5">
                    <div
                        v-for="(job, index) in workHistoryData"
                        :key="'work' + index"
                        class="relative flex gap-4 group"
                    >
                        <div
                            class="relative z-10 w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center transition-all group-hover:scale-105"
                            :class="index === 0 ? 'bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400' : 'bg-slate-100 dark:bg-slate-700 text-slate-400'"
                        >
                            <i class="mdi mdi-briefcase-check text-lg"></i>
                        </div>
                        <div class="flex-1 pb-2 border border-slate-100 dark:border-slate-700/60 rounded-xl px-4 py-3 bg-slate-50/50 dark:bg-slate-700/20 hover:bg-slate-50 dark:hover:bg-slate-700/40 transition-all">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                                <div class="flex-1">
                                    <p class="text-xs font-bold text-slate-900 dark:text-white">{{ job.position || '—' }}</p>
                                    <p class="text-[11px] font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-tight">{{ job.company || '—' }}</p>
                                    <p v-if="job.address" class="text-[10px] text-slate-400 mt-0.5">{{ job.address }}</p>
                                </div>
                                <div class="flex items-center gap-2 self-start">
                                    <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800 px-2.5 py-1 rounded-full whitespace-nowrap border border-slate-200 dark:border-slate-700 shadow-2xs">
                                        <i class="mdi mdi-calendar-range text-xs"></i>
                                        {{ job.from || '?' }} — {{ job.to || 'Present' }}
                                    </span>
                                    <div class="flex items-center gap-0.5 action-menu-container relative">
                                        <button
                                            type="button"
                                            @click.stop="toggleWorkActionMenu(index)"
                                            class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
                                        >
                                            <i class="mdi mdi-dots-vertical text-base"></i>
                                        </button>
                                        <div
                                            v-if="activeWorkActionMenu === index"
                                            class="absolute right-0 top-full mt-1 w-32 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-1.5 z-50 animate-in fade-in zoom-in duration-150 origin-top-right"
                                        >
                                            <button
                                                type="button"
                                                @click="openEmploymentModal(index)"
                                                class="w-full px-3 py-1.5 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-emerald-600 flex items-center gap-2 transition-colors cursor-pointer"
                                            >
                                                <i class="mdi mdi-pencil text-xs"></i>
                                                Update
                                            </button>
                                            <div class="h-px bg-slate-100 dark:bg-slate-700 my-1 mx-2"></div>
                                            <button
                                                type="button"
                                                @click="deleteWorkHistory(index)"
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
                    </div>
                </div>
            </div>

            <!-- Pagination: Work History -->
            <div v-if="workHistoryPagination && workHistoryPagination.last_page > 1" class="pt-4 border-t border-slate-100 dark:border-slate-700/60 mt-4">
                <Pagination
                    :data="workHistoryPagination"
                    :current-page="workHistoryPagination.current_page || 1"
                    :total-pages="workHistoryPagination.last_page || 1"
                    @page-changed="(p) => goToPage('employment', p)"
                />
            </div>
        </div>

        <!-- Educational Background -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100 dark:border-slate-700/60">
                <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-teal-500/10 dark:bg-teal-500/20 flex items-center justify-center text-teal-600 dark:text-teal-400">
                        <i class="mdi mdi-school text-lg"></i>
                    </div>
                    Educational Background
                </h2>
                <button
                    type="button"
                    @click="openEducationModal('new')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-all shadow-sm active:scale-95 cursor-pointer"
                >
                    <i class="mdi mdi-plus text-sm"></i>
                    Add Education
                </button>
            </div>

            <!-- Loading Skeleton -->
            <div v-if="isLoading || processing" class="space-y-4">
                <div v-for="i in 2" :key="'skel-edu-' + i" class="relative flex gap-4 animate-pulse">
                    <div class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-700 flex-shrink-0"></div>
                    <div class="flex-1 space-y-2 py-1">
                        <div class="h-4 w-36 bg-slate-200 dark:bg-slate-700 rounded"></div>
                        <div class="h-3 w-48 bg-slate-100 dark:bg-slate-800 rounded"></div>
                    </div>
                </div>
            </div>

            <!-- Empty state -->
            <div v-else-if="!educationData.length" class="py-6">
                <EmptyState
                    icon="mdi mdi-school-outline"
                    title="No Education Records"
                    description="No academic background or degree certificates have been recorded yet."
                />
            </div>

            <!-- Timeline -->
            <div v-else class="relative">
                <div class="absolute left-5 top-0 bottom-0 w-px bg-slate-200 dark:bg-slate-700"></div>
                <div class="space-y-5">
                    <div
                        v-for="(edu, index) in educationData"
                        :key="'edu' + index"
                        class="relative flex gap-4 group"
                    >
                        <div
                            class="relative z-10 w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center transition-all group-hover:scale-105"
                            :class="index === 0 ? 'bg-teal-500/10 dark:bg-teal-500/20 text-teal-600 dark:text-teal-400' : 'bg-slate-100 dark:bg-slate-700 text-slate-400'"
                        >
                            <i class="mdi mdi-certificate-outline text-lg"></i>
                        </div>
                        <div class="flex-1 pb-2 border border-slate-100 dark:border-slate-700/60 rounded-xl px-4 py-3 bg-slate-50/50 dark:bg-slate-700/20 hover:bg-slate-50 dark:hover:bg-slate-700/40 transition-all">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                                <div class="flex-1">
                                    <p class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-tight">{{ edu.lvl || '—' }}</p>
                                    <p class="text-[11px] font-bold text-teal-600 dark:text-teal-400 uppercase">{{ edu.school || '—' }}</p>
                                </div>
                                <div class="flex items-center gap-2 self-start">
                                    <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800 px-2.5 py-1 rounded-full whitespace-nowrap border border-slate-200 dark:border-slate-700 shadow-2xs">
                                        <i class="mdi mdi-calendar-range text-xs"></i>
                                        {{ edu.from || '?' }} — {{ edu.to || '?' }}
                                    </span>
                                    <div class="flex items-center gap-0.5 action-menu-container relative">
                                        <button
                                            type="button"
                                            @click.stop="toggleEduActionMenu(index)"
                                            class="w-7 h-7 flex items-center justify-center rounded-lg text-slate-400 hover:text-teal-600 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
                                        >
                                            <i class="mdi mdi-dots-vertical text-base"></i>
                                        </button>
                                        <div
                                            v-if="activeEduActionMenu === index"
                                            class="absolute right-0 top-full mt-1 w-32 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700 py-1.5 z-50 animate-in fade-in zoom-in duration-150 origin-top-right"
                                        >
                                            <button
                                                type="button"
                                                @click="openEducationModal(index)"
                                                class="w-full px-3 py-1.5 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-teal-600 flex items-center gap-2 transition-colors cursor-pointer"
                                            >
                                                <i class="mdi mdi-pencil text-xs"></i>
                                                Update
                                            </button>
                                            <div class="h-px bg-slate-100 dark:bg-slate-700 my-1 mx-2"></div>
                                            <button
                                                type="button"
                                                @click="deleteEducation(index)"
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
                    </div>
                </div>
            </div>

            <!-- Pagination: Education -->
            <div v-if="educationPagination && educationPagination.last_page > 1" class="pt-4 border-t border-slate-100 dark:border-slate-700/60 mt-4">
                <Pagination
                    :data="educationPagination"
                    :current-page="educationPagination.current_page || 1"
                    :total-pages="educationPagination.last_page || 1"
                    @page-changed="(p) => goToPage('education', p)"
                />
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
import { ref, computed, onMounted, onUnmounted, toRefs } from "vue";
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
    if (index === "new") {
        tempWork.value = { company: "", position: "", address: "", from: "", to: "" };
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

    if (prevIndex === "new") {
        const res = await handleSubmitTableRow("employment", value, data.value?.employee?.id);
        if (res) data.value.background.experience = res;
    } else if (prevIndex !== null) {
        const res = await handleUpdateTableRow("employment", value, data.value?.employee?.id);
        if (res) data.value.background.experience = res;
    }

    closeEmploymentModal();
};

const deleteWorkHistory = async (index) => {
    const job = workHistoryData.value?.[index];
    if (!job) return;
    const res = await handleDeleteTableRow("employment", job.id, data.value?.employee?.id, job.company || "Work Experience");
    if (res) {
        data.value.background.experience = res;
    }
    activeWorkActionMenu.value = null;
};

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
    if (index === "new") {
        tempEducation.value = { school: "", lvl: "", from: "", to: "" };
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

    if (prevIndex === "new") {
        const res = await handleSubmitTableRow("education", value, data.value?.employee?.id);
        if (res) data.value.background.education = res;
    } else if (prevIndex !== null) {
        const res = await handleUpdateTableRow("education", value, data.value?.employee?.id);
        if (res) data.value.background.education = res;
    }

    closeEducationModal();
};

const deleteEducation = async (index) => {
    const edu = educationData.value?.[index];
    if (!edu) return;
    const res = await handleDeleteTableRow("education", edu.id, data.value?.employee?.id, edu.school || "Education Record");
    if (res) {
        data.value.background.education = res;
    }
    activeEduActionMenu.value = null;
};

const goToPage = async (type, page) => {
    try {
        const response = await changePage(page, type, data.value?.employee?.id);
        if (type === "employment") {
            data.value.background.experience = response;
        } else if (type === "education") {
            data.value.background.education = response;
        }
    } catch (err) {
        console.error("Pagination error:", err);
    }
};

const handleClickOutside = (event) => {
    if (!event.target.closest(".action-menu-container")) {
        activeWorkActionMenu.value = null;
        activeEduActionMenu.value = null;
    }
};

onMounted(() => {
    document.addEventListener("click", handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener("click", handleClickOutside);
});
</script>
