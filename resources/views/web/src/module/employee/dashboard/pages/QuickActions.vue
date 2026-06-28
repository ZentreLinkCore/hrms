<template>
  <div class="card bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col h-full overflow-hidden">
    <!-- Header -->
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700/80">
      <h3 class="text-lg font-bold text-slate-900 dark:text-white">Quick Actions</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Common tasks at your fingertips</p>
    </div>

    <!-- Actions List -->
    <div class="p-5 md:p-6 flex-1 flex flex-col gap-3">
      <button 
        v-for="action in actions" 
        :key="action.id"
        @click="navigate(action.path, action.query)"
        class="relative flex items-center justify-between p-4 rounded-xl border border-slate-100 dark:border-slate-750 bg-slate-50/50 dark:bg-slate-900/10 text-left transition-all duration-300 hover:shadow-md hover:border-indigo-100 dark:hover:border-indigo-900/50 hover:bg-indigo-50/10 dark:hover:bg-indigo-950/10 group"
      >
        <div class="flex items-center gap-3.5 min-w-0">
          <!-- Icon -->
          <div 
            :class="[
              'w-10 h-10 rounded-lg flex items-center justify-center transition-transform duration-300 group-hover:scale-110 shrink-0 shadow-sm',
              action.bgColorClass,
              action.textColorClass
            ]"
          >
            <i :class="['mdi', action.icon, 'text-xl']"></i>
          </div>

          <!-- Content -->
          <div class="min-w-0">
            <p class="text-xs font-bold text-slate-805 dark:text-slate-200">
              {{ action.title }}
            </p>
            <p class="text-[10px] font-medium text-slate-400 dark:text-slate-500 mt-0.5 truncate">
              {{ action.description }}
            </p>
          </div>
        </div>

        <!-- Arrow -->
        <i class="mdi mdi-chevron-right text-slate-350 dark:text-slate-650 text-xl transition-transform duration-300 group-hover:translate-x-1 shrink-0"></i>
      </button>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router';

const router = useRouter();

const actions = [
  {
    id: 1,
    title: 'File a Leave',
    description: 'Apply for paid time-off',
    icon: 'mdi-calendar-edit',
    path: '/employee/timekeeping-applications',
    query: { type: 'leave' },
    bgColorClass: 'bg-emerald-500/10 dark:bg-emerald-500/20',
    textColorClass: 'text-emerald-600 dark:text-emerald-400'
  },
  {
    id: 2,
    title: 'File Overtime',
    description: 'Claim extra rendered hours',
    icon: 'mdi-clock-fast',
    path: '/employee/timekeeping-applications',
    query: { type: 'ot' },
    bgColorClass: 'bg-indigo-500/10 dark:bg-indigo-500/20',
    textColorClass: 'text-indigo-600 dark:text-indigo-400'
  },
  {
    id: 3,
    title: 'Request Change Shift',
    description: 'Swap or adjust shift timing',
    icon: 'mdi-swap-horizontal',
    path: '/employee/timekeeping-applications',
    query: { type: 'cs' },
    bgColorClass: 'bg-amber-500/10 dark:bg-amber-500/20',
    textColorClass: 'text-amber-600 dark:text-amber-400'
  },
  {
    id: 4,
    title: 'Apply for a Loan',
    description: 'Submit salary or emergency loan',
    icon: 'mdi-cash-multiple',
    path: '/employee/loans',
    bgColorClass: 'bg-purple-500/10 dark:bg-purple-500/20',
    textColorClass: 'text-purple-600 dark:text-purple-400'
  },
  {
    id: 5,
    title: 'View Payslip',
    description: 'Check breakdown of earnings',
    icon: 'mdi-file-document-outline',
    path: '/employee/payslip',
    bgColorClass: 'bg-teal-500/10 dark:bg-teal-500/20',
    textColorClass: 'text-teal-600 dark:text-teal-400'
  }
];

const navigate = (path, query) => {
  if (query) {
    router.push({ path, query });
  } else {
    router.push(path);
  }
};
</script>
