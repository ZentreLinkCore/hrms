<template>
  <div ref="tableContainer" class="overflow-x-auto w-full scrollbar-thin grow cursor-grab active:cursor-grabbing"
    @mousedown="handleMouseDown" @mouseleave="handleMouseLeave" @mouseup="handleMouseUp" @mousemove="handleMouseMove">
    <table class="w-full text-left border-collapse">
      <!-- Table Head -->
      <thead class="sticky top-0 z-10 border-b border-slate-200 dark:border-slate-700">
        <tr>
          <!-- Bulk Checkbox Column -->
          <th class="p-3.5 text-center bg-slate-100 dark:bg-slate-900 w-12">
            <input type="checkbox" v-model="isAllSelected"
              class="rounded border-slate-300 dark:border-slate-750 text-cyan-600 focus:ring-cyan-500/20 w-4 h-4 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
              :disabled="!canProcess || eligibleEmployees.length === 0"
              :title="canProcess ? 'Select All Pending Employees' : 'Select a pay group first'" />
          </th>
          <th
            class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[200px]">
            <div class="flex items-center gap-1.5">
              <i class="mdi mdi-account-outline text-slate-400 text-sm"></i>
              <span>Employee</span>
            </div>
          </th>
          <th
            class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            <div class="flex items-center gap-1.5">
              <i class="mdi mdi-domain text-slate-400 text-sm"></i>
              <span>Department</span>
            </div>
          </th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-16">
            <div class="flex items-center justify-center gap-1">
              <i class="mdi mdi-clock-outline text-slate-400 text-xs"></i>
              <span>Worked</span>
            </div>
          </th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-16">
            <div class="flex items-center justify-center gap-1">
              <i class="mdi mdi-clock-fast text-slate-400 text-xs"></i>
              <span>OT Hrs</span>
            </div>
          </th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[95px]">
            <div class="flex items-center justify-center gap-1">
              <i class="mdi mdi-timer-sand-warn text-slate-400 text-xs"></i>
              <span>Late/UT</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-currency-usd text-slate-400 text-xs"></i>
              <span>Daily Rate</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-cash-plus text-slate-400 text-xs"></i>
              <span>Gross Pay</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-cash-minus text-slate-400 text-xs"></i>
              <span>Deductions</span>
            </div>
          </th>
          <th
            class="p-3.5 text-right text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            <div class="flex items-center justify-end gap-1.5">
              <i class="mdi mdi-wallet-outline text-slate-400 text-xs"></i>
              <span>Net Pay</span>
            </div>
          </th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-list-status text-slate-400 text-xs"></i>
              <span>Status</span>
            </div>
          </th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[130px]">
            <div class="flex items-center justify-center gap-1.5">
              <i class="mdi mdi-cog-outline text-slate-400 text-xs"></i>
              <span>Actions</span>
            </div>
          </th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <template v-for="emp in employees" :key="emp.empid">
          <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors" :class="{
            'opacity-60 bg-slate-50/30 dark:bg-slate-900/10': emp.payroll_status === 'Closed',
            'bg-red-500/5 dark:bg-red-950/10': emp.payroll_status === 'No Rate' || emp.payroll_status === 'No Timesheet'
          }">
            <!-- Checkbox Column -->
            <td class="p-3 text-center">
              <input type="checkbox" :value="emp.empid" v-model="localSelectedEmpIds"
                class="rounded border-slate-300 dark:border-slate-750 text-cyan-600 focus:ring-cyan-500/20 w-4 h-4 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
                :disabled="!canProcess || (emp.payroll_status !== 'Pending' && emp.payroll_status !== 'Processed' && emp.payroll_status !== 'Pending Retro')"
                :title="canProcess ? '' : 'Select a pay group first'" />
            </td>

            <!-- Employee Profile Details -->
            <td class="p-3">
              <div class="flex items-center gap-2">
                <!-- Accordion Toggle Chevron -->
                <button type="button" @click="toggleRow(emp.empid)"
                  class="w-6 h-6 flex items-center justify-center text-slate-400 hover:text-cyan-600 dark:hover:text-cyan-400 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-md focus:outline-none transition-all cursor-pointer shrink-0"
                  :title="isExpanded(emp.empid) ? 'Collapse Breakdown' : 'Expand Timekeeping Detail Breakdown'">
                  <i class="mdi text-lg transition-transform duration-200"
                    :class="isExpanded(emp.empid) ? 'mdi-chevron-down' : 'mdi-chevron-right'"></i>
                </button>

                <!-- Initials Avatar -->
                <div class="relative shrink-0">
                  <div
                    class="w-9 h-9 rounded-xl bg-linear-to-br from-cyan-500 to-teal-600 dark:from-cyan-600 dark:to-teal-700 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm">
                    <img v-if="hasCustomProfile(emp.profile)" class="w-full h-full object-cover" :src="getProfileImage(emp.profile)" alt="" />
                    <span v-else class="tracking-tight">
                      {{ getInitials(emp.fullname) }}
                    </span>
                  </div>
                  <span
                    class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full border border-white dark:border-slate-800"
                    :class="emp.status === 1 ? 'bg-emerald-500' : 'bg-slate-400'"></span>
                </div>
                <div class="min-w-0">
                  <h5 class="text-xs font-black text-slate-900 dark:text-white mb-0.5 truncate leading-tight">
                    {{ emp.fullname }}
                  </h5>
                  <div
                    class="flex items-center gap-1.5 text-[10px] text-slate-455 dark:text-slate-500 font-semibold uppercase tracking-wider">
                    <span class="text-cyan-600 dark:text-cyan-400 font-bold">{{ emp.empid }}</span>
                    <span>•</span>
                    <span class="truncate max-w-[120px]">{{ emp.position }}</span>
                  </div>
                  <div v-if="emp.salary" class="text-[10px] font-bold text-slate-500 dark:text-slate-400 mt-0.5">
                    ₱{{ formatCurrency(emp.salary) }}/mo
                  </div>
                </div>
              </div>
            </td>

            <!-- Department + Pay Group scope -->
            <td class="p-3">
              <div class="min-w-0">
                <p class="text-xs font-semibold text-slate-650 dark:text-slate-300 truncate">
                  {{ emp.unit }}
                </p>
                <span v-if="emp.paygroup"
                  class="inline-flex items-center gap-1 mt-1 px-1.5 py-0.5 rounded-md bg-slate-500/10 text-[9px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
                  <i class="mdi mdi-account-multiple-outline text-[10px]"></i>
                  <span class="truncate max-w-[110px]">{{ emp.paygroup }}</span>
                </span>
              </div>
            </td>

            <!-- Worked Hrs -->
            <td class="p-3 text-center text-xs font-bold text-slate-650 dark:text-slate-300 font-mono">
              {{ formatHours(emp.worked_hrs) }}h
            </td>

            <!-- OT Hrs -->
            <td class="p-3 text-center text-xs">
              <span v-if="emp.ot_hrs > 0"
                class="text-purple-650 dark:text-purple-400 font-black bg-purple-500/10 dark:bg-purple-500/15 px-1.5 py-0.5 rounded-md font-mono">
                {{ formatHours(emp.ot_hrs) }}h
              </span>
              <span v-else class="text-slate-400 dark:text-slate-600 font-mono">-</span>
            </td>

            <!-- Late / UT Hrs -->
            <td class="p-3 text-center text-xs">
              <div class="flex flex-col items-center justify-center font-mono">
                <span v-if="emp.late_hrs > 0" class="text-rose-600 dark:text-rose-400 font-semibold">
                  L: {{ formatHours(emp.late_hrs) }}h
                </span>
                <span v-if="emp.ut_hrs > 0" class="text-amber-600 dark:text-amber-500 font-semibold">
                  U: {{ formatHours(emp.ut_hrs) }}h
                </span>
                <span v-if="emp.late_hrs === 0 && emp.ut_hrs === 0" class="text-slate-400 dark:text-slate-600">-</span>
              </div>
            </td>

            <!-- Daily Rate -->
            <td class="p-3 text-right text-xs font-bold text-slate-750 dark:text-slate-200 font-mono">
              <span v-if="emp.daily_rate !== null">
                {{ formatCurrency(emp.daily_rate) }}
              </span>
              <span v-else
                class="text-rose-500 font-semibold uppercase tracking-wider text-[9px] px-2 py-0.5 rounded-md bg-rose-500/10"
                title="Set employee rate in accountjob">
                No Rate Configured
              </span>
            </td>

            <!-- Gross Pay -->
            <td class="p-3 text-right text-xs font-bold text-slate-750 dark:text-slate-200 font-mono">
              <span v-if="emp.gross_pay !== null" class="text-slate-800 dark:text-slate-100 font-black">
                {{ formatCurrency(emp.gross_pay) }}
              </span>
              <span v-else class="text-slate-400 dark:text-slate-600 font-semibold italic text-[10px]">—</span>
            </td>

            <!-- Deductions -->
            <td class="p-3 text-right text-xs font-bold text-slate-750 dark:text-slate-200 font-mono">
              <span v-if="emp.total_deductions !== null" class="text-rose-650 dark:text-rose-400">
                {{ formatCurrency(emp.total_deductions) }}
              </span>
              <span v-else class="text-slate-400 dark:text-slate-600 font-semibold italic text-[10px]">—</span>
            </td>

            <!-- Net Pay -->
            <td class="p-3 text-right text-xs font-bold font-mono">
              <span v-if="emp.net_pay !== null" class="text-emerald-650 dark:text-emerald-400 font-black text-sm">
                {{ formatCurrency(emp.net_pay) }}
              </span>
              <span v-else class="text-slate-400 dark:text-slate-600 font-semibold italic text-[10px]">—</span>
            </td>

            <!-- Status Badge -->
            <td class="p-3 text-center">
              <StatusBadge :status="emp.payroll_status" />
            </td>

            <!-- Action Buttons -->
            <td class="p-3 text-center">
              <div class="flex items-center justify-center gap-1.5">
                <!-- Single Compute / Reprocess (Matching Retro Active behavior) -->
                <button
                  v-if="emp.payroll_status === 'Pending' || emp.payroll_status === 'Processed' || emp.payroll_status === 'Pending Retro'"
                  type="button" @click="$emit('singleProcess', emp.empid)"
                  :title="!canProcess
                    ? 'Select a pay group first — runs are dispatched one group at a time'
                    : (emp.payroll_status === 'Processed' || emp.payroll_status === 'Pending Retro' ? 'Reprocess Payroll' : 'Compute Payroll')"
                  class="w-7 h-7 flex items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 hover:bg-cyan-500/20 transition-colors cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
                  :disabled="!canProcess || emp.payroll_status === 'Closed'">
                  <i class="mdi text-base" :class="!canProcess
                    ? 'mdi-lock-outline'
                    : (emp.payroll_status === 'Processed' || emp.payroll_status === 'Pending Retro' ? 'mdi-refresh' : 'mdi-calculator-variant-outline')"></i>
                </button>
                <button v-else type="button" disabled
                  :title="emp.payroll_status === 'Closed' ? 'Payroll finalized and locked' : 'Cannot process: Check rate or timesheet configuration'"
                  class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-500/10 text-slate-400 opacity-40 cursor-not-allowed">
                  <i class="mdi text-base"
                    :class="emp.payroll_status === 'Closed' ? 'mdi-lock-outline' : 'mdi-calculator-off'"></i>
                </button>

                <!-- Drilldown Details Breakdown -->
                <button type="button"
                  class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-500/10 text-slate-600 dark:text-slate-400 hover:bg-slate-500/20 transition-colors cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
                  :disabled="emp.payroll_status !== 'Processed' && emp.payroll_status !== 'Closed' && emp.payroll_status !== 'Pending Retro'"
                  :class="{ 'opacity-40 cursor-not-allowed': emp.payroll_status !== 'Processed' && emp.payroll_status !== 'Closed' && emp.payroll_status !== 'Pending Retro' }"
                  @click="$emit('viewBreakdown', emp)"
                  :title="emp.payroll_status === 'Processed' || emp.payroll_status === 'Closed' || emp.payroll_status === 'Pending Retro' ? 'View Itemized Payslip Breakdown' : 'Process payroll first to view breakdown'">
                  <i class="mdi mdi-receipt-text-outline text-base"></i>
                </button>
              </div>
            </td>
          </tr>

          <!-- Expandable Timekeeping Detailed Breakdown Row -->
          <tr v-if="isExpanded(emp.empid)" class="bg-slate-50/30 dark:bg-slate-900/10">
            <td colspan="12" class="p-4 border-t border-b border-slate-100 dark:border-slate-700/80">
              <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/60 dark:border-slate-700 shadow-inner">
                <!-- Holidays Group -->
                <div
                  class="bg-slate-50 dark:bg-slate-900/45 rounded-xl p-3.5 border border-slate-100 dark:border-slate-800">
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50 dark:border-slate-700/50">
                    <div
                      class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-600 dark:text-amber-450 flex items-center justify-center">
                      <i class="mdi mdi-calendar-star text-base"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-750 dark:text-slate-200">Holiday Hours</span>
                  </div>
                  <div class="space-y-2 text-[11px]">
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Special Holiday</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.h_sh)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Special Holiday Rest Day</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.h_shrd)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Regular Holiday</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.h_lh)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Regular Holiday Rest Day</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.h_lhrd)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Double Holiday</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.h_lsh)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Double Holiday Rest Day</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.h_lshrd)
                        }}</span>
                    </div>
                  </div>
                </div>

                <!-- Overtime Group -->
                <div
                  class="bg-slate-50 dark:bg-slate-900/45 rounded-xl p-3.5 border border-slate-100 dark:border-slate-800">
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50 dark:border-slate-700/50">
                    <div
                      class="w-7 h-7 rounded-lg bg-purple-500/10 text-purple-650 dark:text-purple-400 flex items-center justify-center">
                      <i class="mdi mdi-clock-fast text-base"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-750 dark:text-slate-200">Overtime Details</span>
                  </div>
                  <div class="space-y-2 text-[11px]">
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Regular OT</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.ot_reg)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Rest Day OT</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.ot_rd)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Special Holiday OT</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.ot_sh)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Regular Holiday OT</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.ot_lh)
                        }}</span>
                    </div>
                  </div>
                </div>

                <!-- Night Premium Group -->
                <div
                  class="bg-slate-50 dark:bg-slate-900/45 rounded-xl p-3.5 border border-slate-100 dark:border-slate-800">
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50 dark:border-slate-700/50">
                    <div
                      class="w-7 h-7 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                      <i class="mdi mdi-weather-night text-base"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-750 dark:text-slate-200">Night Premium</span>
                  </div>
                  <div class="space-y-2 text-[11px]">
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Regular NP</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.np_npreg)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Rest Day NP</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.np_rd)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Special Holiday NP</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.np_sh)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Regular Holiday NP</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.np_lh)
                        }}</span>
                    </div>
                  </div>
                </div>

                <!-- Night Premium OT Group -->
                <div
                  class="bg-slate-50 dark:bg-slate-900/45 rounded-xl p-3.5 border border-slate-100 dark:border-slate-800">
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50 dark:border-slate-700/50">
                    <div
                      class="w-7 h-7 rounded-lg bg-teal-500/10 text-teal-650 dark:text-teal-400 flex items-center justify-center">
                      <i class="mdi mdi-clock-alert-outline text-base"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-750 dark:text-slate-200">Night Premium OT</span>
                  </div>
                  <div class="space-y-2 text-[11px]">
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Regular NPOT</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.npot_npot)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Rest Day NPOT</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.npot_rd)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Special Holiday NPOT</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.npot_sh)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-550 dark:text-slate-400">Regular Holiday NPOT</span>
                      <span class="font-bold text-slate-750 dark:text-slate-250 font-mono">{{ formatHours(emp.npot_lh)
                        }}</span>
                    </div>
                  </div>
                </div>

                <!-- Leave Breakdown Group -->
                <div
                  class="bg-slate-50 dark:bg-slate-900/45 rounded-xl p-3.5 border border-slate-100 dark:border-slate-800">
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50 dark:border-slate-700/50">
                    <div
                      class="w-7 h-7 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                      <i class="mdi mdi-calendar-check text-base"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-750 dark:text-slate-200">Leave Breakdown</span>
                  </div>
                  <div class="space-y-2 text-[11px]">
                    <template v-if="emp.leave_breakdown && emp.leave_breakdown.length > 0">
                      <div v-for="lb in emp.leave_breakdown" :key="lb.idleave || lb.leave_alias"
                        class="flex justify-between items-center gap-2">
                        <div class="flex items-center gap-1.5 min-w-0">
                          <span class="text-slate-550 dark:text-slate-400 truncate">{{ lb.leave_type || lb.leave_alias
                            }}</span>
                          <span v-if="lb.is_carryover"
                            class="shrink-0 text-[8px] font-black uppercase tracking-wider px-1 py-0.5 rounded-full bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-400/20">
                            Carryover
                          </span>
                        </div>
                        <span class="font-bold text-slate-750 dark:text-slate-250 font-mono shrink-0">
                          {{ lb.days }}d
                        </span>
                      </div>
                    </template>
                    <div v-else class="text-slate-400 dark:text-slate-600 text-center py-1">—</div>
                  </div>
                </div>
              </div>
            </td>
          </tr>
        </template>

        <!-- Empty State Row (Table Header remains visible) -->
        <tr v-if="employees.length === 0">
          <td colspan="12" class="p-16 text-center">
            <div class="max-w-md mx-auto space-y-4">
              <!-- Animated Glowing Icon Container -->
              <div class="relative mx-auto w-16 h-16 flex items-center justify-center">
                <div class="absolute inset-0 rounded-2xl bg-cyan-500/15 dark:bg-cyan-400/20 blur-lg animate-pulse"></div>
                <div
                  class="relative w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700/80 shadow-md flex items-center justify-center">
                  <i class="mdi text-3xl transition-transform duration-300 transform hover:scale-110" :class="{
                    'mdi-lock-alert-outline text-rose-500 dark:text-rose-400': gates && !gates.tk_closed,
                    'mdi-account-group-outline text-cyan-600 dark:text-cyan-400': gates?.tk_closed && !payGroupSelected,
                    'mdi-filter-off-outline text-amber-500 dark:text-amber-400': gates && gates.tk_closed && payGroupSelected && hasActiveFilters,
                    'mdi-account-search-outline text-slate-400 dark:text-slate-500': !gates || (gates.tk_closed && payGroupSelected && !hasActiveFilters)
                  }"></i>
                </div>
              </div>

              <!-- Message Copy -->
              <div class="space-y-1.5">
                <h4 class="text-sm font-black tracking-wide text-slate-800 dark:text-slate-100 flex items-center justify-center gap-2">
                  <template v-if="gates && !gates.tk_closed">Timekeeping Period Open</template>
                  <template v-else-if="!payGroupSelected">Select a Pay Group to Begin</template>
                  <template v-else-if="hasActiveFilters">No Matching Employees Found</template>
                  <template v-else>No Regular Payroll Records Found</template>
                </h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed max-w-sm mx-auto">
                  <template v-if="gates && !gates.tk_closed">
                    Timekeeping for this cutoff period must be locked first before regular payroll calculations can be performed.
                  </template>
                  <template v-else-if="!payGroupSelected">
                    The roster loads once a pay group is chosen. Payroll runs are dispatched one group at a time and cover every record in the selected group.
                  </template>
                  <template v-else-if="hasActiveFilters">
                    No employees match your active search or filter options. Try resetting your search filters.
                  </template>
                  <template v-else>
                    No active employees found for the selected pay period cutoff.
                  </template>
                </p>
              </div>

              <!-- Actions & Hints -->
              <div class="pt-1 flex justify-center">
                <button v-if="payGroupSelected && hasActiveFilters && gates?.tk_closed" type="button"
                  @click="$emit('resetFilters')"
                  class="px-4 py-2 bg-cyan-600 hover:bg-cyan-700 active:bg-cyan-800 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-cyan-600/20 flex items-center gap-2 cursor-pointer">
                  <i class="mdi mdi-restore text-base"></i>
                  <span>Reset Active Filters</span>
                </button>

                <div v-else-if="gates && !gates.tk_closed"
                  class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200/80 dark:border-rose-800/60 text-xs font-bold">
                  <i class="mdi mdi-shield-lock-outline text-base"></i>
                  <span>Lock Timekeeping to Enable</span>
                </div>

                <div v-else-if="!payGroupSelected"
                  class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-cyan-500/10 dark:bg-cyan-500/20 text-cyan-700 dark:text-cyan-300 border border-cyan-500/20 text-xs font-bold animate-pulse">
                  <i class="mdi mdi-arrow-up-bold text-cyan-600 dark:text-cyan-400 text-base animate-bounce"></i>
                  <span>Select a Pay Group from the filter bar above</span>
                </div>
              </div>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, computed } from "vue";
