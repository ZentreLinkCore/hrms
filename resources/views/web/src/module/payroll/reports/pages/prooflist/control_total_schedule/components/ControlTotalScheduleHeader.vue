<template>
  <HeaderBanner
    portal="payroll"
    :breadcrumbs="[
      { label: 'Payroll' },
      { label: 'Prooflist', link: '/payroll/prooflist' },
      { label: 'Control Total Schedule' }
    ]"
    title="Control Total Schedule Prooflist"
    description="Departmental control totals & statutory variance prooflist schedule for audit reconciliation and fund distribution control."
    icon-class="mdi-calculator-variant-outline"
  >
    <template #actions>
      <div class="flex flex-col items-end gap-2.5">
        <div class="flex items-center gap-2">
          <span
            class="inline-flex items-center gap-1.5 rounded-full bg-cyan-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-cyan-200 backdrop-blur-sm border border-cyan-500/30"
          >
            <i class="mdi mdi-shield-check-outline text-sm"></i>
            Audit Verified
          </span>
          <span
            v-if="periodStatus"
            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-3 py-1 text-[11px] font-black uppercase tracking-[0.2em] text-emerald-300 backdrop-blur-sm border border-emerald-500/30"
          >
            <i class="mdi mdi-clock-check-outline text-sm"></i>
            {{ periodStatus }}
          </span>
        </div>
        <div class="rounded-xl border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs text-slate-100 backdrop-blur-md flex items-center gap-2 shadow-xs">
          <i class="mdi mdi-calendar-range-outline text-cyan-300 text-sm"></i>
          <span class="font-medium text-slate-300">Period:</span>
          <span v-if="periodName" class="font-bold text-white flex items-center gap-1.5">
            <span>{{ periodName }}</span>
            <span v-if="periodCode" class="font-mono text-[11px] font-normal text-cyan-200/80">({{ periodCode }})</span>
          </span>
          <span v-else-if="periodCode" class="font-mono font-bold text-white">{{ periodCode }}</span>
          <span v-else class="font-mono font-bold text-white">—</span>
        </div>
      </div>
    </template>
  </HeaderBanner>
</template>

<script setup lang="ts">
import HeaderBanner from '@/src/components/HeaderBanner.vue';

defineProps<{
  periodCode?: string;
  periodName?: string;
  periodStatus?: string;
}>();
</script>
