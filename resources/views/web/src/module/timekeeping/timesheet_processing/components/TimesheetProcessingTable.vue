<template>
  <div
    ref="tableContainerRef"
    class="overflow-x-auto w-full scrollbar-thin select-none cursor-grab active:cursor-grabbing"
    @mousedown="handleMouseDown"
    @mouseleave="handleMouseLeave"
    @mouseup="handleMouseUp"
    @mousemove="handleMouseMove">
    <table class="w-full text-left border-collapse">
      <!-- Table Head -->
      <thead class="sticky top-0 z-10 border-b border-slate-200 dark:border-slate-700">
        <tr>
          <!-- Bulk Checkbox Column -->
          <th class="p-3.5 text-center bg-slate-100 dark:bg-slate-900 w-12">
            <input type="checkbox" v-model="isAllSelected"
              class="rounded border-slate-300 dark:border-slate-750 text-teal-600 focus:ring-teal-500/20 w-4 h-4 cursor-pointer"
              :disabled="unlockedEmployees.length === 0" title="Select All Unlocked Employees" />
          </th>
          <th
            class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[200px]">
            Employee</th>
          <th
            class="p-3.5 text-left text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[120px]">
            Department</th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">
            Reg Hrs</th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">
            Worked</th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">
            OT Hrs</th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">
            Late</th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">
            UT Hrs</th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">
            Leaves</th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 w-20">
            Absent</th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[110px]">
            Status</th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[150px]">
            Last Processed</th>
          <th
            class="p-3.5 text-center text-xs font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider bg-slate-100 dark:bg-slate-900 min-w-[140px]">
            Actions</th>
        </tr>
      </thead>

      <!-- Table Body -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <template v-for="emp in employees" :key="emp.empid">
          <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors"
            :class="{ 'opacity-60 bg-slate-50/30 dark:bg-slate-900/10': emp.processing_status === 'Locked' }">
            <!-- Checkbox Column -->
            <td class="p-3 text-center">
              <input type="checkbox" :value="emp.empid" v-model="localSelectedEmpIds"
                class="rounded border-slate-300 dark:border-slate-750 text-teal-600 focus:ring-teal-500/20 w-4 h-4 cursor-pointer" />
            </td>

            <!-- Employee Profile Details -->
            <td class="p-3">
              <div class="flex items-center gap-2">
                <!-- Accordion Toggle Chevron -->
                <button type="button" @click="toggleRow(emp.empid)"
                  class="w-6 h-6 flex items-center justify-center text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-md focus:outline-none transition-all cursor-pointer shrink-0"
                  :title="isExpanded(emp.empid) ? 'Collapse Breakdown' : 'Expand Holiday & Shift Breakdown'">
                  <i class="mdi text-lg transition-transform duration-200"
                    :class="isExpanded(emp.empid) ? 'mdi-chevron-down' : 'mdi-chevron-right'"></i>
                </button>

                <!-- Initials Avatar -->
                <div class="relative shrink-0">
                  <div
                    class="w-9 h-9 rounded-xl bg-linear-to-br from-blue-600 to-indigo-600 dark:from-blue-600 dark:to-indigo-700 flex items-center justify-center text-xs font-black text-white overflow-hidden shadow-sm">
                    <img v-if="hasCustomProfile(emp.profile)" class="w-full h-full object-cover" :src="getProfileImage(emp.profile)" :alt="emp.fullname" />
                    <span v-else class="tracking-tight font-bold">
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
                    class="flex items-center gap-1.5 text-[10px] text-slate-500 dark:text-slate-400 font-semibold uppercase tracking-wider">
                    <span class="text-teal-600 dark:text-teal-400 font-bold">{{ emp.empid }}</span>
                    <span>•</span>
                    <span class="truncate max-w-[120px]">{{ emp.position }}</span>
                  </div>
                </div>
              </div>
            </td>

            <!-- Department -->
            <td class="p-3 text-xs font-semibold text-slate-700 dark:text-slate-300">
              {{ emp.unit }}
            </td>

            <!-- Reg Hrs -->
            <td class="p-3 text-center text-xs font-bold text-slate-600 dark:text-slate-300">
              {{ formatHours(emp.reg_hrs) }}
            </td>

            <!-- Worked Hrs -->
            <td class="p-3 text-center text-xs font-bold"
              :class="emp.worked_hrs >= emp.reg_hrs ? 'text-teal-600 dark:text-teal-400' : 'text-amber-600 dark:text-amber-500'">
              {{ formatHours(emp.worked_hrs) }}
            </td>

            <!-- OT Hrs -->
            <td class="p-3 text-center text-xs">
              <span v-if="emp.ot_hrs > 0"
                class="text-purple-650 dark:text-purple-400 font-black bg-purple-500/10 dark:bg-purple-500/15 px-1.5 py-0.5 rounded-md">
                {{ formatHours(emp.ot_hrs) }}
              </span>
              <span v-else class="text-slate-400 dark:text-slate-600">-</span>
            </td>

            <!-- Late Hrs -->
            <td class="p-3 text-center text-xs">
              <span v-if="emp.late_hrs > 0"
                class="text-rose-600 dark:text-rose-400 bg-rose-500/10 dark:bg-rose-500/15 px-1.5 py-0.5 rounded-md font-bold">
                {{ formatHours(emp.late_hrs) }}
              </span>
              <span v-else class="text-slate-400 dark:text-slate-600">-</span>
            </td>

            <!-- UT Hrs -->
            <td class="p-3 text-center text-xs">
              <span v-if="emp.ut_hrs > 0"
                class="text-amber-600 dark:text-amber-450 bg-amber-500/10 dark:bg-amber-500/15 px-1.5 py-0.5 rounded-md font-bold">
                {{ formatHours(emp.ut_hrs) }}
              </span>
              <span v-else class="text-slate-400 dark:text-slate-600">-</span>
            </td>

            <!-- Leaves -->
            <td class="p-3 text-center text-xs">
              <div class="inline-flex items-center gap-1">
                <span v-if="emp.leaves > 0"
                  class="text-blue-600 dark:text-blue-400 bg-blue-500/10 dark:bg-blue-500/15 px-1.5 py-0.5 rounded-md font-bold">
                  {{ formatHours(emp.leaves) }}
                </span>
                <span v-else class="text-slate-400 dark:text-slate-600">-</span>
                <!-- Carryover badge: late-approved leave from prior cutoff was included -->
                <span v-if="emp.has_carryover_leaves" class="relative flex h-2 w-2"
                  title="Includes late-approved leave(s) carried over from the previous cutoff">
                  <span
                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                </span>
              </div>
            </td>

            <!-- Absent -->
            <td class="p-3 text-center text-xs">
              <span v-if="emp.absents > 0"
                class="text-red-650 dark:text-red-400 font-extrabold bg-red-500/10 dark:bg-red-500/15 px-1.5 py-0.5 rounded-md">
                {{ emp.absents }}
              </span>
              <span v-else class="text-slate-400 dark:text-slate-600">-</span>
            </td>

            <!-- Processing Status Badge -->
            <td class="p-3 text-center">
              <StatusBadge
                :status="emp.processing_status === 'Locked' ? 'closed' : emp.processing_status"
                :customLabel="emp.processing_status"
              />
            </td>

            <!-- Last Processed -->
            <td class="p-3 text-center text-[11px] font-semibold text-slate-500 dark:text-slate-400 font-mono">
              {{ emp.last_processed || 'Not Processed Yet' }}
            </td>

            <!-- Row Actions -->
            <td class="p-3 text-center">
              <div
                class="inline-flex items-center bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/80 rounded-xl p-1 gap-1">
                <!-- Recalculate button -->
                <button type="button"
                  class="w-7 h-7 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:text-slate-500 cursor-pointer"
                  :disabled="emp.processing_status === 'Locked'"
                  @click="$emit('singleProcess', emp.empid)"
                  :title="emp.processing_status === 'Locked' ? 'Timesheet is locked. Unlock employee first to recalculate.' : 'Recalculate Timesheet'">
                  <i class="mdi mdi-cog-play-outline text-base"></i>
                </button>

                <!-- Lock toggle button -->
                <button type="button"
                  class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                  :class="emp.processing_status === 'Locked'
                    ? 'text-rose-500 dark:text-rose-450 hover:text-rose-600 dark:hover:text-rose-400'
                    : 'text-slate-500 dark:text-slate-400 hover:text-blue-500 dark:hover:text-blue-400'"
                  @click="$emit('singleLock', { empid: emp.empid, lock: emp.processing_status !== 'Locked' })"
                  :title="emp.processing_status === 'Locked' ? 'Unlock Employee Timesheet' : 'Lock Employee Timesheet'">
                  <i class="mdi text-base"
                    :class="emp.processing_status === 'Locked' ? 'mdi-lock-outline' : 'mdi-lock-open-outline'"></i>
                </button>

                <!-- View Details button -->
                <button type="button"
                  class="w-7 h-7 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                  @click="viewDetails(emp.empid)" title="View Detailed Timesheet">
                  <i class="mdi mdi-open-in-new text-base"></i>
                </button>
              </div>
            </td>
          </tr>

          <!-- Expandable Breakdown Details Row -->
          <tr v-if="isExpanded(emp.empid)" class="bg-slate-50/30 dark:bg-slate-900/10">
            <td colspan="13" class="p-4 border-t border-b border-slate-100 dark:border-slate-700/80">
              <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/60 dark:border-slate-700 shadow-inner">
                <!-- Holidays Group -->
                <div
                  class="bg-slate-50 dark:bg-slate-900/40 rounded-xl p-3.5 border border-slate-100 dark:border-slate-800">
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50 dark:border-slate-700/50">
                    <div
                      class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                      <i class="mdi mdi-calendar-star text-base"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Holiday Hours</span>
                  </div>
                  <div class="space-y-2 text-[11px]">
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Special Holiday</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200 font-mono">{{ formatHours(emp.h_sh)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Special Holiday (Rest Day)</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200 font-mono">{{ formatHours(emp.h_shrd)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Regular Holiday</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200 font-mono">{{ formatHours(emp.h_lh)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Regular Holiday (Rest Day)</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200 font-mono">{{ formatHours(emp.h_lhrd)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Double Holiday</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200 font-mono">{{ formatHours(emp.h_lsh)
                        }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Double Holiday (Rest Day)</span>
                      <span class="font-bold text-slate-800 dark:text-slate-200 font-mono">{{ formatHours(emp.h_lshrd)
                        }}</span>
                    </div>
                  </div>
                </div>

                <!-- Overtime Group -->
                <div
                  class="bg-slate-50 dark:bg-slate-900/40 rounded-xl p-3.5 border border-slate-100 dark:border-slate-800">
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50 dark:border-slate-700/50">
                    <div
                      class="w-7 h-7 rounded-lg bg-purple-500/10 text-purple-650 dark:text-purple-400 flex items-center justify-center">
                      <i class="mdi mdi-clock-fast text-base"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Overtime Details</span>
                  </div>
                  <div class="space-y-2 text-[11px]">
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Regular OT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_reg) }}</span>
                        <span v-if="emp.adj_ot_reg && parseFloat(emp.adj_ot_reg) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_ot_reg) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Rest Day OT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_rd) }}</span>
                        <span v-if="emp.adj_ot_rd && parseFloat(emp.adj_ot_rd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_ot_rd) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Special Holiday OT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_sh) }}</span>
                        <span v-if="emp.adj_ot_sh && parseFloat(emp.adj_ot_sh) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_ot_sh) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Special Holiday RD OT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_shrd) }}</span>
                        <span v-if="emp.adj_ot_shrd && parseFloat(emp.adj_ot_shrd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_ot_shrd) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Regular Holiday OT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_lh) }}</span>
                        <span v-if="emp.adj_ot_lh && parseFloat(emp.adj_ot_lh) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_ot_lh) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Regular Holiday RD OT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_lhrd) }}</span>
                        <span v-if="emp.adj_ot_lhrd && parseFloat(emp.adj_ot_lhrd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_ot_lhrd) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Double Holiday OT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_lsh) }}</span>
                        <span v-if="emp.adj_ot_lsh && parseFloat(emp.adj_ot_lsh) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_ot_lsh) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Double Holiday RD OT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_lshrd)
                          }}</span>
                        <span v-if="emp.adj_ot_lshrd && parseFloat(emp.adj_ot_lshrd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_ot_lshrd) }}
                        </span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Night Premium Group -->
                <div
                  class="bg-slate-50 dark:bg-slate-900/40 rounded-xl p-3.5 border border-slate-100 dark:border-slate-800">
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50 dark:border-slate-700/50">
                    <div
                      class="w-7 h-7 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                      <i class="mdi mdi-weather-night text-base"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Night Premium</span>
                  </div>
                  <div class="space-y-2 text-[11px]">
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Regular NP</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_npreg)
                          }}</span>
                        <span v-if="emp.adj_np_reg && parseFloat(emp.adj_np_reg) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_np_reg) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Rest Day NP</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_rd) }}</span>
                        <span v-if="emp.adj_np_rd && parseFloat(emp.adj_np_rd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_np_rd) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Special Holiday NP</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_sh) }}</span>
                        <span v-if="emp.adj_np_sh && parseFloat(emp.adj_np_sh) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_np_sh) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Special Holiday RD NP</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_shrd) }}</span>
                        <span v-if="emp.adj_np_shrd && parseFloat(emp.adj_np_shrd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_np_shrd) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Regular Holiday NP</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_lh) }}</span>
                        <span v-if="emp.adj_np_lh && parseFloat(emp.adj_np_lh) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_np_lh) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Regular Holiday RD NP</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_lhrd) }}</span>
                        <span v-if="emp.adj_np_lhrd && parseFloat(emp.adj_np_lhrd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_np_lhrd) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Double Holiday NP</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_lsh) }}</span>
                        <span v-if="emp.adj_np_lsh && parseFloat(emp.adj_np_lsh) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_np_lsh) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Double Holiday RD NP</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_lshrd)
                          }}</span>
                        <span v-if="emp.adj_np_lshrd && parseFloat(emp.adj_np_lshrd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_np_lshrd) }}
                        </span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Night Premium OT Group -->
                <div
                  class="bg-slate-50 dark:bg-slate-900/40 rounded-xl p-3.5 border border-slate-100 dark:border-slate-800">
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50 dark:border-slate-700/50">
                    <div
                      class="w-7 h-7 rounded-lg bg-teal-500/10 text-teal-650 dark:text-teal-400 flex items-center justify-center">
                      <i class="mdi mdi-clock-alert-outline text-base"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Night Premium OT</span>
                  </div>
                  <div class="space-y-2 text-[11px]">
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Regular NPOT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_npot)
                          }}</span>
                        <span v-if="emp.adj_npot_reg && parseFloat(emp.adj_npot_reg) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_npot_reg) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Rest Day NPOT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_rd) }}</span>
                        <span v-if="emp.adj_npot_rd && parseFloat(emp.adj_npot_rd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_npot_rd) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Special Holiday NPOT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_sh) }}</span>
                        <span v-if="emp.adj_npot_sh && parseFloat(emp.adj_npot_sh) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_npot_sh) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Special Holiday RD NPOT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_shrd)
                          }}</span>
                        <span v-if="emp.adj_npot_shrd && parseFloat(emp.adj_npot_shrd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_npot_shrd) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Regular Holiday NPOT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_lh) }}</span>
                        <span v-if="emp.adj_npot_lh && parseFloat(emp.adj_npot_lh) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_npot_lh) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Regular Holiday RD NPOT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_lhrd)
                          }}</span>
                        <span v-if="emp.adj_npot_lhrd && parseFloat(emp.adj_npot_lhrd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_npot_lhrd) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Double Holiday NPOT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_lsh)
                          }}</span>
                        <span v-if="emp.adj_npot_lsh && parseFloat(emp.adj_npot_lsh) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_npot_lsh) }}
                        </span>
                      </div>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-slate-500 dark:text-slate-400">Double Holiday RD NPOT</span>
                      <div class="flex items-center gap-1 font-mono">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_lshrd)
                          }}</span>
                        <span v-if="emp.adj_npot_lshrd && parseFloat(emp.adj_npot_lshrd) > 0"
                          class="text-teal-600 dark:text-teal-400 text-[10px] font-bold" title="Carryover Adjustment">
                          +{{ formatHours(emp.adj_npot_lshrd) }}
                        </span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Leave Breakdown Group -->
                <div
                  class="bg-slate-50 dark:bg-slate-900/40 rounded-xl p-3.5 border border-slate-100 dark:border-slate-800">
                  <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50 dark:border-slate-700/50">
                    <div
                      class="w-7 h-7 rounded-lg bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                      <i class="mdi mdi-calendar-check text-base"></i>
                    </div>
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Leave Breakdown</span>
                  </div>
                  <div class="space-y-2 text-[11px]">
                    <template v-if="emp.leave_breakdown && emp.leave_breakdown.length > 0">
                      <div v-for="lb in emp.leave_breakdown"
                        :key="(lb.idleave ?? lb.leave_alias) + '_' + lb.is_carryover"
                        class="flex justify-between items-center gap-2">
                        <div class="flex items-center gap-1.5 min-w-0">
                          <span class="text-slate-500 dark:text-slate-400 truncate">{{ lb.leave_type || lb.leave_alias
                            }}</span>
                          <span v-if="lb.is_carryover"
                            class="shrink-0 text-[9px] font-black uppercase tracking-wider px-1.5 py-0.5 rounded-full bg-amber-500/15 text-amber-700 dark:text-amber-400 border border-amber-400/30"
                            title="Filed in the prior cutoff, approved late — included in this period">
                            Carryover
                          </span>
                        </div>
                        <span class="font-bold text-slate-800 dark:text-slate-200 font-mono shrink-0">
                          {{ lb.days }} day{{ lb.days !== 1 ? 's' : '' }}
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

        <!-- Empty State -->
        <tr v-if="employees.length === 0">
          <td colspan="13" class="p-8 text-center text-slate-400 dark:text-slate-500 text-xs font-semibold py-12">
            <i class="mdi mdi-account-search-outline text-2xl block mb-2 opacity-50"></i>
            No employees found matching the current search filters.
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, computed } from "vue";
import { useRouter } from "vue-router";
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
  period: {
    type: Object,
    required: true
  }
});

