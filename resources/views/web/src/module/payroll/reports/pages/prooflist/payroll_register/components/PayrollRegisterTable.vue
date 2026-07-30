<template>
  <div ref="scroller"
    class="overflow-x-auto overflow-y-auto max-h-[78vh] min-h-[560px] border border-slate-100 dark:border-slate-700/60 rounded-xl bg-white dark:bg-slate-800"
    :class="dragging ? 'cursor-grabbing' : 'cursor-grab'" @mousedown="onDragStart">
    <table id="payrollRegisterTable" class="text-[11px]" :style="{ minWidth: minWidth + 'px' }">
      <thead>
        <!-- Group header row -->
        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700">
          <th rowspan="2"
            class="sticky top-0 left-0 z-40 bg-slate-50 dark:bg-slate-900 min-w-[85px] max-w-[85px] px-3 py-2 text-left font-black text-slate-600 dark:text-slate-300 uppercase tracking-wider whitespace-nowrap border-r border-b border-slate-200 dark:border-slate-700">
            Emp No</th>
          <th rowspan="2"
            class="sticky top-0 left-[85px] z-40 bg-slate-50 dark:bg-slate-900 min-w-[180px] max-w-[180px] px-3 py-2 text-left font-black text-slate-600 dark:text-slate-300 uppercase tracking-wider whitespace-nowrap border-r border-b border-slate-200 dark:border-slate-700">
            Employee Name</th>
          <th rowspan="2"
            class="sticky top-0 left-[265px] z-40 bg-slate-50 dark:bg-slate-900 min-w-[120px] max-w-[120px] px-3 py-2 text-left font-black text-slate-600 dark:text-slate-300 uppercase tracking-wider whitespace-nowrap border-r-2 border-b border-slate-250 dark:border-slate-600 shadow-[4px_0_8px_-2px_rgba(0,0,0,0.06)] dark:shadow-[4px_0_8px_-2px_rgba(0,0,0,0.3)]">
            Department</th>

          <th v-if="visibleBaseCols.length" :colspan="visibleBaseCols.length" :class="groupTh('sky')">Rate &amp;
            Attendance</th>
          <th v-if="leaveCols.length" :colspan="leaveCols.length * 2" :class="groupTh('violet')">Leaves</th>
          <th v-if="visibleOtCats.length" :colspan="visibleOtCats.length * 2" :class="groupTh('emerald')">Overtime</th>
          <th v-if="visibleHolidayCats.length" :colspan="visibleHolidayCats.length * 2" :class="groupTh('amber')">
            Holiday Premium</th>
          <th v-if="visibleNightCats.length" :colspan="visibleNightCats.length * 2" :class="groupTh('teal')">Night
            Differential</th>
          <th v-if="visibleOtherCols.length + earningSpecialCols.length"
            :colspan="visibleOtherCols.length + earningSpecialCols.length" :class="groupTh('sky')">Other Earnings</th>
          <th rowspan="2" :class="groupTh('emerald', true)">Gross Income</th>
          <th v-if="visibleStatCols.length + deductionSpecialCols.length"
            :colspan="visibleStatCols.length + deductionSpecialCols.length" :class="groupTh('rose')">Statutory &amp;
            Deductions</th>
          <th v-if="visibleLoanCols.length" :colspan="visibleLoanCols.length" :class="groupTh('orange')">Loans</th>
          <th rowspan="2" :class="groupTh('rose', true)">Total Ded.</th>
          <th rowspan="2" :class="groupTh('cyan', true)">Net Pay</th>
        </tr>
        <!-- Leaf header row -->
        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700">
          <th v-for="(c, i) in visibleBaseCols" :key="'bh-' + c.key"
            :class="leafTh(c.deduction ? 'rose' : 'sky', i === 0)">{{ c.label }}</th>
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
          <!-- Dynamic earning special items (e.g. "13th Month Pay", "Incentive Bonus") -->
          <th v-for="(c, i) in earningSpecialCols" :key="'esi-' + c.key"
            :class="leafTh('sky', i === 0 && !visibleOtherCols.length)">{{ c.label }}</th>
          <th v-for="(c, i) in visibleStatCols" :key="'sh-' + c.key" :class="leafTh('rose', i === 0)">{{ c.label }}</th>
          <!-- Dynamic deduction special items (e.g. "Cash Advance", "Deduction") -->
          <th v-for="(c, i) in deductionSpecialCols" :key="'dsi-' + c.key"
            :class="leafTh('rose', i === 0 && !visibleStatCols.length)">{{ c.label }}</th>
          <th v-for="(c, i) in visibleLoanCols" :key="'lnh-' + c.key" :class="leafTh('orange', i === 0)">{{ c.label }}
          </th>
        </tr>
      </thead>

      <tbody class="divide-y divide-slate-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
        <tr v-for="emp in employees" :key="emp.empid"
          class="hover:bg-slate-50/60 dark:hover:bg-slate-900/40 transition-colors group">
          <td
            class="sticky left-0 z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-900 min-w-[85px] max-w-[85px] px-3 py-2 font-bold font-mono text-slate-700 dark:text-slate-200 whitespace-nowrap border-r border-slate-100 dark:border-slate-700/60">
            {{ emp.empid }}</td>
          <td
            class="sticky left-[85px] z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-900 min-w-[180px] max-w-[180px] px-3 py-2 whitespace-nowrap border-r border-slate-100 dark:border-slate-700/60">
            <span class="font-black text-slate-800 dark:text-white truncate block">{{ emp.fullname }}</span>
          </td>
          <td
            class="sticky left-[265px] z-20 bg-white dark:bg-slate-800 group-hover:bg-slate-50 dark:group-hover:bg-slate-900 min-w-[120px] max-w-[120px] px-3 py-2 text-slate-600 dark:text-slate-300 whitespace-nowrap border-r-2 border-slate-250 dark:border-slate-600 shadow-[4px_0_8px_-2px_rgba(0,0,0,0.06)] dark:shadow-[4px_0_8px_-2px_rgba(0,0,0,0.3)] truncate">
            {{ emp.unit || dash }}</td>

          <td v-for="(c, i) in visibleBaseCols" :key="'b-' + emp.empid + c.key"
            :class="numTd(c.deduction ? 'rose' : 'sky', i === 0)">
            {{ c.money ? formatCurrency(emp[c.key]) : formatQty(emp[c.key]) }}
          </td>

          <template v-for="(lc, i) in leaveCols" :key="'l-' + emp.empid + lc.alias">
            <td :class="numTd('violet', i === 0)">{{ formatQty(emp.leaves?.[lc.alias]?.days || 0) }}</td>
            <td :class="numTd('violet', false)">{{ formatCurrency(emp.leaves?.[lc.alias]?.amount || 0) }}</td>
          </template>

          <template v-for="(c, i) in visibleOtCats" :key="'o-' + emp.empid + c.key">
            <td :class="numTd('emerald', i === 0)">{{ formatQty(emp.ot?.[c.key]?.hrs || 0) }}</td>
            <td :class="numTd('emerald', false)">{{ formatCurrency(emp.ot?.[c.key]?.amt || 0) }}</td>
          </template>

          <template v-for="(c, i) in visibleHolidayCats" :key="'h-' + emp.empid + c.key">
            <td :class="numTd('amber', i === 0)">{{ formatQty(emp.holiday?.[c.key]?.hrs || 0) }}</td>
            <td :class="numTd('amber', false)">{{ formatCurrency(emp.holiday?.[c.key]?.amt || 0) }}</td>
          </template>

          <template v-for="(c, i) in visibleNightCats" :key="'n-' + emp.empid + c.key">
            <td :class="numTd('teal', i === 0)">{{ formatQty(emp.night?.[c.key]?.hrs || 0) }}</td>
            <td :class="numTd('teal', false)">{{ formatCurrency(emp.night?.[c.key]?.amt || 0) }}</td>
          </template>

          <td v-for="(c, i) in visibleOtherCols" :key="'e-' + emp.empid + c.key" :class="numTd('sky', i === 0)">
            {{ formatCurrency(emp[c.key]) }}
          </td>
          <!-- Dynamic earning special items -->
          <td v-for="(c, i) in earningSpecialCols" :key="'esi-' + emp.empid + c.key"
            :class="numTd('sky', i === 0 && !visibleOtherCols.length)">
            {{ formatCurrency(emp[c.key] || 0) }}
          </td>

          <td
            class="px-3 py-2 text-right font-bold font-mono text-emerald-650 dark:text-emerald-400 bg-emerald-500/5 whitespace-nowrap">
            {{ formatCurrency(emp.gross_pay) }}</td>

          <td v-for="(c, i) in visibleStatCols" :key="'s-' + emp.empid + c.key" :class="numTd('rose', i === 0)">
            {{ formatCurrency(emp[c.key]) }}
          </td>
          <!-- Dynamic deduction special items -->
          <td v-for="(c, i) in deductionSpecialCols" :key="'dsi-' + emp.empid + c.key"
            :class="numTd('rose', i === 0 && !visibleStatCols.length)">
            {{ formatCurrency(emp[c.key] || 0) }}
          </td>

          <td v-for="(c, i) in visibleLoanCols" :key="'ln-' + emp.empid + c.key" :class="numTd('orange', i === 0)">
            {{ formatCurrency(emp[c.key]) }}
          </td>

          <td
            class="px-3 py-2 text-right font-bold font-mono text-rose-650 dark:text-rose-400 bg-rose-500/5 whitespace-nowrap">
            {{ formatCurrency(emp.total_deductions) }}</td>
          <td class="px-3 py-2 text-right font-black font-mono text-cyan-650 dark:text-cyan-400 whitespace-nowrap">{{
            formatCurrency(emp.net_pay) }}</td>
        </tr>
      </tbody>

      <tfoot>
        <tr class="bg-slate-50/70 dark:bg-slate-900/60 font-black border-t border-slate-200 dark:border-slate-700">
          <td colspan="3"
            class="sticky bottom-0 left-0 z-40 bg-slate-100 dark:bg-slate-900 min-w-[385px] max-w-[385px] px-3 py-2 uppercase tracking-wider text-slate-700 dark:text-slate-200 whitespace-nowrap border-r-2 border-slate-200 dark:border-slate-600 shadow-[4px_0_8px_-2px_rgba(0,0,0,0.06)] dark:shadow-[4px_0_8px_-2px_rgba(0,0,0,0.3)]">
            Total <span class="text-slate-400">({{ employees.length }})</span>
          </td>
          <td v-for="(c, i) in visibleBaseCols" :key="'bf-' + c.key"
            :class="footTd(c.deduction ? 'rose' : 'sky', i === 0)">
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
          <td v-for="(c, i) in visibleOtherCols" :key="'ef-' + c.key" :class="footTd('sky', i === 0)">{{
            formatCurrency(sumKey(c.key)) }}</td>
          <!-- Footer: dynamic earning special items -->
          <td v-for="(c, i) in earningSpecialCols" :key="'esif-' + c.key"
            :class="footTd('sky', i === 0 && !visibleOtherCols.length)">{{ formatCurrency(sumKey(c.key)) }}</td>
          <td
            class="sticky bottom-0 z-30 px-3 py-2 text-right font-bold font-mono text-emerald-650 dark:text-emerald-400 bg-emerald-500/10 whitespace-nowrap">
            {{ formatCurrency(sumKey('gross_pay')) }}</td>
          <td v-for="(c, i) in visibleStatCols" :key="'sf-' + c.key" :class="footTd('rose', i === 0)">{{
            formatCurrency(sumKey(c.key)) }}</td>
          <!-- Footer: dynamic deduction special items -->
          <td v-for="(c, i) in deductionSpecialCols" :key="'dsif-' + c.key"
            :class="footTd('rose', i === 0 && !visibleStatCols.length)">{{ formatCurrency(sumKey(c.key)) }}</td>
          <td v-for="(c, i) in visibleLoanCols" :key="'lnf-' + c.key" :class="footTd('orange', i === 0)">{{
            formatCurrency(sumKey(c.key)) }}</td>
          <td
            class="sticky bottom-0 z-30 px-3 py-2 text-right font-bold font-mono text-rose-650 dark:text-rose-400 bg-rose-500/10 whitespace-nowrap">
            {{ formatCurrency(sumKey('total_deductions')) }}</td>
          <td
            class="sticky bottom-0 z-30 px-3 py-2 text-right font-black font-mono text-cyan-650 dark:text-cyan-400 bg-cyan-500/10 whitespace-nowrap">
            {{ formatCurrency(sumKey('net_pay')) }}</td>
        </tr>
      </tfoot>
    </table>
  </div>
