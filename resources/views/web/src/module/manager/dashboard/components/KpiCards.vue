<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6" aria-label="Manager Key Performance Indicators">
    <article
      v-for="card in kpiCards"
      :key="card.id"
      class="bg-white dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700/80 rounded-2xl p-5 md:p-6 transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 group flex flex-col justify-between cursor-pointer"
      @click="navigateTo(card.path)"
    >
      <div class="flex items-start justify-between gap-3">
        <div class="flex-1 min-w-0">
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">{{ card.title }}</p>
          <p class="text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight truncate font-mono">{{ card.value }}</p>
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 leading-snug truncate" :title="card.subtitle">{{ card.subtitle }}</p>
          
          <div class="flex items-center gap-1.5 mt-2.5">
            <span
              :class="[
                'inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold tracking-tight',
                card.changeType === 'positive'
                  ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400'
                  : card.changeType === 'warning'
                  ? 'bg-amber-100 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400'
                  : card.changeType === 'danger'
                  ? 'bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-400'
                  : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'
              ]"
            >
              {{ card.change }}
            </span>
          </div>
        </div>

        <div
          :class="[
            'shrink-0 w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110 shadow-xs',
            card.color === 'amber' ? 'bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-900/50' : '',
            card.color === 'emerald' ? 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/50' : '',
            card.color === 'red' ? 'bg-red-50 dark:bg-red-950/50 text-red-600 dark:text-red-400 border border-red-100 dark:border-red-900/50' : '',
            card.color === 'slate' ? 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700' : ''
          ]"
        >
          <!-- Clock / Pending Approvals -->
          <svg v-if="card.icon === 'clock'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <!-- Check / Approved -->
          <svg v-else-if="card.icon === 'check'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <!-- Users / Team Present -->
          <svg v-else-if="card.icon === 'users'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <!-- X-Circle / Declined -->
          <svg v-else-if="card.icon === 'x-circle'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
      </div>

      <div class="mt-4 pt-3.5 border-t border-slate-100 dark:border-slate-700/80">
        <div class="flex items-center justify-between text-[11px] font-semibold text-slate-400 dark:text-slate-500 mb-1.5">
          <span>{{ card.progressLabel }}</span>
          <span>{{ card.progress }}%</span>
        </div>
        <div class="h-1.5 bg-slate-100 dark:bg-slate-700/60 rounded-full overflow-hidden">
          <div
            :class="[
              'h-full rounded-full transition-all duration-500',
              card.color === 'amber' ? 'bg-amber-500' : '',
              card.color === 'emerald' ? 'bg-emerald-500' : '',
              card.color === 'red' ? 'bg-red-500' : '',
              card.color === 'slate' ? 'bg-slate-400' : ''
            ]"
            :style="{ width: `${card.progress}%` }"
          />
        </div>
      </div>
    </article>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useRouter } from 'vue-router';

const props = withDefaults(
  defineProps<{
    pendingCount?: number;
    approvedCount?: number;
    declinedCount?: number;
    teamPresent?: number;
    teamSize?: number;
  }>(),
  {
    pendingCount: 0,
    approvedCount: 0,
    declinedCount: 0,
    teamPresent: 0,
    teamSize: 0,
  }
);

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
    subtitle: props.pendingCount > 0 ? 'Applications awaiting your signature' : 'Inbox is all caught up',
    change: props.pendingCount > 0 ? `${props.pendingCount} Action Needed` : 'All Clear',
    changeType: props.pendingCount > 0 ? 'warning' : 'positive',
    progressLabel: 'Share of filings',
    progress: totalApprovals.value > 0
      ? Math.round((props.pendingCount / totalApprovals.value) * 100)
      : 0,
    icon: 'clock',
    color: 'amber',
    path: '/manager/approvers-menu/applications-request',
  },
  {
    id: 'approved',
    title: 'Approved (Period)',
    value: String(props.approvedCount),
    subtitle: 'Processed this cutoff window',
    change: `${approvalRate.value}% Approval Rate`,
    changeType: 'positive',
    progressLabel: 'Approval rate',
    progress: approvalRate.value,
    icon: 'check',
    color: 'emerald',
    path: '/manager/approvers-menu/applications-request',
  },
  {
    id: 'team',
    title: 'Team Present Today',
    value: props.teamSize > 0 ? `${props.teamPresent}/${props.teamSize}` : '0/0',
    subtitle: props.teamSize > 0 ? 'Active team members logged in' : 'No team assigned',
    change: props.teamSize > 0 ? `${attendanceRate.value}% Attendance` : 'No Subordinates',
    changeType: props.teamSize > 0 && attendanceRate.value >= 80 ? 'positive' : 'warning',
    progressLabel: 'Attendance rate',
    progress: attendanceRate.value,
    icon: 'users',
    color: 'red',
    path: '/manager/myteam/attendance',
  },
  {
    id: 'declined',
    title: 'Declined (Period)',
    value: String(props.declinedCount),
    subtitle: 'Rejected with formal remarks',
    change: props.declinedCount > 0 ? `${props.declinedCount} Rejected` : 'None Declined',
    changeType: props.declinedCount > 0 ? 'danger' : 'positive',
    progressLabel: 'Decline rate',
    progress: totalApprovals.value > 0
      ? Math.round((props.declinedCount / totalApprovals.value) * 100)
      : 0,
    icon: 'x-circle',
    color: 'slate',
    path: '/manager/management-reports/resolution',
  }
]);

const navigateTo = (path: string) => {
  router.push(path);
};
</script>
