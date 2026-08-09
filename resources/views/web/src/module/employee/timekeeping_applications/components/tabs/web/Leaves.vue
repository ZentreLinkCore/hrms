<!-- FORM VIEW (+ Leave Credit Selector) — List & Detail handled by shared components -->
<template>
    <!-- ── LEAVE CREDIT SELECTOR ─────────────────── -->
    <div v-if="availableLeaves" class="flex flex-col h-full">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-700/60 shrink-0 bg-white dark:bg-slate-800 sticky top-0 z-10">
            <button @click="$emit('back-to-list', 'leave')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
                <i class="mdi mdi-arrow-left text-sm leading-none"></i>Back
            </button>
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500 dark:text-slate-400">{{ leavesCredit.from }}–{{ leavesCredit.to }} of {{ leavesCredit.total }}</span>
                <button @click="$emit('page-changed', (leavesCredit.current_page - 1))" :disabled="leavesCredit.current_page === 1"
                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed transition-all text-xs">
                    <i class="mdi mdi-chevron-left leading-none"></i>
                </button>
                <button @click="$emit('page-changed', (leavesCredit.current_page + 1))" :disabled="leavesCredit.last_page === leavesCredit.current_page"
                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed transition-all text-xs">
                    <i class="mdi mdi-chevron-right leading-none"></i>
                </button>
            </div>
        </div>
        <!-- Hint bar -->
        <div class="px-4 py-2 bg-amber-50 dark:bg-amber-900/20 border-b border-amber-100 dark:border-amber-800/30 shrink-0">
            <p class="text-xs text-amber-700 dark:text-amber-300 font-semibold flex items-center gap-1.5">
                <i class="mdi mdi-information-outline text-sm shrink-0"></i>
                Select a leave type to continue with your application.
            </p>
        </div>
        <div class="flex-1 overflow-y-auto scrollbar">
            <!-- Leave credit skeleton -->
            <div v-if="isLoading" class="divide-y divide-slate-50 dark:divide-slate-700/40 animate-pulse">
                <div v-for="n in 4" :key="n" class="flex items-center justify-between gap-4 px-4 py-4">
                    <div class="space-y-2 flex-1"><div class="h-4 bg-slate-200 dark:bg-slate-700 rounded-lg w-36"></div><div class="h-3 bg-slate-100 dark:bg-slate-800 rounded-lg w-48"></div></div>
                    <div class="space-y-1 text-right"><div class="h-7 bg-slate-200 dark:bg-slate-700 rounded-lg w-8 ml-auto"></div><div class="h-2.5 bg-slate-100 dark:bg-slate-800 rounded-lg w-14 ml-auto"></div></div>
                </div>
            </div>
            <div v-else class="divide-y divide-slate-50 dark:divide-slate-700/40">
                <button v-for="(leave, i) in leavesCredit.data" :key="i"
                    @click="$emit('leave-selected', leave)"
                    class="w-full flex items-center justify-between gap-4 px-4 py-4 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors text-left group">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate">{{ leave.leavetype }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Pending: <strong class="text-amber-600 dark:text-amber-400">{{ leave.pending }}</strong>
                            &nbsp;·&nbsp; Used: <strong class="text-rose-600 dark:text-rose-400">{{ leave.used }}</strong>
                        </p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <div class="text-right">
                            <p class="text-2xl font-black leading-none"
                                :class="leave.balance > 0 ? 'text-teal-600 dark:text-teal-400' : 'text-slate-300 dark:text-slate-600'">
                                {{ leave.balance }}
                            </p>
                            <p class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider">days left</p>
                        </div>
                        <i class="mdi mdi-chevron-right text-slate-300 dark:text-slate-600 text-base leading-none opacity-0 group-hover:opacity-100 transition-opacity"></i>
                    </div>
                </button>
            </div>

            <!-- Without Pay Option -->
            <div class="p-4 border-t border-slate-100 dark:border-slate-800/60 sticky bottom-0 bg-white dark:bg-slate-800 z-10">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 p-3.5 bg-amber-500/10 border border-amber-500/20 rounded-xl">
                    <div class="min-w-0">
                        <h4 class="text-xs font-bold text-amber-800 dark:text-amber-400 uppercase tracking-wider mb-0.5">Leave Without Pay</h4>
                        <p class="text-[10px] text-amber-700/80 dark:text-amber-500/80 font-medium">Apply for unpaid leave if you have no leave credits available.</p>
                    </div>
                    <button @click="$emit('leave-selected', { idleave: 3, leavetype: 'Leave Without Pay', balance: 999, color: '#525050' })"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg shadow-sm transition-all active:scale-95 shrink-0">
                        <i class="mdi mdi-hand-pointing-right text-base leading-none"></i>
                        Apply LWOP
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ── FORM VIEW ───────────────────────────────── -->
    <div v-else class="flex flex-col h-full">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-700/60 shrink-0 bg-white dark:bg-slate-800 sticky top-0 z-10">
            <button @click="onBack"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
                <i class="mdi mdi-arrow-left text-sm leading-none"></i>Back
            </button>
            <div class="flex items-center gap-2.5">
                <!-- Leave type badge -->
                <span v-if="leaveInfo.title"
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold text-white shadow-sm"
                    :style="{ backgroundColor: leaveInfo.color || '#d97706' }">
                    <i class="mdi mdi-calendar-minus text-sm leading-none"></i>
                    {{ leaveInfo.title }}
                </span>
                <button @click="submitApplication" :disabled="isSubmitDisabled"
                    class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-semibold rounded-xl transition-all"
                    :class="isSubmitDisabled ? 'bg-slate-100 dark:bg-slate-700 text-slate-400 cursor-not-allowed' : 'bg-amber-600 hover:bg-amber-700 text-white shadow-sm shadow-amber-500/20 active:scale-95'">
                    <i class="mdi mdi-send text-sm leading-none"></i>Submit
                </button>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto scrollbar p-5 relative">
            <FormSkeleton v-if="isLoading" />
            <div v-else class="space-y-5">
                <!-- Date range -->
                <div>
                    <h4 class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-widest mb-3 flex items-center gap-2">
                        <i class="mdi mdi-calendar-range text-amber-500"></i>Date Range
                    </h4>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">From</label>
                            <v-date-picker v-model:value="selectedDate.startDate" format="YYYY-MM-DD" valueType="format"
                                placeholder="Select date" :disabled-date="disableDate" inputClass="tk-date-input" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">To</label>
                            <v-date-picker v-model:value="selectedDate.endDate" format="YYYY-MM-DD" valueType="format"
                                placeholder="Select date" :disabled-date="disableDate" inputClass="tk-date-input" />
                        </div>
                    </div>
                </div>
                <!-- Generate -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-widest flex items-center gap-2">
                            <i class="mdi mdi-table text-amber-500"></i>Leave Schedule
                        </h4>
                        <div class="flex items-center gap-2">
                            <button @click="resetGeneratedData"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 text-xs font-semibold rounded-lg hover:bg-slate-50 transition-all shadow-sm">
                                <i class="mdi mdi-refresh text-sm leading-none"></i>Reset
                            </button>
                            <button @click="generateSchedule(selectedDate)" :disabled="isGenerating"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-lg shadow-sm shadow-amber-500/20 transition-all active:scale-95 disabled:opacity-70">
                                <span v-if="isGenerating" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin shrink-0"></span>
                                <i v-else class="mdi mdi-cog text-sm leading-none"></i>
                                {{ isGenerating ? 'Generating...' : 'Generate' }}
                            </button>
                        </div>
                    </div>
                    <div v-if="showGeneratedData" class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                        <div class="grid grid-cols-4 px-3 py-2 text-[9px] font-black uppercase tracking-widest text-white"
                            :style="{ backgroundColor: leaveInfo.color || '#d97706' }">
                            <span>Date</span><span>Shift</span><span class="text-center">Days</span><span class="text-center">Period</span>
                        </div>
                        <div v-if="isSmallSpinner" class="flex items-center justify-center py-8">
                            <div class="w-6 h-6 border-2 border-amber-200 border-t-amber-600 rounded-full animate-spin"></div>
                        </div>
                        <div v-else class="divide-y divide-slate-100 dark:divide-slate-700/60 max-h-44 overflow-y-auto">
                            <div v-for="(leave, i) in generated_events" :key="i"
                                class="grid grid-cols-4 items-center gap-2 px-3 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700/30">
                                <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">{{ leave.start }}</span>
                                <span class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ leave.title }}</span>
                                <span class="text-center text-xs font-black" :style="{ color: leaveInfo.color || '#d97706' }">{{ leave.days }}d</span>
                                <c-select v-model="leave.period" :options="[{id:1,text:'Whole'},{id:2,text:'1st Half'},{id:3,text:'2nd Half'}]"
                                    placeholder="Period" @change="changePeriod(leave)" />
                            </div>
                        </div>
                    </div>
                    <div v-else class="flex items-center justify-center py-10 rounded-xl border border-dashed border-slate-200 dark:border-slate-700 text-slate-400">
                        <div class="text-center">
                            <i class="mdi mdi-table-plus text-3xl mb-2 block opacity-40"></i>
                            <p class="text-xs font-semibold">Select dates then click <strong>Generate</strong></p>
                        </div>
                    </div>
                </div>
                <!-- Remarks -->
                <div>
                    <h4 class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-widest mb-3 flex items-center gap-2">
                        <i class="mdi mdi-text text-amber-500"></i>Remarks
                    </h4>
                    <textarea v-model="generated_events.remarks" rows="3"
                        class="w-full px-3.5 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-xl text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:bg-white dark:focus:bg-slate-800 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 transition-all resize-none"
                        placeholder="Enter your remarks..."></textarea>
                </div>
                <!-- File upload -->
                <div>
                    <h4 class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-widest mb-3 flex items-center gap-2">
                        <i class="mdi mdi-paperclip text-amber-500"></i>Supporting Document <span class="normal-case font-normal opacity-70">(optional)</span>
                    </h4>
                    <label
                        class="flex items-center gap-4 px-4 py-4 bg-slate-50 dark:bg-slate-900 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl cursor-pointer hover:border-amber-400 hover:bg-amber-50/50 dark:hover:border-amber-700 transition-all group">
                        <div class="w-10 h-10 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center shadow-sm group-hover:border-amber-300 transition-colors shrink-0">
                            <i class="mdi mdi-upload text-xl text-slate-400 dark:text-slate-500 group-hover:text-amber-500 transition-colors"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-600 dark:text-slate-400 group-hover:text-amber-600 dark:group-hover:text-amber-400 transition-colors">Click to upload</p>
                            <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">PDF, JPG, PNG — max 10MB</p>
                        </div>
                        <input ref="fileInput" type="file" accept="image/*,application/pdf"
                            class="hidden" @change="$emit('file-upload', $event)" />
                    </label>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useTimekeepingApplicationsApi } from '../../../api/timekeeping_applications.api';
