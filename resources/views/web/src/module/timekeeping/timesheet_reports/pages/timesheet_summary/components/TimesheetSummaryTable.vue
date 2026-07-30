<template>
  <div class="overflow-x-auto min-w-full scrollbar-thin">
    <table class="min-w-full border-collapse text-left">
      <thead>
        <!-- Group Header Row -->
        <tr
          class="border-b border-slate-200 dark:border-slate-700 bg-slate-100/80 dark:bg-slate-900 text-[10px] md:text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">
          <th class="py-2.5 px-4 text-left border-r border-slate-200/50 dark:border-slate-800" rowspan="2">Employee</th>
          <th v-if="basicSummariesColspan > 0" class="py-2.5 px-4 border-r border-slate-200/50 dark:border-slate-800"
            :colspan="basicSummariesColspan">Basic Summaries</th>
          <th v-if="exceptionsOnlyColspan > 0" class="py-2.5 px-4 border-r border-slate-200/50 dark:border-slate-800"
            :colspan="exceptionsOnlyColspan">Exceptions</th>
          <th v-if="leavesColspan > 0"
            class="py-2.5 px-4 border-r border-slate-200/50 dark:border-slate-800 bg-slate-100/80 dark:bg-slate-900"
            :colspan="leavesColspan">Leaves</th>
          <th v-if="holidayHoursColspan > 0"
            class="py-2.5 px-4 bg-amber-500/5 text-amber-700 dark:text-amber-400 border-r border-slate-200/50 dark:border-slate-800"
            :colspan="holidayHoursColspan">Holiday Hours</th>
          <th v-if="overtimeHoursColspan > 0"
            class="py-2.5 px-4 bg-purple-500/5 text-purple-700 dark:text-purple-400 border-r border-slate-200/50 dark:border-slate-800"
            :colspan="overtimeHoursColspan">Overtime Hours</th>
          <th v-if="nightPremiumColspan > 0"
            class="py-2.5 px-4 bg-indigo-500/5 text-indigo-700 dark:text-indigo-400 border-r border-slate-200/50 dark:border-slate-800"
            :colspan="nightPremiumColspan">Night Premium</th>
          <th v-if="nightPremiumOtColspan > 0"
            class="py-2.5 px-4 bg-teal-500/5 text-teal-700 dark:text-teal-400 border-r border-slate-200/50 dark:border-slate-800"
            :colspan="nightPremiumOtColspan">Night Premium OT</th>
          <th v-if="adjustmentsColspan > 0"
            class="py-2.5 px-4 bg-rose-500/5 text-rose-700 dark:text-rose-400 border-r border-slate-200/50 dark:border-slate-800"
            :colspan="adjustmentsColspan">Late Approves / Adjustments</th>
          <th class="py-2.5 px-4 border-r border-slate-200/50 dark:border-slate-800" rowspan="2">Status</th>
          <th class="py-2.5 px-5 text-right" rowspan="2">Actions</th>
        </tr>
        <!-- Specific Column Sub-Header Row -->
        <tr
          class="border-b border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/20 text-[9px] md:text-[10px] font-bold text-slate-455 dark:text-slate-500 uppercase tracking-wider text-center">
          <!-- Basic Summaries -->
          <th v-if="isColVisible('reg_hrs')" class="py-2 px-3 border-r border-slate-100 dark:border-slate-800/50">Reg
          </th>
          <th v-if="isColVisible('worked_hrs')" class="py-2 px-3 border-r border-slate-100 dark:border-slate-800/50">
            Worked</th>
          <th v-if="isColVisible('ot_hrs')" class="py-2 px-3 border-r border-slate-250 dark:border-slate-800">OT</th>

          <!-- Exceptions -->
          <th v-if="isColVisible('late_hrs')" class="py-2 px-3 border-r border-slate-100 dark:border-slate-800/50">Late
          </th>
          <th v-if="isColVisible('ut_hrs')" class="py-2 px-3 border-r border-slate-100 dark:border-slate-800/50">UT</th>
          <th v-if="isColVisible('absents')" class="py-2 px-3 border-r border-slate-250 dark:border-slate-800">Absent
          </th>
          <!-- Dynamic leave type sub-columns -->
          <template v-for="lt in leaveTypes" :key="lt.idleave ?? lt.leave_alias">
            <th v-if="isLeaveColVisible(lt)"
              class="py-2 px-2 border-r border-slate-100 dark:border-slate-800/50 bg-blue-500/5 text-blue-700 dark:text-blue-400"
              :title="lt.leave_type">{{ lt.leave_alias }}</th>
          </template>

          <!-- Holiday Hours -->
          <th v-if="isColVisible('h_sh')"
            class="py-2 px-2 bg-amber-500/5 border-r border-slate-100 dark:border-slate-800/50" title="Special Holiday">
            SH</th>
          <th v-if="isColVisible('h_shrd')"
            class="py-2 px-2 bg-amber-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday Rest Day">SHRD</th>
          <th v-if="isColVisible('h_lh')"
            class="py-2 px-2 bg-amber-500/5 border-r border-slate-100 dark:border-slate-800/50" title="Regular Holiday">
            LH</th>
          <th v-if="isColVisible('h_lhrd')"
            class="py-2 px-2 bg-amber-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday Rest Day">LHRD</th>
          <th v-if="isColVisible('h_lsh')"
            class="py-2 px-2 bg-amber-500/5 border-r border-slate-100 dark:border-slate-800/50" title="Double Holiday">
            LSH</th>
          <th v-if="isColVisible('h_lshrd')"
            class="py-2 px-2 bg-amber-500/5 border-r border-slate-250 dark:border-slate-800"
            title="Double Holiday Rest Day">LSHRD</th>

          <!-- Overtime Hours -->
          <th v-if="isColVisible('ot_reg')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50" title="Regular OT">Reg
          </th>
          <th v-if="isColVisible('ot_rd')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50" title="Rest Day OT">RD
          </th>
          <th v-if="isColVisible('ot_sh')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday OT">SH</th>
          <th v-if="isColVisible('ot_shrd')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday Rest Day OT">SHRD</th>
          <th v-if="isColVisible('ot_lh')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday OT">LH</th>
          <th v-if="isColVisible('ot_lhrd')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday Rest Day OT">LHRD</th>
          <th v-if="isColVisible('ot_lsh')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Double Holiday OT">LSH</th>
          <th v-if="isColVisible('ot_lshrd')"
            class="py-2 px-2 bg-purple-500/5 border-r border-slate-250 dark:border-slate-800"
            title="Double Holiday Rest Day OT">LSHRD</th>

          <!-- Night Premium -->
          <th v-if="isColVisible('np_npreg')"
            class="py-2 px-2 bg-indigo-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Night Premium">Reg</th>
          <th v-if="isColVisible('np_rd')"
            class="py-2 px-2 bg-indigo-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Rest Day Night Premium">RD</th>
          <th v-if="isColVisible('np_sh')"
            class="py-2 px-2 bg-indigo-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday Night Premium">SH</th>
          <th v-if="isColVisible('np_shrd')"
            class="py-2 px-2 bg-indigo-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday Rest Day Night Premium">SHRD</th>
          <th v-if="isColVisible('np_lh')"
            class="py-2 px-2 bg-indigo-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday Night Premium">LH</th>
          <th v-if="isColVisible('np_lhrd')"
            class="py-2 px-2 bg-indigo-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday Rest Day Night Premium">LHRD</th>
          <th v-if="isColVisible('np_lsh')"
            class="py-2 px-2 bg-indigo-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Double Holiday Night Premium">LSH</th>
          <th v-if="isColVisible('np_lshrd')"
            class="py-2 px-2 bg-indigo-500/5 border-r border-slate-250 dark:border-slate-800"
            title="Double Holiday Rest Day Night Premium">LSHRD</th>

          <!-- Night Premium OT -->
          <th v-if="isColVisible('npot_npot')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Night Premium OT">Reg</th>
          <th v-if="isColVisible('npot_rd')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Rest Day Night Premium OT">RD</th>
          <th v-if="isColVisible('npot_sh')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday Night Premium OT">SH</th>
          <th v-if="isColVisible('npot_shrd')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Special Holiday Rest Day Night Premium OT">SHRD</th>
          <th v-if="isColVisible('npot_lh')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday Night Premium OT">LH</th>
          <th v-if="isColVisible('npot_lhrd')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Regular Holiday Rest Day Night Premium OT">LHRD</th>
          <th v-if="isColVisible('npot_lsh')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Double Holiday Night Premium OT">LSH</th>
          <th v-if="isColVisible('npot_lshrd')"
            class="py-2 px-2 bg-teal-500/5 border-r border-slate-100 dark:border-slate-800/50"
            title="Double Holiday Rest Day Night Premium OT">LSHRD</th>

          <!-- Late Approves / Adjustments -->
          <template v-for="col in adjColumns" :key="col.key">
            <th v-if="isColVisible(col.key)"
              class="py-2 px-2 bg-rose-500/5 border-r border-slate-100 dark:border-slate-800/50" :title="col.title">{{
              col.label }}</th>
          </template>
          <template v-for="lt in leaveTypes" :key="'adj_leave_' + (lt.idleave ?? lt.leave_alias)">
            <th v-if="isCarryoverLeaveColVisible(lt)"
              class="py-2 px-2 bg-rose-500/5 border-r border-slate-100 dark:border-slate-800/50"
              :title="`Late-approved leave adjustment (${lt.leave_type || lt.leave_alias})`">Adj {{ lt.leave_alias }}
            </th>
          </template>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80 text-xs">
        <tr v-for="emp in employees" :key="emp.empid"
          class="hover:bg-slate-50/50 dark:hover:bg-slate-800/25 transition-colors group">
          <!-- Employee Details column -->
          <td
            class="py-3 px-4 border-r border-slate-200/50 dark:border-slate-800 shrink-0 sticky left-0 bg-white dark:bg-slate-800 z-10">
            <div class="flex items-center gap-2.5">
              <!-- Profile Avatar circle -->
              <div
                class="w-8 h-8 rounded-xl bg-gradient-to-tr from-slate-150 to-slate-200 dark:from-slate-800 dark:to-slate-700 flex items-center justify-center font-bold text-slate-700 dark:text-slate-250 uppercase shadow-sm border border-slate-200/40 dark:border-slate-650 shrink-0">
                {{ emp.fullname.charAt(0) }}
              </div>
              <div class="min-w-0">
                <p
                  class="font-bold text-slate-850 dark:text-slate-200 group-hover:text-teal-605 dark:group-hover:text-teal-400 transition-colors truncate">
                  {{ emp.fullname }}
                </p>
                <div class="flex items-center gap-1.5 mt-0.5 text-[10px] text-slate-450 truncate">
                  <span class="text-teal-600 dark:text-teal-405 font-semibold">{{ emp.empid }}</span>
                  <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                  <span class="max-w-[80px] truncate">{{ emp.position }}</span>
                </div>
              </div>
            </div>
          </td>

          <!-- Reg Hrs -->
          <td v-if="isColVisible('reg_hrs')"
            class="py-3 px-3 text-center font-mono font-medium text-slate-700 dark:text-slate-350 border-r border-slate-100 dark:border-slate-800/30">
            {{ formatHours(emp.reg_hrs) }}
          </td>

          <!-- Worked Hrs -->
          <td v-if="isColVisible('worked_hrs')"
            class="py-3 px-3 text-center font-mono font-medium text-slate-850 dark:text-slate-200 border-r border-slate-100 dark:border-slate-800/30">
            {{ formatHours(emp.worked_hrs) }}
          </td>

          <!-- OT Hrs -->
          <td v-if="isColVisible('ot_hrs')"
            class="py-3 px-3 text-center font-mono font-bold text-slate-700 dark:text-slate-350 border-r border-slate-200/50 dark:border-slate-800/60">
            {{ formatHours(emp.ot_hrs) }}
          </td>

          <!-- Late -->
          <td v-if="isColVisible('late_hrs')"
            class="py-3 px-3 text-center font-mono border-r border-slate-100 dark:border-slate-800/30"
            :class="emp.late_hrs > 0 ? 'text-amber-600 dark:text-amber-450 font-bold bg-amber-500/5' : 'text-slate-400 dark:text-slate-600'">
            {{ formatHours(emp.late_hrs) }}
          </td>

          <!-- Undertime -->
          <td v-if="isColVisible('ut_hrs')"
            class="py-3 px-3 text-center font-mono border-r border-slate-100 dark:border-slate-800/30"
            :class="emp.ut_hrs > 0 ? 'text-amber-600 dark:text-amber-450 font-bold bg-amber-500/5' : 'text-slate-400 dark:text-slate-600'">
            {{ formatHours(emp.ut_hrs) }}
          </td>

          <!-- Absent -->
          <td v-if="isColVisible('absents')"
            class="py-3.5 px-4 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/60"
            :class="emp.absents > 0 ? 'text-rose-600 dark:text-rose-455 font-bold bg-rose-500/5' : 'text-slate-400 dark:text-slate-600'">
            {{ formatDays(emp.absents) }}
          </td>

          <!-- Dynamic leave type cells -->
          <template v-for="lt in leaveTypes" :key="lt.idleave ?? lt.leave_alias">
            <td v-if="isLeaveColVisible(lt)"
              class="py-3 px-2 text-center font-mono border-r border-slate-100 dark:border-slate-800/30 bg-blue-500/5 text-[11px]">
              <template v-if="getLeaveBreakdownDays(emp, lt) > 0">
                <span class="text-blue-600 dark:text-blue-400 font-bold">
                  {{ getLeaveBreakdownDays(emp, lt) }}
                </span>
              </template>
              <span v-else class="text-slate-400 dark:text-slate-600">-</span>
            </td>
          </template>

          <!-- Holiday Hours -->
          <td v-if="isColVisible('h_sh')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.h_sh) }}</td>
          <td v-if="isColVisible('h_shrd')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.h_shrd) }}</td>
          <td v-if="isColVisible('h_lh')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.h_lh) }}</td>
          <td v-if="isColVisible('h_lhrd')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.h_lhrd) }}</td>
          <td v-if="isColVisible('h_lsh')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.h_lsh) }}</td>
          <td v-if="isColVisible('h_lshrd')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/60 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.h_lshrd) }}</td>

          <!-- Overtime Hours -->
          <td v-if="isColVisible('ot_reg')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.ot_reg) }}</td>
          <td v-if="isColVisible('ot_rd')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.ot_rd) }}</td>
          <td v-if="isColVisible('ot_sh')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.ot_sh) }}</td>
          <td v-if="isColVisible('ot_shrd')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.ot_shrd) }}</td>
          <td v-if="isColVisible('ot_lh')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.ot_lh) }}</td>
          <td v-if="isColVisible('ot_lhrd')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.ot_lhrd) }}</td>
          <td v-if="isColVisible('ot_lsh')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.ot_lsh) }}</td>
          <td v-if="isColVisible('ot_lshrd')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/60 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.ot_lshrd) }}</td>

          <!-- Night Premium -->
          <td v-if="isColVisible('np_npreg')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.np_npreg) }}</td>
          <td v-if="isColVisible('np_rd')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.np_rd) }}</td>
          <td v-if="isColVisible('np_sh')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.np_sh) }}</td>
          <td v-if="isColVisible('np_shrd')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.np_shrd) }}</td>
          <td v-if="isColVisible('np_lh')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.np_lh) }}</td>
          <td v-if="isColVisible('np_lhrd')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.np_lhrd) }}</td>
          <td v-if="isColVisible('np_lsh')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.np_lsh) }}</td>
          <td v-if="isColVisible('np_lshrd')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/60 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.np_lshrd) }}</td>

          <!-- Night Premium OT -->
          <td v-if="isColVisible('npot_npot')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.npot_npot) }}</td>
          <td v-if="isColVisible('npot_rd')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.npot_rd) }}</td>
          <td v-if="isColVisible('npot_sh')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.npot_sh) }}</td>
          <td v-if="isColVisible('npot_shrd')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.npot_shrd) }}</td>
          <td v-if="isColVisible('npot_lh')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.npot_lh) }}</td>
          <td v-if="isColVisible('npot_lhrd')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.npot_lhrd) }}</td>
          <td v-if="isColVisible('npot_lsh')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.npot_lsh) }}</td>
          <td v-if="isColVisible('npot_lshrd')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/60 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(emp.npot_lshrd) }}</td>

          <!-- Late Approves / Adjustments -->
          <template v-for="col in adjColumns" :key="col.key">
            <td v-if="isColVisible(col.key)"
              class="py-3.5 px-2 bg-rose-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
              {{ formatHours(emp[col.key]) }}</td>
          </template>
          <template v-for="lt in leaveTypes" :key="'adj_leave_val_' + (lt.idleave ?? lt.leave_alias)">
            <td v-if="isCarryoverLeaveColVisible(lt)"
              class="py-3.5 px-2 bg-rose-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
              {{ formatHours(getCarryoverLeaveDays(emp, lt)) }}</td>
          </template>

          <!-- Status badge -->
          <td class="py-3.5 px-4 text-center border-r border-slate-200/50 dark:border-slate-800/60">
            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider border" :class="emp.processing_status === 'Locked'
              ? 'bg-purple-500/10 border-purple-300/30 text-purple-650 dark:text-purple-400'
              : 'bg-emerald-500/10 border-emerald-300/30 text-emerald-705 dark:text-emerald-450'">
              {{ emp.processing_status }}
            </span>
          </td>

          <!-- Actions drill down -->
          <td class="py-3.5 px-5 text-right">
            <router-link :to="{
              path: '/timekeeping/timesheet-reports/timesheet-details',
              query: {
                empid: emp.empid,
                from: period.period_start,
                to: period.period_end
              }
            }"
              class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-50 hover:bg-slate-100 dark:bg-slate-900/30 dark:hover:bg-slate-900/70 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:text-teal-655 rounded-lg text-[10px] font-bold uppercase tracking-wider transition-colors cursor-pointer"
              title="Click to drill down and review detailed daily logs for this employee">
              <i class="mdi mdi-text-search text-xs"></i>
              <span>Details</span>
            </router-link>
          </td>
        </tr>

        <!-- Empty state -->
        <tr v-if="employees.length === 0">
          <td :colspan="totalVisibleColumns" class="py-14 text-center">
            <div class="max-w-md mx-auto flex flex-col items-center gap-2">
              <div
                class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 flex items-center justify-center mb-1">
                <i class="mdi mdi-file-outline text-2xl"></i>
              </div>
              <p class="text-sm font-bold text-slate-700 dark:text-slate-300">No Processed Records Found</p>
              <p class="text-xs text-slate-450 leading-relaxed">
                There are no finalized or processed timesheets for the selected pay period cutoff. Run roster
                calculations in
                Timesheet Processing first.
              </p>
            </div>
          </td>
        </tr>
      </tbody>
      <tfoot v-if="employees.length > 0">
        <tr
          class="bg-slate-100 dark:bg-slate-900/40 text-slate-800 dark:text-slate-200 font-semibold border-t border-slate-200 dark:border-slate-700">
          <td class="py-3 px-4 text-left text-xs uppercase tracking-wider">Totals</td>
          <td v-if="isColVisible('reg_hrs')" class="py-3 px-3 text-center font-mono text-slate-800 dark:text-slate-200">
            {{
              formatHours(totalField(employees, 'reg_hrs')) }}</td>
          <td v-if="isColVisible('worked_hrs')"
            class="py-3 px-3 text-center font-mono text-slate-800 dark:text-slate-200">{{
              formatHours(totalField(employees, 'worked_hrs')) }}</td>
          <td v-if="isColVisible('ot_hrs')" class="py-3 px-3 text-center font-mono text-slate-800 dark:text-slate-200">
            {{
              formatHours(totalField(employees, 'ot_hrs')) }}</td>
          <td v-if="isColVisible('late_hrs')"
            class="py-3 px-3 text-center font-mono text-slate-800 dark:text-slate-200">{{
              formatHours(totalField(employees, 'late_hrs')) }}</td>
          <td v-if="isColVisible('ut_hrs')" class="py-3 px-3 text-center font-mono text-slate-800 dark:text-slate-200">
            {{
              formatHours(totalField(employees, 'ut_hrs')) }}</td>
          <td v-if="isColVisible('absents')"
            class="py-3.5 px-4 text-center font-mono text-slate-800 dark:text-slate-200">{{
              formatDays(totalField(employees, 'absents')) }}</td>
          <template v-for="lt in leaveTypes" :key="lt.idleave ?? lt.leave_alias">
            <td v-if="isLeaveColVisible(lt)" class="py-3 px-2 text-center font-mono text-slate-500 dark:text-slate-500">
              {{ formatDays(totalLeaveType(employees, lt)) }}</td>
          </template>
          <td v-if="isColVisible('h_sh')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'h_sh')) }}</td>
          <td v-if="isColVisible('h_shrd')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'h_shrd')) }}</td>
          <td v-if="isColVisible('h_lh')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'h_lh')) }}</td>
          <td v-if="isColVisible('h_lhrd')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'h_lhrd')) }}</td>
          <td v-if="isColVisible('h_lsh')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'h_lsh')) }}</td>
          <td v-if="isColVisible('h_lshrd')"
            class="py-3.5 px-2 bg-amber-500/5 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/60 text-[11px] font-medium text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'h_lshrd')) }}</td>
          <td v-if="isColVisible('ot_reg')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'ot_reg')) }}</td>
          <td v-if="isColVisible('ot_rd')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'ot_rd')) }}</td>
          <td v-if="isColVisible('ot_sh')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'ot_sh')) }}</td>
          <td v-if="isColVisible('ot_shrd')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'ot_shrd')) }}</td>
          <td v-if="isColVisible('ot_lh')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'ot_lh')) }}</td>
          <td v-if="isColVisible('ot_lhrd')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'ot_lhrd')) }}</td>
          <td v-if="isColVisible('ot_lsh')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'ot_lsh')) }}</td>
          <td v-if="isColVisible('ot_lshrd')"
            class="py-3.5 px-2 bg-purple-500/5 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/60 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'ot_lshrd')) }}</td>
          <td v-if="isColVisible('np_npreg')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'np_npreg')) }}</td>
          <td v-if="isColVisible('np_rd')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'np_rd')) }}</td>
          <td v-if="isColVisible('np_sh')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'np_sh')) }}</td>
          <td v-if="isColVisible('np_shrd')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'np_shrd')) }}</td>
          <td v-if="isColVisible('np_lh')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'np_lh')) }}</td>
          <td v-if="isColVisible('np_lhrd')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'np_lhrd')) }}</td>
          <td v-if="isColVisible('np_lsh')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'np_lsh')) }}</td>
          <td v-if="isColVisible('np_lshrd')"
            class="py-3.5 px-2 bg-indigo-500/5 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/60 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'np_lshrd')) }}</td>
          <td v-if="isColVisible('npot_npot')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'npot_npot')) }}</td>
          <td v-if="isColVisible('npot_rd')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'npot_rd')) }}</td>
          <td v-if="isColVisible('npot_sh')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'npot_sh')) }}</td>
          <td v-if="isColVisible('npot_shrd')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'npot_shrd')) }}</td>
          <td v-if="isColVisible('npot_lh')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'npot_lh')) }}</td>
          <td v-if="isColVisible('npot_lhrd')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'npot_lhrd')) }}</td>
          <td v-if="isColVisible('npot_lsh')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'npot_lsh')) }}</td>
          <td v-if="isColVisible('npot_lshrd')"
            class="py-3.5 px-2 bg-teal-500/5 text-center font-mono border-r border-slate-200/50 dark:border-slate-800/60 text-[11px] text-slate-700 dark:text-slate-300">
            {{ formatHours(totalField(employees, 'npot_lshrd')) }}</td>
          <template v-for="col in adjColumns" :key="col.key">
            <td v-if="isColVisible(col.key)"
              class="py-3.5 px-2 bg-rose-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
              {{ formatHours(totalField(employees, col.key)) }}</td>
          </template>
          <template v-for="lt in leaveTypes" :key="'adj_leave_total_' + (lt.idleave ?? lt.leave_alias)">
            <td v-if="isCarryoverLeaveColVisible(lt)"
              class="py-3.5 px-2 bg-rose-500/5 text-center font-mono border-r border-slate-100 dark:border-slate-800/20 text-[11px] text-slate-700 dark:text-slate-300">
              {{ formatHours(totalCarryoverLeaveType(employees, lt)) }}</td>
          </template>
          <td class="py-3.5 px-4"></td>
          <td class="py-3.5 px-5"></td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  employees: {
    type: Array,
    required: true
  },
  period: {
    type: Object,
    required: true
  },
  /**
   * Deduplicated list of leave types present in the current result set.
   * Passed from parent (useTimesheetSummary computes this).
   * Shape: [{ idleave, leave_alias, leave_type }]
   */
  leaveTypes: {
    type: Array,
    default: () => []
  }
});

