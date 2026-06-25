<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-6 shadow-sm flex flex-col justify-between">
    <!-- Header -->
    <div class="mb-5">
      <h3 class="text-base font-extrabold text-slate-800 dark:text-white flex items-center gap-2">
        <i class="mdi mdi-calculator text-teal-600 dark:text-teal-400 text-lg"></i>
        <span>New Cash Conversion Request</span>
      </h3>
      <p class="text-xs text-slate-450 dark:text-slate-400 mt-1">
        Convert unused leave credits. A minimum balance of {{ activePeriod.minLeaveRetain }} credits must be retained.
      </p>
    </div>

    <!-- Form Content -->
    <div class="space-y-5 flex-1">
      <!-- Leave Type Selection Cards -->
      <div>
        <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-2">
          Select Leave Credit Type
        </label>
        <div class="grid grid-cols-2 gap-3">
          <div
            v-for="lt in convertibleLeaveTypes"
            :key="lt.id"
            @click="form.leaveType = lt.code; form.creditsToConvert = 0"
            class="cursor-pointer border-2 rounded-xl p-3.5 transition-all duration-200 flex flex-col items-center justify-center text-center select-none"
            :class="getLeaveCardClass(lt, form.leaveType === lt.code)"
          >
            <i class="mdi text-2xl" :class="[lt.icon, getLeaveIconClass(lt, form.leaveType === lt.code)]"></i>
            <span class="text-xs font-bold text-slate-800 dark:text-slate-200 mt-1">{{ lt.name }}</span>
            <span class="text-base font-black text-slate-900 dark:text-white mt-1">
              {{ (employeeProfile.balances?.[lt.code] !== undefined ? employeeProfile.balances[lt.code] : 5.0).toFixed(1) }}
            </span>
            <span class="text-[9px] text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider mt-0.5">Credits Available</span>
          </div>
        </div>
      </div>

      <!-- Employee info for admin / static for employee -->
      <div>
        <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">
          Filing Employee
        </label>
        <!-- If Admin mode and is HR admin tab, show select. Else show read-only current user -->
        <div v-if="isAdminMode" class="relative">
          <CSelect
            v-model="form.empid"
            :options="employeeOptions"
            placeholder="Search & Select Employee..."
            :clearable="false"
            @change="handleEmployeeChange"
          />
        </div>
        <div v-else class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-900/30 rounded-xl border border-slate-200/50 dark:border-slate-800/60">
          <div class="w-8 h-8 rounded-full bg-teal-500/10 text-teal-600 dark:text-teal-400 font-extrabold flex items-center justify-center text-xs">
            JD
          </div>
          <div>
            <h4 class="text-xs font-bold text-slate-800 dark:text-white">{{ employeeProfile.fullname }}</h4>
            <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">{{ employeeProfile.empid }} • {{ employeeProfile.position }}</p>
          </div>
        </div>
      </div>

      <!-- Live Interactive Slider / Credit Selector -->
      <div>
        <div class="flex items-center justify-between mb-2">
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">
            Credits to Convert
          </label>
          <span class="text-xs font-black" :class="form.creditsToConvert > 0 ? 'text-teal-600 dark:text-teal-400' : 'text-slate-450'">
            {{ form.creditsToConvert.toFixed(1) }} Credits
          </span>
        </div>
        <div class="space-y-2">
          <input
            type="range"
            v-model.number="form.creditsToConvert"
            min="0"
            :max="convertibleLimit"
            step="0.5"
            class="w-full h-2 bg-slate-250 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer accent-teal-600 dark:accent-teal-400 focus:outline-none"
            :disabled="convertibleLimit <= 0 || activePeriod.status !== 'Open'"
          />
          <div class="flex items-center justify-between text-[9px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider">
            <span>0.0 Credits</span>
            <span class="bg-slate-100 dark:bg-slate-900 px-2 py-0.5 rounded text-[8px]">
              Convertible limit: {{ convertibleLimit.toFixed(1) }} days
            </span>
          </div>
        </div>

        <!-- Reserve Balance Notice -->
        <div v-if="form.creditsToConvert > 0" class="mt-2.5 p-3 rounded-xl text-xs flex gap-2 border"
             :class="remainingBalance < 6 
               ? 'bg-amber-500/10 border-amber-500/20 text-amber-700 dark:text-amber-450' 
               : 'bg-teal-500/4 border-teal-500/10 text-teal-700 dark:text-teal-450'"
        >
          <i class="mdi" :class="remainingBalance < 6 ? 'mdi-alert-circle-outline' : 'mdi-checkbox-marked-circle-outline'" style="font-size: 16px;"></i>
          <div>
            <span class="font-bold">Post-conversion balance: {{ remainingBalance.toFixed(1) }} days.</span>
            <p class="text-[10px] opacity-90 mt-0.5">
              {{ remainingBalance < 6 ? 'Warning: Leaving a small reserve balance. Plan leaves carefully.' : 'Safe balance level. Meets required minimal retain policy.' }}
            </p>
          </div>
        </div>
        <div v-else-if="convertibleLimit <= 0" class="mt-2.5 p-3 bg-red-500/10 border border-red-500/20 rounded-xl text-xs text-red-700 dark:text-red-400 flex gap-2">
          <i class="mdi mdi-alert-outline" style="font-size: 16px;"></i>
          <div>
            <span class="font-bold">Not eligible for conversion.</span>
            <p class="text-[10px] opacity-90 mt-0.5">
              You must retain at least {{ activePeriod.minLeaveRetain }} credits. Your current balance is {{ availableBalance.toFixed(1) }} days.
            </p>
          </div>
        </div>
      </div>

      <!-- Remarks -->
      <div>
        <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">
          Remarks / Reason
        </label>
        <textarea
          v-model="form.remarks"
          rows="2"
          placeholder="State reason for leave cash cash-out request..."
          class="w-full rounded-xl border border-slate-200 dark:border-slate-700 p-3 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500"
          :disabled="activePeriod.status !== 'Open'"
        ></textarea>
      </div>
    </div>

    <!-- Estimated Calculation Summary Panel -->
    <div class="mt-6 border-t border-slate-100 dark:border-slate-800 pt-5 space-y-4">
      <div>
        <span class="text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">
          Conversion Preview
        </span>
        <div class="bg-slate-50 dark:bg-slate-900/40 border border-slate-200/50 dark:border-slate-850 rounded-xl p-3.5 mt-2 space-y-2 text-xs">
          <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
            <span>Daily Rate</span>
            <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ formatCurrency(form.dailyRate) }} / day</span>
          </div>
          <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
            <span>Credits selected</span>
            <span class="font-bold text-slate-800 dark:text-slate-200">× {{ form.creditsToConvert.toFixed(1) }} days</span>
          </div>
          <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
            <span>Gross Amount</span>
            <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ formatCurrency(grossAmount) }}</span>
          </div>
          <div class="flex items-center justify-between text-slate-550 dark:text-slate-450 border-t border-dashed border-slate-250 dark:border-slate-750 pt-2">
            <span class="flex items-center gap-1">
              Withholding Tax (10%)
              <i class="mdi mdi-information-outline text-[11px] cursor-help text-slate-400" title="10% flat tax on amounts exceeding ₱10,000 gross."></i>
            </span>
            <span class="font-bold text-red-500">- ₱{{ formatCurrency(taxDeduction) }}</span>
          </div>

          <!-- Net Payout -->
          <div class="bg-teal-500/4 dark:bg-teal-500/8 border border-teal-500/10 rounded-lg p-2.5 mt-2.5 flex items-center justify-between">
            <span class="text-[10px] font-extrabold uppercase text-teal-700 dark:text-teal-400 tracking-wider">Estimated Net Payout</span>
            <span class="text-base font-black text-teal-600 dark:text-teal-400">₱{{ formatCurrency(netAmount) }}</span>
          </div>
        </div>
      </div>

      <!-- Action Button -->
      <button
        @click="submitConversion"
        class="w-full py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-xs font-bold transition-all duration-200 flex items-center justify-center gap-1.5 shadow-sm border border-teal-650 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
        :disabled="form.creditsToConvert <= 0 || isActionLoading || activePeriod.status !== 'Open'"
      >
        <span v-if="isActionLoading">
          <i class="mdi mdi-loading mdi-spin text-sm"></i> Submitting...
        </span>
        <span v-else class="flex items-center gap-1.5">
          <i class="mdi mdi-send"></i> Submit Conversion Request
        </span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";

