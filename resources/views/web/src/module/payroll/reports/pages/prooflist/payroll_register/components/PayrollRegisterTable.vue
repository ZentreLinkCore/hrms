<template>
  <div
    ref="scroller"
    class="overflow-x-auto overflow-y-auto max-h-[640px] min-h-[520px] border border-slate-200/80 dark:border-slate-700/80 rounded-xl bg-white dark:bg-slate-800 select-none transition-colors"
    :class="dragging ? 'cursor-grabbing' : 'cursor-grab'"
    @mousedown="onDragStart"
  >
    <table id="payrollRegisterTable" class="table-fixed divide-y divide-slate-200 dark:divide-slate-700 text-xs" :style="{ minWidth: minWidth + 'px' }">
      <!-- 2-TIER STICKY HEADER -->
      <thead class="sticky top-0 z-30 shadow-xs">
        <!-- Tier 1: Group Category Headers -->
        <tr class="bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase tracking-wider text-slate-600 dark:text-slate-300">
          <th
            rowspan="2"
            class="sticky top-0 left-0 z-40 bg-slate-100 dark:bg-slate-900 px-3 py-2 text-left font-black border-r border-b border-slate-200 dark:border-slate-700"
            style="width: 90px; min-width: 90px;"
          >
            Emp No
          </th>
          <th
            rowspan="2"
            class="sticky top-0 left-[90px] z-40 bg-slate-100 dark:bg-slate-900 px-3 py-2 text-left font-black border-r border-b border-slate-200 dark:border-slate-700"
            style="width: 220px; min-width: 220px;"
          >
            Employee Name
          </th>
          <th
            rowspan="2"
            class="sticky top-0 left-[310px] z-40 bg-slate-100 dark:bg-slate-900 px-3 py-2 text-left font-black border-r-2 border-b border-slate-300 dark:border-slate-600 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.08)]"
            style="width: 130px; min-width: 130px;"
          >
            Department
          </th>

          <th v-if="visibleBaseCols.length" :colspan="visibleBaseCols.length" :class="groupTh('sky')">Rate &amp; Attendance</th>
          <th v-if="leaveCols.length" :colspan="leaveCols.length * 2" :class="groupTh('violet')">Leaves</th>
          <th v-if="visibleOtCats.length" :colspan="visibleOtCats.length * 2" :class="groupTh('emerald')">Overtime Breakdown</th>
          <th v-if="visibleHolidayCats.length" :colspan="visibleHolidayCats.length * 2" :class="groupTh('amber')">Holiday Premium</th>
          <th v-if="visibleNightCats.length" :colspan="visibleNightCats.length * 2" :class="groupTh('teal')">Night Differential</th>
          <th v-if="visibleOtherCols.length + earningSpecialCols.length" :colspan="visibleOtherCols.length + earningSpecialCols.length" :class="groupTh('sky')">Other Earnings</th>
          <th rowspan="2" :class="groupTh('emerald', true)" class="border-r border-slate-200 dark:border-slate-700">Gross Income</th>
          <th v-if="visibleStatCols.length + deductionSpecialCols.length" :colspan="visibleStatCols.length + deductionSpecialCols.length" :class="groupTh('rose')">Statutory &amp; Deductions</th>
          <th v-if="visibleLoanCols.length" :colspan="visibleLoanCols.length" :class="groupTh('orange')">Loans</th>
          <th rowspan="2" :class="groupTh('rose', true)" class="border-r border-slate-200 dark:border-slate-700">Total Ded.</th>
          <th rowspan="2" :class="groupTh('cyan', true)">Net Pay</th>
        </tr>

        <!-- Tier 2: Leaf Column Headers -->
        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase tracking-wider">
          <th v-for="(c, i) in visibleBaseCols" :key="'bh-' + c.key" :class="leafTh(c.deduction ? 'rose' : 'sky', i === 0)">{{ c.label }}</th>
          <template v-for="(lc, i) in leaveCols" :key="'lh-' + lc.alias">
            <th :class="leafTh('violet', i === 0)">{{ lc.label }} Days</th>
            <th :class="leafTh('violet', false)">{{ lc.label }} Amt</th>
          </template>
          <template v-for="(c, i) in visibleOtCats" :key="'oh-' + c.key">
            <th :class="leafTh('emerald', i === 0)">{{ c.label }} Hrs</th>
            <th :class="leafTh('emerald', false)">{{ c.label }} Amt</th>
          </template>
          <template v-for="(c, i) in visibleHolidayCats" :key="'hh-' + c.key">
            <th :class="leafTh('amber', i === 0)">{{ c.label }} Hrs</th>
            <th :class="leafTh('amber', false)">{{ c.label }} Amt</th>
          </template>
          <template v-for="(c, i) in visibleNightCats" :key="'nh-' + c.key">
            <th :class="leafTh('teal', i === 0)">{{ c.label }} Hrs</th>
            <th :class="leafTh('teal', false)">{{ c.label }} Amt</th>
          </template>
          <th v-for="(c, i) in visibleOtherCols" :key="'eh-' + c.key" :class="leafTh('sky', i === 0)">{{ c.label }}</th>
          <th v-for="(c, i) in earningSpecialCols" :key="'esi-' + c.key" :class="leafTh('sky', i === 0 && !visibleOtherCols.length)">{{ c.label }}</th>
          <th v-for="(c, i) in visibleStatCols" :key="'sh-' + c.key" :class="leafTh('rose', i === 0)">{{ c.label }}</th>
          <th v-for="(c, i) in deductionSpecialCols" :key="'dsi-' + c.key" :class="leafTh('rose', i === 0 && !visibleStatCols.length)">{{ c.label }}</th>
          <th v-for="(c, i) in visibleLoanCols" :key="'lnh-' + c.key" :class="leafTh('orange', i === 0)">{{ c.label }}</th>
        </tr>
      </thead>

      <!-- BODY ROWS -->
      <tbody class="divide-y divide-slate-100 dark:divide-slate-700/80 bg-white dark:bg-slate-800">
        <tr
          v-for="emp in employees"
          :key="emp.empid"
          class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition-colors"
        >
          <!-- Emp No (Sticky Left 0) -->
          <td
            class="sticky left-0 z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 px-3 py-2.5 font-mono text-xs font-bold text-slate-700 dark:text-slate-200 border-r border-slate-200/60 dark:border-slate-700"
            style="width: 90px; min-width: 90px;"
          >
            {{ emp.empid }}
          </td>

          <!-- Employee Name + Avatar Initials (Sticky Left 90px) -->
          <td
            class="sticky left-[90px] z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 px-3 py-2.5 border-r border-slate-200/60 dark:border-slate-700"
            style="width: 220px; min-width: 220px;"
          >
            <div class="flex items-center gap-2.5 min-w-0">
              <img
                v-if="hasCustomProfile((emp as any).profile)"
                :src="getProfileImage((emp as any).profile)"
                :alt="emp.fullname"
                class="w-7 h-7 rounded-full object-cover shrink-0 border border-cyan-500/30 shadow-xs"
              />
              <div
                v-else
                class="w-7 h-7 rounded-full bg-gradient-to-br from-cyan-500/20 to-teal-500/20 text-cyan-700 dark:text-cyan-300 flex items-center justify-center font-black text-[10px] shrink-0 border border-cyan-500/30"
              >
                {{ getInitials(emp.fullname) }}
              </div>
              <div class="flex flex-col min-w-0">
                <span class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ emp.fullname }}</span>
                <span class="text-[10px] font-semibold text-slate-400 dark:text-slate-450 uppercase truncate mt-0.5">
                  {{ emp.position || '—' }} &bull; <span class="text-cyan-600 dark:text-cyan-400 font-bold">{{ emp.paygroup || 'General' }}</span>
                </span>
              </div>
            </div>
          </td>

          <!-- Department (Sticky Left 310px) -->
          <td
            class="sticky left-[310px] z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-700/80 px-3 py-2.5 text-xs font-medium text-slate-600 dark:text-slate-300 border-r-2 border-slate-250 dark:border-slate-600 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.06)] truncate"
            style="width: 130px; min-width: 130px;"
          >
            {{ emp.unit || dash }}
          </td>

          <!-- Rate & Attendance -->
          <td v-for="(c, i) in visibleBaseCols" :key="'b-' + emp.empid + c.key" :class="numTd(c.deduction ? 'rose' : 'sky', i === 0)">
            {{ c.money ? formatCurrency(emp[c.key]) : formatQty(emp[c.key]) }}
          </td>

          <!-- Leaves -->
          <template v-for="(lc, i) in leaveCols" :key="'l-' + emp.empid + lc.alias">
            <td :class="numTd('violet', i === 0)">{{ formatQty(emp.leaves?.[lc.alias]?.days || 0) }}</td>
            <td :class="numTd('violet', false)">{{ formatCurrency(emp.leaves?.[lc.alias]?.amount || 0) }}</td>
          </template>

          <!-- Overtime -->
          <template v-for="(c, i) in visibleOtCats" :key="'o-' + emp.empid + c.key">
            <td :class="numTd('emerald', i === 0)">{{ formatQty(emp.ot?.[c.key]?.hrs || 0) }}</td>
            <td :class="numTd('emerald', false)">{{ formatCurrency(emp.ot?.[c.key]?.amt || 0) }}</td>
          </template>

          <!-- Holiday -->
          <template v-for="(c, i) in visibleHolidayCats" :key="'h-' + emp.empid + c.key">
            <td :class="numTd('amber', i === 0)">{{ formatQty(emp.holiday?.[c.key]?.hrs || 0) }}</td>
            <td :class="numTd('amber', false)">{{ formatCurrency(emp.holiday?.[c.key]?.amt || 0) }}</td>
          </template>

          <!-- Night Differential -->
          <template v-for="(c, i) in visibleNightCats" :key="'n-' + emp.empid + c.key">
            <td :class="numTd('teal', i === 0)">{{ formatQty(emp.night?.[c.key]?.hrs || 0) }}</td>
            <td :class="numTd('teal', false)">{{ formatCurrency(emp.night?.[c.key]?.amt || 0) }}</td>
          </template>

          <!-- Other Earnings -->
          <td v-for="(c, i) in visibleOtherCols" :key="'e-' + emp.empid + c.key" :class="numTd('sky', i === 0)">
            {{ formatCurrency(emp[c.key]) }}
          </td>
          <td v-for="(c, i) in earningSpecialCols" :key="'esi-' + emp.empid + c.key" :class="numTd('sky', i === 0 && !visibleOtherCols.length)">
            {{ formatCurrency(emp[c.key] || 0) }}
          </td>

          <!-- Gross Pay -->
          <td class="px-3 py-2.5 text-right font-mono text-xs font-bold text-emerald-700 dark:text-emerald-400 bg-emerald-500/10 dark:bg-emerald-500/20 border-r border-slate-200/60 dark:border-slate-700 tabular-nums">
            {{ formatCurrency(emp.gross_pay) }}
          </td>

          <!-- Statutory & Deductions -->
          <td v-for="(c, i) in visibleStatCols" :key="'s-' + emp.empid + c.key" :class="numTd('rose', i === 0)">
            {{ formatCurrency(emp[c.key]) }}
          </td>
          <td v-for="(c, i) in deductionSpecialCols" :key="'dsi-' + emp.empid + c.key" :class="numTd('rose', i === 0 && !visibleStatCols.length)">
            {{ formatCurrency(emp[c.key] || 0) }}
          </td>

          <!-- Loans -->
          <td v-for="(c, i) in visibleLoanCols" :key="'ln-' + emp.empid + c.key" :class="numTd('orange', i === 0)">
            {{ formatCurrency(emp[c.key]) }}
          </td>

          <!-- Total Deductions -->
          <td class="px-3 py-2.5 text-right font-mono text-xs font-bold text-rose-700 dark:text-rose-400 bg-rose-500/10 dark:bg-rose-500/20 border-r border-slate-200/60 dark:border-slate-700 tabular-nums">
            {{ formatCurrency(emp.total_deductions) }}
          </td>

          <!-- Net Pay -->
          <td class="px-3 py-2.5 text-right font-mono text-xs font-black text-cyan-700 dark:text-cyan-400 bg-cyan-500/10 dark:bg-cyan-500/20 tabular-nums">
            {{ formatCurrency(emp.net_pay) }}
          </td>
        </tr>
      </tbody>

      <!-- FOOTER TOTALS -->
      <tfoot class="sticky bottom-0 z-30 bg-slate-100 dark:bg-slate-900 border-t-2 border-slate-300 dark:border-slate-600 shadow-md">
        <tr class="font-black text-slate-800 dark:text-slate-100 text-xs">
          <td
            colspan="3"
            class="sticky left-0 z-40 bg-slate-100 dark:bg-slate-900 px-3 py-3 uppercase tracking-wider border-r-2 border-slate-300 dark:border-slate-600 shadow-[2px_0_4px_-1px_rgba(0,0,0,0.08)]"
            style="width: 440px; min-width: 440px;"
          >
            <div class="flex items-center justify-between gap-2">
              <span class="text-xs font-black text-slate-800 dark:text-white">FILTERED TOTALS</span>
              <span class="text-[10px] font-mono font-bold text-slate-500 dark:text-slate-400 bg-slate-200 dark:bg-slate-800 px-2 py-0.5 rounded-md">
                {{ employees.length }} Headcount
              </span>
            </div>
          </td>

          <td v-for="(c, i) in visibleBaseCols" :key="'bf-' + c.key" :class="footTd(c.deduction ? 'rose' : 'sky', i === 0)">
            {{ c.money ? formatCurrency(sumKey(c.key)) : formatQty(sumKey(c.key)) }}
          </td>
          <template v-for="(lc, i) in leaveCols" :key="'lf-' + lc.alias">
            <td :class="footTd('violet', i === 0)">{{ formatQty(sumLeave(lc.alias, 'days')) }}</td>
            <td :class="footTd('violet', false)">{{ formatCurrency(sumLeave(lc.alias, 'amount')) }}</td>
          </template>
          <template v-for="(c, i) in visibleOtCats" :key="'of-' + c.key">
            <td :class="footTd('emerald', i === 0)">{{ formatQty(sumCat('ot', c.key, 'hrs')) }}</td>
            <td :class="footTd('emerald', false)">{{ formatCurrency(sumCat('ot', c.key, 'amt')) }}</td>
          </template>
          <template v-for="(c, i) in visibleHolidayCats" :key="'hf-' + c.key">
            <td :class="footTd('amber', i === 0)">{{ formatQty(sumCat('holiday', c.key, 'hrs')) }}</td>
            <td :class="footTd('amber', false)">{{ formatCurrency(sumCat('holiday', c.key, 'amt')) }}</td>
          </template>
          <template v-for="(c, i) in visibleNightCats" :key="'nf-' + c.key">
            <td :class="footTd('teal', i === 0)">{{ formatQty(sumCat('night', c.key, 'hrs')) }}</td>
            <td :class="footTd('teal', false)">{{ formatCurrency(sumCat('night', c.key, 'amt')) }}</td>
          </template>
          <td v-for="(c, i) in visibleOtherCols" :key="'ef-' + c.key" :class="footTd('sky', i === 0)">{{ formatCurrency(sumKey(c.key)) }}</td>
          <td v-for="(c, i) in earningSpecialCols" :key="'esif-' + c.key" :class="footTd('sky', i === 0 && !visibleOtherCols.length)">{{ formatCurrency(sumKey(c.key)) }}</td>

          <!-- Gross Total -->
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-emerald-700 dark:text-emerald-400 bg-emerald-500/15 dark:bg-emerald-500/25 border-r border-slate-300 dark:border-slate-600 tabular-nums">
            {{ formatCurrency(sumKey('gross_pay')) }}
          </td>

          <td v-for="(c, i) in visibleStatCols" :key="'sf-' + c.key" :class="footTd('rose', i === 0)">{{ formatCurrency(sumKey(c.key)) }}</td>
          <td v-for="(c, i) in deductionSpecialCols" :key="'dsif-' + c.key" :class="footTd('rose', i === 0 && !visibleStatCols.length)">{{ formatCurrency(sumKey(c.key)) }}</td>
          <td v-for="(c, i) in visibleLoanCols" :key="'lnf-' + c.key" :class="footTd('orange', i === 0)">{{ formatCurrency(sumKey(c.key)) }}</td>

          <!-- Deductions Total -->
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-rose-700 dark:text-rose-400 bg-rose-500/15 dark:bg-rose-500/25 border-r border-slate-300 dark:border-slate-600 tabular-nums">
            {{ formatCurrency(sumKey('total_deductions')) }}
          </td>

          <!-- Net Pay Total -->
          <td class="px-3 py-3 text-right font-mono text-xs font-black text-cyan-700 dark:text-cyan-400 bg-cyan-500/15 dark:bg-cyan-500/25 tabular-nums">
            {{ formatCurrency(sumKey('net_pay')) }}
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup lang="ts">
import { computed, ref, onBeforeUnmount } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { PayrollRegisterRow } from '../types/types.payroll_register';

