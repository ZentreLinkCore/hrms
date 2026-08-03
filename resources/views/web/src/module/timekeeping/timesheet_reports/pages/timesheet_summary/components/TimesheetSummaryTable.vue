<template>
  <div
    ref="tableContainer"
    class="overflow-x-auto w-full grow cursor-grab active:cursor-grabbing select-none"
    @mousedown="startDrag"
    @mouseleave="stopDrag"
    @mouseup="stopDrag"
    @mousemove="onDrag"
  >
    <table class="w-full text-left border-collapse min-w-[1250px] text-xs">
      <thead>
        <!-- Group Header Row -->
        <tr
          class="bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase text-slate-600 dark:text-slate-300 tracking-wider text-center"
        >
          <th class="p-3.5 text-left align-bottom border-r border-slate-200/60 dark:border-slate-700" rowspan="2">Employee</th>
          <th v-if="basicSummariesColspan > 0" class="p-2 border-r border-slate-200/60 dark:border-slate-700" :colspan="basicSummariesColspan">Basic Summaries</th>
          <th v-if="exceptionsOnlyColspan > 0" class="p-2 border-r border-slate-200/60 dark:border-slate-700" :colspan="exceptionsOnlyColspan">Exceptions</th>
          <th v-if="leavesColspan > 0" class="p-2 border-r border-slate-200/60 dark:border-slate-700 bg-slate-100 dark:bg-slate-900 text-blue-700 dark:text-blue-300" :colspan="leavesColspan">Leaves</th>
          <th v-if="holidayHoursColspan > 0" class="p-2 bg-amber-500/10 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border-r border-slate-200/60 dark:border-slate-700" :colspan="holidayHoursColspan">Holiday Hours</th>
          <th v-if="overtimeHoursColspan > 0" class="p-2 bg-purple-500/10 dark:bg-purple-500/20 text-purple-800 dark:text-purple-300 border-r border-slate-200/60 dark:border-slate-700" :colspan="overtimeHoursColspan">Overtime Hours</th>
          <th v-if="nightPremiumColspan > 0" class="p-2 bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300 border-r border-slate-200/60 dark:border-slate-700" :colspan="nightPremiumColspan">Night Premium</th>
          <th v-if="nightPremiumOtColspan > 0" class="p-2 bg-teal-500/15 dark:bg-teal-500/25 text-teal-800 dark:text-teal-200 border-r border-slate-200/60 dark:border-slate-700" :colspan="nightPremiumOtColspan">Night Premium OT</th>
          <th v-if="adjustmentsColspan > 0" class="p-2 bg-rose-500/10 dark:bg-rose-500/20 text-rose-800 dark:text-rose-300 border-r border-slate-200/60 dark:border-slate-700" :colspan="adjustmentsColspan">Late Approves / Adjustments</th>
          <th class="p-3.5 text-center align-bottom border-r border-slate-200/60 dark:border-slate-700" rowspan="2">Status</th>
          <th class="p-3.5 text-center align-bottom min-w-[90px]" rowspan="2">Actions</th>
        </tr>
        <!-- Specific Column Sub-Header Row -->
        <tr
          class="bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase text-slate-600 dark:text-slate-300 tracking-wider text-center"
        >
          <!-- Basic Summaries -->
          <th v-if="isColVisible('reg_hrs')" class="p-2.5 text-center border-r border-slate-200 dark:border-slate-700">Reg</th>
          <th v-if="isColVisible('worked_hrs')" class="p-2.5 text-center border-r border-slate-200 dark:border-slate-700">Worked</th>
          <th v-if="isColVisible('ot_hrs')" class="p-2.5 text-center border-r border-slate-200 dark:border-slate-700">OT</th>

          <!-- Exceptions -->
          <th v-if="isColVisible('late_hrs')" class="p-2.5 text-center border-r border-slate-200 dark:border-slate-700">Late</th>
          <th v-if="isColVisible('ut_hrs')" class="p-2.5 text-center border-r border-slate-200 dark:border-slate-700">UT</th>
          <th v-if="isColVisible('absents')" class="p-2.5 text-center border-r border-slate-200 dark:border-slate-700">Absent</th>

          <!-- Dynamic leave type sub-columns -->
          <template v-for="lt in leaveTypes" :key="lt.idleave ?? lt.leave_alias">
            <th
              v-if="isLeaveColVisible(lt)"
              class="p-2.5 text-center border-r border-slate-200 dark:border-slate-700 bg-blue-500/10 text-blue-700 dark:text-blue-300"
              :title="lt.leave_type"
            >
              {{ lt.leave_alias }}
            </th>
          </template>

          <!-- Holiday Hours -->
          <th v-if="isColVisible('h_sh')" class="p-2.5 text-center bg-amber-500/10 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border-r border-slate-200 dark:border-slate-700" title="Special Holiday">SH</th>
          <th v-if="isColVisible('h_shrd')" class="p-2.5 text-center bg-amber-500/10 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border-r border-slate-200 dark:border-slate-700" title="Special Holiday Rest Day">SHRD</th>
          <th v-if="isColVisible('h_lh')" class="p-2.5 text-center bg-amber-500/10 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border-r border-slate-200 dark:border-slate-700" title="Regular Holiday">LH</th>
          <th v-if="isColVisible('h_lhrd')" class="p-2.5 text-center bg-amber-500/10 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border-r border-slate-200 dark:border-slate-700" title="Regular Holiday Rest Day">LHRD</th>
          <th v-if="isColVisible('h_lsh')" class="p-2.5 text-center bg-amber-500/10 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border-r border-slate-200 dark:border-slate-700" title="Double Holiday">LSH</th>
          <th v-if="isColVisible('h_lshrd')" class="p-2.5 text-center bg-amber-500/10 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border-r border-slate-200 dark:border-slate-700" title="Double Holiday Rest Day">LSHRD</th>

          <!-- Overtime Hours -->
          <th v-if="isColVisible('ot_reg')" class="p-2.5 text-center bg-purple-500/10 dark:bg-purple-500/20 text-purple-800 dark:text-purple-300 border-r border-slate-200 dark:border-slate-700" title="Regular OT">Reg</th>
          <th v-if="isColVisible('ot_rd')" class="p-2.5 text-center bg-purple-500/10 dark:bg-purple-500/20 text-purple-800 dark:text-purple-300 border-r border-slate-200 dark:border-slate-700" title="Rest Day OT">RD</th>
          <th v-if="isColVisible('ot_sh')" class="p-2.5 text-center bg-purple-500/10 dark:bg-purple-500/20 text-purple-800 dark:text-purple-300 border-r border-slate-200 dark:border-slate-700" title="Special Holiday OT">SH</th>
          <th v-if="isColVisible('ot_shrd')" class="p-2.5 text-center bg-purple-500/10 dark:bg-purple-500/20 text-purple-800 dark:text-purple-300 border-r border-slate-200 dark:border-slate-700" title="Special Holiday Rest Day OT">SHRD</th>
          <th v-if="isColVisible('ot_lh')" class="p-2.5 text-center bg-purple-500/10 dark:bg-purple-500/20 text-purple-800 dark:text-purple-300 border-r border-slate-200 dark:border-slate-700" title="Regular Holiday OT">LH</th>
          <th v-if="isColVisible('ot_lhrd')" class="p-2.5 text-center bg-purple-500/10 dark:bg-purple-500/20 text-purple-800 dark:text-purple-300 border-r border-slate-200 dark:border-slate-700" title="Regular Holiday Rest Day OT">LHRD</th>
          <th v-if="isColVisible('ot_lsh')" class="p-2.5 text-center bg-purple-500/10 dark:bg-purple-500/20 text-purple-800 dark:text-purple-300 border-r border-slate-200 dark:border-slate-700" title="Double Holiday OT">LSH</th>
          <th v-if="isColVisible('ot_lshrd')" class="p-2.5 text-center bg-purple-500/10 dark:bg-purple-500/20 text-purple-800 dark:text-purple-300 border-r border-slate-200 dark:border-slate-700" title="Double Holiday Rest Day OT">LSHRD</th>

          <!-- Night Premium -->
          <th v-if="isColVisible('np_npreg')" class="p-2.5 text-center bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300 border-r border-slate-200 dark:border-slate-700" title="Regular Night Premium">Reg</th>
          <th v-if="isColVisible('np_rd')" class="p-2.5 text-center bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300 border-r border-slate-200 dark:border-slate-700" title="Rest Day Night Premium">RD</th>
          <th v-if="isColVisible('np_sh')" class="p-2.5 text-center bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300 border-r border-slate-200 dark:border-slate-700" title="Special Holiday Night Premium">SH</th>
          <th v-if="isColVisible('np_shrd')" class="p-2.5 text-center bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300 border-r border-slate-200 dark:border-slate-700" title="Special Holiday Rest Day Night Premium">SHRD</th>
          <th v-if="isColVisible('np_lh')" class="p-2.5 text-center bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300 border-r border-slate-200 dark:border-slate-700" title="Regular Holiday Night Premium">LH</th>
          <th v-if="isColVisible('np_lhrd')" class="p-2.5 text-center bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300 border-r border-slate-200 dark:border-slate-700" title="Regular Holiday Rest Day Night Premium">LHRD</th>
          <th v-if="isColVisible('np_lsh')" class="p-2.5 text-center bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300 border-r border-slate-200 dark:border-slate-700" title="Double Holiday Night Premium">LSH</th>
          <th v-if="isColVisible('np_lshrd')" class="p-2.5 text-center bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-800 dark:text-indigo-300 border-r border-slate-200 dark:border-slate-700" title="Double Holiday Rest Day Night Premium">LSHRD</th>

          <!-- Night Premium OT -->
          <th v-if="isColVisible('npot_npot')" class="p-2.5 text-center bg-teal-500/15 dark:bg-teal-500/25 text-teal-800 dark:text-teal-200 border-r border-slate-200 dark:border-slate-700" title="Regular Night Premium OT">Reg</th>
          <th v-if="isColVisible('npot_rd')" class="p-2.5 text-center bg-teal-500/15 dark:bg-teal-500/25 text-teal-800 dark:text-teal-200 border-r border-slate-200 dark:border-slate-700" title="Rest Day Night Premium OT">RD</th>
          <th v-if="isColVisible('npot_sh')" class="p-2.5 text-center bg-teal-500/15 dark:bg-teal-500/25 text-teal-800 dark:text-teal-200 border-r border-slate-200 dark:border-slate-700" title="Special Holiday Night Premium OT">SH</th>
          <th v-if="isColVisible('npot_shrd')" class="p-2.5 text-center bg-teal-500/15 dark:bg-teal-500/25 text-teal-800 dark:text-teal-200 border-r border-slate-200 dark:border-slate-700" title="Special Holiday Rest Day Night Premium OT">SHRD</th>
          <th v-if="isColVisible('npot_lh')" class="p-2.5 text-center bg-teal-500/15 dark:bg-teal-500/25 text-teal-800 dark:text-teal-200 border-r border-slate-200 dark:border-slate-700" title="Regular Holiday Night Premium OT">LH</th>
          <th v-if="isColVisible('npot_lhrd')" class="p-2.5 text-center bg-teal-500/15 dark:bg-teal-500/25 text-teal-800 dark:text-teal-200 border-r border-slate-200 dark:border-slate-700" title="Regular Holiday Rest Day Night Premium OT">LHRD</th>
          <th v-if="isColVisible('npot_lsh')" class="p-2.5 text-center bg-teal-500/15 dark:bg-teal-500/25 text-teal-800 dark:text-teal-200 border-r border-slate-200 dark:border-slate-700" title="Double Holiday Night Premium OT">LSH</th>
          <th v-if="isColVisible('npot_lshrd')" class="p-2.5 text-center bg-teal-500/15 dark:bg-teal-500/25 text-teal-800 dark:text-teal-200 border-r border-slate-200 dark:border-slate-700" title="Double Holiday Rest Day Night Premium OT">LSHRD</th>

          <!-- Late Approves / Adjustments -->
          <template v-for="col in adjColumns" :key="col.key">
            <th v-if="isColVisible(col.key)" class="p-2.5 text-center bg-rose-500/10 dark:bg-rose-500/20 text-rose-800 dark:text-rose-300 border-r border-slate-200 dark:border-slate-700" :title="col.title">
              {{ col.label }}
            </th>
          </template>
          <template v-for="lt in leaveTypes" :key="'adj_leave_' + (lt.idleave ?? lt.leave_alias)">
            <th
              v-if="isCarryoverLeaveColVisible(lt)"
              class="p-2.5 text-center bg-rose-500/10 dark:bg-rose-500/20 text-rose-800 dark:text-rose-300 border-r border-slate-200 dark:border-slate-700"
              :title="`Late-approved leave adjustment (${lt.leave_type || lt.leave_alias})`"
            >
              Adj {{ lt.leave_alias }}
            </th>
          </template>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 bg-white dark:bg-slate-800">
        <tr v-for="emp in employees" :key="emp.empid" class="hover:bg-slate-50/70 dark:hover:bg-slate-700/40 transition-colors">
          <!-- Employee Profile Cell -->
          <td class="py-3 px-3.5">
            <div class="flex items-center gap-3">
              <div v-if="hasCustomProfile(emp.profile)" class="w-9 h-9 rounded-xl shadow-sm overflow-hidden shrink-0 border border-slate-200/60 dark:border-slate-700">
                <img class="w-full h-full object-cover" :src="getProfileImage(emp.profile)" :alt="`${emp.fullname} profile`" />
              </div>
              <div v-else class="w-9 h-9 rounded-xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white font-black text-xs flex items-center justify-center shadow-sm shrink-0">
                {{ getInitials(emp.fullname) }}
              </div>
              <div class="min-w-0">
                <h5 class="text-xs font-black text-slate-900 dark:text-white truncate">
                  {{ emp.fullname }}
                </h5>
                <div class="flex items-center gap-1.5 text-[10px] text-slate-400 font-semibold mt-0.5">
                  <span class="font-mono text-teal-600 dark:text-teal-400 font-bold">{{ emp.empid }}</span>
                  <span>•</span>
                  <span class="truncate">{{ emp.position || emp.unit }}</span>
                </div>
              </div>
            </div>
          </td>

          <!-- Reg Hrs -->
          <td v-if="isColVisible('reg_hrs')" class="py-3 px-3.5 text-center font-mono font-medium text-slate-700 dark:text-slate-200 border-l border-slate-100 dark:border-slate-700/60">
            {{ formatHours(emp.reg_hrs) }}
          </td>

          <!-- Worked Hrs -->
          <td v-if="isColVisible('worked_hrs')" class="py-3 px-3.5 text-center font-mono font-medium text-slate-900 dark:text-slate-100">
            {{ formatHours(emp.worked_hrs) }}
          </td>

          <!-- OT Hrs -->
          <td v-if="isColVisible('ot_hrs')" class="py-3 px-3.5 text-center font-mono font-bold text-purple-600 dark:text-purple-300">
            {{ formatHours(emp.ot_hrs) }}
          </td>

          <!-- Late -->
          <td
            v-if="isColVisible('late_hrs')"
            class="py-3 px-3.5 text-center font-mono border-l border-slate-100 dark:border-slate-700/60"
            :class="emp.late_hrs > 0 ? 'text-amber-600 dark:text-amber-400 font-bold bg-amber-500/5 dark:bg-amber-500/10' : 'text-slate-400 dark:text-slate-400'"
          >
            {{ formatHours(emp.late_hrs) }}
          </td>

          <!-- Undertime -->
          <td
            v-if="isColVisible('ut_hrs')"
            class="py-3 px-3.5 text-center font-mono"
            :class="emp.ut_hrs > 0 ? 'text-amber-600 dark:text-amber-400 font-bold bg-amber-500/5 dark:bg-amber-500/10' : 'text-slate-400 dark:text-slate-400'"
          >
            {{ formatHours(emp.ut_hrs) }}
          </td>

          <!-- Absent -->
          <td
            v-if="isColVisible('absents')"
            class="py-3 px-3.5 text-center font-mono"
            :class="emp.absents > 0 ? 'text-rose-600 dark:text-rose-400 font-bold bg-rose-500/5 dark:bg-rose-500/10' : 'text-slate-400 dark:text-slate-400'"
          >
            {{ formatDays(emp.absents) }}
          </td>

          <!-- Dynamic leave type cells -->
          <template v-for="lt in leaveTypes" :key="lt.idleave ?? lt.leave_alias">
            <td v-if="isLeaveColVisible(lt)" class="py-3 px-3.5 text-center font-mono border-l border-slate-100 dark:border-slate-700/60 bg-blue-500/5 dark:bg-blue-500/10">
              <template v-if="getLeaveBreakdownDays(emp, lt) > 0">
                <span class="text-blue-600 dark:text-blue-400 font-bold">
                  {{ getLeaveBreakdownDays(emp, lt) }}
                </span>
              </template>
              <span v-else class="text-slate-400 dark:text-slate-400">—</span>
            </td>
          </template>

          <!-- Holiday Hours -->
          <td v-if="isColVisible('h_sh')" class="py-3 px-3.5 bg-amber-500/5 dark:bg-amber-500/10 text-center font-mono border-l border-slate-100 dark:border-slate-700/60 text-slate-800 dark:text-slate-200">{{ formatHours(emp.h_sh) }}</td>
          <td v-if="isColVisible('h_shrd')" class="py-3 px-3.5 bg-amber-500/5 dark:bg-amber-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.h_shrd) }}</td>
          <td v-if="isColVisible('h_lh')" class="py-3 px-3.5 bg-amber-500/5 dark:bg-amber-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.h_lh) }}</td>
          <td v-if="isColVisible('h_lhrd')" class="py-3 px-3.5 bg-amber-500/5 dark:bg-amber-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.h_lhrd) }}</td>
          <td v-if="isColVisible('h_lsh')" class="py-3 px-3.5 bg-amber-500/5 dark:bg-amber-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.h_lsh) }}</td>
          <td v-if="isColVisible('h_lshrd')" class="py-3 px-3.5 bg-amber-500/5 dark:bg-amber-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.h_lshrd) }}</td>

          <!-- Overtime Hours -->
          <td v-if="isColVisible('ot_reg')" class="py-3 px-3.5 bg-purple-500/5 dark:bg-purple-500/10 text-center font-mono border-l border-slate-100 dark:border-slate-700/60 text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_reg) }}</td>
          <td v-if="isColVisible('ot_rd')" class="py-3 px-3.5 bg-purple-500/5 dark:bg-purple-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_rd) }}</td>
          <td v-if="isColVisible('ot_sh')" class="py-3 px-3.5 bg-purple-500/5 dark:bg-purple-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_sh) }}</td>
          <td v-if="isColVisible('ot_shrd')" class="py-3 px-3.5 bg-purple-500/5 dark:bg-purple-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_shrd) }}</td>
          <td v-if="isColVisible('ot_lh')" class="py-3 px-3.5 bg-purple-500/5 dark:bg-purple-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_lh) }}</td>
          <td v-if="isColVisible('ot_lhrd')" class="py-3 px-3.5 bg-purple-500/5 dark:bg-purple-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_lhrd) }}</td>
          <td v-if="isColVisible('ot_lsh')" class="py-3 px-3.5 bg-purple-500/5 dark:bg-purple-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_lsh) }}</td>
          <td v-if="isColVisible('ot_lshrd')" class="py-3 px-3.5 bg-purple-500/5 dark:bg-purple-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.ot_lshrd) }}</td>

          <!-- Night Premium -->
          <td v-if="isColVisible('np_npreg')" class="py-3 px-3.5 bg-indigo-500/5 dark:bg-indigo-500/10 text-center font-mono border-l border-slate-100 dark:border-slate-700/60 text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_npreg) }}</td>
          <td v-if="isColVisible('np_rd')" class="py-3 px-3.5 bg-indigo-500/5 dark:bg-indigo-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_rd) }}</td>
          <td v-if="isColVisible('np_sh')" class="py-3 px-3.5 bg-indigo-500/5 dark:bg-indigo-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_sh) }}</td>
          <td v-if="isColVisible('np_shrd')" class="py-3 px-3.5 bg-indigo-500/5 dark:bg-indigo-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_shrd) }}</td>
          <td v-if="isColVisible('np_lh')" class="py-3 px-3.5 bg-indigo-500/5 dark:bg-indigo-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_lh) }}</td>
          <td v-if="isColVisible('np_lhrd')" class="py-3 px-3.5 bg-indigo-500/5 dark:bg-indigo-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_lhrd) }}</td>
          <td v-if="isColVisible('np_lsh')" class="py-3 px-3.5 bg-indigo-500/5 dark:bg-indigo-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_lsh) }}</td>
          <td v-if="isColVisible('np_lshrd')" class="py-3 px-3.5 bg-indigo-500/5 dark:bg-indigo-500/10 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.np_lshrd) }}</td>

          <!-- Night Premium OT -->
          <td v-if="isColVisible('npot_npot')" class="py-3 px-3.5 bg-teal-500/10 dark:bg-teal-500/20 text-center font-mono border-l border-slate-100 dark:border-slate-700/60 text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_npot) }}</td>
          <td v-if="isColVisible('npot_rd')" class="py-3 px-3.5 bg-teal-500/10 dark:bg-teal-500/20 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_rd) }}</td>
          <td v-if="isColVisible('npot_sh')" class="py-3 px-3.5 bg-teal-500/10 dark:bg-teal-500/20 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_sh) }}</td>
          <td v-if="isColVisible('npot_shrd')" class="py-3 px-3.5 bg-teal-500/10 dark:bg-teal-500/20 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_shrd) }}</td>
          <td v-if="isColVisible('npot_lh')" class="py-3 px-3.5 bg-teal-500/10 dark:bg-teal-500/20 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_lh) }}</td>
          <td v-if="isColVisible('npot_lhrd')" class="py-3 px-3.5 bg-teal-500/10 dark:bg-teal-500/20 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_lhrd) }}</td>
          <td v-if="isColVisible('npot_lsh')" class="py-3 px-3.5 bg-teal-500/10 dark:bg-teal-500/20 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_lsh) }}</td>
          <td v-if="isColVisible('npot_lshrd')" class="py-3 px-3.5 bg-teal-500/10 dark:bg-teal-500/20 text-center font-mono text-slate-800 dark:text-slate-200">{{ formatHours(emp.npot_lshrd) }}</td>

          <!-- Late Approves / Adjustments -->
          <template v-for="col in adjColumns" :key="col.key">
            <td v-if="isColVisible(col.key)" class="py-3 px-3.5 bg-rose-500/5 dark:bg-rose-500/10 text-center font-mono border-l border-slate-100 dark:border-slate-700/60 text-slate-800 dark:text-slate-200">
              {{ formatHours(emp[col.key]) }}
            </td>
          </template>
          <template v-for="lt in leaveTypes" :key="'adj_leave_val_' + (lt.idleave ?? lt.leave_alias)">
            <td v-if="isCarryoverLeaveColVisible(lt)" class="py-3 px-3.5 bg-rose-500/5 dark:bg-rose-500/10 text-center font-mono border-l border-slate-100 dark:border-slate-700/60 text-slate-800 dark:text-slate-200">
              {{ formatHours(getCarryoverLeaveDays(emp, lt)) }}
            </td>
          </template>

          <!-- Status badge (Payroll Credit style) -->
          <td class="py-3 px-3.5 text-center whitespace-nowrap border-l border-slate-100 dark:border-slate-700/60">
            <span
              v-if="emp.processing_status === 'Processed'"
              class="inline-flex items-center gap-1 rounded-full bg-emerald-50 dark:bg-emerald-950/60 px-2.5 py-0.5 text-[11px] font-bold text-emerald-600 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/40"
            >
              <i class="mdi mdi-check-circle-outline text-xs"></i>
              Processed
            </span>
            <span
              v-else-if="emp.processing_status === 'Locked'"
              class="inline-flex items-center gap-1 rounded-full bg-purple-50 dark:bg-purple-950/60 px-2.5 py-0.5 text-[11px] font-bold text-purple-600 dark:text-purple-400 border border-purple-200/60 dark:border-purple-800/40"
            >
              <i class="mdi mdi-lock-outline text-xs"></i>
              Locked
            </span>
            <span
              v-else
              class="inline-flex items-center gap-1 rounded-full bg-amber-50 dark:bg-amber-950/60 px-2.5 py-0.5 text-[11px] font-bold text-amber-600 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/40"
            >
              <i class="mdi mdi-clock-outline text-xs"></i>
              {{ emp.processing_status || 'Pending Cut-off' }}
            </span>
          </td>

          <!-- Actions -->
          <td class="py-3 px-3.5 text-center whitespace-nowrap">
            <button
              type="button"
              class="px-2.5 py-1 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-teal-500/10 text-slate-600 dark:text-slate-300 hover:text-teal-600 dark:hover:text-teal-400 text-xs font-bold transition-all border border-slate-200/80 dark:border-slate-600/80 inline-flex items-center gap-1 cursor-pointer"
              title="View Timesheet Details"
              @click="$emit('viewBreakdown', emp)"
            >
              <i class="mdi mdi-eye-outline text-sm"></i>
              <span>Details</span>
            </button>
          </td>
        </tr>

        <!-- Empty state -->
        <tr v-if="employees.length === 0">
          <td :colspan="totalVisibleColumns" class="py-14 text-center">
            <div class="max-w-md mx-auto flex flex-col items-center gap-2">
              <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 flex items-center justify-center mb-1">
                <i class="mdi mdi-file-outline text-2xl"></i>
              </div>
              <p class="text-sm font-bold text-slate-700 dark:text-slate-300">No Processed Records Found</p>
              <p class="text-xs text-slate-450 leading-relaxed">
                There are no finalized or processed timesheets for the selected pay period cutoff. Select a different period or run calculations.
              </p>
            </div>
          </td>
        </tr>
      </tbody>

      <!-- Table Summary Footer -->
      <tfoot v-if="employees.length > 0" class="bg-slate-50/90 dark:bg-slate-900/80 border-t-2 border-slate-200 dark:border-slate-700 font-bold">
        <tr>
          <td class="py-3.5 px-3.5 text-left text-xs uppercase tracking-wider text-slate-800 dark:text-slate-200">Totals</td>
          <td v-if="isColVisible('reg_hrs')" class="py-3.5 px-3.5 text-center font-mono text-slate-900 dark:text-slate-100">{{ formatHours(totalField(employees, 'reg_hrs')) }}</td>
          <td v-if="isColVisible('worked_hrs')" class="py-3.5 px-3.5 text-center font-mono text-slate-900 dark:text-slate-100">{{ formatHours(totalField(employees, 'worked_hrs')) }}</td>
          <td v-if="isColVisible('ot_hrs')" class="py-3.5 px-3.5 text-center font-mono text-purple-600 dark:text-purple-300 font-bold">{{ formatHours(totalField(employees, 'ot_hrs')) }}</td>
          <td v-if="isColVisible('late_hrs')" class="py-3.5 px-3.5 text-center font-mono text-slate-900 dark:text-slate-100">{{ formatHours(totalField(employees, 'late_hrs')) }}</td>
          <td v-if="isColVisible('ut_hrs')" class="py-3.5 px-3.5 text-center font-mono text-slate-900 dark:text-slate-100">{{ formatHours(totalField(employees, 'ut_hrs')) }}</td>
          <td v-if="isColVisible('absents')" class="py-3.5 px-3.5 text-center font-mono text-slate-900 dark:text-slate-100">{{ formatDays(totalField(employees, 'absents')) }}</td>
          <template v-for="lt in leaveTypes" :key="lt.idleave ?? lt.leave_alias">
            <td v-if="isLeaveColVisible(lt)" class="py-3.5 px-3.5 text-center font-mono text-blue-600 dark:text-blue-400 font-bold">{{ formatDays(totalLeaveType(employees, lt)) }}</td>
          </template>
          <td v-if="isColVisible('h_sh')" class="py-3.5 px-3.5 bg-amber-500/10 dark:bg-amber-500/20 text-center font-mono text-[11px] font-bold text-amber-800 dark:text-amber-300">{{ formatHours(totalField(employees, 'h_sh')) }}</td>
          <td v-if="isColVisible('h_shrd')" class="py-3.5 px-3.5 bg-amber-500/10 dark:bg-amber-500/20 text-center font-mono text-[11px] font-bold text-amber-800 dark:text-amber-300">{{ formatHours(totalField(employees, 'h_shrd')) }}</td>
          <td v-if="isColVisible('h_lh')" class="py-3.5 px-3.5 bg-amber-500/10 dark:bg-amber-500/20 text-center font-mono text-[11px] font-bold text-amber-800 dark:text-amber-300">{{ formatHours(totalField(employees, 'h_lh')) }}</td>
          <td v-if="isColVisible('h_lhrd')" class="py-3.5 px-3.5 bg-amber-500/10 dark:bg-amber-500/20 text-center font-mono text-[11px] font-bold text-amber-800 dark:text-amber-300">{{ formatHours(totalField(employees, 'h_lhrd')) }}</td>
          <td v-if="isColVisible('h_lsh')" class="py-3.5 px-3.5 bg-amber-500/10 dark:bg-amber-500/20 text-center font-mono text-[11px] font-bold text-amber-800 dark:text-amber-300">{{ formatHours(totalField(employees, 'h_lsh')) }}</td>
          <td v-if="isColVisible('h_lshrd')" class="py-3.5 px-3.5 bg-amber-500/10 dark:bg-amber-500/20 text-center font-mono text-[11px] font-bold text-amber-800 dark:text-amber-300">{{ formatHours(totalField(employees, 'h_lshrd')) }}</td>
          <td v-if="isColVisible('ot_reg')" class="py-3.5 px-3.5 bg-purple-500/10 dark:bg-purple-500/20 text-center font-mono text-[11px] font-bold text-purple-800 dark:text-purple-300">{{ formatHours(totalField(employees, 'ot_reg')) }}</td>
          <td v-if="isColVisible('ot_rd')" class="py-3.5 px-3.5 bg-purple-500/10 dark:bg-purple-500/20 text-center font-mono text-[11px] font-bold text-purple-800 dark:text-purple-300">{{ formatHours(totalField(employees, 'ot_rd')) }}</td>
          <td v-if="isColVisible('ot_sh')" class="py-3.5 px-3.5 bg-purple-500/10 dark:bg-purple-500/20 text-center font-mono text-[11px] font-bold text-purple-800 dark:text-purple-300">{{ formatHours(totalField(employees, 'ot_sh')) }}</td>
          <td v-if="isColVisible('ot_shrd')" class="py-3.5 px-3.5 bg-purple-500/10 dark:bg-purple-500/20 text-center font-mono text-[11px] font-bold text-purple-800 dark:text-purple-300">{{ formatHours(totalField(employees, 'ot_shrd')) }}</td>
          <td v-if="isColVisible('ot_lh')" class="py-3.5 px-3.5 bg-purple-500/10 dark:bg-purple-500/20 text-center font-mono text-[11px] font-bold text-purple-800 dark:text-purple-300">{{ formatHours(totalField(employees, 'ot_lh')) }}</td>
          <td v-if="isColVisible('ot_lhrd')" class="py-3.5 px-3.5 bg-purple-500/10 dark:bg-purple-500/20 text-center font-mono text-[11px] font-bold text-purple-800 dark:text-purple-300">{{ formatHours(totalField(employees, 'ot_lhrd')) }}</td>
          <td v-if="isColVisible('ot_lsh')" class="py-3.5 px-3.5 bg-purple-500/10 dark:bg-purple-500/20 text-center font-mono text-[11px] font-bold text-purple-800 dark:text-purple-300">{{ formatHours(totalField(employees, 'ot_lsh')) }}</td>
          <td v-if="isColVisible('ot_lshrd')" class="py-3.5 px-3.5 bg-purple-500/10 dark:bg-purple-500/20 text-center font-mono text-[11px] font-bold text-purple-800 dark:text-purple-300">{{ formatHours(totalField(employees, 'ot_lshrd')) }}</td>
          <td v-if="isColVisible('np_npreg')" class="py-3.5 px-3.5 bg-indigo-500/10 dark:bg-indigo-500/20 text-center font-mono text-[11px] font-bold text-indigo-800 dark:text-indigo-300">{{ formatHours(totalField(employees, 'np_npreg')) }}</td>
          <td v-if="isColVisible('np_rd')" class="py-3.5 px-3.5 bg-indigo-500/10 dark:bg-indigo-500/20 text-center font-mono text-[11px] font-bold text-indigo-800 dark:text-indigo-300">{{ formatHours(totalField(employees, 'np_rd')) }}</td>
          <td v-if="isColVisible('np_sh')" class="py-3.5 px-3.5 bg-indigo-500/10 dark:bg-indigo-500/20 text-center font-mono text-[11px] font-bold text-indigo-800 dark:text-indigo-300">{{ formatHours(totalField(employees, 'np_sh')) }}</td>
          <td v-if="isColVisible('np_shrd')" class="py-3.5 px-3.5 bg-indigo-500/10 dark:bg-indigo-500/20 text-center font-mono text-[11px] font-bold text-indigo-800 dark:text-indigo-300">{{ formatHours(totalField(employees, 'np_shrd')) }}</td>
          <td v-if="isColVisible('np_lh')" class="py-3.5 px-3.5 bg-indigo-500/10 dark:bg-indigo-500/20 text-center font-mono text-[11px] font-bold text-indigo-800 dark:text-indigo-300">{{ formatHours(totalField(employees, 'np_lh')) }}</td>
          <td v-if="isColVisible('np_lhrd')" class="py-3.5 px-3.5 bg-indigo-500/10 dark:bg-indigo-500/20 text-center font-mono text-[11px] font-bold text-indigo-800 dark:text-indigo-300">{{ formatHours(totalField(employees, 'np_lhrd')) }}</td>
          <td v-if="isColVisible('np_lsh')" class="py-3.5 px-3.5 bg-indigo-500/10 dark:bg-indigo-500/20 text-center font-mono text-[11px] font-bold text-indigo-800 dark:text-indigo-300">{{ formatHours(totalField(employees, 'np_lsh')) }}</td>
          <td v-if="isColVisible('np_lshrd')" class="py-3.5 px-3.5 bg-indigo-500/10 dark:bg-indigo-500/20 text-center font-mono text-[11px] font-bold text-indigo-800 dark:text-indigo-300">{{ formatHours(totalField(employees, 'np_lshrd')) }}</td>
          <td v-if="isColVisible('npot_npot')" class="py-3.5 px-3.5 bg-teal-500/15 dark:bg-teal-500/25 text-center font-mono text-[11px] font-bold text-teal-800 dark:text-teal-200">{{ formatHours(totalField(employees, 'npot_npot')) }}</td>
          <td v-if="isColVisible('npot_rd')" class="py-3.5 px-3.5 bg-teal-500/15 dark:bg-teal-500/25 text-center font-mono text-[11px] font-bold text-teal-800 dark:text-teal-200">{{ formatHours(totalField(employees, 'npot_rd')) }}</td>
          <td v-if="isColVisible('npot_sh')" class="py-3.5 px-3.5 bg-teal-500/15 dark:bg-teal-500/25 text-center font-mono text-[11px] font-bold text-teal-800 dark:text-teal-200">{{ formatHours(totalField(employees, 'npot_sh')) }}</td>
          <td v-if="isColVisible('npot_shrd')" class="py-3.5 px-3.5 bg-teal-500/15 dark:bg-teal-500/25 text-center font-mono text-[11px] font-bold text-teal-800 dark:text-teal-200">{{ formatHours(totalField(employees, 'npot_shrd')) }}</td>
          <td v-if="isColVisible('npot_lh')" class="py-3.5 px-3.5 bg-teal-500/15 dark:bg-teal-500/25 text-center font-mono text-[11px] font-bold text-teal-800 dark:text-teal-200">{{ formatHours(totalField(employees, 'npot_lh')) }}</td>
          <td v-if="isColVisible('npot_lhrd')" class="py-3.5 px-3.5 bg-teal-500/15 dark:bg-teal-500/25 text-center font-mono text-[11px] font-bold text-teal-800 dark:text-teal-200">{{ formatHours(totalField(employees, 'npot_lhrd')) }}</td>
          <td v-if="isColVisible('npot_lsh')" class="py-3.5 px-3.5 bg-teal-500/15 dark:bg-teal-500/25 text-center font-mono text-[11px] font-bold text-teal-800 dark:text-teal-200">{{ formatHours(totalField(employees, 'npot_lsh')) }}</td>
          <td v-if="isColVisible('npot_lshrd')" class="py-3.5 px-3.5 bg-teal-500/15 dark:bg-teal-500/25 text-center font-mono text-[11px] font-bold text-teal-800 dark:text-teal-200">{{ formatHours(totalField(employees, 'npot_lshrd')) }}</td>
          <template v-for="col in adjColumns" :key="col.key">
            <td v-if="isColVisible(col.key)" class="py-3.5 px-3.5 bg-rose-500/10 dark:bg-rose-500/20 text-center font-mono text-[11px] font-bold text-rose-800 dark:text-rose-300">
              {{ formatHours(totalField(employees, col.key)) }}
            </td>
          </template>
          <template v-for="lt in leaveTypes" :key="'adj_leave_total_' + (lt.idleave ?? lt.leave_alias)">
            <td v-if="isCarryoverLeaveColVisible(lt)" class="py-3.5 px-3.5 bg-rose-500/10 dark:bg-rose-500/20 text-center font-mono text-[11px] font-bold text-rose-800 dark:text-rose-300">
              {{ formatHours(totalCarryoverLeaveType(employees, lt)) }}
            </td>
          </template>
          <td class="py-3.5 px-3.5"></td>
          <td class="py-3.5 px-3.5"></td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup lang="ts">
