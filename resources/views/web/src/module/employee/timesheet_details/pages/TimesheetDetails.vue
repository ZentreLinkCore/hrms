<template>
    <!-- Mobile View -->
    <TimesheetDetailsMobile v-if="isMobile" />

    <!-- Desktop View -->
    <div v-else class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
        <!-- 1. Header Area (Breadcrumb + Hero Title Banner) -->
        <timesheet-details-header />

        <!-- 2. Integrated Control Toolbar (Period Selector & Actions) -->
        <div
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-3">
                    <period-component :change_period_flag="timesheetStore.timesheet.value.period?.check_period_flag"
                        :data="{
                            period: timesheetStore.timesheet.value.period,
                            selectedCutoffPeriod: timesheetStore.selectedCutoffPeriod.value
                        }" @periodChanged="onPeriodChanged" />
                </div>

                <div class="flex items-center gap-2">
                    <button v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length" type="button"
                        class="px-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-350 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm cursor-pointer"
                        @click="exportTimesheet" title="Export to Excel">
                        <i class="mdi mdi-export-variant text-base"></i>
                        <span>Export</span>
                    </button>

                    <button v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length" type="button"
                        class="px-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-350 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm cursor-pointer"
                        @click="printTimesheet" title="Print Timesheet">
                        <i class="mdi mdi-printer text-base"></i>
                        <span>Print</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 3. Metrics Summary Dashboard (Grand Totals) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4"
            v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length">
            <!-- Regular Scheduled Hours -->
            <div
                class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div
                    class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-clock-outline text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
                        {{ timesheetStore.timesheet.value.timesheets.grandtotal?.reghrs ?? 0 }}
                    </p>
                    <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Regular Hrs
                    </p>
                </div>
            </div>

            <!-- Actual Worked Hours -->
            <div
                class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div
                    class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-briefcase-check-outline text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
                        {{ timesheetStore.timesheet.value.timesheets.grandtotal?.acthrs ?? 0 }}
                    </p>
                    <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Actual
                        Worked</p>
                </div>
            </div>

            <!-- Overtime Hours -->
            <div
                class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div
                    class="w-10 h-10 rounded-xl bg-purple-500/10 dark:bg-purple-500/20 text-purple-650 dark:text-purple-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-clock-fast text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
                        {{ timesheetStore.timesheet.value.timesheets.grandtotal?.ot ?? 0 }}
                    </p>
                    <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Overtime
                        Hrs</p>
                </div>
            </div>

            <!-- Late and Undertime Hours -->
            <div
                class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
                <div
                    class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-alert-circle-outline text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
                        {{ timesheetStore.timesheet.value.timesheets.grandtotal?.late ?? 0 }} / {{
                            timesheetStore.timesheet.value.timesheets.grandtotal?.ut ?? 0 }}
                    </p>
                    <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Late / UT
                        Hrs</p>
                </div>
            </div>

            <!-- Absent Days -->
            <div
                class="flex items-center gap-3.5 p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md col-span-2 lg:col-span-1">
                <div
                    class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-450 flex items-center justify-center shrink-0">
                    <i class="mdi mdi-account-off-outline text-xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-lg font-black text-slate-900 dark:text-white leading-tight">
                        {{ timesheetStore.timesheet.value.timesheets.grandtotal?.absent ?? 0 }}
                    </p>
                    <p class="text-[10px] font-bold text-slate-450 uppercase tracking-wider truncate mt-0.5">Absent Days
                    </p>
                </div>
            </div>
        </div>

        <!-- 4. Main Content Sheet (Timesheet Records Table) -->
        <div
            class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden relative flex flex-col min-h-[720px]">
            <!-- Glassmorphic Loading Overlay -->
            <div v-if="timesheetStore.isLoading.value"
                class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-white/60 dark:bg-slate-900/60 backdrop-blur-[2px] rounded-2xl transition-all duration-300">
                <div class="flex flex-col items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full border-4 border-teal-500/20 border-t-teal-500 border-r-teal-500 animate-spin">
                    </div>
                    <span
                        class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest animate-pulse">Loading...</span>
                </div>
            </div>

            <!-- Profile Header & Navigation Tab Row (Responsive grid layout) -->
            <div
                class="p-5 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/10 grid grid-cols-1 md:grid-cols-2 items-center justify-between gap-4">
                <!-- Left: Employee detail summary banner -->
                <div class="flex items-center gap-3.5" v-if="user">
                    <div class="relative shrink-0">
                        <div
                            class="w-11 h-11 rounded-xl bg-slate-200 dark:bg-slate-700 border border-slate-250 dark:border-slate-650 flex items-center justify-center text-sm font-black text-slate-700 dark:text-slate-200 overflow-hidden">
                            <img v-if="user.profile" class="w-full h-full object-cover" :src="profileImage" alt="" />
                            <span v-else>
                                {{ user.fullname?.charAt(0) }}{{ user.fullname?.split(' ')[1]?.charAt(0) || '' }}
                            </span>
                        </div>
                        <span
                            class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-500 border border-white dark:border-slate-800"></span>
                    </div>

                    <div>
                        <h5 class="text-xs font-black text-slate-900 dark:text-white mb-0.5">
                            {{ user.fullname }}
                        </h5>
                        <div
                            class="flex flex-wrap items-center gap-1.5 text-[11px] text-slate-400 dark:text-slate-500 font-semibold uppercase">
                            <span class="tracking-wider text-teal-600 dark:text-teal-400">{{ user.empid }}</span>
                            <span>•</span>
                            <span>{{ user.position }}</span>
                            <span v-if="user.unit">•</span>
                            <span v-if="user.unit" class="text-slate-500 dark:text-slate-450">{{ user.unit }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Segmented Tab Navigation aligned to the right -->
                <div class="flex md:justify-end w-full">
                    <div
                        class="flex items-center bg-slate-200/60 dark:bg-slate-900 border border-slate-200/50 dark:border-slate-700/60 rounded-xl p-0.5">
                        <button type="button"
                            class="px-4 py-1.5 rounded-lg text-xs font-black transition-all duration-200 flex items-center gap-1.5 cursor-pointer"
                            :class="activeTab === 1 ? 'bg-white dark:bg-slate-800 text-teal-600 dark:text-teal-400 shadow-sm' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'"
                            @click="activeTab = 1">
                            <i class="mdi mdi-calendar-text text-sm"></i>
                            <span>Timesheet</span>
                        </button>
                        <button type="button"
                            class="px-4 py-1.5 rounded-lg text-xs font-black transition-all duration-200 flex items-center gap-1.5 cursor-pointer"
                            :class="activeTab === 2 ? 'bg-white dark:bg-slate-800 text-teal-600 dark:text-teal-400 shadow-sm' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'"
                            @click="activeTab = 2">
                            <i class="mdi mdi-clipboard-text-clock-outline text-sm"></i>
                            <span>Applications</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Records Table Section -->
            <div class="grow flex flex-col">
                <div v-if="timesheetStore.timesheet.value.timesheets?.timesheet_records?.length"
                    class="grow flex flex-col">
                    <simplebar style="max-height: 800px; overflow-y: auto;" class="grow">
                        <timesheet-details-table :timesheet="timesheetStore.timesheet.value"
                            :show-columns="activeTab" />
                    </simplebar>
                </div>

                <!-- Empty State View -->
                <div v-else class="grow flex flex-col items-center justify-center py-10 p-6 text-center"
                    style="min-height: 500px;">
                    <div
                        class="w-14 h-14 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-400 dark:text-slate-500 rounded-2xl flex items-center justify-center text-2xl mb-4 shadow-sm">
                        <i class="mdi mdi-calendar-blank-outline"></i>
                    </div>
                    <h5 class="text-sm font-black text-slate-800 dark:text-white mb-1.5">No Timesheet Data</h5>
                    <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm">
                        There are no timesheet records available for this period.
                    </p>
                </div>
            </div>
        </div>

        <!-- Print-only static table layout -->
        <div id="printTable" class="print-only"
            v-if="user && timesheetStore.timesheet.value.timesheets?.timesheet_records?.length">
            <div style="font-family: Arial, Helvetica, sans-serif; border-bottom: 2px solid #000; padding-bottom: 8px;">
                <p style="text-align: center; font-size: 20px; font-weight: bold; margin: 0;">
                    Start Up Builder Software Solutions Inc.
                </p>
                <p style="text-align: center; font-size: 14px; margin: 5px 0 10px 0;">
                    Mandaue City Cebu
                </p>
                <p style="font-weight: bold; font-size: 16px; margin: 15px 0 0 0;">
                    Timekeeping - Timesheet Details Report ({{ activeTab === 1 ? 'Work Hours' : 'Applications' }})
                </p>
            </div><br>

            <div style="font-family: Arial, Helvetica, sans-serif; margin-bottom: 15px;">
                <table style="width: 100%; border: none; font-size: 11px; line-height: 1.6;">
                    <tr>
                        <td style="font-weight: bold; width: 120px; border: none; padding: 2px 0;">Employee Name:</td>
                        <td style="border: none; padding: 2px 0;">{{ user.fullname }}</td>
                        <td style="font-weight: bold; width: 120px; border: none; padding: 2px 0;">Period Range:</td>
                        <td style="border: none; padding: 2px 0;">{{
                            timesheetStore.timesheet.value?.period?.period_start }} ~ {{
                                timesheetStore.timesheet.value?.period?.period_end }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; border: none; padding: 2px 0;">Employee ID:</td>
                        <td style="border: none; padding: 2px 0;">{{ user.empid }}</td>
                        <td style="font-weight: bold; border: none; padding: 2px 0;">Position:</td>
                        <td style="border: none; padding: 2px 0;">{{ user.position }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; border: none; padding: 2px 0;">Department:</td>
                        <td colspan="3" style="border: none; padding: 2px 0;">{{ user.unit || '-' }}</td>
                    </tr>
                </table>
            </div>

            <!-- Static Printable Table -->
            <table
                style="border-collapse: collapse; font-family: Arial, Helvetica, sans-serif; font-size: 10px; width: 100%; border: 1px solid #000;">
                <thead>
                    <tr style="background-color: #f1f5f9;">
                        <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                            Date</th>
                        <th style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                            Status</th>
                        <th style="padding: 6px 4px; text-align: left; border: 1px solid #000; font-weight: bold;">Shift
                            Type</th>

                        <!-- Tab 1 Columns -->
                        <template v-if="activeTab === 1">
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Shift Hrs</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Time In</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Time Out</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Actual</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Excess</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Late</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Undertime</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                NP</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                NPOT</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                OT</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Absent</th>
                        </template>

                        <!-- Tab 2 Columns -->
                        <template v-if="activeTab === 2">
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Leaves</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Change Shift</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Attendance Adj.</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Overtime</th>
                            <th
                                style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">
                                Official Business</th>
                        </template>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(entry, index) in timesheetStore.timesheet.value.timesheets?.timesheet_records"
                        :key="index">
                        <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.monthstr }}
                            {{ entry.daynum
                            }}</td>
                        <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.status }}
                        </td>
                        <td style="padding: 5px 4px; text-align: left; border: 1px solid #000;">
                            <span v-if="entry.application.cs?.status === 1"><s>{{ entry.shift }}</s> &rarr; {{
                                entry.application.cs?.newshift_str }}</span>
                            <span v-else>{{ entry.shift }}</span>
                        </td>

                        <!-- Tab 1 Data -->
                        <template v-if="activeTab === 1">
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.whrs?.hrs
                                ?? '-' }}</td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.timein ??
                                '-' }}</td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.timeout
                                ?? '-' }}</td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{
                                entry.acthrs?.hrs ?? '-' }}</td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{
                                entry.excess?.hrs ?? '-' }}</td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.late?.hrs
                                ?? '-' }}</td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.ut?.hrs
                                ?? '-' }}</td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.np?.hrs
                                ?? '-' }}</td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.npot?.hrs
                                ?? '-' }}</td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.ot?.hrs
                                ?? '-' }}</td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">{{ entry.absent ??
                                '-' }}</td>
                        </template>

                        <!-- Tab 2 Data -->
                        <template v-if="activeTab === 2">
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">
                                <span v-if="entry.application.leave">{{ entry.application.leave.statusStr }} ({{
                                    entry.application.leave.type }})</span>
                                <span v-else>-</span>
                            </td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">
                                <span v-if="entry.application.cs">{{ entry.application.cs.statusStr }} ({{
                                    entry.application.cs.newshift_str }})</span>
                                <span v-else>-</span>
                            </td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">
                                <span v-if="entry.application.aa">{{ entry.application.aa.statusStr }} (IN: {{
                                    entry.application.aa.stime }} - OUT: {{ entry.application.aa.etime }})</span>
                                <span v-else>-</span>
                            </td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">
                                <span v-if="entry.application.ot">{{ entry.application.ot.statusStr }} ({{
                                    entry.application.ot.planhrs }} hrs)</span>
                                <span v-else>-</span>
                            </td>
                            <td style="padding: 5px 4px; text-align: center; border: 1px solid #000;">
                                <span v-if="entry.application.obt">{{ entry.application.obt.statusStr }} ({{
                                    entry.application.obt.obt_type }})</span>
                                <span v-else>-</span>
                            </td>
                        </template>
                    </tr>

                    <!-- Totals Row for Tab 1 -->
                    <tr v-if="activeTab === 1" style="font-weight: bold; background-color: #f8fafc;">
                        <td colspan="3"
                            style="padding: 6px 4px; text-align: right; border: 1px solid #000; font-weight: bold;">
                            Total
                            Summary:</td>
                        <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">{{
                            timesheetStore.timesheet.value.timesheets?.grandtotal.reghrs }}</td>
                        <td style="padding: 6px 4px; text-align: center; border: 1px solid #000;">-</td>
                        <td style="padding: 6px 4px; text-align: center; border: 1px solid #000;">-</td>
                        <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">{{
                            timesheetStore.timesheet.value.timesheets?.grandtotal.acthrs }}</td>
                        <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">{{
                            timesheetStore.timesheet.value.timesheets?.grandtotal.excess }}</td>
                        <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">{{
                            timesheetStore.timesheet.value.timesheets?.grandtotal.late }}</td>
                        <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">{{
                            timesheetStore.timesheet.value.timesheets?.grandtotal.ut }}</td>
                        <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">{{
                            timesheetStore.timesheet.value.timesheets?.grandtotal.np }}</td>
                        <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">{{
                            timesheetStore.timesheet.value.timesheets?.grandtotal.npot }}</td>
                        <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">{{
                            timesheetStore.timesheet.value.timesheets?.grandtotal.ot }}</td>
                        <td style="padding: 6px 4px; text-align: center; border: 1px solid #000; font-weight: bold;">{{
                            timesheetStore.timesheet.value.timesheets?.grandtotal.absent }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref, inject, computed, onMounted } from "vue";