const props = defineProps({
  employees: { type: Array as () => PayrollRegisterRow[], required: true, default: () => [] },
  leaveTypes: { type: Array as () => any[], default: () => [] },
  specialItemTypes: { type: Array as () => any[], default: () => [] }
});

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();
const dash = '—';

const baseCols = [
  { key: 'salary', label: 'Salary', money: true, always: true },
  { key: 'daily_rate', label: 'Daily Rate', money: true, always: true },
  { key: 'worked_hrs', label: 'Whrs', money: false, always: true },
  { key: 'worked_amount', label: 'Whrs Amt', money: true, always: true },
  { key: 'late_hrs', label: 'Late', money: false, deduction: true },
  { key: 'late_amount', label: 'Late Amt', money: true, deduction: true },
  { key: 'ut_hrs', label: 'UT', money: false, deduction: true },
  { key: 'ut_amount', label: 'UT Amt', money: true, deduction: true },
  { key: 'absent_days', label: 'Absent', money: false, deduction: true },
  { key: 'absent_amount', label: 'Absent Amt', money: true, deduction: true },
];

const otCats = [
  { key: 'ot_reg', label: 'Reg OT' },
  { key: 'ot_rd', label: 'RD OT' },
  { key: 'ot_sh', label: 'SH OT' },
  { key: 'ot_shrd', label: 'SH+RD OT' },
  { key: 'ot_lh', label: 'LH OT' },
  { key: 'ot_lhrd', label: 'LH+RD OT' },
  { key: 'ot_lsh', label: '2xHol OT' },
  { key: 'ot_lshrd', label: '2xHol+RD OT' },
];