// Formatter helpers
const formatHours = (val) => {
  if (val === undefined || val === null || val === '-') return '-';
  const num = parseFloat(val);
  if (isNaN(num) || num === 0) return '-';
  return num.toFixed(2);
};

const formatDays = (val) => {
  if (val === undefined || val === null || val === '-') return '-';
  const num = parseFloat(val);
  if (isNaN(num) || num === 0) return '-';
  return num.toString();
};

const sumNumericField = (emps, field) => {
  if (!Array.isArray(emps) || emps.length === 0) return 0;
  return emps.reduce((sum, emp) => sum + (parseFloat(emp[field]) || 0), 0);
};

const totalField = (emps, field) => Math.round(sumNumericField(emps, field) * 100) / 100;
const totalAbsents = (emps) => Math.round(sumNumericField(emps, 'absents') * 100) / 100;

const adjColumns = [
  { key: 'adj_aa_reg', label: 'AA Reg', title: 'Late-approved Attendance Adjustment - Regular' },
  { key: 'adj_aa_rd', label: 'AA RD', title: 'Late-approved Attendance Adjustment - Rest Day' },
  { key: 'adj_aa_sh', label: 'AA SH', title: 'Late-approved Attendance Adjustment - Special Holiday' },
  { key: 'adj_aa_shrd', label: 'AA SHRD', title: 'Late-approved Attendance Adjustment - Special Holiday Rest Day' },
  { key: 'adj_aa_lh', label: 'AA LH', title: 'Late-approved Attendance Adjustment - Legal Holiday' },
  { key: 'adj_aa_lhrd', label: 'AA LHRD', title: 'Late-approved Attendance Adjustment - Legal Holiday Rest Day' },
  { key: 'adj_aa_lsh', label: 'AA LSH', title: 'Late-approved Attendance Adjustment - Double Holiday' },
  { key: 'adj_aa_lshrd', label: 'AA LSHRD', title: 'Late-approved Attendance Adjustment - Double Holiday Rest Day' },
  { key: 'adj_ot_reg', label: 'OT Reg', title: 'Late-approved Overtime - Regular' },
  { key: 'adj_ot_rd', label: 'OT RD', title: 'Late-approved Overtime - Rest Day' },
  { key: 'adj_ot_sh', label: 'OT SH', title: 'Late-approved Overtime - Special Holiday' },
  { key: 'adj_ot_shrd', label: 'OT SHRD', title: 'Late-approved Overtime - Special Holiday Rest Day' },
  { key: 'adj_ot_lh', label: 'OT LH', title: 'Late-approved Overtime - Legal Holiday' },
  { key: 'adj_ot_lhrd', label: 'OT LHRD', title: 'Late-approved Overtime - Legal Holiday Rest Day' },
  { key: 'adj_ot_lsh', label: 'OT LSH', title: 'Late-approved Overtime - Double Holiday' },
  { key: 'adj_ot_lshrd', label: 'OT LSHRD', title: 'Late-approved Overtime - Double Holiday Rest Day' },
  { key: 'adj_np_reg', label: 'NP Reg', title: 'Late-approved Night Premium - Regular' },
  { key: 'adj_np_rd', label: 'NP RD', title: 'Late-approved Night Premium - Rest Day' },
  { key: 'adj_np_sh', label: 'NP SH', title: 'Late-approved Night Premium - Special Holiday' },
  { key: 'adj_np_shrd', label: 'NP SHRD', title: 'Late-approved Night Premium - Special Holiday Rest Day' },
  { key: 'adj_np_lh', label: 'NP LH', title: 'Late-approved Night Premium - Legal Holiday' },
  { key: 'adj_np_lhrd', label: 'NP LHRD', title: 'Late-approved Night Premium - Legal Holiday Rest Day' },
  { key: 'adj_np_lsh', label: 'NP LSH', title: 'Late-approved Night Premium - Double Holiday' },
  { key: 'adj_np_lshrd', label: 'NP LSHRD', title: 'Late-approved Night Premium - Double Holiday Rest Day' },
  { key: 'adj_npot_reg', label: 'NPOT Reg', title: 'Late-approved Night Premium OT - Regular' },
  { key: 'adj_npot_rd', label: 'NPOT RD', title: 'Late-approved Night Premium OT - Rest Day' },
  { key: 'adj_npot_sh', label: 'NPOT SH', title: 'Late-approved Night Premium OT - Special Holiday' },
  { key: 'adj_npot_shrd', label: 'NPOT SHRD', title: 'Late-approved Night Premium OT - Special Holiday Rest Day' },
  { key: 'adj_npot_lh', label: 'NPOT LH', title: 'Late-approved Night Premium OT - Legal Holiday' },
  { key: 'adj_npot_lhrd', label: 'NPOT LHRD', title: 'Late-approved Night Premium OT - Legal Holiday Rest Day' },
  { key: 'adj_npot_lsh', label: 'NPOT LSH', title: 'Late-approved Night Premium OT - Double Holiday' },
  { key: 'adj_npot_lshrd', label: 'NPOT LSHRD', title: 'Late-approved Night Premium OT - Double Holiday Rest Day' },
];