import { computed, ref, onUnmounted } from 'vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps<{
  employees: any[];
  period: Record<string, any>;
  leaveTypes?: any[];
}>();

defineEmits<{
  (e: 'viewBreakdown', emp: any): void;
}>();

// Drag to scroll functionality
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

const startDrag = (e: MouseEvent) => {
  if (!tableContainer.value) return;
  const target = e.target as HTMLElement;
  if (['BUTTON', 'A', 'INPUT', 'SELECT', 'I'].includes(target.tagName)) return;
  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;
};

const onDrag = (e: MouseEvent) => {
  if (!isDragging || !tableContainer.value) return;
  e.preventDefault();
  const x = e.pageX - tableContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  tableContainer.value.scrollLeft = scrollLeft - walk;
};

const stopDrag = () => {
  isDragging = false;
};

onUnmounted(() => {
  stopDrag();
});

// Formatter helpers
const formatHours = (val: any) => {
  if (val === undefined || val === null || val === '-') return '—';
  const num = parseFloat(val);
  if (isNaN(num) || num === 0) return '—';
  return num.toFixed(2);
};

const formatDays = (val: any) => {
  if (val === undefined || val === null || val === '-') return '—';
  const num = parseFloat(val);
  if (isNaN(num) || num === 0) return '—';
  return num.toString();
};