const holidayCats = [
  { key: 'h_sh', label: 'SH' },
  { key: 'h_shrd', label: 'SH+RD' },
  { key: 'h_lh', label: 'LH' },
  { key: 'h_lhrd', label: 'LH+RD' },
  { key: 'h_lsh', label: '2x Hol' },
  { key: 'h_lshrd', label: '2x Hol+RD' },
];

const nightCats = [
  { key: 'np_npreg', label: 'NP Reg' },
  { key: 'np_rd', label: 'NP RD' },
  { key: 'np_sh', label: 'NP SH' },
  { key: 'np_lh', label: 'NP LH' },
  { key: 'npot_npot', label: 'NPOT Reg' },
  { key: 'npot_rd', label: 'NPOT RD' },
  { key: 'npot_sh', label: 'NPOT SH' },
  { key: 'npot_lh', label: 'NPOT LH' },
];

const otherCols = [
  { key: 'service_charge', label: 'Service Charge' },
  { key: 'retro', label: 'Retro' },
];

const earningSpecialCols = computed(() =>
  (props.specialItemTypes || []).filter(c => c.kind === 'earning')
);
const deductionSpecialCols = computed(() =>
  (props.specialItemTypes || []).filter(c => {
    const lbl = String(c.label || '').toUpperCase();
    const key = String(c.key || '').toUpperCase();
    const isLoan = lbl.includes('LOAN') || key.includes('LOAN');
    return c.kind === 'deduction' && !isLoan;
  })
);

