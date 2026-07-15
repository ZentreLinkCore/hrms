<template>
  <div v-if="period" class="relative bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 p-6 md:p-8 select-text print:p-0 print:bg-white print:text-black">
    <!-- ── DRAFT WATERMARK ────────────────────────────── -->
    <div v-if="isDraft" class="watermark-overlay no-print">
      <div class="watermark-text">DRAFT</div>
    </div>

    <!-- ── HEADER SECTION ────────────────────────────── -->
    <div :class="[headerBgClass, 'relative rounded-2xl p-6 overflow-hidden text-white shadow-sm print:rounded-none print:shadow-none print:border-b print:border-slate-350 print:text-black print:bg-none print:p-4']">
      <!-- Decorative circles -->
      <div class="absolute -right-12 -top-12 w-40 h-40 rounded-full bg-white/5 print:hidden"></div>
      <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-white/20 border border-white/30 flex items-center justify-center shrink-0 print:border-slate-350 print:bg-slate-100">
            <i :class="['mdi', companyIcon, 'text-2xl leading-none text-white print:text-slate-700']"></i>
          </div>
          <div>
            <h2 class="text-lg font-black tracking-tight text-white print:text-black">{{ companyName }}</h2>
            <p class="text-slate-100/85 text-xs font-medium print:text-slate-650">{{ companyAddress }}</p>
            <p class="text-slate-100/70 text-[10px] print:text-slate-500">TIN: {{ companyTin }}</p>
          </div>
        </div>
        <div class="text-left sm:text-right flex flex-col sm:items-end">
          <span :class="['inline-block px-3 py-1 bg-white/20 border border-white/30 rounded-full text-[10px] font-black uppercase tracking-widest text-white mb-2 print:border-slate-400 print:text-slate-800 print:bg-slate-150']">
            {{ isDraft ? 'Draft Payslip' : 'Official Payslip' }}
          </span>
          <p class="text-slate-100/80 text-[10px] font-bold uppercase tracking-wider print:text-slate-500">Coverage</p>
          <p class="text-white text-sm font-black print:text-black">{{ period.coverage }}</p>
          <p class="text-slate-100/70 text-[10px] mt-1 font-medium print:text-slate-500">Issued: {{ period.date_issued }}</p>
        </div>
      </div>
    </div>

    <!-- ── EMPLOYEE INFO SECTION ──────────────────────── -->
    <div class="bg-slate-50/80 dark:bg-slate-900/20 border-b border-slate-150 dark:border-slate-700/60 px-6 py-4 mt-6 rounded-xl print:bg-none print:border-b-2 print:border-slate-300 print:px-0 print:py-3 print:rounded-none">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
        <div class="flex items-center gap-3">
          <div :class="[avatarBgClass, 'w-10 h-10 rounded-xl flex items-center justify-center text-white font-black text-sm shrink-0 print:border print:border-slate-350 print:text-black print:bg-slate-200']">
            {{ employeeInitials }}
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-black text-slate-900 dark:text-white print:text-black">{{ employeeName }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 print:text-slate-600">{{ employeePosition }} · {{ employeeUnit }}</p>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <span :class="[badgeClass, 'inline-flex items-center gap-1.5 px-2.5 py-1 border text-[9px] font-black uppercase tracking-wider rounded-full print:border-slate-450 print:text-slate-800']">
            <span :class="['w-1.5 h-1.5 rounded-full', accentDotClass, 'print:bg-slate-700']"></span>{{ employeeType }}
          </span>
          <span v-if="isDraft" class="inline-flex items-center gap-1.5 px-2.5 py-1 border border-amber-250 dark:border-amber-700/50 bg-amber-50 dark:bg-amber-900/30 text-amber-750 dark:text-amber-400 text-[9px] font-black uppercase tracking-wider rounded-full print:border-slate-450 print:text-slate-800">
            DRAFT
          </span>
        </div>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-x-6 gap-y-2 mt-4">
        <div>
          <p class="text-[9px] font-bold uppercase text-slate-450 dark:text-slate-500 tracking-wider">Employee ID</p>
          <p class="text-xs font-bold text-slate-700 dark:text-slate-200 font-mono print:text-black">{{ employeeId }}</p>
        </div>
        <div>
          <p class="text-[9px] font-bold uppercase text-slate-450 dark:text-slate-500 tracking-wider">TIN</p>
          <p class="text-xs font-bold text-slate-700 dark:text-slate-200 font-mono print:text-black">{{ employeeTin }}</p>
        </div>
        <div>
          <p class="text-[9px] font-bold uppercase text-slate-450 dark:text-slate-500 tracking-wider">Daily Rate</p>
          <p class="text-xs font-bold text-slate-700 dark:text-slate-200 print:text-black">{{ formatCurrency(employeeDailyRate) }}</p>
        </div>
        <div>
          <p class="text-[9px] font-bold uppercase text-slate-450 dark:text-slate-500 tracking-wider">Payment Method</p>
          <p class="text-xs font-bold text-slate-700 dark:text-slate-200 print:text-black">{{ employeeBank }}</p>
        </div>
      </div>
    </div>

    <!-- ── ATTENDANCE SUMMARY SECTION ─────────────────── -->
    <div v-if="hasSummary" class="border-b border-slate-100 dark:border-slate-700/60 px-6 py-3.5 bg-slate-50/30 dark:bg-slate-900/10 print:bg-none print:border-b print:border-slate-250 print:px-0">
      <p class="text-[9px] font-black uppercase tracking-widest text-slate-450 dark:text-slate-550 mb-2">Hours & Attendance Summary</p>
      <div class="grid grid-cols-3 sm:grid-cols-6 gap-4 text-center sm:text-left">
        <div v-if="period.summary?.reg_hrs !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Regular Hrs</p>
          <p class="text-xs font-extrabold text-slate-700 dark:text-slate-200 print:text-black">{{ period.summary?.reg_hrs }} hrs</p>
        </div>
        <div v-if="period.summary?.ot_hrs !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Overtime Hrs</p>
          <p class="text-xs font-extrabold text-slate-700 dark:text-slate-200 print:text-black">{{ period.summary?.ot_hrs }} hrs</p>
        </div>
        <div v-if="period.summary?.leave_days !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Leave Days</p>
          <p class="text-xs font-extrabold text-slate-700 dark:text-slate-200 print:text-black">{{ period.summary?.leave_days }} days</p>
        </div>
        <div v-if="period.summary?.lates_mins !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Lates</p>
          <p class="text-xs font-extrabold text-slate-700 dark:text-slate-200 print:text-black">{{ period.summary?.lates_mins }} mins</p>
        </div>
        <div v-if="period.summary?.undertime_mins !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Undertime</p>
          <p class="text-xs font-extrabold text-slate-700 dark:text-slate-200 print:text-black">{{ period.summary?.undertime_mins }} mins</p>
        </div>
        <div v-if="period.summary?.absent_days !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Absences</p>
          <p class="text-xs font-extrabold text-slate-700 dark:text-slate-200 print:text-black">{{ period.summary?.absent_days }} days</p>
        </div>
      </div>
    </div>

    <!-- ── EARNINGS & DEDUCTIONS GRID ─────────────────── -->
    <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-slate-100 dark:divide-slate-700/60 print:grid-cols-2 print:divide-x print:divide-slate-300">
      <!-- EARNINGS COLUMN -->
      <div class="py-5 sm:pr-6 print:py-4 print:pr-4">
        <div class="flex items-center gap-2 mb-3">
          <div :class="['w-1.5 h-5 rounded-full', accentBgClass, 'print:bg-slate-500']"></div>
          <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 print:text-slate-750">Earnings</p>
        </div>
        <div class="space-y-0.5 min-h-[140px] print:min-h-0">
          <div v-for="item in period.earnings" :key="item.label"
            class="flex items-center justify-between py-1.5 border-b border-slate-50 dark:border-slate-700/40 last:border-0 print:border-slate-150">
            <div>
              <p class="text-xs font-semibold" :class="item.amount === 0 ? 'text-slate-450 dark:text-slate-550 print:text-slate-400' : 'text-slate-700 dark:text-slate-200 print:text-black'">
                {{ item.label }}
              </p>
              <p v-if="item.sub" class="text-[9px] text-slate-400 dark:text-slate-500 font-medium print:text-slate-500">{{ item.sub }}</p>
            </div>
            <p class="text-xs font-semibold tabular-nums" :class="item.amount === 0 ? 'text-slate-450 dark:text-slate-550 print:text-slate-400' : 'text-slate-800 dark:text-slate-100 print:text-black'">
              {{ formatCurrency(item.amount) }}
            </p>
          </div>
        </div>
        <div :class="['mt-4 pt-3 border-t-2 flex items-center justify-between', borderColClass, 'print:border-slate-300']">
          <span class="text-[9px] font-black uppercase tracking-widest text-slate-450 dark:text-slate-500 print:text-slate-600">Gross Earnings</span>
          <span :class="['text-sm font-black tabular-nums', textColClass, 'print:text-black']">{{ formatCurrency(period.gross) }}</span>
        </div>
      </div>

      <!-- DEDUCTIONS COLUMN -->
      <div class="py-5 sm:pl-6 print:py-4 print:pl-4">
        <div class="flex items-center gap-2 mb-3">
          <div class="w-1.5 h-5 bg-rose-500 rounded-full print:bg-slate-400"></div>
          <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 print:text-slate-750">Deductions</p>
        </div>
        <div class="space-y-0.5 min-h-[140px] print:min-h-0">
          <div v-for="item in period.deduction_items" :key="item.label"
            class="flex items-center justify-between py-1.5 border-b border-slate-50 dark:border-slate-700/40 last:border-0 print:border-slate-150">
            <div>
              <p class="text-xs font-semibold" :class="item.amount === 0 ? 'text-slate-455 dark:text-slate-550 print:text-slate-400' : 'text-slate-700 dark:text-slate-200 print:text-black'">
                {{ item.label }}
              </p>
              <p v-if="item.sub" class="text-[9px] text-slate-400 dark:text-slate-500 font-medium print:text-slate-500">{{ item.sub }}</p>
            </div>
            <p class="text-xs font-semibold tabular-nums" :class="item.amount === 0 ? 'text-slate-455 dark:text-slate-550 print:text-slate-400' : 'text-slate-800 dark:text-slate-100 print:text-black'">
              {{ item.amount === 0 ? '₱0.00' : `– ${formatCurrency(item.amount)}` }}
            </p>
          </div>
        </div>
        <div class="mt-4 pt-3 border-t-2 border-rose-100 dark:border-rose-900/50 flex items-center justify-between print:border-slate-300">
          <span class="text-[9px] font-black uppercase tracking-widest text-slate-450 dark:text-slate-500 print:text-slate-600">Total Deductions</span>
          <span class="text-sm font-black text-rose-500 dark:text-rose-450 tabular-nums print:text-black">{{ formatCurrency(period.deductions) }}</span>
        </div>
      </div>
    </div>

    <!-- ── NET PAY HERO SECTION ───────────────────────── -->
    <div class="pb-6 pt-2 print:pb-4 print:pt-2">
      <div :class="[headerBgClass, 'relative rounded-2xl px-6 py-5 overflow-hidden text-white shadow-sm print:rounded-none print:shadow-none print:border-2 print:border-slate-300 print:text-black print:bg-slate-100 print:py-3.5']">
        <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10 print:hidden"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <p class="text-slate-100/80 text-[9px] font-black uppercase tracking-widest mb-1 print:text-slate-600">Net Take-Home Pay</p>
            <p class="text-3xl font-black tracking-tight tabular-nums text-white print:text-black">{{ formatCurrency(period.net) }}</p>
            <p class="text-slate-100/80 text-[10px] font-medium mt-1 print:text-slate-600">
              {{ formatCurrency(period.gross) }} Gross &nbsp;–&nbsp; {{ formatCurrency(period.deductions) }} Deductions
            </p>
          </div>
          <div class="px-4 py-2 bg-white/15 border border-white/20 rounded-xl shrink-0 print:border-slate-300 print:bg-white print:text-black">
            <p class="text-slate-100/80 text-[9px] font-bold uppercase tracking-wider print:text-slate-500">Credited To</p>
            <p class="text-white text-xs font-black print:text-black">{{ employeeBank }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- ── YTD STRIP ──────────────────────────────────── -->
    <div v-if="ytd" class="mb-6 bg-slate-50/50 dark:bg-slate-900/10 border border-slate-150 dark:border-slate-700/60 rounded-xl px-5 py-3 flex flex-wrap items-center justify-between gap-4 print:border print:border-slate-350 print:bg-none print:rounded-none">
      <div class="flex items-center gap-2">
        <i :class="['mdi mdi-chart-line text-lg', textColClass, 'print:text-slate-700']"></i>
        <span class="text-xs font-bold text-slate-700 dark:text-slate-200 print:text-black">Year-To-Date (YTD) Summary:</span>
      </div>
      <div class="flex gap-6">
        <div>
          <span class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-550 block">YTD Gross</span>
          <span class="text-xs font-black text-slate-800 dark:text-slate-100 print:text-black">{{ formatCurrency(ytd.gross) }}</span>
        </div>
        <div>
          <span class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-550 block">YTD Deductions</span>
          <span class="text-xs font-black text-rose-500 dark:text-rose-400 print:text-black">{{ formatCurrency(ytd.deductions) }}</span>
        </div>
        <div>
          <span class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-550 block">YTD Net Pay</span>
          <span class="text-xs font-black text-emerald-600 dark:text-emerald-400 print:text-black">{{ formatCurrency(ytd.net) }}</span>
        </div>
      </div>
    </div>

    <!-- ── FOOTER: DISCLAIMER + SIGNATURES + QR ───────── -->
    <div class="border-t border-slate-150 dark:border-slate-700/60 pt-6 mt-6 print:border-t-2 print:border-slate-300 print:pt-4">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
        <!-- Disclaimer & QR Code -->
        <div class="md:col-span-2 space-y-4">
          <div class="flex items-start gap-2.5 bg-slate-50 dark:bg-slate-900/30 rounded-xl px-4 py-3 print:border print:border-slate-200 print:bg-none">
            <i class="mdi mdi-information-outline text-slate-400 text-sm leading-none mt-0.5 shrink-0"></i>
            <p class="text-[10px] text-slate-400 dark:text-slate-550 leading-relaxed print:text-slate-600">
              This is a <strong>computer-generated payslip</strong> and is valid without a wet signature.
              Report discrepancies to HR within <strong>5 banking days</strong> from the date of issuance.
            </p>
          </div>
          <!-- Document Metadata & Mock QR -->
          <div class="flex items-center gap-4">
            <!-- Simple clean inline SVG QR Code placeholder -->
            <svg class="w-14 h-14 border border-slate-200 dark:border-slate-700 p-1 bg-white shrink-0" viewBox="0 0 100 100">
              <rect width="100" height="100" fill="white" />
              <rect x="5" y="5" width="25" height="25" fill="black" />
              <rect x="10" y="10" width="15" height="15" fill="white" />
              <rect x="12" y="12" width="11" height="11" fill="black" />

              <rect x="70" y="5" width="25" height="25" fill="black" />
              <rect x="75" y="10" width="15" height="15" fill="white" />
              <rect x="77" y="12" width="11" height="11" fill="black" />

              <rect x="5" y="70" width="25" height="25" fill="black" />
              <rect x="10" y="75" width="15" height="15" fill="white" />
              <rect x="12" y="77" width="11" height="11" fill="black" />

              <rect x="40" y="40" width="20" height="20" fill="black" />
              <rect x="45" y="45" width="10" height="10" fill="white" />

              <!-- Scattered pixels for visual QR look -->
              <rect x="35" y="10" width="10" height="5" fill="black" />
              <rect x="50" y="15" width="5" height="10" fill="black" />
              <rect x="35" y="80" width="15" height="5" fill="black" />
              <rect x="55" y="70" width="10" height="15" fill="black" />
              <rect x="75" y="45" width="15" height="10" fill="black" />
              <rect x="80" y="80" width="10" height="10" fill="black" />
            </svg>
            <div>
              <p class="text-[9px] text-slate-350 dark:text-slate-600 font-mono tracking-wider">DOC-REF: DOC-PS-{{ period.id }}-{{ employeeId }}</p>
              <p class="text-[9px] text-slate-350 dark:text-slate-600 font-mono">HASH: {{ mockHash }}</p>
              <p class="text-[9px] text-slate-400 dark:text-slate-500 mt-1">ZentreLink HRMS · Payroll Portal v3.1</p>
            </div>
          </div>
        </div>

        <!-- Signatures columns -->
        <div class="grid grid-cols-2 gap-4 md:col-span-1">
          <div v-for="sig in displaySignatories" :key="sig.role" class="flex flex-col justify-end">
            <!-- Dashed Signature Line -->
            <div class="h-10 border-b border-dashed border-slate-300 dark:border-slate-700 mb-2"></div>
            <div class="text-center">
              <p class="text-[11px] font-black text-slate-700 dark:text-slate-200 print:text-black leading-tight">{{ sig.name }}</p>
              <p class="text-[8px] text-slate-450 dark:text-slate-500 uppercase tracking-wider font-bold mt-0.5">{{ sig.role }}</p>
              <p class="text-[8px] text-slate-450 dark:text-slate-500 font-medium mt-0.5">{{ sig.date }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { PropType } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import type { PayslipPeriod, PayslipYearSummary } from '../../module/employee/payslip/types/types.payslip';

const props = defineProps({
  period: {
    type: Object as PropType<PayslipPeriod>,
    required: true
  },
  employee: {
    type: Object as PropType<{
      empid: string;
      fullname: string;
      fname?: string;
      lname?: string;
      position: string;
      unit: string;
      employee_type?: string;
      tin?: string;
      bank_name?: string;
      bank_account?: string;
      daily_rate?: number;
    }>,
    default: () => ({})
  },
  company: {
    type: Object as PropType<{
      name?: string;
      address?: string;
      tin?: string;
      logo?: string;
    }>,
    default: () => ({})
  },
  signatories: {
    type: Array as PropType<Array<{ name: string; role: string; date?: string }>>,
    default: () => []
  },
  accent: {
    type: String as PropType<'cyan' | 'emerald'>,
    default: 'cyan'
  },
  ytd: {
    type: Object as PropType<PayslipYearSummary | null>,
    default: null
  }
});

// Dynamic values from props or fallbacks
const companyName = computed(() => props.company?.name || 'ZentreLink Corp.');
const companyAddress = computed(() => props.company?.address || '123 Ayala Avenue, Makati City 1226');
const companyTin = computed(() => props.company?.tin || '000-123-456-000');

const employeeName = computed(() => props.employee?.fullname || 'Juan dela Cruz');
const employeePosition = computed(() => props.employee?.position || 'HR Specialist');
const employeeUnit = computed(() => props.employee?.unit || 'Human Resources');
const employeeType = computed(() => props.employee?.employee_type || 'Regular');
const employeeId = computed(() => props.employee?.empid || 'EMP-00142');
const employeeTin = computed(() => props.employee?.tin || '123-456-789');
const employeeDailyRate = computed(() => props.employee?.daily_rate || 1500.00);
const employeeBank = computed(() => {
  if (props.employee?.bank_name && props.employee?.bank_account) {
    return `${props.employee.bank_name} · **** ${props.employee.bank_account.slice(-4)}`;
  }
  return 'BDO · **** 4872';
});

// Employee Initials for avatar
const employeeInitials = computed(() => {
  const first = (props.employee?.fname || '').trim();
  const last = (props.employee?.lname || '').trim();
  if (first && last) {
    return (first[0] + last[0]).toUpperCase();
  }
  const name = (employeeName.value || '').trim();
  if (!name) return 'EE';
  const parts = name.split(/\s+/).filter(Boolean);
  if (parts.length >= 2) {
    return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
  }
  return name.slice(0, 2).toUpperCase();
});

// Check if attendance summary exists
const hasSummary = computed(() => {
  return props.period && (props.period as any).summary !== undefined;
});

// Watermark condition
const isDraft = computed(() => {
  return props.period?.status === 'draft' || (props.period as any).pay_process_status === 0;
});

// Signatories fallback
const displaySignatories = computed(() => {
  if (props.signatories && props.signatories.length > 0) {
    return props.signatories.map(s => ({
      name: s.name,
      role: s.role,
      date: s.date || 'Date: _______________'
    }));
  }
  return [
    { name: employeeName.value, role: 'Employee · Received By', date: 'Date: _______________' },
    { name: 'Maria Santos', role: 'HR Manager · Authorized', date: props.period?.date_issued || '' }
  ];
});

// Unique SHA-like mock code for security / QR look
const mockHash = computed(() => {
  const str = `${employeeId.value}-${props.period?.id}-${props.period?.net}`;
  let hash = 0;
  for (let i = 0; i < str.length; i++) {
    hash = (hash << 5) - hash + str.charCodeAt(i);
    hash |= 0;
  }
  return 'SHA' + Math.abs(hash).toString(16).toUpperCase().padStart(8, '0');
});

// ── Accent Color Classes Mapping ──
const headerBgClass = computed(() => {
  if (props.accent === 'emerald') return 'bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600';
  return 'bg-gradient-to-br from-cyan-700 via-cyan-600 to-sky-600'; // Default is cyan for payroll
});

const avatarBgClass = computed(() => {
  if (props.accent === 'emerald') return 'bg-gradient-to-br from-emerald-500 to-teal-600';
  return 'bg-gradient-to-br from-cyan-500 to-sky-600';
});

const badgeClass = computed(() => {
  if (props.accent === 'emerald') return 'bg-emerald-50 dark:bg-emerald-900/30 border-emerald-200 dark:border-emerald-700/50 text-emerald-700 dark:text-emerald-400';
  return 'bg-cyan-50 dark:bg-cyan-900/30 border-cyan-200 dark:border-cyan-700/50 text-cyan-700 dark:text-cyan-400';
});

const accentDotClass = computed(() => {
  if (props.accent === 'emerald') return 'bg-emerald-500';
  return 'bg-cyan-500';
});

const accentBgClass = computed(() => {
  if (props.accent === 'emerald') return 'bg-emerald-500';
  return 'bg-cyan-500';
});

const borderColClass = computed(() => {
  if (props.accent === 'emerald') return 'border-emerald-100 dark:border-emerald-900/50';
  return 'border-cyan-100 dark:border-cyan-900/50';
});

const textColClass = computed(() => {
  if (props.accent === 'emerald') return 'text-emerald-600 dark:text-emerald-400';
  return 'text-cyan-600 dark:text-cyan-400';
});

const companyIcon = computed(() => {
  if (props.accent === 'emerald') return 'mdi-leaf-maple';
  return 'mdi-domain';
});
</script>

<style scoped>
/* Watermark CSS styles */
.watermark-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  pointer-events: none;
  z-index: 10;
}

.watermark-text {
  font-size: 7rem;
  font-weight: 900;
  text-transform: uppercase;
  color: rgba(220, 38, 38, 0.08); /* faint red watermark */
  transform: rotate(-35deg);
  user-select: none;
  white-space: nowrap;
  letter-spacing: 0.5rem;
}

/* Dark mode watermark correction */
:global(.dark) .watermark-text {
  color: rgba(239, 68, 68, 0.07);
}

/* Print specific rules */
@media print {
  .no-print {
    display: none !important;
  }
}
</style>
