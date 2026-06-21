<style scoped>
/* Custom animations & smooth transitions */
.group:hover .group-hover\:translate-x-1 {
  transform: translateX(4px);
}
.group:hover .group-hover\:scale-110 {
  transform: scale(1.1);
}
</style>

<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6 select-none">
    <!-- Spinner while loading -->
    <Spinner v-if="isLoading" :isVisible="isLoading"/>

    <!-- Breadcrumb and Hero Banner -->
    <header class="space-y-6">
      <nav aria-label="Breadcrumb">
        <ol class="flex items-center gap-2 text-sm">
          <li>
            <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
              <i class="mdi mdi-home text-base"></i>
            </a>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeping</span>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Timesheet Reports</span>
          </li>
        </ol>
      </nav>

      <!-- Hero Banner -->
      <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-gradient-to-r from-teal-700 via-teal-800 to-slate-800 p-6 md:p-8 shadow-sm">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div class="flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
              <i class="mdi mdi-chart-box-multiple-outline text-3xl text-white"></i>
            </div>
            <div>
              <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Timesheet Reports</h1>
              <p class="mt-1 text-sm text-teal-50/90 max-w-2xl">
                Access detailed analytics and summary sheets. Verify regular hours, overtime distributions, night premiums, absences, and tardiness metrics.
              </p>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Grid of Reports Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
      <div 
        v-for="(tsr, index) in tsreport" 
        :key="index" 
        class="group relative bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between"
        :class="tsr.glowClass"
      >
        <div>
          <!-- Icon & Accent Badge -->
          <div class="flex items-start justify-between mb-4">
            <div 
              class="w-12 h-12 rounded-xl flex items-center justify-center transition-all duration-300"
              :class="tsr.iconBg"
            >
              <i :class="[tsr.icon, tsr.colorClass]" style="font-size: 26px;"></i>
            </div>
            <span 
              class="px-2.5 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-widest"
              :class="[tsr.bgClass, tsr.colorClass]"
            >
              {{ tsr.accent }}
            </span>
          </div>

          <!-- Report Name & Description -->
          <h3 class="text-sm font-extrabold text-slate-800 dark:text-white group-hover:text-teal-650 dark:group-hover:text-teal-450 transition-colors duration-200 mb-2">
            {{ tsr.name }}
          </h3>
          <p class="text-xs text-slate-450 dark:text-slate-400 leading-relaxed mb-6">
            {{ tsr.description }}
          </p>
        </div>

        <!-- Action Button / Link -->
        <div class="mt-auto">
          <router-link 
            :to="tsr.path"
            class="w-full py-2.5 px-4 bg-slate-50 hover:bg-teal-600 dark:bg-slate-900/50 dark:hover:bg-teal-600 text-slate-650 hover:text-white dark:text-slate-300 dark:hover:text-white rounded-xl text-xs font-bold transition-all duration-205 flex items-center justify-center gap-1.5 border border-slate-100 dark:border-slate-800 hover:border-teal-600 dark:hover:border-teal-600 shadow-sm cursor-pointer"
          >
            <span>View Report</span>
            <i class="mdi mdi-arrow-right text-xs transition-transform duration-200 group-hover:translate-x-1"></i>
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";

const isLoading = ref(false);