const statCols = [
  { key: 'sss', label: 'SSS' },
  { key: 'sss_wisp', label: 'WISP' },
  { key: 'hdmf', label: 'HDMF' },
  { key: 'phic', label: 'PHIC' },
  { key: 'withholding_tax', label: 'W/Tax' },
  { key: 'retro_withholding_tax', label: 'Retro W/Tax' },
];

const loanCols = [
  { key: 'hdmf_loan', label: 'HDMF Loan' },
  { key: 'sss_loan', label: 'SSS Loan' },
];

const leaveCols = computed(() =>
  (props.leaveTypes || []).map(lt => ({ alias: lt.alias, label: lt.label || lt.alias }))
);

const source = computed(() => props.employees);

const keyHasData = (key: string) => source.value.some((e: any) => (Number(e[key]) || 0) !== 0);
const catHasData = (group: string, key: string) => source.value.some((e: any) =>
  (Number(e[group]?.[key]?.hrs) || 0) !== 0 || (Number(e[group]?.[key]?.amt) || 0) !== 0
);

const visibleBaseCols = computed(() => baseCols.filter(c => c.always || keyHasData(c.key)));
const visibleOtherCols = computed(() => otherCols.filter(c => keyHasData(c.key)));
const visibleStatCols = computed(() => statCols.filter(c => keyHasData(c.key)));
const visibleLoanCols = computed(() => loanCols.filter(c => keyHasData(c.key)));
const visibleOtCats = computed(() => otCats.filter(c => catHasData('ot', c.key)));
const visibleHolidayCats = computed(() => holidayCats.filter(c => catHasData('holiday', c.key)));
const visibleNightCats = computed(() => nightCats.filter(c => catHasData('night', c.key)));

