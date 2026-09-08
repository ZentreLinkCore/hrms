<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">

        <!-- ── Page Header ──────────────────────────────── -->
        <header>
            <!-- Breadcrumb -->
            <nav class="mb-3" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2">
                    <li>
                        <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-[#CB793A] transition-colors">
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
        </header>

        <!-- Welcome Banner (shared header component — matches Dashboard/Payslip/etc.) -->
        <WelcomeBanner portal="employee" :user="user" title="Timekeeping Applications" :badges="headerBadges">
            <template #right-card>
                <div v-if="formattedPeriod"
                    class="flex items-center gap-3 py-3 px-4 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 min-w-[200px]">
                    <div class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                        <i class="mdi mdi-calendar-clock text-lg text-white"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 mb-0.5">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-[#FFF8F0]/90">Cutoff Period</p>
                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase"
                                :class="scheduleData.cutoffPeriod.status === 1 ? 'bg-emerald-500/20 text-emerald-200 border border-emerald-400/30' : 'bg-rose-500/20 text-rose-200 border border-rose-400/30'">
                                {{ scheduleData.cutoffPeriod.status === 1 ? 'Active' : 'Closed' }}
                            </span>
                        </div>
                        <p class="text-xs font-bold text-white truncate">{{ formattedPeriod }}</p>
                    </div>
                </div>
            </template>
        </WelcomeBanner>

        <!-- Stats: KPI tiles (matches KpiCards.vue pattern) -->
        <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">
            <!-- Total Filed (+ Filing Trends sparkline) -->
            <article class="card p-5 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-[#CB793A]/15 dark:hover:shadow-black/40">
                <div class="flex items-start justify-between">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Total Filed</p>
                        <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">{{ totalStats.total }}</p>
                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">This cutoff period</p>
                    </div>
                    <div class="shrink-0 w-12 h-12 rounded-xl bg-[#CB793A]/15 dark:bg-[#CB793A]/25 text-[#9C5A22] dark:text-[#E2A35A] flex items-center justify-center">
                        <i class="mdi mdi-file-document-multiple text-xl"></i>
                    </div>
                </div>
                <svg v-if="filingTrendPoints.length > 1" viewBox="0 0 64 28" preserveAspectRatio="none"
                    class="w-full h-7 mt-4" aria-label="Filing trend across the cutoff period">
                    <path :d="filingTrendAreaPath" class="fill-[#CB793A]/15 dark:fill-[#E2A35A]/15" />
                    <path :d="filingTrendLinePath" fill="none" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="stroke-[#CB793A] dark:stroke-[#E2A35A]" />
                    <circle v-if="filingTrendEndPoint" :cx="filingTrendEndPoint.x" :cy="filingTrendEndPoint.y" r="4"
                        class="fill-[#CB793A] dark:fill-[#E2A35A]" />
                </svg>
            </article>

            <!-- Pending -->
            <article class="card p-5 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-[#CB793A]/15 dark:hover:shadow-black/40">
                <div class="flex items-start justify-between">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Pending</p>
                        <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">{{ totalStats.pending }}</p>
                        <span v-if="totalStats.pending > 0"
                            class="inline-flex items-center px-1.5 py-0.5 mt-2 rounded-md text-xs font-semibold bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-400">
                            Action needed
                        </span>
                        <span v-else class="inline-flex items-center px-1.5 py-0.5 mt-2 rounded-md text-xs font-semibold bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-400">
                            All clear
                        </span>
                    </div>
                    <div class="shrink-0 w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <i class="mdi mdi-clock-outline text-xl"></i>
                    </div>
                </div>
            </article>

            <!-- Approved -->
            <article class="card p-5 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-[#CB793A]/15 dark:hover:shadow-black/40">
                <div class="flex items-start justify-between">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Approved</p>
                        <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">{{ totalStats.approved }}</p>
                        <span class="inline-flex items-center px-1.5 py-0.5 mt-2 rounded-md text-xs font-semibold bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-400">
                            {{ approvalRate }}% approval rate
                        </span>
                    </div>
                    <div class="shrink-0 w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <i class="mdi mdi-check-circle text-xl"></i>
                    </div>
                </div>
            </article>

            <!-- Declined -->
            <article class="card p-5 border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-[#CB793A]/15 dark:hover:shadow-black/40">
                <div class="flex items-start justify-between">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">Declined</p>
                        <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">{{ totalStats.declined }}</p>
                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">This cutoff period</p>
                    </div>
                    <div class="shrink-0 w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-900/50 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                        <i class="mdi mdi-close-circle text-xl"></i>
                    </div>
                </div>
            </article>
        </div>

        <!-- ── Main Grid: 8-col Calendar + 4-col Compact Sidebar ──────────────── -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <!-- Left Main Area: Full Spacious Calendar (lg: 8 cols) -->
            <div class="col-span-1 lg:col-span-8 flex flex-col">
                <CalendarComponent ref="calendarRef" calendar-id="appCalendar" :loading="isLoading"
                    :event-sources="eventSources || []" :height="720" :day-max-events="3" :editable="true"
                    :selectable="true" :droppable="true" :date-validator="dateValidator"
                    :event-content-renderer="eventContentRenderer" @date-select="handleDateSelect"
                    @event-click="handleEventClick" @event-contextmenu="handleEventContextMenu" @event-drop="handleEventDrop" />
            </div>

            <!-- Right Sidebar: 3 Premium Cards (Aligned Pixel-for-Pixel with Calendar Height) -->
            <aside class="col-span-1 lg:col-span-4 flex flex-col justify-between gap-4">

                <!-- 1. Available Leaves Card (Top) -->
                <div class="card p-4 md:p-5 flex-1 flex flex-col justify-between border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                                    <i class="mdi mdi-wallet-membership text-base"></i>
                                </div>
                                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Available Leaves</h3>
                            </div>
                            <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">Credits</span>
                        </div>
                        <div v-if="!scheduleData.leaveCredits.data?.length" class="text-xs text-slate-400 py-3 text-center">No leave credits available</div>
                        <div v-else class="space-y-2.5">
                            <div v-for="credit in scheduleData.leaveCredits.data" :key="credit.leavetype"
                                class="p-2.5 rounded-xl bg-slate-50/80 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-800 space-y-1.5">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ credit.leavetype }}</span>
                                    <span class="font-extrabold text-emerald-600 dark:text-emerald-400">
                                        {{ credit.balance }} <span class="text-[10px] font-normal text-slate-400">/ {{ credit.entitle }} left</span>
                                    </span>
                                </div>
                                <div class="w-full h-1.5 bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-teal-500 to-emerald-400 rounded-full transition-all duration-500"
                                        :style="{ width: `${Math.min(100, Math.max(0, (credit.balance / (credit.entitle || 1)) * 100))}%` }">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Upcoming Holidays Card (Middle — Matching Dashboard Design) -->
                <div class="card p-4 md:p-5 flex-1 flex flex-col justify-between border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center">
                                    <i class="mdi mdi-calendar-star text-base"></i>
                                </div>
                                <div>
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Upcoming Holidays</h3>
                                    <p class="text-[10px] text-slate-400 dark:text-slate-500">Public and company holidays</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-teal-500/10 text-teal-600 dark:text-teal-400">
                                {{ dynamicHolidays.length }} Events
                            </span>
                        </div>

                        <div v-if="dynamicHolidays.length === 0" class="flex flex-col items-center justify-center py-6 text-center">
                            <i class="mdi mdi-calendar-remove-outline text-3xl text-slate-300 dark:text-slate-600 mb-1"></i>
                            <p class="text-xs font-semibold text-slate-400">No upcoming holidays</p>
                        </div>
                        <div v-else class="space-y-2.5">
                            <div v-for="(holiday, index) in dynamicHolidays.slice(0, 3)" :key="index"
                                class="flex items-center gap-3.5 p-3 rounded-xl border transition-all duration-200 group hover:shadow-sm cursor-default"
                                :class="[
                                    index === 0
                                        ? 'border-teal-200 dark:border-teal-900/50 bg-teal-50/40 dark:bg-teal-950/20'
                                        : 'border-slate-200 dark:border-slate-700/80 bg-slate-50/40 dark:bg-slate-900/20 hover:bg-slate-50 dark:hover:bg-slate-900/40'
                                ]">
                                <!-- Calendar block -->
                                <div class="w-11 h-11 rounded-xl flex flex-col items-center justify-center shrink-0 shadow-sm transition-transform duration-200 group-hover:scale-105"
                                    :class="[
                                        index === 0
                                            ? 'bg-teal-600 text-white'
                                            : 'bg-white dark:bg-slate-800 text-teal-600 dark:text-teal-400 border border-slate-200 dark:border-slate-700'
                                    ]">
                                    <span class="text-[9px] font-bold uppercase tracking-wider leading-none opacity-80">{{ holiday.monthname }}</span>
                                    <span class="text-base font-bold font-mono leading-none mt-0.5">{{ holiday.day }}</span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h4 class="text-xs font-bold text-slate-900 dark:text-white truncate">
                                        {{ holiday.title }}
                                    </h4>
                                    <div class="flex flex-wrap items-center gap-2 mt-1">
                                        <span :class="[
                                            'inline-block text-[9.5px] font-semibold px-2 py-0.5 rounded-md',
                                            holiday.type === 'Regular Holiday'
                                                ? 'bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400'
                                                : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400'
                                        ]">
                                            {{ holiday.type }}
                                        </span>
                                        <span v-if="holiday.daysRemainingText" class="text-[10px] font-medium text-slate-400 dark:text-slate-500">
                                            {{ holiday.daysRemainingText }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Next badge for first item -->
                                <span v-if="index === 0" class="shrink-0 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider bg-teal-600 text-white">
                                    Next
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Recent Applications Card (Bottom) -->
                <div class="card p-4 md:p-5 flex-1 flex flex-col justify-between border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
                                    <i class="mdi mdi-clock-check-outline text-base"></i>
                                </div>
                                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate">Recent Applications</h3>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <select v-model="selectedPeriodFilter"
                                    class="px-2 py-1 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-[10px] font-bold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-teal-500 transition-all cursor-pointer">
                                    <option value="current">Current Period</option>
                                    <option value="all">All Period</option>
                                </select>
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-teal-500/10 text-teal-600 dark:text-teal-400">
                                    {{ recentApplications.length }} Filed
                                </span>
                            </div>
                        </div>

                        <div v-if="!recentApplications.length" class="flex flex-col items-center justify-center py-6 text-center">
                            <i class="mdi mdi-text-box-remove-outline text-3xl text-slate-300 dark:text-slate-600 mb-1"></i>
                            <p class="text-xs font-semibold text-slate-400">No applications filed yet</p>
                        </div>
                        <div v-else class="space-y-2 max-h-60 overflow-y-auto pr-0.5 scrollbar">
                            <div v-for="app in recentApplications" :key="app.id"
                                @click="handleEventClick({ event: app })"
                                class="flex items-center justify-between gap-2.5 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800/80 bg-slate-50/60 dark:bg-slate-900/40 hover:border-teal-500/40 hover:bg-white dark:hover:bg-slate-800/80 transition-all cursor-pointer group">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                                        <i class="mdi text-base" :class="getAppTypeIcon(app.extendedProps?.type)"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">{{ app.displayTitle || app.title }}</p>
                                        <p class="text-[10px] text-slate-400 truncate">{{ app.start ? app.start.split('T')[0] : '---' }}</p>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[9.5px] font-extrabold uppercase tracking-wide shrink-0"
                                    :class="getStatusBadgeStyle(app.extendedProps?.status)">
                                    {{ getStatusText(app.extendedProps?.status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </aside>
        </div>

        <!-- Application Type Selector Modal (all-in-one filing flow) -->
        <ApplicationTypeSelectorModal v-model:show="store.showTypeSelectorModal.value"
            :date="store.applicationDraft.value.date" :selected-date="store.selectedDate.value"
            :filed-types="filedTypesForDate" :preset-type="quickShortcutPresetType"
            :options="scheduleData.options"
            @cancel="handleCancelTypeSelector" @proceed="handleProceedToDetailedForm" />

        <!-- Right-click Cancel Confirmation Modal -->
        <Modal v-model:show="showDeleteConfirmModal" dialog-class="max-w-sm">
            <div class="p-5 text-center space-y-4">
                <div class="w-14 h-14 rounded-2xl bg-rose-50 dark:bg-rose-950/60 border border-rose-200/60 dark:border-rose-800/40 text-rose-600 dark:text-rose-400 flex items-center justify-center mx-auto text-2xl shadow-2xs">
                    <i class="mdi mdi-alert-circle-outline"></i>
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-black text-slate-800 dark:text-slate-100">Cancel Application?</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Are you sure you want to cancel this <strong class="text-slate-800 dark:text-slate-200">{{ applicationToDelete?.title || 'timekeeping' }}</strong> application?
                    </p>
                    <p v-if="applicationToDelete?.start" class="text-[11px] font-semibold text-rose-600 dark:text-rose-400 mt-1">
                        Date: {{ applicationToDelete.start.split('T')[0] }}
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <button type="button" @click="showDeleteConfirmModal = false"
                        class="flex-1 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl transition-all">
                        Keep Application
                    </button>
                    <button type="button" @click="confirmDeleteApplication" :disabled="isDeletingApp"
                        class="flex-1 py-2.5 bg-rose-600 hover:bg-rose-700 disabled:opacity-50 text-white text-xs font-bold rounded-xl shadow-sm shadow-rose-600/20 active:scale-95 transition-all flex items-center justify-center gap-1.5">
                        <i v-if="isDeletingApp" class="mdi mdi-loading mdi-spin text-sm"></i>
                        <span>{{ isDeletingApp ? 'Cancelling...' : 'Yes, Cancel' }}</span>
                    </button>
                </div>
            </div>
        </Modal>

        <!-- Application Details View Modal (Left Click on Calendar Event) -->
        <Modal v-model:show="showAppDetailsModal" dialog-class="max-w-xl">
            <div class="flex flex-col bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl">
                <!-- Sleek Dark Header (matches ApplicationTypeSelectorModal) -->
                <div class="relative shrink-0 px-6 pt-5 pb-4 bg-slate-900 text-white border-b border-slate-800">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl border border-white/10 flex items-center justify-center shrink-0"
                                :class="APPLICATION_TYPE_COLOR_STYLES[currentTypeOption?.color]?.iconBg || 'bg-teal-500/20'">
                                <i class="text-xl leading-none"
                                    :class="[currentTypeOption?.icon || 'mdi mdi-file-document-outline', APPLICATION_TYPE_COLOR_STYLES[currentTypeOption?.color]?.iconText || 'text-teal-400']"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-lg font-bold text-white tracking-tight truncate">
                                    {{ store.currentText.value || 'Application Details' }}
                                </h3>
                                <p class="text-xs text-slate-400 mt-0.5 truncate">View detailed information of your timekeeping request</p>
                            </div>
                        </div>
                        <button type="button" @click="showAppDetailsModal = false"
                            class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-all shrink-0">
                            <i class="mdi mdi-close text-lg leading-none"></i>
                        </button>
                    </div>
                </div>

                <TabDetailView :event-details="store.eventDetails.value" :is-loading="store.isLoading.value" :tab-type="currentTab"
                    @cancel-application="handleCancelFromDetails" />
            </div>
        </Modal>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, provide, inject } from "vue";
import { useCalendar } from "@/src/composables/useCalendar";
import { useToast } from "vue-toastification";
import { useTimekeepingApplication } from "../composables/useTimekeepingApplication";
import { useTimekeepingApplicationsApi } from '../api/timekeeping_applications.api';
import { APPLICATION_TYPE_OPTIONS, APPLICATION_TYPE_COLOR_STYLES, TYPE_LABELS, statusBadgeClass, statusLabel } from '../utils/timekeeping_applications.utils';

import Modal from "@/src/components/Modal.vue";
import WelcomeBanner from "@/src/components/WelcomeBanner.vue";
import CalendarComponent from "@/src/components/calendar/CalendarComponent.vue";
import UpcomingHolidays from "../../dashboard/pages/UpcomingHolidays.vue";
import ApplicationTypeSelectorModal from '../components/modals/ApplicationTypeSelectorModal.vue';
import TabDetailView from '../components/shared/TabDetailView.vue';

const toast = useToast();
const store = useTimekeepingApplication();
const apiRequest = useTimekeepingApplicationsApi();
const { eventSources, setEventSources } = useCalendar();
const user = inject('user', ref({}));

const LOADING_DELAY = 200;
const TOAST_TIMEOUT = 3000;

const calendarRef = ref(null);
const currentTab = ref('cs');
const currentTypeOption = computed(() => APPLICATION_TYPE_OPTIONS.find((o) => o.type === currentTab.value) || null);
const sidebarTab = ref('status');
const summaryTab = ref('leaves');
const activityTab = ref('activity');
const isLoading = ref(false);
const selectedFile = ref(null);
const leaveInfo = ref({});
const currentEventInfo = ref({});
const quickShortcutPresetType = ref(null);

const toDateStr = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;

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

// WelcomeBanner badges — mirrors the Employee Dashboard's header pattern
const headerBadges = computed(() => [
    { label: `ID: ${user.value?.empid || '---'}`, icon: 'user' },
    totalStats.value.pending > 0
        ? { label: `${totalStats.value.pending} pending request${totalStats.value.pending !== 1 ? 's' : ''}`, icon: 'calendar', type: 'amber' }
        : { label: 'All caught up', icon: 'calendar' },
]);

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

const selectedPeriodFilter = ref('current');

const recentApplications = computed(() => {
    let apps = (scheduleData.applications || []).filter((app) => {
        const type = app.extendedProps?.type;
        return type && ['cs', 'aa', 'ot', 'obt', 'leave'].includes(type);
    });

    if (selectedPeriodFilter.value === 'current' && scheduleData.cutoffPeriod?.period_start && scheduleData.cutoffPeriod?.period_end) {
        const cStart = scheduleData.cutoffPeriod.period_start;
        const cEnd = scheduleData.cutoffPeriod.period_end;
        apps = apps.filter((app) => {
            const dateStr = (app.start || app.date || '').slice(0, 10);
            return dateStr >= cStart && dateStr <= cEnd;
        });
    }

    // Sort descending by start date (newest first)
    apps.sort((a, b) => {
        const dateA = new Date(a.start || a.date || 0).getTime();
        const dateB = new Date(b.start || b.date || 0).getTime();
        return dateB - dateA;
    });

    return apps.map((app) => {
        const type = app.extendedProps?.type;
        const displayTitle = (type && TYPE_LABELS[type]) ? TYPE_LABELS[type] : app.title;
        return {
            ...app,
            displayTitle: displayTitle || 'Application',
        };
    });
});

const dynamicHolidays = computed(() => {
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    return (scheduleData.holidays || []).map((h) => {
        const dateObj = h.date ? new Date(h.date) : (h.start ? new Date(h.start) : null);
        const monthname = h.monthname || (dateObj && !isNaN(dateObj.getTime()) ? dateObj.toLocaleString('en-US', { month: 'short' }).toUpperCase() : 'HOL');
        const day = h.day || (dateObj && !isNaN(dateObj.getTime()) ? dateObj.getDate() : '');

        let daysRemainingText = '';
        if (dateObj && !isNaN(dateObj.getTime())) {
            const hDate = new Date(dateObj);
            hDate.setHours(0, 0, 0, 0);
            const diffTime = hDate.getTime() - today.getTime();
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            if (diffDays === 0) {
                daysRemainingText = 'Today';
            } else if (diffDays === 1) {
                daysRemainingText = 'Tomorrow';
            } else if (diffDays <= 30) {
                daysRemainingText = `${diffDays} days away`;
            } else {
                const weeks = Math.floor(diffDays / 7);
                daysRemainingText = `~${weeks} week${weeks !== 1 ? 's' : ''}`;
            }
        }

        return {
            ...h,
            monthname,
            day,
            daysRemainingText,
            title: h.title || h.name || 'Holiday',
            type: h.type || h.holiday_type || 'Holiday'
        };
    });
});

const getStatusBadgeStyle = (status) => {
    switch (Number(status)) {
        case 1:
            return 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40';
        case 2:
            return 'bg-rose-50 text-rose-600 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200/60 dark:border-rose-800/40';
        default:
            return 'bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40';
    }
};

const getStatusText = (status) => {
    switch (Number(status)) {
        case 1:
            return 'Approved';
        case 2:
            return 'Declined';
        default:
            return 'Pending';
    }
};

const getAppTypeIcon = (type) => {
    switch (type) {
        case 'cs': return 'mdi-swap-horizontal text-indigo-500';
        case 'aa': return 'mdi-alert-circle-outline text-amber-500';
        case 'ot': return 'mdi-clock-fast text-orange-500';
        case 'obt': return 'mdi-airplane text-sky-500';
        case 'leave': return 'mdi-calendar-blank-outline text-emerald-500';
        default: return 'mdi-file-document-outline text-slate-500';
    }
};

const approvalRate = computed(() => {
    const { total, approved } = totalStats.value;
    return total > 0 ? Math.round((approved / total) * 100) : 0;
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
    try {
        isLoading.value = true;
        const response = await apiRequest.getShiftSchedule();
        Object.assign(scheduleData, {
            applications: response.application || [],
            options: response.options || {},
            cutoffPeriod: response.cutoff_period || {},
            holidays: response.holidays || [],
            appStatus: response.app_stat || [],
            leaveCredits: response.leaves || { data: [] },
            schedule: response.schedule || []
        });
        setEventSources([
            { events: response.schedule || [], color: '#d97706' },
            { events: scheduleData.applications, color: '#10b981' }
        ]);
    } catch (error) {
        console.error('Error loading schedule:', error);
        toast.error('Failed to load schedule data.');
    } finally {
        isLoading.value = false;
    }
};

// Date-Click Filing Flow: clicking a calendar day opens the Application Type Selector
// (5 color-coded type cards) before the detailed per-type form — see spec §5.
const filedTypesForDate = computed(() => {
    const dateStr = store.applicationDraft.value?.date;
    if (!dateStr) return [];
    return scheduleData.applications
        .filter((app) => (app.start || '').slice(0, 10) === dateStr)
        .map((app) => app.extendedProps?.type)
        .filter(Boolean);
});

const handleDateSelect = (info) => {
    currentEventInfo.value = info;
    const startDate = new Date(info.startStr);
    const endDate = new Date(info.end ?? info.startStr);
    store.selectedDate.value = { startDate: toDateStr(startDate), endDate: toDateStr(endDate) };
    quickShortcutPresetType.value = null;
    store.openTypeSelectorModal(toDateStr(startDate));
};

const handleCancelTypeSelector = () => {
    quickShortcutPresetType.value = null;
    store.closeTypeSelectorModal();
};

const appSubmitted = (data) => {
    store.isLoading.value = true;
    apiRequest.submitApplication(data).then((res) => {
        toast.success(res.message, { timeout: TOAST_TIMEOUT });
        loadSchedule();
    }).catch((error) => {
        toast.error(error.original?.response?.data?.message || error.message || 'Submission failed.', { timeout: TOAST_TIMEOUT });
    }).finally(() => {
        store.isLoading.value = false;
    });
};

const handleProceedToDetailedForm = (payload) => {
    store.showTypeSelectorModal.value = false;
    quickShortcutPresetType.value = null;

    // ApplicationTypeSelectorModal.vue's buildSubmissionPayload() shapes the real
    // { additional, data } contract per type; this is just a safety net.
    if (!payload.submission) {
        toast.warning(`${TYPE_LABELS[payload.type] || 'This application type'} filing isn't wired to live submission yet.`, { timeout: TOAST_TIMEOUT });
        return;
    }

    const submitData = { ...payload.submission };
    if (payload.attachment) submitData.file = payload.attachment;

    appSubmitted(submitData);
};

// Quick Filing Shortcuts — jump straight to the type selector modal for today
const quickFilingOptions = APPLICATION_TYPE_OPTIONS;
const handleQuickFilingShortcut = (type) => {
    const todayStr = toDateStr(new Date());
    store.selectedDate.value = { startDate: todayStr, endDate: todayStr };
    quickShortcutPresetType.value = type;
    store.openTypeSelectorModal(todayStr);
};

// Recent Activity — derived from already-loaded filed applications, most recent first
const recentActivity = computed(() => {
    return [...scheduleData.applications]
        .sort((a, b) => new Date(b.start) - new Date(a.start))
        .slice(0, 6)
        .map((app) => ({
            id: app.extendedProps?.id ?? app.id,
            label: TYPE_LABELS[app.extendedProps?.type] || 'Application',
            icon: app.extendedProps?.icon,
            status: app.extendedProps?.status,
            date: app.start,
        }));
});

// Filing Trends — daily filing volume across the active cutoff period, rendered as a sparkline
const SPARK_W = 64, SPARK_H = 28, SPARK_PAD = 4;
const filingTrendCounts = computed(() => {
    const { period_start, period_end } = scheduleData.cutoffPeriod;
    if (!period_start || !period_end) return [];
    const counts = [];
    const cur = new Date(period_start);
    const end = new Date(period_end);
    let safety = 0;
    while (cur <= end && safety < 62) {
        const dayStr = toDateStr(cur);
        counts.push(scheduleData.applications.filter((a) => (a.start || '').slice(0, 10) === dayStr).length);
        cur.setDate(cur.getDate() + 1);
        safety++;
    }
    return counts;
});
const filingTrendPoints = computed(() => {
    const counts = filingTrendCounts.value;
    if (!counts.length) return [];
    const max = Math.max(1, ...counts);
    const stepX = counts.length > 1 ? (SPARK_W - SPARK_PAD * 2) / (counts.length - 1) : 0;
    return counts.map((c, i) => ({
        x: SPARK_PAD + i * stepX,
        y: SPARK_H - SPARK_PAD - (c / max) * (SPARK_H - SPARK_PAD * 2),
    }));
});
const filingTrendLinePath = computed(() => {
    const pts = filingTrendPoints.value;
    if (!pts.length) return '';
    return pts.map((p, i) => `${i === 0 ? 'M' : 'L'}${p.x.toFixed(1)},${p.y.toFixed(1)}`).join(' ');
});
const filingTrendAreaPath = computed(() => {
    const pts = filingTrendPoints.value;
    if (pts.length < 2) return '';
    const first = pts[0], last = pts[pts.length - 1];
    return `M${first.x.toFixed(1)},${SPARK_H} ` + pts.map((p) => `L${p.x.toFixed(1)},${p.y.toFixed(1)}`).join(' ') + ` L${last.x.toFixed(1)},${SPARK_H} Z`;
});
const filingTrendEndPoint = computed(() => filingTrendPoints.value[filingTrendPoints.value.length - 1] || null);

const showDeleteConfirmModal = ref(false);
const applicationToDelete = ref(null);
const isDeletingApp = ref(false);

const handleEventContextMenu = ({ event, jsEvent }) => {
    if (jsEvent && typeof jsEvent.preventDefault === 'function') {
        jsEvent.preventDefault();
    }
    const app = event?.extendedProps?.isApplication ? event : (event?.extendedProps ? event : null);
    if (!app) return;

    applicationToDelete.value = app;
    showDeleteConfirmModal.value = true;
};

const confirmDeleteApplication = async () => {
    if (!applicationToDelete.value) return;
    const appId = applicationToDelete.value.extendedProps?.id || applicationToDelete.value.id;
    const appType = applicationToDelete.value.extendedProps?.type || currentTab.value || 'cs';

    isDeletingApp.value = true;
    try {
        const res = await apiRequest.cancelApplication(appId, appType);
        showDeleteConfirmModal.value = false;
        toast.success(res?.message || 'Application cancelled successfully', { timeout: TOAST_TIMEOUT });
        await loadSchedule();
    } catch (error) {
        toast.error(error?.message || 'Failed to cancel application', { timeout: TOAST_TIMEOUT });
    } finally {
        isDeletingApp.value = false;
    }
};

const showAppDetailsModal = ref(false);

const handleEventClick = async ({ event }) => {
    if (!event.extendedProps?.isApplication) return;
    currentTab.value = event.extendedProps.type || 'cs';
    eventState.isEventClick = true;
    const result = await executeViewApplication(event, currentTab.value, 1, 'eventClick');
    eventState.details = result;
    currentEventInfo.value = event;
    showAppDetailsModal.value = true;
};

const handleCancelFromDetails = (type) => {
    showAppDetailsModal.value = false;
    applicationToDelete.value = {
        id: store.eventDetails.value.id,
        title: store.currentText.value || TYPE_LABELS[type] || 'Application',
        start: store.eventDetails.value.date || '',
        extendedProps: {
            id: store.eventDetails.value.id,
            type: type || currentTab.value || 'cs'
        }
    };
    showDeleteConfirmModal.value = true;
};

const handleEventDrop = (info) => info.revert();
const handleAddNewRequest = (type) => store.checkExistingApplication(type, store.selectedDate.value).then(stopLoading);
const handleBackToList = () => { store.showNewRequestForm.value = false; store.appDetails.value = false; store.isLoading.value = true; stopLoading(); };
const handleAppSelected = (app) => { store.setAppSelected(app, currentTab.value); eventState.details = store.eventDetails.value; stopLoading(); };
const handleCancelApplication = (type) => {
    applicationToDelete.value = {
        id: store.eventDetails.value.id,
        title: store.currentText.value || TYPE_LABELS[type] || 'Application',
        start: store.eventDetails.value.date || '',
        extendedProps: {
            id: store.eventDetails.value.id,
            type: type || currentTab.value || 'cs'
        }
    };
    showDeleteConfirmModal.value = true;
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
