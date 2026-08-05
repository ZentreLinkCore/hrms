<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/60">
      <h3 class="text-lg font-bold text-slate-900 dark:text-white">Night Premium Policy</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
        Organization-wide NSD hour range and premium rate multipliers (10 PM – 6 AM window).
      </p>
    </div>

    <form class="p-6 md:p-8 space-y-6" @submit.prevent="store.savePolicy">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Night Hour Start</label>
          <input
            v-model="store.policy.nightStart"
            type="time"
            class="w-full px-4 py-2.5 text-sm bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-800 dark:text-slate-200"
          />
          <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1.5">Default: 22:00 (10:00 PM)</p>
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Night Hour End</label>
          <input
            v-model="store.policy.nightEnd"
            type="time"
            class="w-full px-4 py-2.5 text-sm bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-800 dark:text-slate-200"
          />
          <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1.5">Default: 06:00 (6:00 AM)</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Standard NSD Premium (%)</label>
          <div class="relative">
            <input
              v-model.number="store.policy.standardRate"
              type="number"
              min="0"
              max="100"
              step="0.5"
              class="w-full px-4 py-2.5 pr-10 text-sm bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-800 dark:text-slate-200"
            />
            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-sm">%</span>
          </div>
          <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1.5">e.g. 10% night differential</p>
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Rest / Special Holiday NSD (%)</label>
          <div class="relative">
            <input
              v-model.number="store.policy.restDaySpecialRate"
              type="number"
              min="0"
              max="200"
              step="0.5"
              class="w-full px-4 py-2.5 pr-10 text-sm bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-800 dark:text-slate-200"
            />
            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-sm">%</span>
          </div>
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Regular Holiday NSD (%)</label>
          <div class="relative">
            <input
              v-model.number="store.policy.regularHolidayRate"
              type="number"
              min="0"
              max="200"
              step="0.5"
              class="w-full px-4 py-2.5 pr-10 text-sm bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-800 dark:text-slate-200"
            />
            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-sm">%</span>
          </div>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-700/60">
        <button
          type="submit"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 active:bg-blue-700 shadow-lg shadow-blue-500/25 border border-blue-400/20 transition-all cursor-pointer disabled:opacity-60"
          :disabled="store.isSavingPolicy.value"
        >
          <i v-if="store.isSavingPolicy.value" class="mdi mdi-loading mdi-spin text-sm"></i>
          <i v-else class="mdi mdi-content-save-outline text-sm"></i>
          <span>{{ store.isSavingPolicy.value ? 'Saving…' : 'Save Policy' }}</span>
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