const totalCols = computed(() =>
  3 + visibleBaseCols.value.length + leaveCols.value.length * 2 + visibleOtCats.value.length * 2 +
  visibleHolidayCats.value.length * 2 + visibleNightCats.value.length * 2 + visibleOtherCols.value.length +
  earningSpecialCols.value.length + 1 + visibleStatCols.value.length + deductionSpecialCols.value.length +
  visibleLoanCols.value.length + 2
);
const minWidth = computed(() => totalCols.value * 95);

const tint: Record<string, string> = {
  sky: 'bg-sky-500/5 dark:bg-sky-500/10',
  violet: 'bg-violet-500/5 dark:bg-violet-500/10',
  emerald: 'bg-emerald-500/5 dark:bg-emerald-500/10',
  amber: 'bg-amber-500/5 dark:bg-amber-500/10',
  teal: 'bg-teal-500/5 dark:bg-teal-500/10',
  rose: 'bg-rose-500/5 dark:bg-rose-500/10',
  orange: 'bg-orange-500/5 dark:bg-orange-500/10',
  cyan: '',
};
const accentText: Record<string, string> = {
  sky: 'text-sky-600 dark:text-sky-400',
  violet: 'text-violet-600 dark:text-violet-400',
  emerald: 'text-emerald-600 dark:text-emerald-400',
  amber: 'text-amber-600 dark:text-amber-400',
  teal: 'text-teal-600 dark:text-teal-400',
  rose: 'text-rose-600 dark:text-rose-450',
  orange: 'text-orange-600 dark:text-orange-400',
  cyan: 'text-cyan-600 dark:text-cyan-400',
};
const border = 'border-l border-slate-200 dark:border-slate-700';