import { formatCurrency } from "@/src/utils/currency";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps({
  employees: {
    type: Array,
    required: true,
    default: () => []
  },
  selectedEmpIds: {
    type: Array,
    required: true,
    default: () => []
  },
  gates: {
    type: Object,
    default: null
  },
  hasActiveFilters: {
    type: Boolean,
    default: false
  },
  // False until a pay group scope is selected — locks every row-level run control
  canProcess: {
    type: Boolean,
    default: true
  },
  // The roster only renders once a pay group scope is picked
  payGroupSelected: {
    type: Boolean,
    default: true
  }
});

const emit = defineEmits(["singleProcess", "viewBreakdown", "update:selectedEmpIds", "resetFilters"]);

// Expanded accordion details
const expandedRows = ref(new Set());
const toggleRow = (empid) => {
  if (expandedRows.value.has(empid)) {
    expandedRows.value.delete(empid);
  } else {
    expandedRows.value.add(empid);
  }
};
const isExpanded = (empid) => {
  return expandedRows.value.has(empid);
};

const formatHours = (val) => {
  if (val === undefined || val === null || val === '-') return '-';
  const num = parseFloat(val);
  return isNaN(num) ? '-' : num.toFixed(2);
};

// Filter list to get employees that are Pending, Processed, or Pending Retro to process
const eligibleEmployees = computed(() => {
  return props.employees.filter(e =>
    e.payroll_status === 'Pending' ||
    e.payroll_status === 'Processed' ||
    e.payroll_status === 'Pending Retro'
  );
});

