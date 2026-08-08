<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-200/60 dark:border-slate-700/80 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
      <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <i class="mdi mdi-briefcase-outline text-amber-500 text-lg"></i>
        Assignment & Location
      </h3>
    </div>

    <div class="p-6 space-y-6">
      <!-- Job Information -->
      <div>
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-4 flex items-center gap-1.5">
          <i class="mdi mdi-account-tie-outline"></i>
          Job Information
        </h4>
        <div class="space-y-3">
          <div v-for="f in jobFields" :key="f.label" class="flex flex-col sm:flex-row sm:items-center justify-between p-3 rounded-xl bg-slate-50/60 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-700/50">
            <span class="text-xs font-medium text-slate-400 dark:text-slate-500 flex items-center gap-1.5">
              <i :class="f.icon + ' text-amber-500 text-sm'"></i>
              {{ f.label }}
            </span>
            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200 mt-0.5 sm:mt-0">
              {{ getFieldValue(user, f.key) }}
            </span>
          </div>
        </div>
      </div>

      <hr class="border-slate-200/60 dark:border-slate-700/60" />

      <!-- Company & Site Location -->
      <div>
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-4 flex items-center gap-1.5">
          <i class="mdi mdi-office-building-outline"></i>
          Company & Site Location
        </h4>
        <div class="space-y-3">
          <div v-for="f in locationFields" :key="f.label" class="flex flex-col sm:flex-row sm:items-center justify-between p-3 rounded-xl bg-slate-50/60 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-700/50">
            <span class="text-xs font-medium text-slate-400 dark:text-slate-500 flex items-center gap-1.5">
              <i :class="f.icon + ' text-amber-500 text-sm'"></i>
              {{ f.label }}
            </span>
            <span class="text-sm font-semibold text-slate-800 dark:text-slate-200 mt-0.5 sm:mt-0">
              {{ getNestedFieldValue(user, f.key) }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { UserProfile } from '../types/employee_details.types';

defineProps<{
  user: UserProfile;
}>();

function getFieldValue(obj: Record<string, any>, key: string): string {
  if (!obj || !key) return 'N/A';
  const val = obj[key];
  if (val === null || val === undefined || val === '') return 'N/A';
  return String(val);
}

function getNestedFieldValue(obj: Record<string, any>, key: string): string {
  if (!obj || !key) return 'N/A';
  const parts = key.split('.');
  let curr: any = obj;
  for (const p of parts) {
    if (!curr || curr[p] === undefined) return 'N/A';
    curr = curr[p];
  }
  return curr ? String(curr) : 'N/A';
}

const jobFields = [
  { key: 'employee_type', icon: 'mdi mdi-badge-account-horizontal-outline', label: 'Employment Status' },
  { key: 'classification', icon: 'mdi mdi-domain', label: 'Classification' },
  { key: 'position', icon: 'mdi mdi-account-star-outline', label: 'Position' },
  { key: 'joblevel', icon: 'mdi mdi-finance', label: 'Job Level' },
  { key: 'head', icon: 'mdi mdi-account-supervisor-outline', label: 'Reporting Manager' },
  { key: 'wshift', icon: 'mdi mdi-clock-outline', label: 'Work Shift' },
  { key: 'laborname', icon: 'mdi mdi-account-group-outline', label: 'Labor Type' },
  { key: 'shifttypename', icon: 'mdi mdi-calendar-clock-outline', label: 'Shift Type' },
  { key: 'hire_date', icon: 'mdi mdi-calendar-check-outline', label: 'Date Hired' },
];

const locationFields = [
  { key: 'site_info.name', icon: 'mdi mdi-office-building', label: 'Company / Facility' },
  { key: 'site_info.regDesc', icon: 'mdi mdi-map-outline', label: 'Region' },
  { key: 'site_info.provDesc', icon: 'mdi mdi-map-marker-radius-outline', label: 'Province' },
  { key: 'site_info.citymunDesc', icon: 'mdi mdi-city-variant-outline', label: 'City / Municipality' },
];
</script>