const groupTh = (color: string, single = false) =>
  `sticky top-0 z-30 bg-slate-50 dark:bg-slate-900 px-3 py-2 text-center font-black uppercase tracking-wider whitespace-nowrap ${border} ${accentText[color]} ${single ? '' : tint[color]}`;

const leafTh = (color: string, first: boolean) =>
  `sticky top-[29px] z-30 bg-slate-50 dark:bg-slate-900 px-3 py-2 text-right font-black uppercase tracking-wider whitespace-nowrap ${tint[color]} ${first ? border : ''} ${color === 'rose' ? 'text-rose-600 dark:text-rose-450' : 'text-slate-600 dark:text-slate-300'}`;

const numTd = (color: string, first: boolean) =>
  `px-3 py-2 text-right font-mono whitespace-nowrap tabular-nums ${first ? border : ''} ${color === 'rose' ? 'text-rose-600 dark:text-rose-450 font-bold bg-rose-500/5 dark:bg-rose-500/10' : 'font-medium text-slate-600 dark:text-slate-400'}`;

const footTd = (color: string, first: boolean) =>
  `sticky bottom-0 z-30 bg-slate-50 dark:bg-slate-900 px-3 py-2 text-right font-mono whitespace-nowrap tabular-nums ${tint[color]} ${first ? border : ''} ${color === 'rose' ? 'text-rose-600 dark:text-rose-450 font-bold' : 'text-slate-800 dark:text-slate-300'}`;

const formatQty = (val: any) => (Number(val) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
const round2 = (n: number) => Math.round(n * 100) / 100;
const sumKey = (key: string) => round2(props.employees.reduce((a, e: any) => a + (Number(e[key]) || 0), 0));
const sumCat = (group: string, key: string, field: string) => round2(props.employees.reduce((a, e: any) => a + (Number(e[group]?.[key]?.[field]) || 0), 0));
const sumLeave = (alias: string, field: string) => round2(props.employees.reduce((a, e: any) => a + (Number(e.leaves?.[alias]?.[field]) || 0), 0));

// --- Click-and-drag horizontal scrolling -----------------------------------
const scroller = ref<HTMLElement | null>(null);
const dragging = ref(false);
let startX = 0;
let startLeft = 0;

const onDragStart = (e: MouseEvent) => {
  if (e.button !== 0 || (e.target as HTMLElement).closest('button, a, input, select, textarea')) return;
  dragging.value = true;
  startX = e.pageX;
  startLeft = scroller.value ? scroller.value.scrollLeft : 0;
  window.addEventListener('mousemove', onDragMove);
  window.addEventListener('mouseup', onDragEnd);
};

const onDragMove = (e: MouseEvent) => {
  if (!dragging.value || !scroller.value) return;
  e.preventDefault();
  scroller.value.scrollLeft = startLeft - (e.pageX - startX);
};

const onDragEnd = () => {
  dragging.value = false;
  window.removeEventListener('mousemove', onDragMove);
  window.removeEventListener('mouseup', onDragEnd);
};

onBeforeUnmount(onDragEnd);
</script>
