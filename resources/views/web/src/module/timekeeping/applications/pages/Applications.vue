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

    <HeaderBanner
      portal="timekeeping"
      :breadcrumbs="[
        { label: 'Timekeeper\'s Access' },
        { label: 'Timekeeping Applications' }
      ]"
      title="Timekeeping Applications"
      description="Submit, track, and manage employee timekeeping requests. Process change shift schedules, overtime claims, leave applications, log sheet adjustments, and official business trips."
      icon-class="mdi-file-document-edit-outline"
    />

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
import HeaderBanner from '@/src/components/HeaderBanner.vue';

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