const emit = defineEmits(["singleProcess", "singleLock", "update:selectedEmpIds"]);
const router = useRouter();

// Expanded accordion state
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

// Filter list to get employees that are NOT locked, since locked ones cannot be selected
const unlockedEmployees = computed(() => {
  return props.employees.filter(e => e.processing_status !== "Locked");
});

// Manage standard checkbox toggles
const localSelectedEmpIds = computed({
  get() {
    return props.selectedEmpIds;
  },
  set(val) {
    emit("update:selectedEmpIds", val);
  }
});

// Header checkbox state check and trigger
const isAllSelected = computed({
  get() {
    const list = unlockedEmployees.value;
    return list.length > 0 && list.every(e => props.selectedEmpIds.includes(e.empid));
  },
  set(checked) {
    const currentPageIds = unlockedEmployees.value.map(e => e.empid);
    if (checked) {
      const newSelection = [...new Set([...props.selectedEmpIds, ...currentPageIds])];
      emit("update:selectedEmpIds", newSelection);
    } else {
      const newSelection = props.selectedEmpIds.filter(id => !currentPageIds.includes(id));
      emit("update:selectedEmpIds", newSelection);
    }
  }
});

function getStatusBadgeClass(status) {
  const base = "inline-flex items-center justify-center text-[10px] font-black uppercase px-2.5 py-0.5 rounded-full shadow-sm border ";
  switch (status) {
    case 'Processed':
      return base + "bg-emerald-550/10 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/30";
    case 'Locked':
      return base + "bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/30";
    case 'Pending':
    default:
      return base + "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/30";
  }
}

function viewDetails(empid) {
  router.push({
    path: "/timekeeping/timesheet-reports/timesheet-details",
    query: {
      empid: empid,
      from: props.period.period_start,
      to: props.period.period_end
    }
  });
}

// Table horizontal drag-to-scroll handlers
const tableContainerRef = ref(null);
const isMouseDown = ref(false);
const startX = ref(0);
const scrollLeft = ref(0);

const handleMouseDown = (e) => {
  const target = e.target;
  if (target && target.closest && target.closest('button, input, a, select, label')) return;

  isMouseDown.value = true;
  if (!tableContainerRef.value) return;
  startX.value = e.pageX - tableContainerRef.value.offsetLeft;
  scrollLeft.value = tableContainerRef.value.scrollLeft;
};

const handleMouseLeave = () => {
  isMouseDown.value = false;
};

const handleMouseUp = () => {
  isMouseDown.value = false;
};

const handleMouseMove = (e) => {
  if (!isMouseDown.value || !tableContainerRef.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainerRef.value.offsetLeft;
  const walk = (x - startX.value) * 1.5;
  tableContainerRef.value.scrollLeft = scrollLeft.value - walk;
};
</script>
