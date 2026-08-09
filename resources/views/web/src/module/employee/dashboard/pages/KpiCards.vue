<script setup>
import { computed } from 'vue';
import { useRouter } from 'vue-router';

const props = defineProps({
  pendingCount: { type: Number, default: 0 },
  approvedCount: { type: Number, default: 0 },
  declinedCount: { type: Number, default: 0 },
  activeLoanBalance: { type: Number, default: 0 },
  monthlyDeduction: { type: Number, default: 0 }
});

const router = useRouter();

const formatNumber = (num) => {
  if (num === undefined || num === null) return '0.00';
  return parseFloat(num).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
};

const totalApplications = computed(() =>
  props.pendingCount + props.approvedCount + props.declinedCount
);

const approvalRate = computed(() => {
  if (totalApplications.value === 0) return 0;
  return Math.round((props.approvedCount / totalApplications.value) * 100);
});

const kpiCards = computed(() => [
  {
    id: 'pending',
    title: 'Pending Review',
    value: String(props.pendingCount),
    subtitle: 'Awaiting manager approval',
    change: props.pendingCount > 0 ? 'Action needed' : 'All clear',
    changeType: props.pendingCount > 0 ? 'warning' : 'positive',
    progress: totalApplications.value > 0
      ? Math.round((props.pendingCount / totalApplications.value) * 100)
      : 0,
    icon: 'clock',
    color: 'amber',
    path: '/employee/application-status',
    query: { status: 'pending' }
  },
  {
    id: 'approved',
    title: 'Approved Requests',
    value: String(props.approvedCount),
    subtitle: 'Processed this cutoff period',
    change: `${approvalRate.value}% approval rate`,
    changeType: 'positive',
    progress: approvalRate.value,
    icon: 'check',
    color: 'emerald',
    path: '/employee/application-status',
    query: { status: 'approved' }
  },
  {
    id: 'loan',
    title: 'Active Loan Balance',
    value: `₱${formatNumber(props.activeLoanBalance)}`,
    subtitle: 'Total outstanding balance',
    change: props.activeLoanBalance > 0 ? 'Active loan' : 'No active loans',
    changeType: props.activeLoanBalance > 0 ? 'neutral' : 'positive',
    progress: props.activeLoanBalance > 0 ? 65 : 0,
    icon: 'currency',
    color: 'teal',
    path: '/employee/loans'
  },
  {
    id: 'deduction',
    title: 'Est. Monthly Deduction',
    value: `₱${formatNumber(props.monthlyDeduction)}`,
    subtitle: 'Across payroll cycles',
    change: props.monthlyDeduction > 0 ? 'Scheduled' : 'None scheduled',
    changeType: 'neutral',
    progress: props.monthlyDeduction > 0 ? 40 : 0,
    icon: 'calendar-minus',
    color: 'slate',
    path: '/employee/loans'
  }
]);

const navigateTo = (path, query = null) => {
  if (query) router.push({ path, query });
  else router.push(path);
};
</script>

<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">
    <article
      v-for="card in kpiCards"
      :key="card.id"
      class="card p-5 md:p-6 group cursor-pointer border-t-2 border-t-[#CB793A]/50 dark:border-t-[#E2A35A]/40 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-[#CB793A]/15 dark:hover:shadow-black/40 hover:border-[#CB793A]/60 dark:hover:border-[#E2A35A]/50"
      @click="navigateTo(card.path, card.query)"
    >
      <div class="flex items-start justify-between">
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1">{{ card.title }}</p>
          <p class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight truncate">
            {{ card.value }}
          </p>
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">{{ card.subtitle }}</p>
          <div class="flex items-center gap-1.5 mt-2">
            <span
              :class="[
                'inline-flex items-center px-1.5 py-0.5 rounded-md text-xs font-semibold',
                card.changeType === 'positive'
                  ? 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-400'
                  : card.changeType === 'warning'
                    ? 'bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-400'
                    : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400'
              ]"
            >
              <svg
                v-if="card.changeType === 'positive'"
                class="w-3 h-3 mr-0.5"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
              </svg>
              <svg
                v-else-if="card.changeType === 'warning'"
                class="w-3 h-3 mr-0.5"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
              </svg>
              {{ card.change }}
            </span>
          </div>
        </div>

        <div
          :class="[
            'flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110',
            card.color === 'teal' ? 'bg-teal-50 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400' : '',
            card.color === 'emerald' ? 'bg-emerald-50 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400' : '',
            card.color === 'amber' ? 'bg-amber-50 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400' : '',
            card.color === 'slate' ? 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400' : ''
          ]"
        >
          <svg v-if="card.icon === 'clock'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <svg v-else-if="card.icon === 'check'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <svg v-else-if="card.icon === 'currency'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <svg v-else-if="card.icon === 'calendar-minus'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
      </div>

      <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
        <div class="flex items-center justify-between text-xs text-slate-400 dark:text-slate-500 mb-1.5">
          <span>{{ card.id === 'approved' ? 'Approval rate' : 'Share of total' }}</span>
          <span>{{ card.progress }}%</span>
        </div>
        <div class="h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
          <div
            :class="[
              'h-full rounded-full transition-all duration-500',
              card.color === 'teal' ? 'bg-teal-500' : '',
              card.color === 'emerald' ? 'bg-emerald-500' : '',
              card.color === 'amber' ? 'bg-amber-500' : '',
              card.color === 'slate' ? 'bg-slate-400' : ''
            ]"
            :style="{ width: `${card.progress}%` }"
          />
        </div>
      </div>
    </article>
  </div>
</template>
