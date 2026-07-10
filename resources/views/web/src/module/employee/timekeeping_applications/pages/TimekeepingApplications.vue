<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">

        <!-- ── Page Header ──────────────────────────────── -->
        <header>
            <!-- Breadcrumb -->
            <nav class="mb-3" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    <li>
                        <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-indigo-600 transition-colors">
                            <i class="mdi mdi-home text-base"></i>
                        </a>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">
                            Employee
                        </span>
                    </li>
                    <li class="text-slate-300 dark:text-slate-600">/</li>
                    <li>
                        <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">
                            Timekeeping Applications
                        </span>
                    </li>
                </ol>
            </nav>

            <!-- Title + actions row -->
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-5">
                <div class="space-y-1">
                    <h1 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                        Timekeeping Applications
                    </h1>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">
                        File and track your timekeeping requests for the current cutoff period.
                    </p>
                </div>
                <!-- Cutoff period badge -->
                <div v-if="formattedPeriod"
                    class="flex items-center gap-2.5 px-4 py-2.5 bg-indigo-600 dark:bg-indigo-700 text-white rounded-xl shadow-sm shadow-indigo-500/20 shrink-0">
                    <i class="mdi mdi-calendar-clock text-base leading-none"></i>
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wider opacity-80">Cutoff Period</p>
                        <p class="text-xs font-black leading-tight">{{ formattedPeriod }}</p>
                    </div>
                </div>
            </div>

            <!-- Stats bar -->
            <div
                class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 py-4 px-5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-lg bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-file-document-multiple text-indigo-600 dark:text-indigo-400 text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight">
                            {{ totalStats.total }}
                        </p>
                        <p
                            class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">
                            Total Filed
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-lg bg-amber-50 dark:bg-amber-900/40 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-clock-outline text-amber-500 dark:text-amber-400 text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight">
                            {{ totalStats.pending }}
                        </p>
                        <p
                            class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">
                            Pending
                        </p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-3 border-t border-slate-100 dark:border-slate-700 pt-4 md:border-t-0 md:pt-0">
                    <div
                        class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-check-circle text-emerald-500 dark:text-emerald-400 text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight">
                            {{ totalStats.approved }}
                        </p>
                        <p
                            class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">
                            Approved
                        </p>
                    </div>
                </div>
                <div
                    class="flex items-center gap-3 border-t border-slate-100 dark:border-slate-700 pt-4 md:border-t-0 md:pt-0">
                    <div
                        class="w-10 h-10 rounded-lg bg-rose-50 dark:bg-rose-900/40 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-close-circle text-rose-500 dark:text-rose-400 text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight">
                            {{ totalStats.declined }}
                        </p>
                        <p
                            class="text-[9px] md:text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">
                            Declined
                        </p>
                    </div>
                </div>
            </div>
        </header>

        <!-- ── Main Grid ────────────────────────────────── -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left sidebar (lg: 3 cols) -->
            <aside class="col-span-1 lg:col-span-3 flex flex-col gap-4 lg:sticky lg:top-6">

                <!-- Upcoming Holidays Card -->
                <div
                    class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden">
                    <div class="flex items-center gap-2.5 px-4 py-3 border-b border-slate-100 dark:border-slate-700/60">
                        <div
                            class="w-7 h-7 rounded-lg bg-rose-50 dark:bg-rose-900/40 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-beach text-rose-500 dark:text-rose-400 text-sm"></i>
                        </div>
                        <h3 class="text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider">
                            Upcoming Holidays
                        </h3>
                    </div>
                    <div class="p-3 max-h-56 overflow-y-auto scrollbar">
                        <div v-if="scheduleData.holidays.length === 0"
                            class="py-8 text-center text-slate-400 dark:text-slate-500">
                            <i class="mdi mdi-calendar-blank text-2xl mb-1 block opacity-40"></i>
                            <p class="text-xs font-semibold">No upcoming holidays</p>
                        </div>
                        <div v-else class="space-y-2.5">
                            <div v-for="(holiday, index) in scheduleData.holidays" :key="index"
                                class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                <!-- Calendar date box -->
                                <div
                                    class="w-10 h-10 shrink-0 rounded-xl border border-rose-100 dark:border-rose-800/50 overflow-hidden flex flex-col text-center shadow-sm">
                                    <span
                                        class="bg-rose-500 text-white text-[8px] font-black uppercase py-0.5 tracking-wider">
                                        {{ holiday.monthname }}
                                    </span>
                                    <span
                                        class="bg-white dark:bg-slate-800 text-rose-600 dark:text-rose-400 text-sm font-black leading-tight flex-1 flex items-center justify-center">
                                        {{ holiday.day }}
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h4 class="text-xs font-bold text-slate-700 dark:text-slate-200 truncate">
                                        {{ holiday.title }}
                                    </h4>
                                    <p class="text-[10px] text-slate-400 dark:text-slate-500 font-medium mt-0.5">
                                        {{ holiday.dayname }}
                                    </p>
                                    <span
                                        class="inline-block mt-0.5 px-1.5 py-0.5 rounded-md bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 text-[9px] font-bold uppercase tracking-wide">
                                        {{ holiday.type }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Application Status Card -->
                <div
                    class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden">
                    <div class="flex items-center gap-2.5 px-4 py-3 border-b border-slate-100 dark:border-slate-700/60">
                        <div
                            class="w-7 h-7 rounded-lg bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-file-check text-indigo-500 dark:text-indigo-400 text-sm"></i>
                        </div>
                        <h3 class="text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider">
                            Applications Status
                        </h3>
                    </div>
                    <div class="p-3 space-y-1.5">
                        <div v-for="(status, index) in scheduleData.appStatus" :key="index"
                            class="rounded-lg border overflow-hidden transition-all duration-200" :class="activeStatusAccordion === index
                                ? 'border-indigo-200 dark:border-indigo-700/50 ring-1 ring-indigo-100 dark:ring-indigo-900/30'
                                : 'border-slate-100 dark:border-slate-700/50'">
                            <button
                                class="w-full flex items-center justify-between px-3 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700/40 transition-colors text-left"
                                @click="toggleStatusAccordion(index)">
                                <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                    {{ status.text }}
                                </span>
                                <i class="mdi mdi-chevron-right text-slate-400 text-base leading-none transition-transform duration-200"
                                    :class="activeStatusAccordion === index ? 'rotate-90 text-indigo-500' : ''"></i>
                            </button>
                            <div v-if="activeStatusAccordion === index"
                                class="px-3 py-3 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 space-y-2 text-xs">
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-500 dark:text-slate-400 font-medium">Pending</span>
                                    <span
                                        class="px-2 py-0.5 bg-amber-500 text-white rounded-full text-[9px] font-black">
                                        {{ status.pending }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-500 dark:text-slate-400 font-medium">Approved</span>
                                    <span
                                        class="px-2 py-0.5 bg-emerald-500 text-white rounded-full text-[9px] font-black">
                                        {{ status.approved }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-500 dark:text-slate-400 font-medium">Declined</span>
                                    <span class="px-2 py-0.5 bg-rose-500 text-white rounded-full text-[9px] font-black">
                                        {{ status.declined }}
                                    </span>
                                </div>
                                <div
                                    class="flex justify-between items-center pt-2 border-t border-dashed border-slate-200 dark:border-slate-700">
                                    <span class="text-slate-700 dark:text-slate-200 font-bold">Total</span>
                                    <span
                                        class="px-2 py-0.5 bg-slate-600 text-white rounded-full text-[9px] font-black">
                                        {{ status.total }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div v-if="scheduleData.appStatus.length === 0"
                            class="py-4 text-center text-slate-400 dark:text-slate-500">
                            <p class="text-xs font-semibold">No data available</p>
                        </div>
                    </div>
                </div>

                <!-- Available Leaves Card -->
                <div
                    class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden">
                    <div class="flex items-center gap-2.5 px-4 py-3 border-b border-slate-100 dark:border-slate-700/60">
                        <div
                            class="w-7 h-7 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-calendar-minus text-teal-500 dark:text-teal-400 text-sm"></i>
                        </div>
                        <h3 class="text-xs font-bold text-slate-700 dark:text-slate-200 uppercase tracking-wider">
                            Available Leaves
                        </h3>
                    </div>
                    <div class="p-3 space-y-1.5">
                        <div v-for="(credit, index) in scheduleData.leaveCredits.data" :key="index"
                            class="rounded-lg border overflow-hidden transition-all duration-200" :class="activeLeaveAccordion === index
                                ? 'border-teal-200 dark:border-teal-700/50 ring-1 ring-teal-100 dark:ring-teal-900/30'
                                : 'border-slate-100 dark:border-slate-700/50'">
                            <button
                                class="w-full flex items-center justify-between px-3 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700/40 transition-colors text-left"
                                @click="toggleLeaveAccordion(index)">
                                <span class="text-xs font-semibold text-slate-700 dark:text-slate-200 truncate mr-2">
                                    {{ credit.leavetype }}
                                </span>
                                <i class="mdi mdi-chevron-right text-slate-400 text-base leading-none shrink-0 transition-transform duration-200"
                                    :class="activeLeaveAccordion === index ? 'rotate-90 text-teal-500' : ''"></i>
                            </button>
                            <div v-if="activeLeaveAccordion === index"
                                class="px-3 py-3 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 space-y-2 text-xs">
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-500 dark:text-slate-400 font-medium">Pending Approval</span>
                                    <span
                                        class="px-2 py-0.5 bg-amber-500 text-white rounded-full text-[9px] font-black">
                                        {{ credit.pending }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-500 dark:text-slate-400 font-medium">Used</span>
                                    <span class="px-2 py-0.5 bg-rose-500 text-white rounded-full text-[9px] font-black">
                                        {{ credit.used }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-500 dark:text-slate-400 font-medium">Balance</span>
                                    <span class="px-2 py-0.5 bg-teal-500 text-white rounded-full text-[9px] font-black">
                                        {{ credit.balance }}
                                    </span>
                                </div>
                                <div
                                    class="flex justify-between items-center pt-2 border-t border-dashed border-slate-200 dark:border-slate-700">
                                    <span class="text-slate-700 dark:text-slate-200 font-bold">Total Entitled</span>
                                    <span
                                        class="px-2 py-0.5 bg-slate-600 text-white rounded-full text-[9px] font-black">
                                        {{ credit.entitle }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div v-if="!scheduleData.leaveCredits.data?.length"
                            class="py-4 text-center text-slate-400 dark:text-slate-500">
                            <p class="text-xs font-semibold">No leave credits found</p>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Right: Calendar (lg: 9 cols) -->
            <div class="col-span-1 lg:col-span-9">
                <CalendarComponent ref="calendarRef" calendar-id="appCalendar" :loading="isLoading"
                    :event-sources="eventSources || []" :height="720" :day-max-events="3" :editable="true"
                    :selectable="true" :droppable="true" :date-validator="dateValidator"
                    :event-content-renderer="eventContentRenderer" @date-select="handleDateSelect"
                    @event-click="handleEventClick" @event-drop="handleEventDrop" />
            </div>
        </div>

        <!-- Application Modal -->
        <ApplicationModal v-model:show="store.showApplicationModal.value" :is-loading="store.isLoading.value"
            :app-view="store.appview.value" :period="formattedPeriod" :cutoff-period="scheduleData.cutoffPeriod"
            :selected-date="store.selectedDate.value" :selected-file="selectedFile" :option="scheduleData.options"
            :new-request-form="store.showNewRequestForm.value" :app-details="store.appDetails.value"
            :event-details="store.eventDetails.value" :tab="currentTab" :current-text="store.currentText.value"
            :available-leaves="store.availableLeaves.value" :leaves-credit="store.appleaves.value"
            :leave-info="leaveInfo" :disable-date="handleDisableDate" @refresh-schedule="loadSchedule"
            @add-new-request="handleAddNewRequest" @back-to-list="handleBackToList"
            @application-selected="handleAppSelected" @cancel-application="handleCancelApplication"
            @change-tab="handleChangeTab" @page-changed="handlePageChanged" @leave-selected="handleLeaveSelected"
            @file-upload="handleFileUpload" />
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, provide } from "vue";
import { useCalendar } from "@/src/composables/useCalendar";
import { useResponsive } from "@/src/composables/useResponsive";
import { useToast } from "vue-toastification";
import { useTimekeepingApplication } from "../composables/useTimekeepingApplication";
import { useTimekeepingApplicationsApi } from '../api/timekeeping_applications.api';

import CalendarComponent from "@/src/components/calendar/CalendarComponent.vue";
import ApplicationModal from '../components/modals/ApplicationModal.vue';

const toast = useToast();
const store = useTimekeepingApplication();
const apiRequest = useTimekeepingApplicationsApi();
const { isMobile } = useResponsive();
const { eventSources, setEventSources } = useCalendar();

const LOADING_DELAY = 200;
const TOAST_TIMEOUT = 3000;

const calendarRef = ref(null);
const currentTab = ref('cs');
const isLoading = ref(false);
const selectedFile = ref(null);
const leaveInfo = ref({});
const currentEventInfo = ref({});

const activeStatusAccordion = ref(null);
const toggleStatusAccordion = (index) => {
    activeStatusAccordion.value = activeStatusAccordion.value === index ? null : index;
};
const activeLeaveAccordion = ref(null);
const toggleLeaveAccordion = (index) => {
    activeLeaveAccordion.value = activeLeaveAccordion.value === index ? null : index;
};

const scheduleData = reactive({
    options: {},
    cutoffPeriod: {},
    holidays: [],
    appStatus: [],
    leaveCredits: { data: [] },
    applications: [],
    schedule: []
});

const eventState = reactive({ isEventClick: false, details: {} });

const formattedPeriod = computed(() => {
    const { period_start, period_end } = scheduleData.cutoffPeriod;
    if (!period_start || !period_end) return '';
    return `${store.setFormattedDate(period_start)} to ${store.setFormattedDate(period_end)}`;
});

// Aggregate stats across all application status groups
const totalStats = computed(() => {
    const agg = { total: 0, pending: 0, approved: 0, declined: 0 };
    scheduleData.appStatus.forEach(s => {
        agg.total += Number(s.total || 0);
        agg.pending += Number(s.pending || 0);
        agg.approved += Number(s.approved || 0);
        agg.declined += Number(s.declined || 0);
    });
    return agg;
});

const dateValidator = computed(() => (info) => {
    if (!scheduleData.cutoffPeriod.period_start) return true;
    const selectedDate = new Date(info.startStr);
    const cutoffStart = new Date(scheduleData.cutoffPeriod.period_start);
    return !(scheduleData.cutoffPeriod.status === 0 && selectedDate < cutoffStart);
});

const stopLoading = (delay = LOADING_DELAY) => {
    setTimeout(() => { store.isLoading.value = false; }, delay);
};

const executeViewApplication = async (info, tab, page, mode, appendData = false) => {
    const result = await store.viewApplication(info, tab, page, scheduleData.cutoffPeriod, mode, appendData);
    stopLoading();
    return result;
};

const loadSchedule = async () => {
    const fallbackData = {
        schedule: [{
            id: '1', title: 'Morning Shift',
            start: `${new Date().toISOString().split('T')[0]}T08:00:00`,
            end: `${new Date().toISOString().split('T')[0]}T17:00:00`,
            backgroundColor: '#6366f1'
        }],
        application: [], options: {},
        cutoff_period: {
            period_start: new Date().toISOString().split('T')[0],
            period_end: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
            status: 1
        },
        holidays: [], app_stat: [], leaves: { data: [] }
    };
    try {
        isLoading.value = true;
        const response = await apiRequest.getShiftSchedule().catch(() => fallbackData);
        Object.assign(scheduleData, {
            applications: response.application || [],
            options: response.options || {},
            cutoffPeriod: response.cutoff_period || fallbackData.cutoff_period,
            holidays: response.holidays || [],
            appStatus: response.app_stat || [],
            leaveCredits: response.leaves || { data: [] },
            schedule: response.schedule || []
        });
        setEventSources([
            { events: response.schedule || [], color: '#6366f1' },
            { events: scheduleData.applications, color: '#10b981' }
        ]);
    } catch (error) {
        console.error('Error loading schedule:', error);
    } finally {
        isLoading.value = false;
    }
};

const handleDateSelect = async (info) => {
    currentEventInfo.value = info;
    if (isMobile()) {
        store.showApplicationModal.value = true;
        const startDate = new Date(info.startStr);
        const endDate = new Date(info.end ?? info.startStr);
        const fmt = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
        store.selectedDate.value = { startDate: fmt(startDate), endDate: fmt(endDate) };
        return;
    }
    await executeViewApplication(info, currentTab.value, 1, 'selectDate');
};

const handleEventClick = async ({ event }) => {
    if (!event.extendedProps?.isApplication) return;
    currentTab.value = event.extendedProps.type;
    eventState.isEventClick = true;
    const result = await executeViewApplication(event, currentTab.value, 1, 'eventClick');
    eventState.details = result;
    currentEventInfo.value = event;
};

const handleEventDrop = (info) => info.revert();
const handleAddNewRequest = (type) => store.checkExistingApplication(type, store.selectedDate.value).then(stopLoading);
const handleBackToList = () => { store.showNewRequestForm.value = false; store.appDetails.value = false; store.isLoading.value = true; stopLoading(); };
const handleAppSelected = (app) => { store.setAppSelected(app, currentTab.value); eventState.details = store.eventDetails.value; stopLoading(); };
const handleCancelApplication = (type) => {
    store.cancelApplication(type).then((res) => {
        if (store.eventDetails.value.status == 0) {
            loadSchedule().then(() => toast.success(res.message, { timeout: TOAST_TIMEOUT }));
        }
    }).catch((error) => toast.error(error.message, { timeout: TOAST_TIMEOUT }));
};
const handleChangeTab = async (tab, title) => {
    currentTab.value = tab;
    store.currentText.value = title;
    store.showNewRequestForm.value = false;
    store.appDetails.value = false;
    await executeViewApplication(currentEventInfo.value, tab, 1);
};
const handlePageChanged = async (page) => {
    if (!currentEventInfo.value || !Object.keys(currentEventInfo.value).length) return;
    await executeViewApplication(currentEventInfo.value, currentTab.value, page);
};
const handleLoadMore = async (page) => {
    if (!currentEventInfo.value || !Object.keys(currentEventInfo.value).length) return;
    await executeViewApplication(currentEventInfo.value, currentTab.value, page, undefined, true);
};
const handleLeaveSelected = (leave) => {
    store.isLoading.value = true;
    const isUnpaid = leave.idleave === 3 || leave.idleave === 34 || leave.leavetype?.toLowerCase().includes('without pay') || leave.leavetype?.toLowerCase().includes('lwop');
    if (!isUnpaid && leave.balance === 0) { toast.warning('No available leave credit.', { timeout: TOAST_TIMEOUT }); stopLoading(); return; }
    leaveInfo.value = { idleave: leave.idleave, color: leave.color, title: leave.leavetype };
    store.availableLeaves.value = false;
    stopLoading();
};
const handleDisableDate = (date) => {
    const cutoffDate = new Date(scheduleData.cutoffPeriod.period_start);
    cutoffDate.setDate(cutoffDate.getDate() - 1);
    return new Date(date) <= cutoffDate;
};
const resetEventClick = (value) => { eventState.isEventClick = value; eventState.details = {}; };
const handleFileUpload = (event) => { selectedFile.value = event.target.files[0] || null; };
const eventContentRenderer = (arg) => {
    const icon = arg.event.extendedProps?.icon || '';
    const title = arg.event.title;
    return { html: `<div class="fc-event-title fc-sticky">${icon ? `${icon} ` : ''}${title}</div>` };
};

provide('timekeepingApp', {
    store, scheduleData, eventState, eventSources, calendarRef, currentTab, isLoading,
    selectedFile, leaveInfo, formattedPeriod, dateValidator, loadSchedule, handleDateSelect,
    handleEventClick, handleEventDrop, handleAddNewRequest, handleBackToList, handleAppSelected,
    handleCancelApplication, handleChangeTab, handlePageChanged, handleLoadMore, handleLeaveSelected,
    handleDisableDate, resetEventClick, handleFileUpload, eventContentRenderer
});

onMounted(loadSchedule);
</script>

<style scoped>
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

.scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(99, 102, 241, 0.4);
}
</style>
