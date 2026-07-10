<template>
    <Modal :show="show" @update:show="$emit('update:show', $event)" dialog-class="max-w-3xl" content-class="border-0">
        <div class="flex flex-col bg-white dark:bg-slate-800 rounded-2xl overflow-hidden"
            style="max-height: 85vh; min-height: 480px;">

            <!-- ── Fixed Header: User + Date + Close ──── -->
            <div
                class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 bg-white dark:bg-slate-800 shrink-0">
                <!-- User info -->
                <div class="flex items-center gap-3 min-w-0">
                    <div class="relative shrink-0">
                        <div v-if="hasCustomProfile(user?.profile)"
                            class="w-9 h-9 rounded-xl overflow-hidden border border-slate-200/50 dark:border-slate-700/80 shadow-sm">
                            <img class="w-full h-full object-cover" :src="getProfileImage(user.profile)" :alt="user?.fullname" />
                        </div>
                        <div v-else
                            class="w-9 h-9 rounded-xl bg-linear-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white font-black text-xs shadow-sm border border-slate-200/50 dark:border-slate-700/80">
                            {{ getInitials(user?.fullname) }}
                        </div>
                        <span
                            class="absolute -bottom-0.5 -right-0.5 block h-2.5 w-2.5 rounded-full bg-emerald-500 ring-2 ring-white dark:ring-slate-800"></span>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate">
                            {{ user?.fullname || 'Employee' }}
                        </h4>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate flex items-center gap-1.5 flex-wrap">
                            <span>{{ user?.position || 'N/A' }}</span>
                            <span v-if="user?.empid" class="text-slate-300 dark:text-slate-600">•</span>
                            <span v-if="user?.empid" class="font-mono bg-slate-100 dark:bg-slate-700/60 px-1 py-0.5 rounded text-[9px] font-bold text-slate-600 dark:text-slate-300">
                                ID: {{ user.empid }}
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Period + Selected date + Close -->
                <div class="flex items-center gap-2.5 shrink-0">
                    <!-- Cutoff period chip -->
                    <div v-if="period" class="hidden sm:block text-right">
                        <p class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider">Cutoff</p>
                        <p class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400 leading-tight">{{ period }}</p>
                    </div>

                    <!-- Selected date chip -->
                    <div v-if="selectedDate?.startDate"
                        class="px-2.5 py-1.5 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl border border-indigo-100 dark:border-indigo-800/50">
                        <p class="text-[9px] font-bold uppercase text-indigo-400 dark:text-indigo-500 tracking-wider leading-none mb-0.5">
                            Date
                        </p>
                        <p class="text-[10px] font-black text-indigo-700 dark:text-indigo-300 leading-tight whitespace-nowrap">
                            {{ timekeepingApplicationStore.setFormattedDate(selectedDate.startDate) }}
                            <template
                                v-if="selectedDate.endDate && selectedDate.endDate !== selectedDate.startDate">
                                → {{ timekeepingApplicationStore.setFormattedDate(selectedDate.endDate) }}
                            </template>
                        </p>
                    </div>

                    <!-- Close -->
                    <button @click="$emit('update:show', false)"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                        <i class="mdi mdi-close text-lg leading-none"></i>
                    </button>
                </div>
            </div>

            <!-- ── Horizontal Tab Bar ──────────────────── -->
            <div
                class="px-4 pt-3 pb-0 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/20 shrink-0">
                <!-- Tab pills (scrollable) -->
                <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-none pb-3">
                    <button v-for="item in navItems" :key="item.tab" @click="changeTab(item.tab, item.label)"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl whitespace-nowrap text-xs font-semibold transition-all duration-150 shrink-0 border"
                        :class="tab === item.tab
                            ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm shadow-indigo-500/20'
                            : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-slate-700 hover:text-indigo-600 dark:hover:text-indigo-400 hover:border-indigo-300 dark:hover:border-indigo-600 hover:bg-indigo-50/50 dark:hover:bg-indigo-900/20'">
                        <i class="text-sm leading-none shrink-0" :class="item.icon"></i>
                        {{ item.shortLabel }}
                    </button>
                </div>
            </div>

            <!-- ── Toolbar: Search + Add (FIXED — outside transition) ────── -->
            <div v-if="!newRequestForm && !appDetails"
                class="flex items-center gap-3 px-4 py-3 border-b border-slate-100 dark:border-slate-700/60 shrink-0 bg-white dark:bg-slate-800 relative overflow-hidden">
                <!-- Thin indeterminate progress bar while loading -->
                <div v-if="isLoading"
                    class="absolute bottom-0 left-0 right-0 h-0.5 bg-indigo-100 dark:bg-indigo-900/60 overflow-hidden">
                    <div class="h-full bg-indigo-500 dark:bg-indigo-400 progress-bar"></div>
                </div>
                <div class="relative flex-1">
                    <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input v-model="listSearchQuery" type="search" :placeholder="`Search ${currentText}...`"
                        class="w-full pl-9 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-xl text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none" />
                </div>
                <button @click="$emit('add-new-request', tab)"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-sm shadow-indigo-500/20 transition-all active:scale-95 shrink-0">
                    <i class="mdi mdi-plus text-base leading-none"></i>
                    <span class="hidden sm:inline">Add Request</span>
                    <span class="sm:hidden">Add</span>
                </button>
            </div>

            <!-- ── Scrollable Content (transition only wraps this) ──── -->
            <div class="flex-1 overflow-y-auto min-h-0 scrollbar">
                <Transition name="tab-fade" mode="out-in">
                    <div :key="contentKey">

                        <!-- 1. LIST VIEW (shared, no toolbar/pagination — those are fixed above/below) -->
                        <TabListView v-if="!newRequestForm && !appDetails" :app-view="appView"
                            :search-query="listSearchQuery"
                            :is-loading="isLoading" :tab-title="currentText" :tab-type="tab"
                            @application-selected="$emit('application-selected', $event)" />

                        <!-- 2. DETAIL VIEW (shared) -->
                        <TabDetailView v-else-if="appDetails" :event-details="eventDetails"
                            :is-loading="isLoading" :tab-type="tab"
                            @back-to-list="$emit('back-to-list', $event)"
                            @cancel-application="$emit('cancel-application', $event)" />

                        <!-- 3. FORM VIEWS (tab-specific) -->
                        <ChangeShift v-else-if="tab === 'cs'" :is-loading="isLoading"
                            :selected-date="selectedDate" :option="option"
                            @app-submitted="appSubmitted"
                            @back-to-list="$emit('back-to-list', $event)" />

                        <AttendanceAdjustment v-else-if="tab === 'aa'" :is-loading="isLoading"
                            :selected-date="selectedDate"
                            @app-submitted="appSubmitted"
                            @back-to-list="$emit('back-to-list', $event)" />

                        <Overtime v-else-if="tab === 'ot'" :is-loading="isLoading"
                            :selected-date="selectedDate"
                            @app-submitted="appSubmitted"
                            @back-to-list="$emit('back-to-list', $event)" />

                        <OfficialBusinessTrip v-else-if="tab === 'obt'" :is-loading="isLoading"
                            :selected-date="selectedDate"
                            @app-submitted="appSubmitted"
                            @back-to-list="$emit('back-to-list', $event)" />

                        <Leaves v-else-if="tab === 'leave'" :is-loading="isLoading"
                            :cutoff-period="cutoffPeriod" :selected-date="selectedDate"
                            :selected-file="selectedFile" :available-leaves="availableLeaves"
                            :leaves-credit="leavesCredit" :leave-info="leaveInfo"
                            :disable-date="disableDate"
                            @app-submitted="appSubmitted"
                            @back-to-list="$emit('back-to-list', $event)"
                            @leave-selected="$emit('leave-selected', $event)"
                            @file-upload="$emit('file-upload', $event)" />

                    </div>
                </Transition>
            </div>

            <!-- ── Pagination (FIXED — outside transition, list view only) ── -->
            <div v-if="!newRequestForm && !appDetails && !isLoading && appView.data?.length"
                class="flex items-center justify-between px-4 py-2.5 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 shrink-0">
                <span class="text-xs text-slate-500 dark:text-slate-400">
                    Showing <strong>{{ appView.from }}–{{ appView.to }}</strong> of {{ appView.total }}
                </span>
                <div class="flex items-center gap-1">
                    <button @click="$emit('page-changed', appView.current_page - 1)"
                        :disabled="appView.current_page === 1"
                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-indigo-600 dark:hover:text-indigo-400 disabled:opacity-40 disabled:cursor-not-allowed transition-all text-xs">
                        <i class="mdi mdi-chevron-left leading-none"></i>
                    </button>
                    <span class="px-2 text-xs font-semibold text-slate-600 dark:text-slate-400">
                        {{ appView.current_page }} / {{ appView.last_page || 1 }}
                    </span>
                    <button @click="$emit('page-changed', appView.current_page + 1)"
                        :disabled="appView.last_page === appView.current_page"
                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-indigo-600 dark:hover:text-indigo-400 disabled:opacity-40 disabled:cursor-not-allowed transition-all text-xs">
                        <i class="mdi mdi-chevron-right leading-none"></i>
                    </button>
                </div>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import { ref, computed, watch, inject } from 'vue';