const props = defineProps({
  form: {
    type: Object,
    required: true
  },
  employeeProfile: {
    type: Object,
    required: true
  },
  allEmployees: {
    type: Array,
    required: true
  },
  activePeriod: {
    type: Object,
    required: true
  },
  isAdminMode: {
    type: Boolean,
    default: false
  },
  isActionLoading: {
    type: Boolean,
    default: false
  },
  convertibleLimit: {
    type: Number,
    required: true
  },
  grossAmount: {
    type: Number,
    required: true
  },
  taxDeduction: {
    type: Number,
    required: true
  },
  netAmount: {
    type: Number,
    required: true
  },
  remainingBalance: {
    type: Number,
    required: true
  },
  availableBalance: {
    type: Number,
    required: true
  },
  convertibleLeaveTypes: {
    type: Array,
    required: true
  }
});

const emit = defineEmits(["submit", "employeeChange"]);

// Format employees as option objects for CSelect
const employeeOptions = computed(() => {
  return props.allEmployees.map(emp => ({
    value: emp.empid,
    label: `${emp.fullname} (${emp.empid})`
  }));
});

function handleEmployeeChange(val) {
  emit("employeeChange", val);
}

function submitConversion() {
  emit("submit");
}

function formatCurrency(val) {
  if (val === undefined || isNaN(val)) return "0.00";
  return parseFloat(val).toLocaleString(undefined, {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
}

function getLeaveCardClass(lt, isSelected) {
  if (!isSelected) {
    return 'border-slate-200 dark:border-slate-700 hover:border-slate-350 dark:hover:border-slate-650 bg-slate-50/50 dark:bg-slate-900/10';
  }
  switch (lt.color) {
    case 'teal':
      return 'border-teal-500 bg-teal-500/4 dark:bg-teal-500/8';
    case 'indigo':
      return 'border-indigo-500 bg-indigo-500/4 dark:bg-indigo-500/8';
    case 'amber':
      return 'border-amber-500 bg-amber-500/4 dark:bg-amber-500/8';
    case 'rose':
      return 'border-rose-500 bg-rose-500/4 dark:bg-rose-500/8';
    case 'pink':
      return 'border-pink-500 bg-pink-500/4 dark:bg-pink-500/8';
    default:
      return 'border-teal-500 bg-teal-500/4 dark:bg-teal-500/8';
  }
}

function getLeaveIconClass(lt, isSelected) {
  if (!isSelected) {
    return 'text-slate-400 dark:text-slate-500';
  }
  switch (lt.color) {
    case 'teal':
      return 'text-teal-600 dark:text-teal-400';
    case 'indigo':
      return 'text-indigo-600 dark:text-indigo-400';
    case 'amber':
      return 'text-amber-600 dark:text-amber-400';
    case 'rose':
      return 'text-rose-600 dark:text-rose-455';
    case 'pink':
      return 'text-pink-600 dark:text-pink-400';
    default:
      return 'text-teal-600 dark:text-teal-400';
  }
}
</script>
