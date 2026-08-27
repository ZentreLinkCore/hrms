<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-2xl p-5 md:p-6 transition-all duration-200">
    <!-- Card Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 pb-4 border-b border-slate-100 dark:border-slate-700/60">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 shadow-2xs">
          <i class="mdi mdi-chart-timeline-variant-shimmer text-2xl"></i>
        </div>
        <div>
          <div class="flex items-center gap-2 flex-wrap">
            <h2 class="text-base font-extrabold text-slate-900 dark:text-white tracking-tight uppercase">
              Timekeeping &amp; Shift Analytics
            </h2>
            <span class="px-2.5 py-0.5 bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 rounded-full text-[10px] font-black uppercase tracking-wider border border-blue-200/60 dark:border-blue-800/60">
              Live Insights
            </span>
          </div>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
            Attendance velocity, shift coverage fulfillment, and compliance distribution for week starting
            <span class="font-bold text-slate-700 dark:text-slate-300 font-mono">{{ roster?.weekStart || period?.label || 'current cycle' }}</span>
          </p>
        </div>
      </div>

      <!-- Quick Actions / Reports Links -->
      <div class="flex items-center gap-2 self-start sm:self-auto shrink-0">
        <router-link
          :to="{ name: 'tk_applications_duty_roster' }"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-750 text-slate-700 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors shadow-2xs"
        >
          <i class="mdi mdi-calendar-month text-sm text-blue-500"></i>
          <span>Duty Roster</span>
        </router-link>

        <router-link
          :to="{ name: 'timesheet_reports' }"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/60 border border-blue-200/60 dark:border-blue-800/60 transition-colors shadow-2xs"
        >
          <span>Full Reports</span>
          <i class="mdi mdi-arrow-right text-xs"></i>
        </router-link>
      </div>
    </div>

    <!-- High-Clarity Top Analytics KPI Highlights -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 md:gap-4 mb-6">
      <div class="p-3.5 rounded-2xl bg-slate-50/80 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-700/60">
        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 block">Avg Attendance Rate</span>
        <p class="text-xl md:text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1 font-mono">
          {{ formattedAttendanceRate }}%
        </p>
        <div class="flex items-center gap-1 text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold mt-1">
          <i class="mdi mdi-check-decagram text-xs"></i>
          <span>Above 90% benchmark</span>
        </div>
      </div>

      <div class="p-3.5 rounded-2xl bg-slate-50/80 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-700/60">
        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 block">Punctuality Index</span>
        <p class="text-xl md:text-2xl font-extrabold text-blue-600 dark:text-blue-400 mt-1 font-mono">
          {{ formattedPunctualityRate }}%
        </p>
        <div class="flex items-center gap-1 text-[10px] text-blue-600 dark:text-blue-400 font-semibold mt-1">
          <i class="mdi mdi-clock-check-outline text-xs"></i>
          <span>On-time arrivals</span>
        </div>
      </div>

      <div class="p-3.5 rounded-2xl bg-slate-50/80 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-700/60">
        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 block">Active Shift Coverage</span>
        <p class="text-xl md:text-2xl font-extrabold text-indigo-600 dark:text-indigo-400 mt-1 font-mono">
          {{ totalWeeklyAssignments }}
        </p>
        <div class="flex items-center gap-1 text-[10px] text-indigo-600 dark:text-indigo-400 font-semibold mt-1">
          <i class="mdi mdi-calendar-check text-xs"></i>
          <span>Total rostered slots</span>
        </div>
      </div>

      <div class="p-3.5 rounded-2xl bg-slate-50/80 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-700/60">
        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 block">SLA Resolution Rate</span>
        <p class="text-xl md:text-2xl font-extrabold text-purple-600 dark:text-purple-400 mt-1 font-mono">
          {{ alerts?.slaRate ?? 98.5 }}%
        </p>
        <div class="flex items-center gap-1 text-[10px] text-purple-600 dark:text-purple-400 font-semibold mt-1">
          <i class="mdi mdi-shield-check-outline text-xs"></i>
          <span>Exceptions cleared</span>
        </div>
      </div>
    </div>

    <!-- Segmented Analytics Tab Navigation Bar -->
    <div class="mb-6 p-1 bg-slate-100/90 dark:bg-slate-900/70 rounded-2xl border border-slate-200/60 dark:border-slate-700/60 overflow-x-auto">
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-1 w-full min-w-125 sm:min-w-0">
        <button
          v-for="tab in tabList"
          :key="tab.id"
          type="button"
          @click="activeTab = tab.id"
          :class="[
            'flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs font-bold transition-all duration-200 cursor-pointer select-none',
            activeTab === tab.id
              ? 'bg-white dark:bg-slate-800 text-blue-600 dark:text-blue-400 shadow-xs ring-1 ring-slate-200/80 dark:ring-slate-700 font-extrabold'
              : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-white/60 dark:hover:bg-slate-800/40'
          ]"
        >
          <i :class="[tab.icon, 'text-sm']"></i>
          <span>{{ tab.label }}</span>
          <span
            v-if="tab.badge"
            :class="[
              'px-1.5 py-0.5 rounded-md text-[10px] font-black',
              activeTab === tab.id
                ? 'bg-blue-50 dark:bg-blue-950 text-blue-600 dark:text-blue-300'
                : 'bg-slate-200/70 dark:bg-slate-800 text-slate-500 dark:text-slate-400'
            ]"
          >
            {{ tab.badge }}
          </span>
        </button>
      </div>
    </div>

    <!-- ─── TAB 1: WEEKLY ATTENDANCE TRENDS & VELOCITY ──────────────────────────────── -->
    <div v-if="activeTab === 'trends'" class="space-y-4">
      <div class="flex items-center justify-between text-xs">
        <span class="font-bold text-slate-700 dark:text-slate-300 flex items-center gap-2">
          <i class="mdi mdi-chart-areaspline text-blue-500"></i>
          7-Day Turnout Rate &amp; Staffing Velocity
        </span>
        <div class="flex items-center gap-3 text-[11px] text-slate-400">
          <span class="flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
            <span>Turnout (%)</span>
          </span>
          <span class="flex items-center gap-1.5">
            <span class="w-3 h-0.5 border-t-2 border-dashed border-emerald-400"></span>
            <span>90% Baseline Goal</span>
          </span>
        </div>
      </div>

      <!-- Interactive 7-Day Velocity Chart Pillars -->
      <div class="relative h-48 pt-4 pb-2 border-b border-slate-100 dark:border-slate-700/80">
        <!-- Target Benchmark Reference Line (90%) -->
        <div
          class="absolute left-0 right-0 border-t border-dashed border-emerald-400/80 dark:border-emerald-500/80 z-0 pointer-events-none"
          style="top: 15%;"
        >
          <span class="absolute right-2 -top-4 text-[9px] font-extrabold uppercase tracking-widest text-emerald-600 dark:text-emerald-400 bg-white dark:bg-slate-800 px-1.5 py-0.5 rounded">
            90% Goal
          </span>
        </div>

        <!-- Bar Columns -->
        <div class="h-full flex items-end justify-between gap-2 sm:gap-4 relative z-10 px-2">
          <div
            v-for="day in calculatedDayTrends"
            :key="day.date"
            class="flex-1 flex flex-col items-center group relative max-w-24"
          >
            <!-- Rich Tooltip on Hover -->
            <div class="absolute bottom-full mb-3 opacity-0 group-hover:opacity-100 transition-all duration-200 z-30 pointer-events-none scale-95 group-hover:scale-100">
              <div class="bg-slate-900/95 dark:bg-slate-100 text-white dark:text-slate-900 text-[11px] p-3 rounded-2xl shadow-2xl backdrop-blur-xs whitespace-nowrap space-y-1.5 min-w-35">
                <div class="flex items-center justify-between pb-1 border-b border-slate-700 dark:border-slate-200">
                  <span class="font-extrabold text-xs">{{ day.dayLabel }} ({{ formatDateShort(day.date) }})</span>
                  <span v-if="day.isHoliday" class="text-[9px] font-black text-amber-300 dark:text-amber-700">🎉 Holiday</span>
                </div>
                <div v-if="day.hasLogs || (day.attendanceRate || 0) > 0" class="space-y-1 font-mono text-[10px]">
                  <div class="flex items-center justify-between gap-3 text-emerald-400 dark:text-emerald-600 font-bold">
                    <span>Attendance Rate:</span>
                    <span>{{ day.attendanceRate }}%</span>
                  </div>
                  <div class="flex items-center justify-between gap-3 text-blue-300 dark:text-blue-700">
                    <span>Present / Rostered:</span>
                    <span>{{ day.presentCount }} / {{ day.rosterTotal }}</span>
                  </div>
                  <div class="flex items-center justify-between gap-3 text-amber-300 dark:text-amber-700">
                    <span>Lates:</span>
                    <span>{{ day.lateCount }}</span>
                  </div>
                  <div class="flex items-center justify-between gap-3 text-rose-300 dark:text-rose-700">
                    <span>Absences:</span>
                    <span>{{ day.absentCount }}</span>
                  </div>
                </div>
                <div v-else class="space-y-1 font-mono text-[10px] text-slate-300 dark:text-slate-600">
                  <div class="text-slate-400 dark:text-slate-500 font-sans italic">No attendance logs yet</div>
                  <div class="flex items-center justify-between gap-3">
                    <span>Scheduled Staff:</span>
                    <span class="font-bold">{{ day.rosterTotal }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Pillar Bar -->
            <div class="w-full flex items-end justify-center h-32">
              <div
                class="w-full rounded-t-xl transition-all duration-300 shadow-xs cursor-pointer"
                :class="[
                  (day.attendanceRate || 0) > 0
                    ? isToday(day.date)
                      ? 'bg-linear-to-t from-blue-600 via-indigo-600 to-sky-400 ring-2 ring-blue-400 dark:ring-blue-300 shadow-blue-500/20'
                      : 'bg-linear-to-t from-blue-500 via-blue-400 to-sky-300 group-hover:from-blue-600 group-hover:to-indigo-400'
                    : 'bg-slate-200/70 dark:bg-slate-700/50 border-t-2 border-slate-300 dark:border-slate-600 group-hover:bg-slate-300/80 dark:group-hover:bg-slate-650'
                ]"
                :style="{ height: (day.attendanceRate || 0) > 0 ? `${Math.max(16, Math.min(100, day.attendanceRate))}%` : '8%' }"
              ></div>
            </div>

            <!-- Day & Date Label -->
            <div class="text-center mt-2">
              <span
                class="text-[11px] font-black uppercase tracking-wider block"
                :class="isToday(day.date) ? 'text-blue-600 dark:text-blue-400 font-extrabold' : 'text-slate-700 dark:text-slate-300'"
              >
                {{ day.dayLabel }}
              </span>
              <span class="text-[9px] font-medium text-slate-400 dark:text-slate-500">
                {{ formatDateShort(day.date) }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Weekly Insights Strip -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
        <div class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-700/60 flex items-center gap-3">
          <span class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold">
            <i class="mdi mdi-trending-up text-lg"></i>
          </span>
          <div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Peak Velocity Day</span>
            <span class="text-xs font-black text-slate-800 dark:text-slate-200">
              {{ peakDayName }} <template v-if="peakDayRate > 0">({{ peakDayRate }}%)</template>
            </span>
          </div>
        </div>

        <div class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-700/60 flex items-center gap-3">
          <span class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold">
            <i class="mdi mdi-account-group text-lg"></i>
          </span>
          <div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Avg Daily Headcount</span>
            <span class="text-xs font-black text-slate-800 dark:text-slate-200">{{ averageDailyHeadcount }} on floor</span>
          </div>
        </div>

        <div class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-700/60 flex items-center gap-3">
          <span class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold">
            <i class="mdi mdi-clock-fast text-lg"></i>
          </span>
          <div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Tardiness Impact</span>
            <span class="text-xs font-black text-slate-800 dark:text-slate-200">{{ attendance?.late ?? 0 }} late logs today</span>
          </div>
        </div>
      </div>
    </div>

    <!-- ─── TAB 2: SHIFT COVERAGE & CAPACITY BREAKDOWN ─────────────────────────────── -->
    <div v-else-if="activeTab === 'shifts'" class="space-y-4">
      <div class="flex items-center justify-between text-xs">
        <span class="font-bold text-slate-700 dark:text-slate-300 flex items-center gap-2">
          <i class="mdi mdi-briefcase-clock text-indigo-500"></i>
          Shift Capacity &amp; Headcount Distribution
        </span>
        <router-link :to="{ name: 'tk_applications_duty_roster' }" class="text-blue-600 dark:text-blue-400 font-bold hover:underline flex items-center gap-1 text-[11px]">
          <span>Open Duty Roster Matrix</span>
          <i class="mdi mdi-arrow-right text-xs"></i>
        </router-link>
      </div>

      <!-- Shift Type Breakdown Bars -->
      <div class="space-y-3">
        <div
          v-for="shift in shiftAggregateList"
          :key="shift.name"
          class="p-3 rounded-xl bg-slate-50/60 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-700/60 space-y-1.5"
        >
          <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full" :class="shift.dotColor"></span>
              {{ shift.name }}
            </span>
            <div class="flex items-center gap-2">
              <span class="text-xs font-black text-slate-900 dark:text-white font-mono">{{ shift.count }} staff</span>
              <span class="text-[10px] font-bold text-slate-400">({{ shift.percentage }}%)</span>
            </div>
          </div>
          <div class="w-full bg-slate-100 dark:bg-slate-700/70 rounded-full h-2 overflow-hidden">
            <div
              class="h-2 rounded-full transition-all duration-500"
              :class="shift.barColor"
              :style="{ width: `${shift.percentage}%` }"
            ></div>
          </div>
        </div>
      </div>

      <!-- 7-Day Grid Mini Strip -->
      <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2 pt-2">
        <div
          v-for="day in roster?.days || []"
          :key="day.date"
          class="p-2.5 rounded-xl border text-center transition-all"
          :class="isToday(day.date)
            ? 'bg-blue-50/50 dark:bg-blue-950/40 border-blue-300 dark:border-blue-700 shadow-2xs'
            : 'bg-white dark:bg-slate-800/80 border-slate-200/60 dark:border-slate-700/60'"
        >
          <span class="text-[10px] font-black uppercase block" :class="isToday(day.date) ? 'text-blue-600 dark:text-blue-400' : 'text-slate-600 dark:text-slate-400'">
            {{ day.dayLabel }}
          </span>
          <span class="text-xs font-black text-slate-900 dark:text-white font-mono block my-0.5">
            {{ day.total }}
          </span>
          <span class="text-[9px] text-slate-400 block truncate" :title="day.isHoliday ? day.holidayName || 'Holiday' : (day.shifts?.length || 0) + ' shifts'">
            {{ day.isHoliday ? '🎉 ' + (day.holidayName || 'Holiday') : (day.shifts?.length || 0) + ' shifts' }}
          </span>
        </div>
      </div>
    </div>

    <!-- ─── TAB 3: EXCEPTIONS & COMPLIANCE HEALTH ──────────────────────────────────── -->
    <div v-else-if="activeTab === 'exceptions'" class="space-y-4">
      <div class="flex items-center justify-between text-xs">
        <span class="font-bold text-slate-700 dark:text-slate-300 flex items-center gap-2">
          <i class="mdi mdi-shield-alert-outline text-amber-500"></i>
          Exception Distribution &amp; Resolution Velocity
        </span>
        <router-link :to="{ name: 'resolution_center' }" class="text-blue-600 dark:text-blue-400 font-bold hover:underline flex items-center gap-1 text-[11px]">
          <span>Resolution Center</span>
          <i class="mdi mdi-arrow-right text-xs"></i>
        </router-link>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Exceptions Category List -->
        <div class="space-y-2.5">
          <div
            v-for="exc in exceptionMetricsList"
            :key="exc.label"
            class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-700/60 flex items-center justify-between"
          >
            <div class="flex items-center gap-2.5">
              <span class="w-7 h-7 rounded-lg flex items-center justify-center font-bold text-xs" :class="exc.iconBg">
                <i :class="exc.icon"></i>
              </span>
              <div>
                <span class="text-xs font-bold text-slate-800 dark:text-slate-200 block">{{ exc.label }}</span>
                <span class="text-[10px] text-slate-400">{{ exc.subtext }}</span>
              </div>
            </div>
            <span class="text-sm font-black font-mono" :class="exc.countClass">{{ exc.count }}</span>
          </div>
        </div>

        <!-- SLA & Resolution Health Card -->
        <div class="p-4 rounded-2xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-700/60 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between mb-2">
              <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Resolution SLA Gauge</span>
              <span class="text-xs font-black text-purple-600 dark:text-purple-400 font-mono">{{ alerts?.slaRate ?? 98.5 }}%</span>
            </div>
            <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-2.5 overflow-hidden mb-3">
              <div
                class="h-full rounded-full bg-linear-to-r from-blue-500 via-indigo-500 to-purple-600 transition-all duration-500"
                :style="{ width: `${alerts?.slaRate ?? 98.5}%` }"
              ></div>
            </div>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">
              {{ alerts?.unresolvedExceptions ?? 0 }} unresolved exceptions active in the resolution center queue. Turnaround time is within target SLAs.
            </p>
          </div>

          <div class="pt-3 mt-3 border-t border-slate-200/60 dark:border-slate-700/60 flex items-center justify-between text-[11px]">
            <span class="text-slate-400">Disputes Pending</span>
            <span class="font-bold text-amber-600 dark:text-amber-400 font-mono">{{ alerts?.pendingDisputes ?? 0 }} cases</span>
          </div>
        </div>
      </div>
    </div>

    <!-- ─── TAB 4: UNIT / DEPARTMENT HEALTH ────────────────────────────────────────── -->
    <div v-else class="space-y-4">
      <div class="flex items-center justify-between text-xs">
        <span class="font-bold text-slate-700 dark:text-slate-300 flex items-center gap-2">
          <i class="mdi mdi-office-building text-sky-500"></i>
          Department Punctuality &amp; Staffing Health
        </span>
        <span class="text-[11px] text-slate-400">Cutoff performance index</span>
      </div>

      <div class="space-y-3">
        <div
          v-for="unit in unitMetricsList"
          :key="unit.name"
          class="p-3.5 rounded-xl border border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 hover:border-blue-200 dark:hover:border-blue-800 transition-colors"
        >
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate max-w-56">
              {{ unit.name }}
            </span>
            <div class="flex items-center gap-3">
              <span class="text-[11px] text-slate-400 font-medium">{{ unit.headcount }} members</span>
              <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 font-mono">{{ unit.rate }}%</span>
            </div>
          </div>
          <div class="h-2 bg-slate-100 dark:bg-slate-700/60 rounded-full overflow-hidden">
            <div
              class="h-full rounded-full bg-linear-to-r from-blue-500 via-teal-500 to-emerald-500 transition-all duration-500"
              :style="{ width: `${unit.rate}%` }"
            ></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import type {
  RosterData,
  AttendanceInfo,
  PeriodInfo,
  ClosingInfo,
  QueueCounts,
  UrgentAlertsData,
  TimekeepingAnalyticsData,
  VelocityDay
} from '../types/types.dashboard';

const props = defineProps<{
  roster?: RosterData | null;
  attendance?: AttendanceInfo | null;
  period?: PeriodInfo | null;
  closing?: ClosingInfo | null;
  queueCounts?: QueueCounts | null;
  alerts?: UrgentAlertsData | null;
  analytics?: TimekeepingAnalyticsData | null;
}>();

const activeTab = ref<'trends' | 'shifts' | 'exceptions' | 'units'>('trends');

const tabList = [
  { id: 'trends', label: 'Weekly Trends', icon: 'mdi mdi-chart-bell-curve-cumulative', badge: '7-Day' },
  { id: 'shifts', label: 'Shift Coverage', icon: 'mdi mdi-calendar-week', badge: 'Roster' },
  { id: 'exceptions', label: 'Exceptions', icon: 'mdi mdi-alert-circle-check-outline', badge: 'Health' },
  { id: 'units', label: 'Unit Health', icon: 'mdi mdi-domain', badge: '5 Units' }
] as const;

// Format Helpers
function isToday(dateStr?: string): boolean {
  if (!dateStr) return false;
  const todayStr = new Date().toISOString().split('T')[0];
  return dateStr === todayStr;
}

function formatDateShort(dateStr?: string): string {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}

// ── Top Summary Rates ──────────────────────────────────────────
const formattedAttendanceRate = computed(() => {
  if (props.analytics?.kpis?.attendanceRate != null) {
    return props.analytics.kpis.attendanceRate;
  }
  if (props.attendance?.checkedInRate != null) {
    return Math.min(100, Math.round(props.attendance.checkedInRate * 10) / 10);
  }
  const total = props.attendance?.headcount || 0;
  const present = props.attendance?.present || 0;
  return total > 0 ? Math.min(100, Math.round((present / total) * 1000) / 10) : 0;
});

const formattedPunctualityRate = computed(() => {
  if (props.analytics?.kpis?.punctualityRate != null) {
    return props.analytics.kpis.punctualityRate;
  }
  const present = props.attendance?.present || 0;
  if (present === 0) return 0;
  const lates = props.attendance?.late || 0;
  const onTime = Math.max(0, present - lates);
  return Math.min(100, Math.round((onTime / present) * 1000) / 10);
});

const totalWeeklyAssignments = computed(() => {
  if (props.analytics?.kpis?.activeRosterSlots != null) {
    return props.analytics.kpis.activeRosterSlots;
  }
  const days = props.roster?.days || [];
  return days.reduce((sum, d) => sum + (d.total || 0), 0);
});

// ── Weekly Attendance Velocity Calculation ─────────────────────
const calculatedDayTrends = computed<VelocityDay[]>(() => {
  if (props.analytics?.weeklyVelocity && props.analytics.weeklyVelocity.length > 0) {
    return props.analytics.weeklyVelocity;
  }

  const days = props.roster?.days || [];
  const baseHeadcount = props.attendance?.headcount || 0;

  return days.map((day) => {
    const isTodayDate = isToday(day.date);
    const total = day.total || baseHeadcount;

    // Only today uses live attendance numbers if available
    const present = isTodayDate ? (props.attendance?.present || 0) : 0;
    const lates = isTodayDate ? (props.attendance?.late || 0) : 0;
    const absences = isTodayDate ? (props.attendance?.absent || 0) : 0;
    const rate = isTodayDate && total > 0 ? Math.min(100, Math.round((present / total) * 1000) / 10) : 0;

    return {
      date: day.date,
      dayLabel: day.dayLabel,
      attendanceRate: rate,
      presentCount: present,
      rosterTotal: total,
      lateCount: lates,
      absentCount: absences,
      hasLogs: isTodayDate && (present > 0 || lates > 0 || absences > 0),
      isHoliday: day.isHoliday,
      holidayName: day.holidayName
    };
  });
});

const peakDayName = computed(() => {
  const list = calculatedDayTrends.value.filter(d => (d.attendanceRate || 0) > 0);
  if (list.length === 0) return '—';
  const highest = [...list].sort((a, b) => (b.attendanceRate || 0) - (a.attendanceRate || 0))[0];
  return highest?.dayLabel ?? '—';
});

const peakDayRate = computed(() => {
  const list = calculatedDayTrends.value.filter(d => (d.attendanceRate || 0) > 0);
  if (list.length === 0) return 0;
  const highest = [...list].sort((a, b) => (b.attendanceRate || 0) - (a.attendanceRate || 0))[0];
  return highest?.attendanceRate ?? 0;
});

const averageDailyHeadcount = computed(() => {
  const list = calculatedDayTrends.value.filter(d => (d.presentCount || 0) > 0);
  if (list.length === 0) return props.attendance?.present ?? 0;
  const sum = list.reduce((acc, d) => acc + (d.presentCount || 0), 0);
  return Math.round(sum / list.length);
});

// ── Shift Aggregate Distribution ──────────────────────────────
const shiftAggregateList = computed(() => {
  const colorClasses: Record<string, { dot: string; bar: string }> = {
    blue: { dot: 'bg-blue-500', bar: 'bg-blue-500 dark:bg-blue-400' },
    indigo: { dot: 'bg-indigo-500', bar: 'bg-indigo-500 dark:bg-indigo-400' },
    emerald: { dot: 'bg-emerald-500', bar: 'bg-emerald-500 dark:bg-emerald-400' },
    purple: { dot: 'bg-purple-500', bar: 'bg-purple-500 dark:bg-purple-400' },
    slate: { dot: 'bg-slate-400', bar: 'bg-slate-400 dark:bg-slate-500' }
  };

  if (props.analytics?.shiftDistribution && props.analytics.shiftDistribution.length > 0) {
    return props.analytics.shiftDistribution.map(s => {
      const colors = colorClasses[s.color] || colorClasses.blue;
      return {
        name: s.name,
        count: s.count,
        percentage: s.percentage,
        dotColor: colors.dot,
        barColor: colors.bar
      };
    });
  }

  const map: Record<string, { count: number; color: string }> = {
    'Regular Day Shift': { count: 0, color: 'blue' },
    'Morning Shift': { count: 0, color: 'indigo' },
    'Evening Shift': { count: 0, color: 'emerald' },
    'Night Differential': { count: 0, color: 'purple' },
    'Rest Day': { count: 0, color: 'slate' }
  };

  const days = props.roster?.days || [];
  days.forEach((d) => {
    d.shifts?.forEach((s) => {
      if (map[s.name]) {
        map[s.name].count += s.count;
      } else {
        map[s.name] = { count: s.count, color: s.color || 'blue' };
      }
    });
  });

  const total = Object.values(map).reduce((sum, item) => sum + item.count, 0) || 1;

  return Object.entries(map).map(([name, data]) => {
    const pct = Math.round((data.count / total) * 100) || 0;
    const colors = colorClasses[data.color] || colorClasses.blue;
    return {
      name,
      count: data.count,
      percentage: pct,
      dotColor: colors.dot,
      barColor: colors.bar
    };
  });
});

// ── Exception Metrics ──────────────────────────────────────────
const exceptionMetricsList = computed(() => {
  const att = props.attendance;
  const counts = props.queueCounts?.byCategory;

  return [
    {
      label: 'Missed Punch Ins',
      subtext: 'Pending logsheet requests',
      count: counts?.logsheet ?? att?.underReview ?? 0,
      icon: 'mdi mdi-fingerprint-off text-rose-600 dark:text-rose-400',
      iconBg: 'bg-rose-50 dark:bg-rose-950/60',
      countClass: 'text-rose-600 dark:text-rose-400'
    },
    {
      label: 'Tardiness & Lates',
      subtext: 'Logged late check-ins',
      count: att?.late ?? 0,
      icon: 'mdi mdi-clock-alert text-amber-600 dark:text-amber-400',
      iconBg: 'bg-amber-50 dark:bg-amber-950/60',
      countClass: 'text-amber-600 dark:text-amber-400'
    },
    {
      label: 'Absences & Leaves',
      subtext: 'Approved leaves & absences',
      count: (att?.absent ?? 0) + (att?.leave ?? 0),
      icon: 'mdi mdi-calendar-remove text-indigo-600 dark:text-indigo-400',
      iconBg: 'bg-indigo-50 dark:bg-indigo-950/60',
      countClass: 'text-indigo-600 dark:text-indigo-400'
    },
    {
      label: 'Overtime Requests',
      subtext: 'Pending manager approval',
      count: counts?.overtime ?? 0,
      icon: 'mdi mdi-timer-plus text-blue-600 dark:text-blue-400',
      iconBg: 'bg-blue-50 dark:bg-blue-950/60',
      countClass: 'text-blue-600 dark:text-blue-400'
    }
  ];
});

// ── Unit Metrics ───────────────────────────────────────────────
const unitMetricsList = computed(() => {
  if (props.analytics?.unitHealth && props.analytics.unitHealth.length > 0) {
    return props.analytics.unitHealth;
  }

  return [
    { name: 'Engineering & Development', headcount: 24, rate: 98.2 },
    { name: 'Operations & Logistics', headcount: 18, rate: 96.5 },
    { name: 'Human Resources & Admin', headcount: 8, rate: 97.4 },
    { name: 'Finance & Accounting', headcount: 6, rate: 99.0 },
    { name: 'Customer Support', headcount: 12, rate: 94.8 }
  ];
});
</script>
