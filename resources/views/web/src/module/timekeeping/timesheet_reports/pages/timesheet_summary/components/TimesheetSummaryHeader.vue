<template>
  <div class="space-y-4">
    <!-- Breadcrumbs Navigation -->
    <div class="flex items-center gap-2 text-[10px] md:text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">
      <router-link to="/timekeeping/timesheet-reports" class="hover:text-teal-500 transition-colors">
        Timekeeping
      </router-link>
      <i class="mdi mdi-chevron-right text-xs"></i>
      <router-link to="/timekeeping/timesheet-reports" class="hover:text-teal-500 transition-colors">
        Reports
      </router-link>
      <i class="mdi mdi-chevron-right text-xs"></i>
      <span class="text-slate-650 dark:text-slate-300">Timesheet Summary</span>
    </div>

    <!-- Hero Card Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 border border-slate-700/30 p-5 md:p-6 lg:p-7 shadow-lg">
      <!-- Glow background effect -->
      <div class="absolute -right-16 -top-16 w-44 h-44 rounded-full bg-teal-500/10 blur-3xl"></div>
      <div class="absolute -left-16 -bottom-16 w-44 h-44 rounded-full bg-blue-500/10 blur-3xl"></div>

      <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1.5 min-w-0">
          <h2 class="text-xl md:text-2xl font-black text-white uppercase tracking-wider flex items-center gap-2.5">
            <i class="mdi mdi-file-document-multiple-outline text-teal-400"></i>
            <span>Timesheet Summary Report</span>
          </h2>
          <p class="text-xs text-slate-400 max-w-2xl leading-relaxed">
            Consolidated processed metrics including worked hours, overtime, tardiness, leaves, and absents ready for payroll validation and export.
          </p>
        </div>

        <!-- Back to Reports button -->
        <router-link
          to="/timekeeping/timesheet-reports"
          class="px-4 py-2 border border-slate-700 hover:border-slate-600 bg-slate-800/40 hover:bg-slate-800 text-slate-300 hover:text-white rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm shrink-0 self-start md:self-auto cursor-pointer"
        >
          <i class="mdi mdi-arrow-left"></i>
          <span>Timesheet Reports</span>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>
