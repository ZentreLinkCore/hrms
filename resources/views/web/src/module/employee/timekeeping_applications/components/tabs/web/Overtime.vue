<!-- FORM VIEW ONLY — List & Detail handled by shared components -->
<template>
    <div class="flex flex-col h-full">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-700/60 shrink-0 bg-white dark:bg-slate-800 sticky top-0 z-10">
            <button @click="$emit('back-to-list', 'ot')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
                <i class="mdi mdi-arrow-left text-sm leading-none"></i>Back
            </button>
            <button @click="submitApplication" :disabled="isSubmitDisabled"
                class="inline-flex items-center gap-1.5 px-4 py-1.5 text-xs font-semibold rounded-xl transition-all"
                :class="isSubmitDisabled ? 'bg-slate-100 dark:bg-slate-700 text-slate-400 cursor-not-allowed' : 'bg-amber-600 hover:bg-amber-700 text-white shadow-sm shadow-amber-500/20 active:scale-95'">
                <i class="mdi mdi-send text-sm leading-none"></i>Submit Application
            </button>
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
                            <v-date-picker v-model:value="selectedDate.startDate" format="YYYY-MM-DD" valueType="format" placeholder="Select date" inputClass="tk-date-input" />
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">To (max +1 day)</label>
                            <v-date-picker v-model:value="selectedDate.endDate" format="YYYY-MM-DD" valueType="format" placeholder="Select date" :disabled-date="disableDate" inputClass="tk-date-input" />
                        </div>
                    </div>
                </div>
                <!-- Generate -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-widest flex items-center gap-2">
                            <i class="mdi mdi-table text-amber-500"></i>Overtime Hours
                        </h4>
                        <div class="flex items-center gap-2">
                            <button @click="showGeneratedData = false; generated_events = []"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 text-xs font-semibold rounded-lg hover:bg-slate-50 transition-all shadow-sm">
                                <i class="mdi mdi-refresh text-sm leading-none"></i>Reset
                            </button>
                            <button @click="generateSchedule(selectedDate)"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-lg shadow-sm shadow-amber-500/20 transition-all active:scale-95">
                                <span v-if="isSmallSpinner" class="w-3 h-3 border-2 border-white/30 border-t-white rounded-full animate-spin shrink-0"></span>
                                <i v-else class="mdi mdi-cog text-sm leading-none"></i>
                                {{ isSmallSpinner ? 'Generating...' : 'Generate' }}
                            </button>
                        </div>
                    </div>
                    <div v-if="showGeneratedData" class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                        <div class="grid grid-cols-4 bg-amber-600 px-3 py-2 text-[9px] font-black uppercase tracking-widest text-white">
                            <span>Shift</span><span class="text-center">Start Time</span><span class="text-center">End Time</span>
                            <span class="text-right">Plan Hours</span>
                        </div>
                        <div v-if="isSmallSpinner" class="flex items-center justify-center py-8">
                            <div class="w-6 h-6 border-2 border-amber-200 border-t-amber-600 rounded-full animate-spin"></div>
                        </div>
                        <div v-else class="px-3 py-3 grid grid-cols-4 items-center gap-3">
                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">{{ generated_events.title }}</span>
                            <input type="time" v-model="generated_events.stime" disabled
                                class="px-2 py-1.5 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-xs text-slate-700 dark:text-slate-200 outline-none text-center" />
                            <input type="time" v-model="generated_events.etime" disabled
                                class="px-2 py-1.5 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-xs text-slate-700 dark:text-slate-200 outline-none text-center" />
                            <span class="text-right text-sm font-black text-amber-600 dark:text-amber-400">{{ planhrs }}</span>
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
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useTimekeepingApplicationsApi } from '../../../api/timekeeping_applications.api';
import { useToast } from 'vue-toastification';
import FormSkeleton from '../../shared/FormSkeleton.vue';

const toast = useToast();
const props = defineProps({
    isLoading: { type: Boolean, default: false },
    selectedDate: { type: Object, default: () => ({}) },
    initialReason: { type: String, default: '' },
});
const emit = defineEmits(['app-submitted', 'back-to-list']);

const apiRequest = useTimekeepingApplicationsApi();
const showGeneratedData = ref(false);
const isSmallSpinner = ref(false);
const generated_events = ref([]);

const disableDate = (date) => {
    if (!props.selectedDate.startDate) return true;
    const start = new Date(props.selectedDate.startDate);
    start.setHours(0, 0, 0, 0);
    const cur = new Date(date);
    cur.setHours(0, 0, 0, 0);
    const diff = (cur - start) / (1000 * 3600 * 24);
    return diff < 0 || diff > 1;
};

const planhrs = computed(() => {
    if (!generated_events.value.stime || !generated_events.value.etime) return '0h';
    const [sh, sm] = generated_events.value.stime.split(':').map(Number);
    const [eh, em] = generated_events.value.etime.split(':').map(Number);
    const diff = (eh * 60 + em) - (sh * 60 + sm);
    if (diff <= 0) return '0h';
    const h = Math.floor(diff / 60), m = diff % 60;
    return m ? `${h}h ${m}m` : `${h}h`;
});

const isSubmitDisabled = computed(() => !generated_events.value || !generated_events.value.remarks);

const generateSchedule = async (dateRange) => {
    if (!dateRange.startDate || !dateRange.endDate) { toast.warning('Please select both dates', { timeout: 3000 }); return; }
    showGeneratedData.value = true;
    isSmallSpinner.value = true;
    apiRequest.generateSchedule({ type: 'ot', date: dateRange }).then((res) => {
        generated_events.value = res.generated_events;
        if (props.initialReason && !generated_events.value.remarks) generated_events.value.remarks = props.initialReason;
        isSmallSpinner.value = false;
    }).catch(() => { emit('back-to-list', 'ot'); isSmallSpinner.value = false; });
};

const submitApplication = () => {
    if (isSubmitDisabled.value) return;
    if (!planhrs.value || planhrs.value === '0h') { toast.warning('Plan hours must be at least 1 hour', { timeout: 3000 }); return; }
    generated_events.value.planhrs = planhrs.value;
    emit('app-submitted', { additional: { type: 'ot', remarks: generated_events.value.remarks }, data: generated_events.value });
};
</script>

<style scoped>
.scrollbar { scrollbar-width: thin; scrollbar-color: rgba(217,119,6,0.2) transparent; }
.scrollbar::-webkit-scrollbar { width: 4px; }
.scrollbar::-webkit-scrollbar-track { background: transparent; }
.scrollbar::-webkit-scrollbar-thumb { background: rgba(217,119,6,0.2); border-radius: 10px; }
</style>
