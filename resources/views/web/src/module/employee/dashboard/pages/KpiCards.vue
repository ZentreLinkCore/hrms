<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6">
    <!-- Card 1: Pending Applications -->
    <article 
      @click="navigateTo('/employee/application-status', 'pending')"
      class="card p-5 md:p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md cursor-pointer group flex flex-col justify-between"
    >
      <div class="flex items-start justify-between">
        <div class="flex-1 min-w-0">
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-400 uppercase tracking-wider mb-1">
            Pending Review
          </p>
          <p class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight leading-none">
            {{ pendingCount }}
          </p>
          <p class="text-xs text-slate-450 dark:text-slate-500 mt-2 font-medium">
            Requests awaiting HR/Manager approval
          </p>
        </div>
        <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
          <i class="mdi mdi-clock-outline text-2xl"></i>
        </div>
      </div>
      <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-750 flex items-center gap-1 text-[11px] font-bold text-indigo-650 dark:text-indigo-400">
        <span>View all pending</span>
        <i class="mdi mdi-chevron-right transition-transform group-hover:translate-x-0.5"></i>
      </div>
    </article>

    <!-- Card 2: Approved Applications -->
    <article 
      @click="navigateTo('/employee/application-status', 'approved')"
      class="card p-5 md:p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md cursor-pointer group flex flex-col justify-between"
    >
      <div class="flex items-start justify-between">
        <div class="flex-1 min-w-0">
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-400 uppercase tracking-wider mb-1">
            Approved Requests
          </p>
          <p class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight leading-none">
            {{ approvedCount }}
          </p>
          <p class="text-xs text-slate-450 dark:text-slate-500 mt-2 font-medium">
            Processed items in current cutoff
          </p>
        </div>
        <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
          <i class="mdi mdi-checkbox-marked-circle-outline text-2xl"></i>
        </div>
      </div>
      <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-750 flex items-center gap-1 text-[11px] font-bold text-indigo-650 dark:text-indigo-400">
        <span>View application status</span>
        <i class="mdi mdi-chevron-right transition-transform group-hover:translate-x-0.5"></i>
      </div>
    </article>

    <!-- Card 3: Active Loan Balance -->
    <article 
      @click="navigateTo('/employee/loans')"
      class="card p-5 md:p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md cursor-pointer group flex flex-col justify-between"
    >
      <div class="flex items-start justify-between">
        <div class="flex-1 min-w-0">
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-400 uppercase tracking-wider mb-1">
            Active Loan Balance
          </p>
          <p class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight leading-none truncate">
            ₱{{ formatNumber(activeLoanBalance) }}
          </p>
          <p class="text-xs text-slate-450 dark:text-slate-500 mt-2 font-medium">
            Total active outstanding balance
          </p>
        </div>
        <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
          <i class="mdi mdi-currency-usd text-2xl"></i>
        </div>
      </div>
      <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-750 flex items-center gap-1 text-[11px] font-bold text-indigo-650 dark:text-indigo-400">
        <span>Manage my loans</span>
        <i class="mdi mdi-chevron-right transition-transform group-hover:translate-x-0.5"></i>
      </div>
    </article>

    <!-- Card 4: Estimated Deduction -->
    <article 
      @click="navigateTo('/employee/loans')"
      class="card p-5 md:p-6 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all hover:shadow-md cursor-pointer group flex flex-col justify-between"
    >
      <div class="flex items-start justify-between">
        <div class="flex-1 min-w-0">
          <p class="text-[10px] font-bold text-slate-450 dark:text-slate-400 uppercase tracking-wider mb-1">
            Est. Monthly Deduction
          </p>
          <p class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tight leading-none truncate">
            ₱{{ formatNumber(monthlyDeduction) }}
          </p>
          <p class="text-xs text-slate-450 dark:text-slate-500 mt-2 font-medium">
            Deducted across payroll cycles
          </p>
        </div>
        <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-rose-500/10 text-rose-600 dark:text-rose-455 flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
          <i class="mdi mdi-calendar-minus text-2xl"></i>
        </div>
      </div>
      <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-750 flex items-center gap-1 text-[11px] font-bold text-indigo-650 dark:text-indigo-400">
        <span>View schedule details</span>
        <i class="mdi mdi-chevron-right transition-transform group-hover:translate-x-0.5"></i>
      </div>
    </article>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router';

const props = defineProps({
  pendingCount: {
    type: Number,
    default: 0
  },
  approvedCount: {
    type: Number,
    default: 0
  },
  activeLoanBalance: {
    type: Number,
    default: 0
  },
  monthlyDeduction: {
    type: Number,
    default: 0
  }
});

const router = useRouter();

const formatNumber = (num) => {
  if (num === undefined || num === null) return '0.00';
  return parseFloat(num).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
};

const navigateTo = (path, statusQuery = null) => {
  if (statusQuery) {
    router.push({ path, query: { status: statusQuery } });
  } else {
    router.push(path);
  }
};
</script>