import { useTimekeepingApplicationsApi } from '../../api/timekeeping_applications.api';
import { useToast } from 'vue-toastification';
import { useTimekeepingApplication } from '../../composables/useTimekeepingApplication';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

import Modal from '@/src/components/Modal.vue';
import TabListView from '../shared/TabListView.vue';
import TabDetailView from '../shared/TabDetailView.vue';
import ChangeShift from '../tabs/web/ChangeShift.vue';
import AttendanceAdjustment from '../tabs/web/AttendanceAdjustment.vue';
import Overtime from '../tabs/web/Overtime.vue';
import OfficialBusinessTrip from '../tabs/web/OfficialBusinessTrip.vue';
import Leaves from '../tabs/web/Leaves.vue';

const apiRequest = useTimekeepingApplicationsApi();
const timekeepingApplicationStore = useTimekeepingApplication();
const toast = useToast();
const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps({
    show: Boolean,
    isLoading: { type: Boolean, default: false },
    appView: { type: Object, default: () => ({}) },
    period: { type: String, default: '' },
    cutoffPeriod: { type: Object, default: () => ({}) },
    tab: { type: String, default: 'cs' },
    selectedDate: { type: Object, default: () => ({}) },
    selectedFile: { type: Object, default: () => null },
    option: { type: Object, default: () => ({}) },
    newRequestForm: { type: Boolean, default: false },
    appDetails: { type: Boolean, default: false },
    eventDetails: { type: Object, default: () => ({}) },
    currentText: { type: String, default: 'Change Shift' },
    availableLeaves: { type: Boolean, default: false },
    leavesCredit: { type: Object, default: () => ({}) },
    leaveInfo: { type: Object, default: () => ({}) },
    disableDate: { type: Function, default: null },
});