</template>

<script setup>
import { computed, ref, onBeforeUnmount } from "vue";
import { formatCurrency } from "@/src/utils/currency";

const props = defineProps({
  employees: { type: Array, required: true, default: () => [] },
  leaveTypes: { type: Array, default: () => [] },
  specialItemTypes: { type: Array, default: () => [] }  // [{key, label, kind}] from backend
});

const dash = "—";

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

// Dynamic columns from backend special_item_types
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

const keyHasData = (key) => source.value.some(e => (Number(e[key]) || 0) !== 0);
const catHasData = (group, key) => source.value.some(e =>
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
const minWidth = computed(() => totalCols.value * 92);

const tint = {
  sky: 'bg-sky-500/5 dark:bg-sky-500/10',
  violet: 'bg-violet-500/5 dark:bg-violet-500/10',
  emerald: 'bg-emerald-500/5 dark:bg-emerald-500/10',
  amber: 'bg-amber-500/5 dark:bg-amber-500/10',
  teal: 'bg-teal-500/5 dark:bg-teal-500/10',
  rose: 'bg-rose-500/5 dark:bg-rose-500/10',
  orange: 'bg-orange-500/5 dark:bg-orange-500/10',
  cyan: '',
};
const accentText = {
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

const groupTh = (color, single = false) =>
  `sticky top-0 z-30 bg-slate-50 dark:bg-slate-900 px-3 py-2 text-center font-black uppercase tracking-wider whitespace-nowrap ${border} ${accentText[color]} ${single ? '' : tint[color]}`;

const leafTh = (color, first) =>
  `sticky top-[27px] z-30 bg-slate-50 dark:bg-slate-900 px-3 py-2 text-right font-black uppercase tracking-wider whitespace-nowrap ${tint[color]} ${first ? border : ''} ${color === 'rose' ? 'text-rose-600 dark:text-rose-450' : 'text-slate-600 dark:text-slate-300'}`;

const numTd = (color, first) =>
  `px-3 py-2 text-right font-mono whitespace-nowrap ${first ? border : ''} ${color === 'rose' ? 'text-rose-600 dark:text-rose-450 font-bold bg-rose-500/5 dark:bg-rose-500/10' : 'font-medium text-slate-600 dark:text-slate-400'}`;

const footTd = (color, first) =>
  `sticky bottom-0 z-30 bg-slate-50 dark:bg-slate-900 px-3 py-2 text-right font-mono whitespace-nowrap ${tint[color]} ${first ? border : ''} ${color === 'rose' ? 'text-rose-600 dark:text-rose-450 font-bold' : 'text-slate-800 dark:text-slate-300'}`;

const formatQty = (val) => (Number(val) || 0).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });

const round2 = (n) => Math.round(n * 100) / 100;
const sumKey = (key) => round2(props.employees.reduce((a, e) => a + (Number(e[key]) || 0), 0));
const sumCat = (group, key, field) => round2(props.employees.reduce((a, e) => a + (Number(e[group]?.[key]?.[field]) || 0), 0));
const sumLeave = (alias, field) => round2(props.employees.reduce((a, e) => a + (Number(e.leaves?.[alias]?.[field]) || 0), 0));

// --- Click-and-drag horizontal scrolling (many columns) --------------------
const scroller = ref(null);
const dragging = ref(false);
let startX = 0;
let startLeft = 0;

const onDragStart = (e) => {
  if (e.button !== 0 || e.target.closest("button, a, input, select, textarea")) return;
  dragging.value = true;
  startX = e.pageX;
  startLeft = scroller.value ? scroller.value.scrollLeft : 0;
  window.addEventListener("mousemove", onDragMove);
  window.addEventListener("mouseup", onDragEnd);
};

const onDragMove = (e) => {
  if (!dragging.value || !scroller.value) return;
  e.preventDefault();
  scroller.value.scrollLeft = startLeft - (e.pageX - startX);
};

const onDragEnd = () => {
  dragging.value = false;
  window.removeEventListener("mousemove", onDragMove);
  window.removeEventListener("mouseup", onDragEnd);
};

onBeforeUnmount(onDragEnd);
</script>