import { useToast } from "primevue/usetoast";
import { useRoute, useRouter } from "vue-router";
import * as XLSX from "xlsx";
import simplebar from "simplebar-vue";

import { useEmployeeTimesheet } from "../composables/useEmployeeTimesheet";
import PeriodComponent from "@/src/components/custom/PeriodComponent.vue";
import TimesheetDetailsHeader from "../components/TimesheetDetailsHeader.vue";
import TimesheetDetailsTable from "../components/TimesheetDetailsTable.vue";
import TimesheetDetailsMobile from "@mobile/src/module/employee/timesheet_details/pages/TimesheetDetailsMobile.vue";

// Store & Router
const timesheetStore = useEmployeeTimesheet();
const router = useRouter();
const route = useRoute();

// Injections
const isMobileRef = inject('isMobile', null);
const isMobile = computed(() => isMobileRef?.value ?? false);
const printContent = inject('printContent', null);
const user = inject('user');

// State
const toast = useToast();
const activeTab = ref(1);
const periodChanged = ref({});

const profileImage = computed(() => {
    const profile = user.value?.profile;
    if (!profile || profile.trim() === '') {
        return '/assets/images/profile/default.webp';
    }
    if (profile.startsWith('http://') || profile.startsWith('https://') || profile.startsWith('/') || profile.startsWith('data:')) {
        return profile;
    }
    return `/assets/images/profile/${profile}`;
});

