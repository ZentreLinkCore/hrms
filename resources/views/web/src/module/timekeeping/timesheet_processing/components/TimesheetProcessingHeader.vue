<template>
  <header class="space-y-5">
    <nav aria-label="Breadcrumb">
      <ol class="flex items-center gap-2 text-sm">
        <li>
          <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-blue-600 transition-colors">
            <i class="mdi mdi-home text-base"></i>
          </a>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeping</span>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Processing</span>
        </li>
        <li class="text-slate-300 dark:text-slate-600">/</li>
        <li>
          <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Timesheet Processing</span>
        </li>
      </ol>
    </nav>

    <div class="relative overflow-hidden rounded-3xl border border-blue-200/70 dark:border-slate-700 bg-gradient-to-r from-blue-700 via-indigo-700 to-slate-800 p-6 md:p-8 shadow-sm">
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.22),_transparent_45%)]"></div>
      <div class="relative flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="flex items-start gap-4">
          <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
            <i class="mdi mdi-cog-sync text-3xl text-white"></i>
          </div>
          <div>
            <div class="flex flex-wrap items-center gap-2 mb-2">
              <span class="inline-flex items-center gap-1 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-blue-50">
                <i class="mdi mdi-lightning-bolt-outline text-sm"></i>
                Payroll Ready
              </span>
              <span class="inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.24em] text-blue-100/90">
                <i class="mdi mdi-clock-check-outline text-sm"></i>
                Batch Processing
              </span>
            </div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Timesheet Processing</h1>
            <p class="mt-1 text-sm text-blue-50/90 max-w-2xl">
              Recalculate, review, and lock employee timesheets for the selected cutoff period before payroll finalization.
            </p>
          </div>
        </div>
        <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-blue-50/95 backdrop-blur-sm">
          <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.24em]">
            <i class="mdi mdi-information-outline"></i>
            Processing workflow
          </div>
          <p class="mt-1 text-sm font-semibold">Run a batch, review the roster, then lock the period when ready.</p>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
// Pure presentation component
</script>
