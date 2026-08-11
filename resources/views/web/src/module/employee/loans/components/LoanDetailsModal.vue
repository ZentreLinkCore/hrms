<template>
  <Modal :show="show" dialogClass="max-w-3xl max-h-[90vh] flex flex-col" @update:show="$emit('close')">
    <div v-if="loan" class="flex flex-col max-h-[90vh] bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl text-left">
      
      <!-- Modal Header Banner -->
      <div class="px-6 py-5 border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/60 flex items-center justify-between shrink-0">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl shrink-0 border border-amber-500/20">
            <i class="mdi mdi-cash-multiple"></i>
          </div>
          <div>
            <div class="flex items-center gap-2">
              <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Loan Application Details</h3>
              <span class="font-mono text-xs font-bold text-amber-700 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/40 px-2 py-0.5 rounded-md border border-amber-200 dark:border-amber-800/40">
                {{ loan.id }}
              </span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
              Applied on {{ formatDate(loan.created_at) }} • {{ loan.loan_type }}
            </p>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <StatusBadge :status="getMappedStatusKey(loan.status)" :customLabel="getStatusLabel(loan.status)" />
          <button 
            type="button"
            @click="$emit('close')"
            class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer border-none bg-transparent"
          >
            <i class="mdi mdi-close text-xl"></i>
          </button>
        </div>
      </div>

      <!-- Scrollable Modal Body -->
      <div class="p-6 space-y-6 overflow-y-auto flex-1 custom-scrollbar">

        <!-- 1. KPI Financial Highlights Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <!-- Principal Amount -->
          <div class="p-3.5 bg-slate-50/80 dark:bg-slate-800/60 rounded-xl border border-slate-200/60 dark:border-slate-700/80 shadow-2xs">
            <span class="block text-[10px] font-extrabold uppercase text-slate-400 dark:text-slate-500 tracking-wider">Principal Amount</span>
            <span class="font-mono text-base font-black text-slate-900 dark:text-white mt-1 block">
              ₱{{ formatCurrency(loan.amount_requested) }}
            </span>
          </div>

          <!-- Monthly Amortization -->
          <div class="p-3.5 bg-slate-50/80 dark:bg-slate-800/60 rounded-xl border border-slate-200/60 dark:border-slate-700/80 shadow-2xs">
            <span class="block text-[10px] font-extrabold uppercase text-slate-400 dark:text-slate-500 tracking-wider">Monthly Amort.</span>
            <span class="font-mono text-base font-black text-amber-600 dark:text-amber-400 mt-1 block">
              ₱{{ formatCurrency(loan.monthly_deduction) }}
            </span>
          </div>

          <!-- Total Paid -->
          <div class="p-3.5 bg-slate-50/80 dark:bg-slate-800/60 rounded-xl border border-slate-200/60 dark:border-slate-700/80 shadow-2xs">
            <span class="block text-[10px] font-extrabold uppercase text-slate-400 dark:text-slate-500 tracking-wider">Total Paid</span>
            <span class="font-mono text-base font-black text-emerald-600 dark:text-emerald-400 mt-1 block">
              ₱{{ formatCurrency(loan.paid_amount || 0) }}
            </span>
          </div>

          <!-- Remaining Balance -->
          <div class="p-3.5 bg-slate-50/80 dark:bg-slate-800/60 rounded-xl border border-slate-200/60 dark:border-slate-700/80 shadow-2xs">
            <span class="block text-[10px] font-extrabold uppercase text-slate-400 dark:text-slate-500 tracking-wider">Remaining Balance</span>
            <span class="font-mono text-base font-black text-slate-800 dark:text-slate-200 mt-1 block">
              ₱{{ formatCurrency(getRemainingBalance(loan)) }}
            </span>
          </div>
        </div>

        <!-- 2. Repayment Progress Widget & Reason Panel -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Progress Card -->
          <div class="border border-amber-500/20 dark:border-amber-500/30 bg-amber-50/40 dark:bg-amber-950/20 rounded-2xl p-4.5 space-y-3">
            <div class="flex items-center justify-between border-b border-amber-200/60 dark:border-amber-900/40 pb-2.5">
              <span class="text-xs font-black text-amber-900 dark:text-amber-300 uppercase tracking-wider flex items-center gap-1.5">
                <i class="mdi mdi-chart-line text-amber-600 dark:text-amber-400"></i>
                Repayment Progress
              </span>
              <span class="text-xs font-black text-emerald-600 dark:text-emerald-400">
                {{ getDeductionProgressPercentage(loan) }}% Complete
              </span>
            </div>

            <div class="space-y-2">
              <div class="flex items-center justify-between text-xs font-bold text-slate-700 dark:text-slate-200">
                <span>Installments Paid:</span>
                <span class="font-black">{{ getDeductionsCount(loan) }} of {{ loan.tenure }} Months</span>
              </div>

              <!-- Progress Bar -->
              <div class="w-full h-2.5 rounded-full bg-amber-200/50 dark:bg-amber-950/60 overflow-hidden border border-amber-300/40 dark:border-amber-800/40">
                <div
                  class="h-full rounded-full transition-all duration-500"
                  :class="loan.status === 3 ? 'bg-emerald-500' : 'bg-linear-to-r from-amber-500 to-emerald-500'"
                  :style="{ width: getDeductionProgressPercentage(loan) + '%' }"
                ></div>
              </div>

              <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400 pt-0.5">
                <span>Rate: {{ (loan.interest_rate || 0).toFixed(1) }}% Flat</span>
                <span>Start Pay Period: {{ formatDate(loan.start_date) }}</span>
              </div>
            </div>
          </div>

          <!-- Reason & Purpose Quote Panel -->
          <div class="border border-slate-200/60 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/40 rounded-2xl p-4.5 flex flex-col justify-between">
            <span class="text-xs font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-1.5">
              <i class="mdi mdi-format-quote-open text-amber-600 dark:text-amber-400"></i>
              Application Purpose / Justification
            </span>
            <blockquote class="text-xs italic text-slate-600 dark:text-slate-300 my-2 leading-relaxed pl-3 border-l-2 border-amber-500/50">
              "{{ loan.reason || 'No specific reason provided.' }}"
            </blockquote>
            <div class="text-[10px] text-slate-400 dark:text-slate-500 font-semibold text-right">
              Submitted: {{ formatDate(loan.created_at) }}
            </div>
          </div>
        </div>

        <!-- 3. Amortization Schedule Table -->
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <h4 class="text-xs font-extrabold text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-1.5">
              <i class="mdi mdi-calendar-clock text-amber-600 dark:text-amber-400"></i>
              Amortization Breakdown Schedule
            </h4>
            <span class="text-[10px] font-bold text-slate-400">
              Tenure: {{ loan.tenure }} Months
            </span>
          </div>

          <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-800">
            <table class="w-full text-left text-xs border-collapse">
              <thead>
                <tr class="bg-slate-100/80 dark:bg-slate-900/80 text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800">
                  <th class="p-3 text-center">Inst #</th>
                  <th class="p-3">Schedule Date</th>
                  <th class="p-3 text-right">Amortization</th>
                  <th class="p-3 text-right">Principal</th>
                  <th class="p-3 text-right">Interest</th>
                  <th class="p-3 text-right">Amount Paid</th>
                  <th class="p-3 text-center">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-950 font-semibold">
                <tr v-for="sch in generateSchedule(loan)" :key="sch.installment_no" class="hover:bg-slate-50/50 dark:hover:bg-slate-900/40">
                  <td class="p-3 text-center font-mono font-bold text-slate-400">{{ sch.installment_no }}</td>
                  <td class="p-3 font-mono text-slate-700 dark:text-slate-300 whitespace-nowrap">{{ sch.due_date }}</td>
                  <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-slate-100">₱{{ formatCurrency(sch.monthly_deduction) }}</td>
                  <td class="p-3 text-right font-mono text-slate-600 dark:text-slate-400">₱{{ formatCurrency(sch.principal) }}</td>
                  <td class="p-3 text-right font-mono text-slate-600 dark:text-slate-400">₱{{ formatCurrency(sch.interest) }}</td>
                  <td class="p-3 text-right font-mono font-bold" :class="sch.is_paid ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400'">
                    ₱{{ formatCurrency(sch.is_paid ? sch.monthly_deduction : 0) }}
                  </td>
                  <td class="p-3 text-center whitespace-nowrap">
                    <span 
                      class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold"
                      :class="[
                        sch.is_paid 
                          ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/40' 
                          : 'bg-slate-100 text-slate-600 dark:bg-slate-900 dark:text-slate-400 border border-slate-200 dark:border-slate-800'
                      ]"
                    >
                      <i class="mdi text-xs" :class="sch.is_paid ? 'mdi-check-circle text-emerald-600' : 'mdi-clock-outline'"></i>
                      {{ sch.is_paid ? 'Paid' : 'Scheduled' }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- 4. Uploaded Supporting Verification Documents -->
        <div class="space-y-2.5">
          <h4 class="text-xs font-extrabold text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-1.5">
            <i class="mdi mdi-paperclip text-amber-600 dark:text-amber-400"></i>
            Attached Verification Files ({{ (loan.documents || []).length }})
          </h4>

          <div v-if="(loan.documents || []).length > 0" class="flex flex-wrap gap-2.5">
            <div
              v-for="(doc, idx) in loan.documents"
              :key="idx"
              class="flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200/70 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200"
            >
              <i class="mdi text-base" :class="getFileIcon(doc)"></i>
              <span>{{ doc }}</span>
              <span class="text-[9px] px-1.5 py-0.5 rounded bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-extrabold">
                Verified
              </span>
            </div>
          </div>

          <div v-else class="text-xs text-slate-400 dark:text-slate-500 italic bg-slate-50/50 dark:bg-slate-900/30 p-3 rounded-xl border border-slate-200/50 dark:border-slate-800">
            No supporting attachments uploaded for this loan request.
          </div>
        </div>

      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-slate-200/80 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/80 flex items-center justify-end shrink-0">
        <button
          type="button"
          @click="$emit('close')"
          class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 text-white font-extrabold text-xs rounded-xl transition-all cursor-pointer border-none shadow-sm"
        >
          Close Details
        </button>
      </div>

    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from "@/src/components/Modal.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import type { LoanRecord } from "../types/types.loans";

const props = defineProps<{
  show: boolean;
  loan: LoanRecord | null;
}>();

defineEmits<{
  (e: "close"): void;
}>();

function parseStartDate(dateStr: any): Date {
  if (!dateStr) return new Date();
  if (typeof dateStr === "string") {
    const cleanStr = dateStr.replace("Paydate:", "").split("–")[0].trim();
    const parsed = new Date(cleanStr);
    if (!isNaN(parsed.getTime()) && parsed.getFullYear() > 1970) return parsed;
  }
  const parsed = new Date(dateStr);
  if (!isNaN(parsed.getTime()) && parsed.getFullYear() > 1970) return parsed;
  return new Date();
}

// Helper calculations for schedule breakdown
function generateSchedule(loan: LoanRecord) {
  if (!loan) return [];
  const count = loan.tenure || 1;
  const monthly = loan.monthly_deduction || 0;
  const rate = loan.interest_rate || 0;
  const monthlyPrincipal = loan.amount_requested / count;
  const monthlyInterest = (loan.amount_requested * (rate / 100) * (count / 12)) / count;
  const paidCount = getDeductionsCount(loan);

  const startDate = parseStartDate(loan.start_date);
  const schedule = [];

  for (let i = 1; i <= count; i++) {
    const d = new Date(startDate);
    d.setMonth(d.getMonth() + (i - 1));
    const dateStr = d.toLocaleDateString("en-US", { year: "numeric", month: "short", day: "numeric" });

    schedule.push({
      installment_no: i,
      due_date: dateStr,
      monthly_deduction: monthly,
      principal: monthlyPrincipal,
      interest: monthlyInterest,
      is_paid: i <= paidCount
    });
  }

  return schedule;
}

function getDeductionsCount(loan: LoanRecord) {
  if (loan.status === 3) return loan.tenure;
  if (loan.paid_amount && loan.monthly_deduction && loan.monthly_deduction > 0) {
    return Math.min(loan.tenure, Math.floor(loan.paid_amount / loan.monthly_deduction));
  }
  return 0;
}

function getRemainingBalance(loan: LoanRecord) {
  if (loan.status === 3) return 0;
  const rate = loan.interest_rate || 0;
  const tenureMos = loan.tenure || 12;
  const totalRepayment = loan.amount_requested + (loan.amount_requested * (rate / 100) * (tenureMos / 12));
  const paid = loan.paid_amount || 0;
  return Math.max(0, totalRepayment - paid);
}

function getDeductionProgressPercentage(loan: LoanRecord) {
  if (loan.status === 3) return 100;
  const rate = loan.interest_rate || 0;
  const tenureMos = loan.tenure || 12;
  const totalRepayment = loan.amount_requested + (loan.amount_requested * (rate / 100) * (tenureMos / 12));
  const paid = loan.paid_amount || 0;
  if (totalRepayment <= 0) return 0;
  return Math.min(100, Math.round((paid / totalRepayment) * 100));
}

function formatCurrency(val: any) {
  if (val === undefined || val === null || isNaN(val)) return "0.00";
  return Number(val).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatDate(dateStr: string) {
  if (!dateStr) return "-";
  if (typeof dateStr === "string" && (dateStr.includes("–") || dateStr.includes("Paydate:"))) {
    return dateStr;
  }
  const d = parseStartDate(dateStr);
  return d.toLocaleDateString("en-US", { year: "numeric", month: "short", day: "numeric" });
}

function getMappedStatusKey(status: number): string {
  if (status === 0) return "pending";
  if (status === 1) return "approved";
  if (status === 2) return "rejected";
  return "active";
}

function getStatusLabel(status: number): string {
  if (status === 0) return "Pending";
  if (status === 1) return "Approved";
  if (status === 2) return "Rejected";
  return "Fully Paid";
}

function getFileIcon(filename: string) {
  if (filename.toLowerCase().endsWith(".pdf")) return "mdi-file-pdf-box text-rose-500";
  return "mdi-file-image-outline text-sky-500";
}
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 5px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 9999px;
}
.dark .custom-scrollbar::-webkit-scrollbar-thumb {
  background: #334155;
}
</style>