import FormSkeleton from '../../shared/FormSkeleton.vue';

const props = defineProps({
    isLoading: { type: Boolean, default: false },
    cutoffPeriod: { type: Object, default: () => ({}) },
    selectedDate: { type: Object, default: () => ({}) },
    selectedFile: { type: Object, default: () => null },
    availableLeaves: { type: Boolean, default: false },
    leavesCredit: { type: Object, default: () => ({ data: [], from: 0, to: 0, total: 0, current_page: 1, last_page: 1 }) },
    leaveInfo: { type: Object, default: () => ({}) },
    disableDate: { type: Function, default: null },
    initialReason: { type: String, default: '' },
});
const emit = defineEmits(['app-submitted', 'back-to-list', 'leave-selected', 'file-upload', 'page-changed']);

const apiRequest = useTimekeepingApplicationsApi();
const fileInput = ref(null);
const showGeneratedData = ref(false);
const isSmallSpinner = ref(false);
const isGenerating = ref(false);
const generated_events = ref([]);

const isSubmitDisabled = computed(() => !generated_events.value.length || !generated_events.value.remarks);

const onBack = () => {
    // If user is in form (after selecting leave type), go back to leave credit selector
    emit('back-to-list', 'leave');
};

const resetGeneratedData = () => {
    showGeneratedData.value = false;
    generated_events.value = [];
    if (fileInput.value) fileInput.value.value = '';
    emit('file-upload', { target: { files: [] } });
};

