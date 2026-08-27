<template>
  <div class="space-y-6">
    <!-- Stats Cards Deck -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
      <!-- Monitored Headcount -->
      <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-account-multiple-outline text-xl"></i>
          </div>
          <div class="min-w-0">
            <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Monitored Headcount</p>
            <p class="text-xl font-black text-slate-900 dark:text-white leading-tight mt-0.5">
              {{ store.dashboardStats.value.headcount }}
            </p>
          </div>
        </div>
      </div>

      <!-- Checked-In Rate -->
      <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-percent-outline text-xl"></i>
          </div>
          <div class="min-w-0">
            <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Checked-in Rate</p>
            <p class="text-xl font-black text-slate-900 dark:text-white leading-tight mt-0.5">
              {{ store.dashboardStats.value.checkedInRate }}%
            </p>
          </div>
        </div>
      </div>

      <!-- Present Today -->
      <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
            <i class="mdi mdi-account-check text-xl"></i>
          </div>
          <div class="min-w-0">
            <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Present Today</p>
            <p class="text-xl font-black text-slate-900 dark:text-white leading-tight mt-0.5">
              {{ store.dashboardStats.value.present }}
            </p>
          </div>
        </div>
      </div>

      <!-- Late Today -->
      <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-amber-500/10 dark:bg-amber-500/20 text-amber-600 dark:text-amber-450 flex items-center justify-center shrink-0">
            <i class="mdi mdi-clock-alert-outline text-xl"></i>
          </div>
          <div class="min-w-0">
            <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Late Today</p>
            <p class="text-xl font-black text-slate-900 dark:text-white leading-tight mt-0.5">
              {{ store.dashboardStats.value.late }}
            </p>
          </div>
        </div>
      </div>

      <!-- Absent / Leave -->
      <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm transition-all duration-200 hover:shadow-md">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-rose-500/10 dark:bg-rose-500/20 text-rose-600 dark:text-rose-450 flex items-center justify-center shrink-0">
            <i class="mdi mdi-account-remove-outline text-xl"></i>
          </div>
          <div class="min-w-0">
            <p class="text-[9px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest truncate">Absent / On Leave</p>
            <p class="text-xl font-black text-slate-900 dark:text-white leading-tight mt-0.5">
              {{ store.dashboardStats.value.absent }} <span class="text-xs font-normal text-slate-400">/</span> {{ store.dashboardStats.value.leave }}
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Grid Dashboard Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Today's Exceptions Feed (Col Span 2) -->
      <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden flex flex-col">
        <div class="p-5 border-b border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <i class="mdi mdi-alert-octagram text-xl text-rose-500"></i>
            <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wide">Exceptions Alert Feed</h2>
            <span class="px-2 py-0.5 bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 rounded-full text-[10px] font-black uppercase border border-rose-100 dark:border-rose-900/30">
              {{ store.exceptionsList.value.length }} Pending Alerts
            </span>
          </div>
          <router-link 
            to="/timekeeping/resolution-center"
            class="flex items-center gap-1 text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors cursor-pointer"
          >
            <span>View All</span>
            <i class="mdi mdi-arrow-right"></i>
          </router-link>
        </div>

        <div class="p-5 space-y-4 flex-1">
          <div 
            v-for="alert in store.exceptionsList.value" 
            :key="alert.id" 
            class="flex items-start gap-3.5 p-4 rounded-xl border transition-colors duration-150"
            :class="alert.severity === 'danger' 
              ? 'bg-rose-50/20 dark:bg-rose-950/10 border-rose-200/40 dark:border-rose-900/20' 
              : 'bg-amber-50/20 dark:bg-amber-950/10 border-amber-200/40 dark:border-amber-900/20'"
          >
            <!-- Employee Avatar / Initials via useInitialProfile -->
            <div class="relative shrink-0">
              <div 
                class="w-9 h-9 rounded-xl overflow-hidden shrink-0 flex items-center justify-center font-bold text-xs shadow-xs border"
                :class="alert.severity === 'danger' 
                  ? 'bg-rose-100 dark:bg-rose-900/40 text-rose-600 dark:text-rose-300 border-rose-200/60 dark:border-rose-800/40' 
                  : 'bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-300 border-amber-200/60 dark:border-amber-800/40'"
              >
                <img v-if="hasCustomProfile(alert.profile)" class="w-full h-full object-cover" :src="getProfileImage(alert.profile)" :alt="alert.fullname" />
                <span v-else>{{ getInitials(alert.fullname) }}</span>
              </div>
            </div>

            <div class="min-w-0 flex-1">
              <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-1.5 min-w-0">
                  <h3 class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">
                    {{ alert.fullname }}
                  </h3>
                  <span class="text-[10px] font-mono text-slate-500 dark:text-slate-400">({{ alert.empid }})</span>
                </div>
                <span 
                  class="text-[9px] font-black uppercase px-2 py-0.5 rounded-md shrink-0"
                  :class="alert.severity === 'danger' ? 'bg-rose-100/50 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300' : 'bg-amber-100/50 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300'"
                >
                  {{ alert.issue_type }}
                </span>
              </div>
              <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1 leading-relaxed">
                {{ alert.description }}
              </p>
              <div class="mt-3 flex items-center justify-between">
                <span class="text-[10px] font-mono text-slate-500 dark:text-slate-400">Date: {{ alert.date }}</span>
                <router-link 
                  to="/timekeeping/resolution-center"
                  class="flex items-center gap-1 text-[10px] font-black uppercase tracking-wider text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors cursor-pointer"
                >
                  <span>Open in Resolution Center</span>
                  <i class="mdi mdi-open-in-new text-xs"></i>
                </router-link>
              </div>
            </div>
          </div>

          <EmptyState 
            v-if="store.exceptionsList.value.length === 0" 
            title="All Clear!" 
            description="No biometric clock anomalies detected for today." 
            icon="mdi mdi-check-decagram-outline"
          />
        </div>
      </div>

      <!-- Department Breakdown (Col Span 1) -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-5 flex flex-col">
        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-100 dark:border-slate-700/60">
          <i class="mdi mdi-office-building text-xl text-blue-600 dark:text-blue-400"></i>
          <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wide">Department Attendance</h2>
        </div>

        <div class="space-y-4 flex-1 max-h-85 overflow-y-auto pr-1.5 scrollbar-thin">
          <div v-for="dept in store.departmentBreakdown.value" :key="dept.name" class="space-y-1.5">
            <div class="flex items-center justify-between text-xs font-bold">
              <span class="text-slate-700 dark:text-slate-300">{{ dept.name }}</span>
              <span class="text-slate-900 dark:text-white">
                {{ dept.present }}/{{ dept.total }} 
                <span class="text-[10px] text-slate-500 dark:text-slate-400 font-normal">({{ Math.round((dept.present / dept.total) * 100) }}%)</span>
              </span>
            </div>
            <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-700 overflow-hidden">
              <div 
                class="h-full rounded-full transition-all duration-300 bg-blue-600 bg-linear-to-r from-blue-600 to-indigo-600"
                :style="{ width: `${(dept.present / dept.total) * 100}%` }"
              ></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import EmptyState from "@/src/components/EmptyState.vue";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps({
  store: {
    type: Object,
    required: true
  }
});
</script>
