<template>
  <HeaderBanner
    portal="timekeeping"
    :breadcrumbs="[
      { label: 'Timekeeping' },
      { label: 'Reports', link: '/timekeeping/timesheet-reports' },
      { label: 'Timesheet Details' }
    ]"
    title="Timesheet Details"
    description="View and manage detailed records of employee working hours, attendance, and time entries."
    icon-class="mdi-calendar-clock"
  >
    <template #actions>
      <div class="flex flex-wrap items-center gap-3 no-print">
        <!-- Current Period Badge Card -->
        <div v-if="period?.period_start && period?.period_end" class="inline-flex items-center gap-2.5 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-md border border-white/20 shadow-sm">
          <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center text-white shrink-0">
            <i class="mdi mdi-calendar-range text-base"></i>
          </div>
          <div class="text-left">
            <span class="block text-[9px] font-black uppercase tracking-widest text-blue-200 leading-none">Current Cutoff Period</span>
            <span class="block text-xs font-bold text-white font-mono mt-1">
              {{ formattedPeriodStart }} – {{ formattedPeriodEnd }}
            </span>
          </div>
        </div>

        <!-- Back to Reports button -->
        <router-link
          to="/timekeeping/timesheet-reports"
          class="px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold flex items-center gap-1.5 backdrop-blur-sm transition-all cursor-pointer"
        >
          <i class="mdi mdi-arrow-left"></i>
          <span>Reports</span>
        </router-link>
      </div>
    </template>
  </HeaderBanner>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import HeaderBanner from '@/src/components/HeaderBanner.vue';

const props = defineProps<{
  period?: Record<string, any>;
}>();

const formatDate = (val: string) => {
  if (!val) return '';
  try {
    const d = new Date(`${val}T00:00:00`);
    if (isNaN(d.getTime())) return val;
    return new Intl.DateTimeFormat('en-US', { month: 'short', day: 'numeric', year: 'numeric' }).format(d);
  } catch {
    return val;
  }
};

const formattedPeriodStart = computed(() => formatDate(props.period?.period_start));
const formattedPeriodEnd = computed(() => formatDate(props.period?.period_end));
</script>

<style scoped></style>