const generateSchedule = async (dateRange) => {
    showGeneratedData.value = true;
    isGenerating.value = true;
    isSmallSpinner.value = true;
    apiRequest.generateSchedule({ type: 'leave', date: dateRange }).then((res) => {
        generated_events.value = res.generated_events;
        generated_events.value.forEach(leave => {
            leave.period = 1;
            leave.origreghrs = leave.reghrs;
            leave.origdays = leave.days;
            leave.origstime = leave.stime;
            leave.origetime = leave.etime;
        });
        if (props.initialReason && !generated_events.value.remarks) generated_events.value.remarks = props.initialReason;
        isSmallSpinner.value = false;
        isGenerating.value = false;
    }).catch(() => { isSmallSpinner.value = false; isGenerating.value = false; });
};

const changePeriod = (data) => {
    if (data.period == 2) { data.reghrs = data.origreghrs / 2; data.days = data.origdays / 2; data.etime = data.breakin; data.stime = data.origstime; }
    else if (data.period == 3) { data.reghrs = data.origreghrs / 2; data.days = data.origdays / 2; data.stime = data.breakout; data.etime = data.origetime; }
    else { data.days = data.origdays; data.stime = data.origstime; data.etime = data.origetime; }
};

const submitApplication = () => {
    if (isSubmitDisabled.value) return;
    generated_events.value.forEach(leave => { leave.idleave = props.leaveInfo.idleave; });
    emit('app-submitted', {
        additional: { type: 'leave', remarks: generated_events.value.remarks },
        data: generated_events.value,
        file: props.selectedFile,
    });
};
</script>

<style scoped>
.scrollbar { scrollbar-width: thin; scrollbar-color: rgba(217,119,6,0.2) transparent; }
.scrollbar::-webkit-scrollbar { width: 4px; }
.scrollbar::-webkit-scrollbar-track { background: transparent; }
.scrollbar::-webkit-scrollbar-thumb { background: rgba(217,119,6,0.2); border-radius: 10px; }
</style>