const emit = defineEmits([
    'update:show', 'refresh-schedule', 'cancel-application', 'back-to-list',
    'add-new-request', 'change-tab', 'application-selected', 'page-changed',
    'leave-selected', 'file-upload',
]);

const user = inject('user');

// Search query for the list toolbar — lives here (outside transition) so it doesn't reset on tab switch
const listSearchQuery = ref('');

// Reset search query when switching tabs so stale search doesn't carry over
watch(() => props.tab, () => { listSearchQuery.value = ''; });

// Nav items — shortLabel for compact pill, label for full name
const navItems = [
    { tab: 'cs',    label: 'Change Shift',          shortLabel: 'Shift',    icon: 'mdi mdi-swap-horizontal' },
    { tab: 'aa',    label: 'Missed Logs',            shortLabel: 'Missed',   icon: 'mdi mdi-clock-alert-outline' },
    { tab: 'ot',    label: 'Overtime',               shortLabel: 'Overtime', icon: 'mdi mdi-account-clock-outline' },
    { tab: 'obt',   label: 'Official Business Trip', shortLabel: 'OBT',      icon: 'mdi mdi-briefcase-outline' },
    { tab: 'leave', label: 'Leave Application',      shortLabel: 'Leave',    icon: 'mdi mdi-calendar-minus' },
];

// Key to trigger tab-fade transition when active view changes
const contentKey = computed(() =>
    `${props.tab}-${props.newRequestForm}-${props.appDetails}`
);

const changeTab = (tab, label) => {
    emit('change-tab', tab, label);
};

const appSubmitted = (data) => {
    apiRequest.submitApplication(data).then((res) => {
        toast.success(res.message, { timeout: 3000 });
        emit('update:show', false);
        emit('refresh-schedule');
    }).catch((error) => {
        toast.warning(error.original?.response?.data?.message || 'Submission failed.', { timeout: 3000 });
    });
};
</script>

<style scoped>
/* Indeterminate progress bar for list loading */
@keyframes indeterminate {
    0% { transform: translateX(-100%); width: 40%; }
    60% { width: 60%; }
    100% { transform: translateX(260%); width: 40%; }
}

.progress-bar {
    width: 40%;
    animation: indeterminate 1.4s ease-in-out infinite;
}

/* Tab fade transition — opacity only (transform causes clipping in overflow-y-auto) */
.tab-fade-enter-active {
    transition: opacity 0.2s ease;
}

.tab-fade-leave-active {
    transition: opacity 0.12s ease;
}

.tab-fade-enter-from,
.tab-fade-leave-to {
    opacity: 0;
}

.scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgba(99, 102, 241, 0.2) transparent;
}

.scrollbar::-webkit-scrollbar {
    width: 4px;
}

.scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.scrollbar::-webkit-scrollbar-thumb {
    background: rgba(99, 102, 241, 0.2);
    border-radius: 10px;
}

.scrollbar-none {
    scrollbar-width: none;
}

.scrollbar-none::-webkit-scrollbar {
    display: none;
}
</style>
