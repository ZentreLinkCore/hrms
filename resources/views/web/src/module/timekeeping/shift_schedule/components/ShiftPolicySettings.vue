<template>
  <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/60">
      <h3 class="text-lg font-bold text-slate-900 dark:text-white">Schedule Policy Settings</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Apply defaults that govern late arrivals, break expectations, and rest-day handling.</p>
    </div>

    <form class="p-6 md:p-8 space-y-6" @submit.prevent="store.savePolicy">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Default Rest-Day Shift</label>
          <select v-model="store.policy.defaultRestDayShiftId" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none">
            <option v-for="shift in store.shifts.value" :key="shift.id" :value="shift.id">{{ shift.name }} ({{ shift.code }})</option>
          </select>
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Grace Period Minutes</label>
          <input v-model.number="store.policy.gracePeriodMinutes" type="number" min="0" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Minimum Break Duration</label>
          <input v-model.number="store.policy.minBreakDuration" type="number" min="0" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
        <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4">
          <label class="flex items-center justify-between gap-3 cursor-pointer">
            <span class="text-sm font-semibold text-slate-700 dark:text-slate-200">Auto-flag night shifts for NSD</span>
            <input v-model="store.policy.autoFlagNightShifts" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
          </label>
          <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Enable automatic NSD flagging for night-shift schedules when publishing rosters.</p>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-700/60">
        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 transition-all" :disabled="store.isSaving.value">
          <i v-if="store.isSaving.value" class="mdi mdi-loading mdi-spin text-sm"></i>
          <i v-else class="mdi mdi-content-save-outline text-sm"></i>
          <span>{{ store.isSaving.value ? 'Saving…' : 'Save Policy' }}</span>
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
defineProps({
  store: { type: Object, required: true }
});
</script>
