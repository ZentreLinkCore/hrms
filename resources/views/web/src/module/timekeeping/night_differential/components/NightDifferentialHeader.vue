<template>
  <header class="space-y-6">
    <nav aria-label="Breadcrumb" class="no-print">
      <ol class="flex items-center gap-2 text-sm">
        <li>
          <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-blue-600 transition-colors">
            <i class="mdi mdi-home text-base"></i>
          </a>
        </li>
        <li class="text-slate-300 dark:text-slate-650">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeper's Access</span>
        </li>
        <li class="text-slate-300 dark:text-slate-650">/</li>
        <li>
          <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Night Differential</span>
        </li>
      </ol>
    </nav>

    <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-linear-to-r from-blue-700 via-blue-600 to-indigo-600 p-6 md:p-8 shadow-sm">
      <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-40"></div>
      <div class="absolute -right-24 -top-24 w-80 h-80 rounded-full bg-indigo-500/20 blur-3xl pointer-events-none"></div>

      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="flex items-center gap-5">
          <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0 shadow-inner">
            <i class="mdi mdi-weather-night text-3xl text-white"></i>
          </div>
          <div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Night Differential</h1>
            <p class="mt-1 text-xs md:text-sm text-blue-50/90 max-w-2xl leading-relaxed">
              Audit night shift punches (10 PM – 6 AM), override calculated NSD hours, and manage organization-wide night premium policies.
            </p>
          </div>
        </div>

        <div class="flex items-center gap-3 shrink-0 no-print">
          <button
            type="button"
            class="flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider text-white bg-white/15 hover:bg-white/25 border border-white/20 transition-all duration-200 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed"
            :disabled="store.isRecalculating.value"
            @click="store.recalculatePeriod"
          >
            <i v-if="store.isRecalculating.value" class="mdi mdi-loading mdi-spin text-sm"></i>
            <i v-else class="mdi mdi-refresh text-sm"></i>
            <span>{{ store.isRecalculating.value ? 'Recalculating…' : 'Recalculate NSD Period' }}</span>
          </button>
        </div>
      </div>

      <div
        v-if="store.isRecalculating.value"
        class="relative mt-4 flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 border border-white/20 text-blue-50 text-xs font-medium"
      >
        <i class="mdi mdi-loading mdi-spin"></i>
        <span>Recalculating night differential hours for the current payroll period…</span>
      </div>
    </div>
  </header>
</template>

<script setup>
defineProps({
  store: { type: Object, required: true }
});
</script>