const tsreport = [
  { 
    name: "Timesheet Details", 
    icon: "mdi mdi-file-document-check-outline", 
    path: "/timekeeping/timesheet-reports/timesheet-details",
    description: "Detailed daily logs listing punch-in/out times, roster schedules, adjustments, and shift deviations.",
    accent: "Details",
    colorClass: "text-teal-600 dark:text-teal-400",
    bgClass: "bg-teal-500/10 dark:bg-teal-500/20",
    iconBg: "bg-teal-50 dark:bg-teal-950/40 border border-teal-100 dark:border-teal-900/30",
    glowClass: "hover:border-teal-500/50 dark:hover:border-teal-500/30 hover:shadow-teal-500/5"
  },
  { 
    name: "Timesheet Summary", 
    icon: "mdi mdi-file-sign", 
    path: "/timekeeping/timesheet-reports/timesheet-summary",
    description: "High-level summary of total regular hours, tardiness, undertime, absences, and total overtime parameters.",
    accent: "Summary",
    colorClass: "text-indigo-600 dark:text-indigo-400",
    bgClass: "bg-indigo-500/10 dark:bg-indigo-500/20",
    iconBg: "bg-indigo-50 dark:bg-indigo-950/40 border border-indigo-100 dark:border-indigo-900/30",
    glowClass: "hover:border-indigo-500/50 dark:hover:border-indigo-500/30 hover:shadow-indigo-500/5"
  },
  { 
    name: "Absences", 
    icon: "mdi mdi-account-minus-outline", 
    path: "/timekeeping/timesheet-reports/absences",
    description: "Tracks active absences, missing shift logs, unexcused leaves, and unpaid day totals.",
    accent: "Absences",
    colorClass: "text-rose-600 dark:text-rose-400",
    bgClass: "bg-rose-500/10 dark:bg-rose-500/20",
    iconBg: "bg-rose-50 dark:bg-rose-950/40 border border-rose-100 dark:border-rose-900/30",
    glowClass: "hover:border-rose-500/50 dark:hover:border-rose-500/30 hover:shadow-rose-500/5"
  },
  { 
    name: "Tardiness", 
    icon: "mdi mdi-account-alert-outline", 
    path: "/timekeeping/timesheet-reports/tardiness",
    description: "Logs late clock-ins, total late minutes, and frequency of late arrivals across pay periods.",
    accent: "Tardiness",
    colorClass: "text-amber-650 dark:text-amber-400",
    bgClass: "bg-amber-550/10 dark:bg-amber-550/20",
    iconBg: "bg-amber-50 dark:bg-amber-950/40 border border-amber-100 dark:border-amber-900/30",
    glowClass: "hover:border-amber-500/50 dark:hover:border-amber-500/30 hover:shadow-amber-500/5"
  },
  { 
    name: "Undertime", 
    icon: "mdi mdi-account-clock-outline", 
    path: "/timekeeping/timesheet-reports/undertime",
    description: "Tracks check-out records occurring before shifts end and early leave logs.",
    accent: "Undertime",
    colorClass: "text-orange-600 dark:text-orange-400",
    bgClass: "bg-orange-500/10 dark:bg-orange-500/20",
    iconBg: "bg-orange-50 dark:bg-orange-950/40 border border-orange-100 dark:border-orange-900/30",
    glowClass: "hover:border-orange-500/50 dark:hover:border-orange-500/30 hover:shadow-orange-500/5"
  },
  { 
    name: "Overtime", 
    icon: "mdi mdi-file-clock-outline", 
    path: "/timekeeping/timesheet-reports/overtime",
    description: "Audit breakdown of pre-approved overtime hours, night overtime, and holiday hours.",
    accent: "Overtime",
    colorClass: "text-purple-650 dark:text-purple-400",
    bgClass: "bg-purple-500/10 dark:bg-purple-500/20",
    iconBg: "bg-purple-50 dark:bg-purple-950/40 border border-purple-100 dark:border-purple-900/30",
    glowClass: "hover:border-purple-500/50 dark:hover:border-purple-500/30 hover:shadow-purple-500/5"
  },
  { 
    name: "Night Premium", 
    icon: "mdi mdi-sun-clock-outline", 
    path: "/timekeeping/timesheet-reports/night-premium",
    description: "Monitors shifts falling within late night premium schedules and night differential pay credits.",
    accent: "Premiums",
    colorClass: "text-sky-600 dark:text-sky-400",
    bgClass: "bg-sky-500/10 dark:bg-sky-500/20",
    iconBg: "bg-sky-50 dark:bg-sky-950/40 border border-sky-100 dark:border-sky-900/30",
    glowClass: "hover:border-sky-500/50 dark:hover:border-sky-500/30 hover:shadow-sky-500/5"
  }
];
</script>