// Check visibility of standard columns based on values > 0 in dataset
const isColVisible = (field) => {
  if (!Array.isArray(props.employees) || props.employees.length === 0) return false;
  return props.employees.some(emp => {
    const val = parseFloat(emp[field]);
    return !isNaN(val) && val > 0;
  });
};

// Check visibility of dynamic leave type columns
const isLeaveColVisible = (lt) => {
  if (!Array.isArray(props.employees) || props.employees.length === 0) return false;
  return props.employees.some(emp => getLeaveBreakdownDays(emp, lt) > 0);
};

// Check visibility of dynamic carryover leave type columns (adjustments)
const isCarryoverLeaveColVisible = (lt) => {
  if (!Array.isArray(props.employees) || props.employees.length === 0) return false;
  return props.employees.some(emp => getCarryoverLeaveDays(emp, lt) > 0);
};

// Group visibility counts for group header colspans
const basicSummariesColspan = computed(() => {
  let count = 0;
  if (isColVisible('reg_hrs')) count++;
  if (isColVisible('worked_hrs')) count++;
  if (isColVisible('ot_hrs')) count++;
  return count;
});

const exceptionsOnlyColspan = computed(() => {
  let count = 0;
  if (isColVisible('late_hrs')) count++;
  if (isColVisible('ut_hrs')) count++;
  if (isColVisible('absents')) count++;
  return count;
});

