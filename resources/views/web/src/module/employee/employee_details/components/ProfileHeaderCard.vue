<template>
  <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700 overflow-hidden mb-6">
    <!-- Portal Accent Header Banner (Employee Portal: Amber / Orange Gradient) -->
    <div class="h-32 sm:h-40 bg-gradient-to-r from-amber-600 via-amber-500 to-orange-500 relative">
      <div class="absolute inset-0 bg-black/10"></div>
    </div>

    <!-- Header Content Body -->
    <div class="px-6 pb-6 pt-0 relative">
      <div class="flex flex-col sm:flex-row items-center sm:items-end justify-between -mt-16 sm:-mt-20 gap-4 mb-4">
        <!-- Profile Avatar with Camera Hover Overlay -->
        <div class="relative group cursor-pointer" @click="$emit('open-profile-image-modal')">
          <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full ring-4 ring-white dark:ring-slate-800 overflow-hidden shadow-lg bg-slate-100 dark:bg-slate-700">
            <img
              :src="profileImageSrc"
              alt="Employee Profile"
              class="w-full h-full object-cover"
            />
          </div>
          <!-- Camera Overlay -->
          <div class="absolute inset-0 rounded-full bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
            <i class="mdi mdi-camera text-2xl"></i>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center justify-center sm:justify-end gap-2 sm:gap-3 w-full sm:w-auto">
          <button
            type="button"
            @click="$emit('open-change-request-modal')"
            class="px-4 py-2 text-sm font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-900/30 hover:bg-amber-100 dark:hover:bg-amber-900/50 border border-amber-200 dark:border-amber-700/50 rounded-xl transition-all flex items-center gap-2 shadow-xs"
          >
            <i class="mdi mdi-pencil-outline text-base"></i>
            <span>Apply Change Request</span>
          </button>

          <button
            type="button"
            @click="$emit('open-history-modal')"
            class="px-4 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 border border-slate-200 dark:border-slate-600 rounded-xl transition-all flex items-center gap-2 shadow-xs"
          >
            <i class="mdi mdi-history text-base"></i>
            <span>Change Request History</span>
          </button>
        </div>
      </div>

      <!-- Employee Identity Summary -->
      <div class="text-center sm:text-left">
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">
          {{ user.fullname || 'Employee Name' }}
        </h1>

        <p class="text-xs sm:text-sm font-bold text-slate-600 dark:text-slate-300 mt-1">
          {{ user.position || 'Position Not Assigned' }} &bull; <span class="text-slate-500 dark:text-slate-400 font-semibold">{{ user.classification || 'Department' }}</span>
        </p>

        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-3.5 gap-y-1.5 mt-2.5 text-xs text-slate-500 dark:text-slate-400 font-medium">
          <!-- Employment Status Badge -->
          <span
            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider shrink-0 shadow-2xs"
            :class="user.status === 1 || user.status_name === 'Active'
              ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800/60'
              : 'bg-rose-50 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 border border-rose-200/80 dark:border-rose-800/60'"
          >
            <span class="w-1.5 h-1.5 rounded-full" :class="user.status === 1 || user.status_name === 'Active' ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'"></span>
            {{ user.status_name || (user.status === 1 ? 'Active' : 'Inactive') }}
          </span>

          <span class="flex items-center gap-1 font-mono text-[11px]">
            <i class="mdi mdi-card-account-details-outline text-amber-600 dark:text-amber-400 text-sm"></i>
            ID: <strong class="text-slate-700 dark:text-slate-300">{{ user.empid || 'N/A' }}</strong>
          </span>
          <span v-if="user.email" class="flex items-center gap-1">
            <i class="mdi mdi-email-outline text-amber-600 dark:text-amber-400 text-sm"></i>
            {{ user.email }}
          </span>
          <span v-if="user.site_info?.name" class="flex items-center gap-1">
            <i class="mdi mdi-map-marker-outline text-amber-600 dark:text-amber-400 text-sm"></i>
            {{ user.site_info.name }}
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { UserProfile } from '../types/employee_details.types';

defineProps<{
  user: UserProfile;
  profileImageSrc: string;
}>();

defineEmits<{
  (e: 'open-profile-image-modal'): void;
  (e: 'open-change-request-modal'): void;
  (e: 'open-history-modal'): void;
}>();
</script>
