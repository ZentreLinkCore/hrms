<template>
  <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 space-y-6">
    <!-- Standard Loading Overlay -->
    <LoadingState :is-visible="isLoading" message="Loading leave conversion settings..." />

    <!-- Breadcrumb and Hero Banner -->
    <header class="space-y-6">
      <nav aria-label="Breadcrumb">
        <ol class="flex items-center gap-2 text-xs md:text-sm">
          <li>
            <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-blue-600 transition-colors">
              <i class="mdi mdi-home text-base"></i>
            </a>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-400 dark:text-slate-500 uppercase font-bold tracking-wider text-[10px]">Timekeeper's Access</span>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Leave Conversion</span>
          </li>
        </ol>
      </nav>

      <!-- Timekeeping Blue Hero Banner -->
      <div class="relative overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 bg-linear-to-r from-blue-700 via-blue-800 to-slate-800 p-6 shadow-sm">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.08%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div class="flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
              <i class="mdi mdi-swap-horizontal-bold text-3xl text-white"></i>
            </div>
            <div>
              <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">Leave Conversion Settings</h1>
              <p class="mt-1 text-xs md:text-sm text-blue-100/90 max-w-2xl leading-normal">
                Configure leave encashment policy rules, periodic conversion eligibility, final pay encashment rules, balance deduction policies, and multipliers.
              </p>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Settings Component Rendering -->
    <LeaveTypeConfig
      :leaveTypes="leaveTypesList"
      :auditLogs="leaveTypeAuditLogs"
      :class="{ 'pointer-events-none': isLoading }"
      @configChanged="handleConfigChange"
    />
  </div>
</template>

<script setup>
import { useLeaveConversion } from '../composables/useLeaveConversion';
import LoadingState from '@/src/components/LoadingState.vue';
import LeaveTypeConfig from '../components/LeaveTypeConfig.vue';

const {
  isLoading,
  leaveTypesList,
  leaveTypeAuditLogs,
  updateLeaveTypeConfig
} = useLeaveConversion();

function handleConfigChange({ id, field, value }) {
  updateLeaveTypeConfig(id, field, value);
}
</script>