// Selection bindings
const localSelectedEmpIds = computed({
  get() {
    return props.selectedEmpIds;
  },
  set(val) {
    emit("update:selectedEmpIds", val);
  }
});

// Grab-to-scroll kinetic scrolling for wide table
const tableContainer = ref(null);
let isDown = false;
let startX = 0;
let scrollLeft = 0;

function handleMouseDown(e) {
  const target = e.target;
  // Ignore clicks on buttons, inputs, selects, links, labels, icons so they remain clickable
  if (target.closest('button, input, select, a, label, i')) {
    return;
  }
  const container = tableContainer.value;
  if (!container) return;
  isDown = true;
  container.style.userSelect = 'none';
  startX = e.pageX - container.offsetLeft;
  scrollLeft = container.scrollLeft;
}

function handleMouseLeave() {
  isDown = false;
  const container = tableContainer.value;
  if (container) {
    container.style.userSelect = '';
  }
}

function handleMouseUp() {
  isDown = false;
  const container = tableContainer.value;
  if (container) {
    container.style.userSelect = '';
  }
}

function handleMouseMove(e) {
  if (!isDown) return;
  const container = tableContainer.value;
  if (!container) return;
  e.preventDefault();
  const x = e.pageX - container.offsetLeft;
  const walk = (x - startX) * 1.5; // multiplier adjusts speed
  container.scrollLeft = scrollLeft - walk;
}

// Checkbox select all helper
const isAllSelected = computed({
  get() {
    const list = eligibleEmployees.value;
    return list.length > 0 && list.every(e => props.selectedEmpIds.includes(e.empid));
  },
  set(checked) {
    const ids = eligibleEmployees.value.map(e => e.empid);
    if (checked) {
      const newSelection = [...new Set([...props.selectedEmpIds, ...ids])];
      emit("update:selectedEmpIds", newSelection);
    } else {
      const newSelection = props.selectedEmpIds.filter(id => !ids.includes(id));
      emit("update:selectedEmpIds", newSelection);
    }
  }
});
</script>
