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
                <button @click="openWorkHistoryModal" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-indigo-600 bg-indigo-50 dark:bg-indigo-900/20 hover:bg-indigo-100 transition-all border border-indigo-100 dark:border-indigo-800/50">
                    <i class="fa fa-pencil-alt"></i>
                    Edit
                </button>
            </div>

            <!-- Empty state -->
            <div v-if="!manualWorkHistory.length" class="flex flex-col items-center justify-center py-10 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center mb-3 text-slate-400">
                    <i class="fa fa-inbox text-2xl"></i>
                </div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest italic">No work history recorded</p>
            </div>

            <!-- Timeline -->
            <div v-else class="relative">
                <div class="absolute left-5 top-0 bottom-0 w-px bg-slate-200 dark:bg-slate-700"></div>
                <div class="space-y-6">
                    <div v-for="(job, index) in manualWorkHistory" :key="'work'+index" class="relative flex gap-4 group">
                        <div class="relative z-10 w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center transition-all group-hover:scale-110" :class="index === 0 ? 'bg-indigo-100 dark:bg-indigo-900/40' : 'bg-slate-100 dark:bg-slate-700'">
                            <i class="fa fa-briefcase transition-colors" :class="index === 0 ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-400 dark:text-slate-500'"></i>
                        </div>
                        <div class="flex-1 pb-2 border border-transparent rounded-xl px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/40 hover:border-slate-100 dark:hover:border-slate-700 transition-all">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1">
                                <div>
                                    <p class="text-sm font-black text-slate-900 dark:text-white">{{ job.position || '—' }}</p>
                                    <p class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-tight">{{ job.company || '—' }}</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-full whitespace-nowrap self-start border border-slate-200 dark:border-slate-700 uppercase italic tracking-tighter shadow-sm">
                                    <i class="fa fa-calendar-alt"></i>
                                    {{ job.from || '?' }} — {{ job.to || 'Present' }}
                                </span>
                            </div>
                        </div>
                    </div>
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
                <button @click="openEducationModal" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-900/20 hover:bg-emerald-100 transition-all border border-emerald-100 dark:border-emerald-800/50">
                    <i class="fa fa-pencil-alt"></i>
                    Edit
                </button>
            </div>

            <!-- Empty state -->
            <div v-if="!manualEducation.length" class="flex flex-col items-center justify-center py-10 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center mb-3 text-slate-400">
                    <i class="fa fa-graduation-cap text-2xl"></i>
                </div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest italic">No educational background recorded</p>
            </div>

            <!-- Timeline -->
            <div v-else class="relative">
                <div class="absolute left-5 top-0 bottom-0 w-px bg-slate-200 dark:bg-slate-700"></div>
                <div class="space-y-6">
                    <div v-for="(edu, index) in manualEducation" :key="'edu'+index" class="relative flex gap-4 group">
                        <div class="relative z-10 w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center transition-all group-hover:scale-110" :class="index === 0 ? 'bg-emerald-100 dark:bg-emerald-900/40' : 'bg-slate-100 dark:bg-slate-700'">
                            <i class="fa fa-graduation-cap transition-colors" :class="index === 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 dark:text-slate-500'"></i>
                        </div>
                        <div class="flex-1 pb-2 border border-transparent rounded-xl px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/40 hover:border-slate-100 dark:hover:border-slate-700 transition-all">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1">
                                <div>
                                    <p class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ edu.lvl || '—' }}</p>
                                    <p class="text-xs font-bold text-emerald-600 dark:text-emerald-400 uppercase">{{ edu.school || '—' }}</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-black text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-full whitespace-nowrap self-start border border-slate-200 dark:border-slate-700 uppercase italic tracking-tighter shadow-sm">
                                    <i class="fa fa-calendar-alt"></i>
                                    {{ edu.from || '?' }} — {{ edu.to || '?' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modals -->
        <EmploymentModal 
            v-model:show="isWorkHistoryModalVisible"
            :temp-work-history="tempWorkHistory"
            @save="saveWorkHistory"
            @add-row="addWorkHistoryRow"
            @remove-row="removeWorkHistoryRow"
        />

        <EducationalModal 
            v-model:show="isEducationModalVisible"
            :temp-education="tempEducation"
            @save="saveEducation"
            @add-row="addEducationRow"
            @remove-row="removeEducationRow"
        />
    </div>
</template>

<script setup>
import { ref, onMounted, toRefs, watch } from 'vue';
import EmploymentModal from "../modals/EmploymentModal.vue";
import EducationalModal from "../modals/EducationalModal.vue";

const props = defineProps({
    data: {
        type: Object,
        required: true
    }
});

const { data } = toRefs(props);

// Work History State
const manualWorkHistory = ref([]);
const tempWorkHistory = ref([]);
const isWorkHistoryModalVisible = ref(false);

const openWorkHistoryModal = () => {
    tempWorkHistory.value = manualWorkHistory.value.map(w => ({ ...w }));
    isWorkHistoryModalVisible.value = true;
};

const addWorkHistoryRow = () => {
    tempWorkHistory.value.push({ company: '', position: '', from: '', to: '', description: '' });
};

const removeWorkHistoryRow = (index) => {
    tempWorkHistory.value.splice(index, 1);
};

const saveWorkHistory = () => {
    manualWorkHistory.value = tempWorkHistory.value.map(w => ({ ...w }));
    isWorkHistoryModalVisible.value = false;
};

// Educational Background State
const manualEducation = ref([]);
const tempEducation = ref([]);
const isEducationModalVisible = ref(false);

const openEducationModal = () => {
    tempEducation.value = manualEducation.value.map(e => ({ ...e }));
    isEducationModalVisible.value = true;
};

const addEducationRow = () => {
    tempEducation.value.push({ school: '', lvl: '', from: '', to: '' });
};

const removeEducationRow = (index) => {
    tempEducation.value.splice(index, 1);
};

const saveEducation = () => {
    manualEducation.value = tempEducation.value.map(e => ({ ...e }));
    isEducationModalVisible.value = false;
};

// Sync with initial data
watch(() => data.value, (newVal) => {
    if (newVal?.background) {
        if (newVal.background.experience?.data) {
            manualWorkHistory.value = newVal.background.experience.data.map(w => ({ ...w }));
        }
        if (newVal.background.education?.data) {
            manualEducation.value = newVal.background.education.data.map(e => ({ ...e }));
        }
    }
}, { immediate: true, deep: true });
</script>