const leavesColspan = computed(() => {
  let count = 0;
  props.leaveTypes.forEach(lt => {
    if (isLeaveColVisible(lt)) count++;
  });
  return count;
});

const holidayHoursColspan = computed(() => {
  let count = 0;
  const fields = ['h_sh', 'h_shrd', 'h_lh', 'h_lhrd', 'h_lsh', 'h_lshrd'];
  fields.forEach(field => {
    if (isColVisible(field)) count++;
  });
  return count;
});

const overtimeHoursColspan = computed(() => {
  let count = 0;
  const fields = ['ot_reg', 'ot_rd', 'ot_sh', 'ot_shrd', 'ot_lh', 'ot_lhrd', 'ot_lsh', 'ot_lshrd'];
  fields.forEach(field => {
    if (isColVisible(field)) count++;
  });
  return count;
});

const nightPremiumColspan = computed(() => {
  let count = 0;
  const fields = ['np_npreg', 'np_rd', 'np_sh', 'np_shrd', 'np_lh', 'np_lhrd', 'np_lsh', 'np_lshrd'];
  fields.forEach(field => {
    if (isColVisible(field)) count++;
  });
  return count;
});

const nightPremiumOtColspan = computed(() => {
  let count = 0;
  const fields = ['npot_npot', 'npot_rd', 'npot_sh', 'npot_shrd', 'npot_lh', 'npot_lhrd', 'npot_lsh', 'npot_lshrd'];
  fields.forEach(field => {
    if (isColVisible(field)) count++;
  });
  return count;
});

