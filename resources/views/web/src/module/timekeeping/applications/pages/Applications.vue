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
    <!-- Render Spinner while loading -->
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
            <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeper's Access</span>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Timekeeping Applications</span>
          </li>
        </ol>
      </nav>

      <!-- Hero Banner -->
      <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-linear-to-r from-teal-700 via-teal-800 to-slate-800 p-6 md:p-8 shadow-sm">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div class="flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
              <i class="mdi mdi-file-document-edit-outline text-3xl text-white"></i>
            </div>
            <div>
              <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Timekeeping Applications</h1>
              <p class="mt-1 text-sm text-teal-50/90 max-w-2xl">
                Submit, track, and manage employee timekeeping requests. Process change shift schedules, overtime claims, leave applications, log sheet adjustments, and official business trips.
              </p>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Grid of Applications Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
      <div 
        v-for="(app, index) in tkapplication" 
        :key="index" 
        class="group relative bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between"
        :class="app.glowClass"
      >
        <div>
          <!-- Icon & Accent Badge -->
          <div class="flex items-start justify-between mb-4">
            <div 
              class="w-12 h-12 rounded-xl flex items-center justify-center transition-all duration-300"
              :class="app.iconBg"
            >
              <i :class="[app.icon, app.colorClass]" style="font-size: 26px;"></i>
            </div>
            <span 
              class="px-2.5 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-widest"
              :class="[app.bgClass, app.colorClass]"
            >
              {{ app.accent }}
            </span>
          </div>

          <!-- Application Name & Description -->
          <h3 class="text-sm font-extrabold text-slate-800 dark:text-white group-hover:text-teal-650 dark:group-hover:text-teal-450 transition-colors duration-200 mb-2">
            {{ app.name }}
          </h3>
          <p class="text-xs text-slate-450 dark:text-slate-400 leading-relaxed mb-6">
            {{ app.description }}
          </p>
        </div>

        <!-- Action Button / Link -->
        <div class="mt-auto">
          <router-link 
            :to="app.path"
            class="w-full py-2.5 px-4 bg-slate-50 hover:bg-teal-600 dark:bg-slate-900/50 dark:hover:bg-teal-600 text-slate-650 hover:text-white dark:text-slate-300 dark:hover:text-white rounded-xl text-xs font-bold transition-all duration-205 flex items-center justify-center gap-1.5 border border-slate-100 dark:border-slate-800 hover:border-teal-600 dark:hover:border-teal-600 shadow-sm cursor-pointer"
          >
            <span>View Application</span>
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

const tkapplication = [
  { 
    name: "Change Shift", 
    icon: "mdi mdi-account-edit-outline", 
    path: "/timekeeping/applications/change-shift",
    description: "Submit or manage requests to change regular shift schedules, update core hours, or swap shifts.",
    accent: "Shift",
    colorClass: "text-teal-600 dark:text-teal-400",
    bgClass: "bg-teal-500/10 dark:bg-teal-500/20",
    iconBg: "bg-teal-50 dark:bg-teal-950/40 border border-teal-100 dark:border-teal-900/30",
    glowClass: "hover:border-teal-500/50 dark:hover:border-teal-500/30 hover:shadow-teal-500/5"
  },
  { 
    name: "Log Sheet", 
    icon: "mdi mdi-clipboard-edit-outline", 
    path: "/timekeeping/applications/logsheet",
    description: "Correct missing punch records, log manual time entries, or adjust attendance records.",
    accent: "Logs",
    colorClass: "text-indigo-600 dark:text-indigo-400",
    bgClass: "bg-indigo-500/10 dark:bg-indigo-500/20",
    iconBg: "bg-indigo-50 dark:bg-indigo-950/40 border border-indigo-100 dark:border-indigo-900/30",
    glowClass: "hover:border-indigo-500/50 dark:hover:border-indigo-500/30 hover:shadow-indigo-500/5"
  },
  { 
    name: "Overtime", 
    icon: "mdi mdi-clock-edit-outline", 
    path: "/timekeeping/applications/overtime",
    description: "Apply for overtime hours, request approvals for post-shift work, and audit OT durations.",
    accent: "Overtime",
    colorClass: "text-purple-650 dark:text-purple-400",
    bgClass: "bg-purple-500/10 dark:bg-purple-500/20",
    iconBg: "bg-purple-50 dark:bg-purple-950/40 border border-purple-100 dark:border-purple-900/30",
    glowClass: "hover:border-purple-500/50 dark:hover:border-purple-500/30 hover:shadow-purple-500/5"
  },
  { 
    name: "Official Business Trip", 
    icon: "mdi mdi-airplane-clock", 
    path: "/timekeeping/applications/official-business-trip",
    description: "File travel requests, log work performed outside office premises, or register off-site duty assignments.",
    accent: "Travel",
    colorClass: "text-sky-600 dark:text-sky-400",
    bgClass: "bg-sky-500/10 dark:bg-sky-500/20",
    iconBg: "bg-sky-50 dark:bg-sky-950/40 border border-sky-100 dark:border-sky-900/30",
    glowClass: "hover:border-sky-500/50 dark:hover:border-sky-500/30 hover:shadow-sky-500/5"
  },
  { 
    name: "Leaves", 
    icon: "mdi mdi-calendar-remove-outline", 
    path: "/timekeeping/applications/leaves",
    description: "Apply for annual, sick, or emergency leave, upload supporting files, and check leave balance summaries.",
    accent: "Leaves",
    colorClass: "text-rose-600 dark:text-rose-400",
    bgClass: "bg-rose-500/10 dark:bg-rose-500/20",
    iconBg: "bg-rose-50 dark:bg-rose-950/40 border border-rose-100 dark:border-rose-900/30",
    glowClass: "hover:border-rose-500/50 dark:hover:border-rose-500/30 hover:shadow-rose-500/5"
  },
  { 
    name: "Cancelled Applications", 
    icon: "mdi mdi-timer-cancel-outline", 
    path: "/timekeeping/applications/cancelled-applications",
    description: "Review cancelled requests, check withdrawal approvals, or cancel active pending applications.",
    accent: "Cancelled",
    colorClass: "text-amber-650 dark:text-amber-400",
    bgClass: "bg-amber-550/10 dark:bg-amber-550/20",
    iconBg: "bg-amber-50 dark:bg-amber-950/40 border border-amber-100 dark:border-amber-900/30",
    glowClass: "hover:border-amber-500/50 dark:hover:border-amber-500/30 hover:shadow-amber-500/5"
  },
  { 
    name: "Duty Roster", 
    icon: "mdi mdi-table-clock", 
    path: "/timekeeping/applications/duty-roster",
    description: "View calendar schedule assignments, configure team shift rotations, or check roster summaries.",
    accent: "Roster",
    colorClass: "text-emerald-600 dark:text-emerald-400",
    bgClass: "bg-emerald-500/10 dark:bg-emerald-500/20",
    iconBg: "bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-100 dark:border-emerald-900/30",
    glowClass: "hover:border-emerald-500/50 dark:hover:border-emerald-500/30 hover:shadow-emerald-500/5"
  }
];
</script>