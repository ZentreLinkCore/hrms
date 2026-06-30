<script setup>
import { computed } from 'vue';
import { useRouter } from 'vue-router';

const props = defineProps({
  pendingCount: { type: Number, default: 0 },
  approvedCount: { type: Number, default: 0 },
  declinedCount: { type: Number, default: 0 },
  teamPresent: { type: Number, default: 0 },
  teamSize: { type: Number, default: 0 }
});

const router = useRouter();

const totalApprovals = computed(() =>
  props.pendingCount + props.approvedCount + props.declinedCount
);

const approvalRate = computed(() => {
  if (totalApprovals.value === 0) return 0;
  return Math.round((props.approvedCount / totalApprovals.value) * 100);
});

const attendanceRate = computed(() => {
  if (props.teamSize === 0) return 0;
  return Math.round((props.teamPresent / props.teamSize) * 100);
});

const kpiCards = computed(() => [
  {
    id: 'pending',
    title: 'Pending Approvals',
    value: String(props.pendingCount),
    subtitle: 'Requests awaiting your action',
    change: props.pendingCount > 0 ? 'Action needed' : 'All clear',
    changeType: props.pendingCount > 0 ? 'warning' : 'positive',
    progress: totalApprovals.value > 0
      ? Math.round((props.pendingCount / totalApprovals.value) * 100)
      : 0,
    icon: 'clock',
    color: 'amber',
    path: '/manager/dashboard',
    query: { filter: 'pending' }
  },
  {
    id: 'approved',
    title: 'Approved This Period',
    value: String(props.approvedCount),
    subtitle: 'Team requests you processed',
    change: `${approvalRate.value}% approval rate`,
    changeType: 'positive',
    progress: approvalRate.value,
    icon: 'check',
    color: 'emerald',
    path: '/manager/myteam/attendance'
  },
  {
    id: 'team',
    title: 'Team Present Today',
    value: `${props.teamPresent}/${props.teamSize}`,
    subtitle: 'Checked in for today',
    change: `${attendanceRate.value}% attendance`,
    changeType: attendanceRate.value >= 80 ? 'positive' : 'warning',
    progress: attendanceRate.value,
    icon: 'users',
    color: 'indigo',
    path: '/manager/myteam/attendance'
  },
  {
    id: 'declined',
    title: 'Declined Requests',
    value: String(props.declinedCount),
    subtitle: 'Rejected this cutoff period',
    change: props.declinedCount > 0 ? 'Review reasons' : 'None declined',
    changeType: props.declinedCount > 0 ? 'neutral' : 'positive',
    progress: totalApprovals.value > 0
      ? Math.round((props.declinedCount / totalApprovals.value) * 100)
      : 0,
    icon: 'x-circle',
    color: 'slate',
    path: '/manager/management-reports/resolution-report'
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
      class="card p-5 md:p-6 group cursor-pointer transition-all duration-200 hover:shadow-md hover:-translate-y-0.5"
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
              {{ card.change }}
            </span>
          </div>
        </div>

        <div
          :class="[
            'flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110',
            card.color === 'indigo' ? 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400' : '',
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
          <svg v-else-if="card.icon === 'users'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
          <svg v-else-if="card.icon === 'x-circle'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
      </div>

      <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
        <div class="flex items-center justify-between text-xs text-slate-400 dark:text-slate-500 mb-1.5">
          <span>{{ card.id === 'team' ? 'Attendance rate' : card.id === 'approved' ? 'Approval rate' : 'Share of total' }}</span>
          <span>{{ card.progress }}%</span>
        </div>
        <div class="h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
          <div
            :class="[
              'h-full rounded-full transition-all duration-500',
              card.color === 'indigo' ? 'bg-indigo-500' : '',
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