const sumNumericField = (emps: any[], field: string) => {
  if (!Array.isArray(emps) || emps.length === 0) return 0;
  return emps.reduce((sum, emp) => sum + (parseFloat(emp[field]) || 0), 0);
};

const totalField = (emps: any[], field: string) => Math.round(sumNumericField(emps, field) * 100) / 100;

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

const isColVisible = (field: string) => {
  if (!Array.isArray(props.employees) || props.employees.length === 0) return false;
  return props.employees.some(emp => {
    const val = parseFloat(emp[field]);
    return !isNaN(val) && val > 0;
  });
};

const isLeaveColVisible = (lt: any) => {
  if (!Array.isArray(props.employees) || props.employees.length === 0) return false;
  return props.employees.some(emp => getLeaveBreakdownDays(emp, lt) > 0);
};

const isCarryoverLeaveColVisible = (lt: any) => {
  if (!Array.isArray(props.employees) || props.employees.length === 0) return false;
  return props.employees.some(emp => getCarryoverLeaveDays(emp, lt) > 0);
};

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
  (props.leaveTypes || []).forEach(lt => {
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
  (props.leaveTypes || []).forEach(lt => {
    if (isCarryoverLeaveColVisible(lt)) count++;
  });
  return count;
});

const totalVisibleColumns = computed(() => {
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

const totalLeaveType = (emps: any[], lt: any) => {
  if (!Array.isArray(emps) || emps.length === 0) return 0;
  const key = lt.idleave ?? lt.leave_alias;
  return emps.reduce((sum, emp) => {
    if (!emp.leave_breakdown || !emp.leave_breakdown.length) return sum;
    const empDays = emp.leave_breakdown
      .filter((lb: any) => (lb.idleave ?? lb.leave_alias) === key && Number(lb.is_carryover) !== 1)
      .reduce((empSum: number, lb: any) => empSum + (parseFloat(lb.days) || 0), 0);
    return sum + empDays;
  }, 0);
};

const totalCarryoverLeaveType = (emps: any[], lt: any) => {
  if (!Array.isArray(emps) || emps.length === 0) return 0;
  return emps.reduce((sum, emp) => sum + getCarryoverLeaveDays(emp, lt), 0);
};

const getLeaveBreakdownDays = (emp: any, lt: any) => {
  if (!emp.leave_breakdown || !emp.leave_breakdown.length) return 0;
  const key = lt.idleave ?? lt.leave_alias;
  return emp.leave_breakdown
    .filter((lb: any) => (lb.idleave ?? lb.leave_alias) === key && Number(lb.is_carryover) !== 1)
    .reduce((sum: number, lb: any) => sum + (parseFloat(lb.days) || 0), 0);
};

const getCarryoverLeaveDays = (emp: any, lt: any) => {
  if (!emp.leave_breakdown || !emp.leave_breakdown.length) return 0;
  const key = lt.idleave ?? lt.leave_alias;
  return emp.leave_breakdown
    .filter((lb: any) => (lb.idleave ?? lb.leave_alias) === key && Number(lb.is_carryover) === 1)
    .reduce((sum: number, lb: any) => sum + (parseFloat(lb.days) || 0), 0);
};
</script>

<style scoped></style>