const adjustmentsColspan = computed(() => {
  let count = 0;
  adjColumns.forEach(col => {
    if (isColVisible(col.key)) count++;
  });
  props.leaveTypes.forEach(lt => {
    if (isCarryoverLeaveColVisible(lt)) count++;
  });
  return count;
});

const totalVisibleColumns = computed(() => {
  // Employee details (1) + Status (1) + Actions (1) = 3 fixed columns
  let total = 3;
  total += basicSummariesColspan.value;
  total += exceptionsOnlyColspan.value;
  total += leavesColspan.value;
  total += holidayHoursColspan.value;
  total += overtimeHoursColspan.value;
  total += nightPremiumColspan.value;
  total += nightPremiumOtColspan.value;
  total += adjustmentsColspan.value;
  return total;
});

const totalLeaveType = (emps, lt) => {
  if (!Array.isArray(emps) || emps.length === 0) return 0;
  const key = lt.idleave ?? lt.leave_alias;
  return emps.reduce((sum, emp) => {
    if (!emp.leave_breakdown || !emp.leave_breakdown.length) return sum;
    const empDays = emp.leave_breakdown
      .filter(lb => (lb.idleave ?? lb.leave_alias) === key && Number(lb.is_carryover) !== 1)
      .reduce((empSum, lb) => empSum + (parseFloat(lb.days) || 0), 0);
    return sum + empDays;
  }, 0);
};

const totalCarryoverLeaveType = (emps, lt) => {
  if (!Array.isArray(emps) || emps.length === 0) return 0;
  return emps.reduce((sum, emp) => sum + getCarryoverLeaveDays(emp, lt), 0);
};

/**
 * Returns the total days for a specific leave type for an employee,
 * summing both regular and carryover rows of the same type.
 */
const getLeaveBreakdownDays = (emp, lt) => {
  if (!emp.leave_breakdown || !emp.leave_breakdown.length) return 0;
  const key = lt.idleave ?? lt.leave_alias;
  return emp.leave_breakdown
    .filter(lb => (lb.idleave ?? lb.leave_alias) === key && Number(lb.is_carryover) !== 1)
    .reduce((sum, lb) => sum + (parseFloat(lb.days) || 0), 0);
};

const getCarryoverLeaveDays = (emp, lt) => {
  if (!emp.leave_breakdown || !emp.leave_breakdown.length) return 0;
  const key = lt.idleave ?? lt.leave_alias;
  return emp.leave_breakdown
    .filter(lb => (lb.idleave ?? lb.leave_alias) === key && Number(lb.is_carryover) === 1)
    .reduce((sum, lb) => sum + (parseFloat(lb.days) || 0), 0);
};
</script>
