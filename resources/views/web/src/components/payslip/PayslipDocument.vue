<template>
  <div v-if="period" class="relative bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 p-6 md:p-8 select-text print:p-0 print:bg-white print:text-black rounded-2xl">
    
    <!-- ── DRAFT WATERMARK ────────────────────────────── -->
    <div v-if="isDraft" class="watermark-overlay no-print">
      <div class="watermark-text">DRAFT</div>
    </div>

    <!-- ── 1. OFFICIAL HEADER BANNER ────────────────────────────── -->
    <div :class="[headerBgClass, 'relative rounded-2xl p-6 overflow-hidden text-white shadow-md print:rounded-none print:shadow-none print:border-b print:border-slate-300 print:text-black print:bg-none print:p-4']">
      <!-- Decorative background blur elements -->
      <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/10 blur-2xl print:hidden"></div>
      <div class="absolute -left-12 -bottom-12 w-48 h-48 rounded-full bg-black/10 blur-2xl print:hidden"></div>
      
      <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <!-- Company Info -->
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-white/20 border border-white/30 backdrop-blur-sm flex items-center justify-center shrink-0 shadow-inner print:border-slate-300 print:bg-slate-100">
            <i :class="['mdi', companyIcon, 'text-2xl text-white print:text-slate-700']"></i>
          </div>
          <div>
            <h2 class="text-lg font-black tracking-tight text-white print:text-black">{{ companyName }}</h2>
            <p class="text-slate-100/90 text-xs font-medium print:text-slate-600">{{ companyAddress }}</p>
            <p class="text-slate-100/70 text-[11px] font-mono print:text-slate-500 mt-0.5">TIN: {{ companyTin }}</p>
          </div>
        </div>

        <!-- Period & Status Metadata -->
        <div class="text-left sm:text-right flex flex-col sm:items-end">
          <span :class="['inline-flex items-center gap-1.5 px-3 py-1 bg-white/20 border border-white/30 backdrop-blur-sm rounded-full text-[10px] font-black uppercase tracking-widest text-white mb-2 print:border-slate-400 print:text-slate-800 print:bg-slate-100']">
            <span class="w-1.5 h-1.5 rounded-full" :class="isDraft ? 'bg-amber-300' : 'bg-emerald-300'"></span>
            {{ isDraft ? 'Draft Payslip' : 'Official Payslip' }}
          </span>
          <p class="text-slate-100/75 text-[10px] font-bold uppercase tracking-wider print:text-slate-500">Pay Coverage</p>
          <p class="text-white text-sm font-black print:text-black font-mono">{{ period.coverage }}</p>
          <p class="text-slate-100/75 text-[11px] mt-0.5 font-medium print:text-slate-500">Pay Date: {{ period.date_issued }}</p>
        </div>
      </div>
    </div>

    <!-- ── 2. EMPLOYEE PROFILE SUMMARY CARD ──────────────────────── -->
    <div class="bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/80 px-5 py-4 mt-6 rounded-2xl shadow-xs print:bg-none print:border-b-2 print:border-slate-300 print:px-0 print:py-3 print:rounded-none">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <!-- Identity -->
        <div class="flex items-center gap-3.5">
          <div :class="[avatarBgClass, 'w-11 h-11 rounded-xl flex items-center justify-center text-white font-black text-sm shrink-0 shadow-sm print:border print:border-slate-300 print:text-black print:bg-slate-200 overflow-hidden']">
            <img v-if="hasCustomProfile(employee?.profile)" class="w-full h-full object-cover" :src="getProfileImage(employee?.profile)" alt="" />
            <span v-else class="tracking-tight">{{ employeeInitials }}</span>
          </div>
          <div class="min-w-0">
            <h4 class="text-base font-black text-slate-900 dark:text-white truncate leading-tight print:text-black">{{ employeeName }}</h4>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium truncate mt-0.5 print:text-slate-600">
              {{ employeePosition }} &bull; {{ employeeUnit }}
            </p>
          </div>
        </div>

        <!-- Badges & Pay Group -->
        <div class="flex flex-wrap items-center gap-2">
          <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-slate-200/80 dark:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300/60 dark:border-slate-600">
            {{ employeePayGroup }}
          </span>
          <span :class="[badgeClass, 'inline-flex items-center gap-1.5 px-2.5 py-1 border text-[10px] font-black uppercase tracking-wider rounded-lg print:border-slate-400 print:text-slate-800']">
            <span :class="['w-1.5 h-1.5 rounded-full', accentDotClass, 'print:bg-slate-700']"></span>{{ employeeType }}
          </span>
        </div>
      </div>

      <!-- Detail Grid -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4 pt-3.5 border-t border-slate-200/60 dark:border-slate-700/60 text-xs">
        <div>
          <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider block">Employee ID</span>
          <span class="font-bold text-slate-800 dark:text-slate-200 font-mono print:text-black">{{ employeeId }}</span>
        </div>
        <div>
          <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider block">TIN</span>
          <span class="font-bold text-slate-800 dark:text-slate-200 font-mono print:text-black">{{ employeeTin }}</span>
        </div>
        <div>
          <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider block">Daily Rate</span>
          <span class="font-bold text-slate-800 dark:text-slate-200 font-mono print:text-black">{{ formatCurrency(employeeDailyRate) }}</span>
        </div>
        <div>
          <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider block">Payment Method</span>
          <span class="font-bold text-slate-800 dark:text-slate-200 print:text-black">{{ employeeBank }}</span>
        </div>
      </div>
    </div>

    <!-- ── 3. ATTENDANCE & HOURS SUMMARY BAR ─────────────────── -->
    <div v-if="hasSummary" class="mt-4 bg-slate-50/60 dark:bg-slate-800/40 border border-slate-200/60 dark:border-slate-700/60 rounded-xl px-5 py-3 print:bg-none print:border-b print:border-slate-300 print:px-0">
      <div class="flex items-center gap-2 mb-2">
        <i class="mdi mdi-clock-outline text-cyan-600 dark:text-cyan-400 text-sm"></i>
        <span class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Hours & Attendance Summary</span>
      </div>
      <div class="grid grid-cols-3 sm:grid-cols-6 gap-3 text-center sm:text-left">
        <div v-if="period.summary?.reg_hrs !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Regular Hrs</p>
          <p class="text-xs font-black text-slate-800 dark:text-slate-100 font-mono print:text-black">{{ period.summary?.reg_hrs }} hrs</p>
        </div>
        <div v-if="period.summary?.ot_hrs !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Overtime Hrs</p>
          <p class="text-xs font-black text-cyan-600 dark:text-cyan-400 font-mono print:text-black">{{ period.summary?.ot_hrs }} hrs</p>
        </div>
        <div v-if="period.summary?.leave_days !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Leave Days</p>
          <p class="text-xs font-black text-slate-800 dark:text-slate-100 font-mono print:text-black">{{ period.summary?.leave_days }} days</p>
        </div>
        <div v-if="period.summary?.lates_mins !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Lates</p>
          <p class="text-xs font-black text-rose-500 font-mono print:text-black">{{ period.summary?.lates_mins }} mins</p>
        </div>
        <div v-if="period.summary?.undertime_mins !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Undertime</p>
          <p class="text-xs font-black text-rose-500 font-mono print:text-black">{{ period.summary?.undertime_mins }} mins</p>
        </div>
        <div v-if="period.summary?.absent_days !== undefined">
          <p class="text-[9px] font-bold text-slate-400 dark:text-slate-500 uppercase">Absences</p>
          <p class="text-xs font-black text-rose-500 font-mono print:text-black">{{ period.summary?.absent_days }} days</p>
        </div>
      </div>
    </div>

    <!-- ── 4. EARNINGS & DEDUCTIONS 2-COLUMN GRID ─────────────────── -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 print:grid-cols-2">
      <!-- EARNINGS COLUMN -->
      <div class="bg-slate-50/50 dark:bg-slate-800/30 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl p-5 flex flex-col justify-between print:border-none print:p-0">
        <div>
          <div class="flex items-center gap-2 pb-3 border-b border-slate-200/60 dark:border-slate-700/60 mb-3">
            <div class="w-7 h-7 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
              <i class="mdi mdi-trending-up text-base"></i>
            </div>
            <h5 class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-slate-200">Gross Earnings</h5>
          </div>

          <div class="space-y-2 text-xs">
            <div
              v-for="item in period.earnings"
              :key="item.label"
              class="flex items-center justify-between py-1 border-b border-slate-100 dark:border-slate-800/80 last:border-0"
            >
              <div>
                <p class="font-bold text-slate-800 dark:text-slate-200 print:text-black">{{ item.label }}</p>
                <p v-if="item.sub" class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">{{ item.sub }}</p>
              </div>
              <span class="font-mono font-bold text-slate-900 dark:text-white print:text-black">
                {{ formatCurrency(item.amount) }}
              </span>
            </div>
          </div>
        </div>

        <!-- Gross Subtotal -->
        <div class="mt-5 pt-3 border-t-2 border-emerald-500/20 flex items-center justify-between">
          <span class="text-xs font-black uppercase tracking-wider text-slate-600 dark:text-slate-400">Total Gross Earnings</span>
          <span class="text-sm font-mono font-black text-emerald-600 dark:text-emerald-400 print:text-black">
            {{ formatCurrency(period.gross) }}
          </span>
        </div>
      </div>

      <!-- DEDUCTIONS COLUMN -->
      <div class="bg-slate-50/50 dark:bg-slate-800/30 border border-slate-200/60 dark:border-slate-700/60 rounded-2xl p-5 flex flex-col justify-between print:border-none print:p-0">
        <div>
          <div class="flex items-center gap-2 pb-3 border-b border-slate-200/60 dark:border-slate-700/60 mb-3">
            <div class="w-7 h-7 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center">
              <i class="mdi mdi-trending-down text-base"></i>
            </div>
            <h5 class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-slate-200">Total Deductions</h5>
          </div>

          <div class="space-y-2 text-xs">
            <div
              v-for="item in period.deduction_items"
              :key="item.label"
              class="flex items-center justify-between py-1 border-b border-slate-100 dark:border-slate-800/80 last:border-0"
            >
              <div>
                <p class="font-bold text-slate-800 dark:text-slate-200 print:text-black">{{ item.label }}</p>
                <p v-if="item.sub" class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">{{ item.sub }}</p>
              </div>
              <span class="font-mono font-bold text-rose-600 dark:text-rose-400 print:text-black">
                {{ item.amount === 0 ? '₱0.00' : `- ${formatCurrency(item.amount)}` }}
              </span>
            </div>
          </div>
        </div>

        <!-- Deductions Subtotal -->
        <div class="mt-5 pt-3 border-t-2 border-rose-500/20 flex items-center justify-between">
          <span class="text-xs font-black uppercase tracking-wider text-slate-600 dark:text-slate-400">Total Deductions</span>
          <span class="text-sm font-mono font-black text-rose-600 dark:text-rose-400 print:text-black">
            {{ formatCurrency(period.deductions) }}
          </span>
        </div>
      </div>
    </div>

    <!-- ── 5. NET TAKE-HOME PAY HERO CARD ───────────────────────── -->
    <div class="mt-6">
      <div :class="[headerBgClass, 'relative rounded-2xl px-6 py-5 overflow-hidden text-white shadow-md print:rounded-none print:shadow-none print:border-2 print:border-slate-300 print:text-black print:bg-slate-100 print:py-3.5']">
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <p class="text-slate-100/80 text-[10px] font-black uppercase tracking-widest mb-1 print:text-slate-600">Net Take-Home Pay</p>
            <p class="text-3xl font-black tracking-tight font-mono text-white print:text-black">{{ formatCurrency(period.net) }}</p>
            <p class="text-slate-100/80 text-xs font-semibold mt-1 print:text-slate-600">
              {{ formatCurrency(period.gross) }} Gross &nbsp;&ndash;&nbsp; {{ formatCurrency(period.deductions) }} Deductions
            </p>
          </div>
          <div class="px-4 py-2.5 bg-white/15 border border-white/20 backdrop-blur-sm rounded-xl shrink-0 print:border-slate-300 print:bg-white print:text-black">
            <p class="text-slate-100/80 text-[9px] font-bold uppercase tracking-wider print:text-slate-500">Credited To</p>
            <p class="text-white text-xs font-black print:text-black">{{ employeeBank }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- ── 6. YTD STRIP ──────────────────────────────────── -->
    <div v-if="ytd" class="mt-5 bg-slate-50 dark:bg-slate-800/40 border border-slate-200/70 dark:border-slate-700/60 rounded-xl px-5 py-3 flex flex-wrap items-center justify-between gap-4 print:border print:border-slate-300 print:bg-none">
      <div class="flex items-center gap-2">
        <i class="mdi mdi-chart-line text-cyan-600 dark:text-cyan-400 text-lg"></i>
        <span class="text-xs font-bold text-slate-700 dark:text-slate-200 print:text-black">Year-To-Date (YTD) Summary:</span>
      </div>
      <div class="flex gap-6 text-xs">
        <div>
          <span class="text-[9px] font-black uppercase text-slate-400 dark:text-slate-500 block">YTD Gross</span>
          <span class="font-mono font-black text-slate-800 dark:text-slate-100 print:text-black">{{ formatCurrency(ytd.gross) }}</span>
        </div>
        <div>
          <span class="text-[9px] font-black uppercase text-slate-400 dark:text-slate-500 block">YTD Deductions</span>
          <span class="font-mono font-black text-rose-500 dark:text-rose-400 print:text-black">{{ formatCurrency(ytd.deductions) }}</span>
        </div>
        <div>
          <span class="text-[9px] font-black uppercase text-slate-400 dark:text-slate-500 block">YTD Net Pay</span>
          <span class="font-mono font-black text-emerald-600 dark:text-emerald-400 print:text-black">{{ formatCurrency(ytd.net) }}</span>
        </div>
      </div>
    </div>

    <!-- ── 7. FOOTER & OFFICIAL SIGNATORIES ───────────────── -->
    <div class="border-t border-slate-200/70 dark:border-slate-700/60 pt-6 mt-6 print:border-t-2 print:border-slate-300 print:pt-4">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
        <!-- Disclaimer & Security Hash -->
        <div class="md:col-span-2 space-y-3">
          <div class="flex items-start gap-2.5 bg-slate-50 dark:bg-slate-800/40 rounded-xl px-4 py-3 border border-slate-200/60 dark:border-slate-700/60 print:border-none print:bg-none">
            <i class="mdi mdi-information-outline text-cyan-600 dark:text-cyan-400 text-sm mt-0.5 shrink-0"></i>
            <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-relaxed print:text-slate-600">
              This is an official <strong>computer-generated payslip statement</strong> and is valid without a wet signature.
              Report any payroll discrepancies to HR within <strong>5 banking days</strong> from issuance.
            </p>
          </div>
          <div class="flex items-center gap-3">
            <div class="px-2.5 py-1 bg-slate-100 dark:bg-slate-800 rounded-lg text-[9px] font-mono text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
              REF: PS-{{ period.id }}-{{ employeeId }}
            </div>
            <div class="px-2.5 py-1 bg-slate-100 dark:bg-slate-800 rounded-lg text-[9px] font-mono text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
              VERIFY: {{ mockHash }}
            </div>
          </div>
        </div>

        <!-- Signatures Column -->
        <div class="grid grid-cols-2 gap-4 md:col-span-1">
          <div v-for="sig in displaySignatories" :key="sig.role" class="flex flex-col justify-end">
            <div class="h-10 border-b border-dashed border-slate-300 dark:border-slate-600 mb-2"></div>
            <div class="text-center">
              <p class="text-xs font-black text-slate-800 dark:text-slate-200 print:text-black leading-tight">{{ sig.name }}</p>
              <p class="text-[9px] text-slate-400 dark:text-slate-500 uppercase tracking-wider font-bold mt-0.5">{{ sig.role }}</p>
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
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { PayslipPeriod, PayslipYearSummary } from '../../module/employee/payslip/types/types.payslip';

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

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
      pay_group?: string;
      employee_type?: string;
      tin?: string;
      bank_name?: string;
      bank_account?: string;
      daily_rate?: number;
      profile?: string | null;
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

const companyName = computed(() => props.company?.name || 'ZentreLink Corp.');
const companyAddress = computed(() => props.company?.address || '123 Ayala Avenue, Makati City 1226');
const companyTin = computed(() => props.company?.tin || '000-123-456-000');

const employeeName = computed(() => props.employee?.fullname || 'Employee');
const employeePosition = computed(() => props.employee?.position || 'Staff');
const employeeUnit = computed(() => props.employee?.unit || 'General');
const employeePayGroup = computed(() => props.employee?.pay_group || 'General');
const employeeType = computed(() => props.employee?.employee_type || 'Regular');
const employeeId = computed(() => props.employee?.empid || 'EMP');
const employeeTin = computed(() => props.employee?.tin || 'N/A');
const employeeDailyRate = computed(() => props.employee?.daily_rate || 0);
const employeeBank = computed(() => {
  if (props.employee?.bank_name && props.employee?.bank_account) {
    return `${props.employee.bank_name} · **** ${props.employee.bank_account.slice(-4)}`;
  }
  return 'BDO Unibank · Active';
});

const employeeInitials = computed(() => {
  const first = (props.employee?.fname || '').trim();
  const last = (props.employee?.lname || '').trim();
  if (first && last) {
    return (first[0] + last[0]).toUpperCase();
  }
  return getInitials(employeeName.value);
});

const hasSummary = computed(() => {
  return props.period && (props.period as any).summary !== undefined;
});

const isDraft = computed(() => {
  return props.period?.status === 'draft' || (props.period as any).pay_process_status === 0;
});

const displaySignatories = computed(() => {
  if (props.signatories && props.signatories.length > 0) {
    return props.signatories.map(s => ({
      name: s.name,
      role: s.role,
      date: s.date || ''
    }));
  }
  return [
    { name: employeeName.value, role: 'Employee (Received)' },
    { name: 'Payroll Officer', role: 'Authorized Signature' }
  ];
});

const mockHash = computed(() => {
  const str = `${employeeId.value}-${props.period?.id}-${props.period?.net}`;
  let hash = 0;
  for (let i = 0; i < str.length; i++) {
    hash = (hash << 5) - hash + str.charCodeAt(i);
    hash |= 0;
  }
  return 'SHA' + Math.abs(hash).toString(16).toUpperCase().padStart(8, '0');
});

const headerBgClass = computed(() => {
  if (props.accent === 'emerald') return 'bg-linear-to-br from-emerald-700 via-emerald-600 to-teal-600';
  return 'bg-linear-to-br from-cyan-700 via-cyan-600 to-sky-600';
});

const avatarBgClass = computed(() => {
  if (props.accent === 'emerald') return 'bg-linear-to-br from-emerald-500 to-teal-600';
  return 'bg-linear-to-br from-cyan-500 to-sky-600';
});

const badgeClass = computed(() => {
  if (props.accent === 'emerald') return 'bg-emerald-50 dark:bg-emerald-900/30 border-emerald-200 dark:border-emerald-700/50 text-emerald-700 dark:text-emerald-400';
  return 'bg-cyan-50 dark:bg-cyan-900/30 border-cyan-200 dark:border-cyan-700/50 text-cyan-700 dark:text-cyan-400';
});

const accentDotClass = computed(() => {
  if (props.accent === 'emerald') return 'bg-emerald-500';
  return 'bg-cyan-500';
});

const companyIcon = computed(() => {
  if (props.accent === 'emerald') return 'mdi-leaf-maple';
  return 'mdi-domain';
});
</script>

<style scoped>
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
  color: rgba(220, 38, 38, 0.08);
  transform: rotate(-35deg);
  user-select: none;
  white-space: nowrap;
  letter-spacing: 0.5rem;
}

:global(.dark) .watermark-text {
  color: rgba(239, 68, 68, 0.07);
}

@media print {
  .no-print {
    display: none !important;
  }
}
</style>
