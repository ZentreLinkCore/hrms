<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
      <div>
        <h3 class="text-base font-black text-slate-900 dark:text-white uppercase tracking-wider">
          Schedule Policy Settings
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Apply default parameters governing grace periods, minimum break durations, and night differential handling.
        </p>
      </div>
      <div class="hidden sm:flex items-center gap-2 rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-blue-200/50 dark:border-blue-800/40 px-3 py-1.5 text-xs text-blue-700 dark:text-blue-300 font-bold">
        <i class="mdi mdi-shield-check-outline text-base"></i>
        <span>Global Enforcement</span>
      </div>
    </div>

    <form class="p-6 md:p-8 space-y-6" @submit.prevent="store.savePolicy">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">
            Default Rest-Day Shift Template
          </label>
          <CSelect
            v-model="store.policy.defaultRestDayShiftId"
            :options="shiftSelectOptions"
            placeholder="Select Default Rest-Day Shift"
            :searchable="true"
          />
        </div>

        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">
            Grace Period (Minutes)
          </label>
          <input
            v-model.number="store.policy.gracePeriodMinutes"
            type="number"
            min="0"
            placeholder="e.g. 10"
            class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-blue-500 focus:outline-none transition-all"
          />
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">
            Minimum Break Duration (Minutes)
          </label>
          <input
            v-model.number="store.policy.minBreakDuration"
            type="number"
            min="0"
            placeholder="e.g. 60"
            class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-blue-500 focus:outline-none transition-all"
          />
        </div>

        <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 p-4">
          <label class="flex items-center justify-between gap-3 cursor-pointer">
            <span class="text-sm font-bold text-slate-800 dark:text-slate-200">
              Auto-flag Night Shift for NSD
            </span>
            <input
              v-model="store.policy.autoFlagNightShifts"
              type="checkbox"
              class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
            />
          </label>
          <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
            Automatically calculate Night Shift Differential (NSD) hours when publishing rosters for evening or night shift assignments.
          </p>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-5 border-t border-slate-100 dark:border-slate-700/60">
        <button
          type="submit"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 shadow-sm hover:shadow transition-all duration-200 cursor-pointer"
          :disabled="store.isSaving.value"
        >
          <i v-if="store.isSaving.value" class="mdi mdi-loading mdi-spin text-sm"></i>
          <i v-else class="mdi mdi-content-save-outline text-sm"></i>
          <span>{{ store.isSaving.value ? 'Saving…' : 'Save Policy' }}</span>
        </button>
      </div>
    </form>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import CSelect from '@/src/components/select/CSelect.vue';

const props = defineProps({
  store: { type: Object, required: true }
});

const shiftSelectOptions = computed(() => {
  return (props.store.shifts.value || []).map((shift) => ({
    value: shift.id,
    label: `${shift.name} (${shift.code})`,
  }));
});
</script>