// Methods
const onPeriodChanged = async (params) => {
    periodChanged.value = params;

    const routeParams = {
        from: timesheetStore.timesheet.value.period?.period_start,
        to: timesheetStore.timesheet.value.period?.period_end,
    };

    handleOnPeriodChange(routeParams, params);
};

const handleOnPeriodChange = async (routeParams, params) => {
    timesheetStore.isLoading.value = true;
    await timesheetStore.fetchTimesheetDetails({ ...routeParams, ...params });
    const updateRouteParams = {
        from: timesheetStore.timesheet.value.period?.period_start,
        to: timesheetStore.timesheet.value.period?.period_end,
    };

    router.push({
        path: "/employee/timesheet-details",
        query: updateRouteParams,
    });
};

// Export and Print handlers
const exportTimesheet = () => {
    const employeeName = user.value?.fullname || 'Employee';
    const fromDate = timesheetStore.timesheet.value?.period?.period_start || '';
    const toDate = timesheetStore.timesheet.value?.period?.period_end || '';
    const tabName = activeTab.value === 1 ? 'Timesheet' : 'Applications';

    const filename = `${employeeName} - Timesheet Details (${tabName}) ${fromDate}_${toDate}`
        .replace(/[\s/\\?%*:|"<>]/g, '_') + '.xlsx';

    const table = document.getElementById("printTable");
    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "Timesheet" });
        XLSX.writeFile(workbook, filename);
        toast.add({ severity: 'success', summary: 'Export Successful', detail: 'Timesheet details exported to Excel', life: 3000 });
    } else {
        toast.add({ severity: 'error', summary: 'Export Failed', detail: 'Print table markup not found', life: 3000 });
    }
};

const printTimesheet = () => {
    if (printContent) {
        printContent("printTable");
    } else {
        window.print();
    }
};

onMounted(() => {
    if (route.query.from && route.query.to) {
        timesheetStore.fetchTimesheetDetails({
            from: route.query.from,
            to: route.query.to,
        });
    }
});
</script>

<style scoped>
.page-content {
    width: 100%;
}

.print-only {
    display: none !important;
}
</style>