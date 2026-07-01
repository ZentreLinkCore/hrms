<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';

const props = defineProps({
  pendingApprovals: { type: Number, default: 0 }
});

const router = useRouter();

const actions = [
  { id: 1, title: 'Run Payroll', description: 'Process current period', icon: 'play', color: 'cyan', primary: true, path: '/payroll/run' },
  { id: 2, title: 'Generate Payslips', description: 'Create employee payslips', icon: 'document', color: 'blue', path: '/payroll/payslips' },
  { id: 3, title: 'Review Approvals', description: 'Pending items', icon: 'clipboard', color: 'amber', path: '/payroll/dashboard', query: { section: 'approvals' }, badge: true },
  { id: 4, title: 'Export Register', description: 'Download payroll report', icon: 'download', color: 'slate', path: '/payroll/reports' }
];

function navigate(action) {
  if (action.query) router.push({ path: action.path, query: action.query });
  else if (action.path) router.push(action.path);
}
</script>

<template>
  <div class="card h-full flex flex-col">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Quick Actions</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Common payroll tasks at your fingertips</p>
    </div>

    <div class="p-4 md:p-6 flex-1">
      <div class="grid grid-cols-1 gap-3">
        <button
          v-for="action in actions"
          :key="action.id"
          @click="navigate(action)"
          :class="[
            'relative flex items-center gap-4 p-4 rounded-xl text-left transition-all duration-200 border group',
            action.primary
              ? 'bg-gradient-to-r from-cyan-600 to-cyan-500 border-cyan-500 text-white shadow-sm hover:shadow-md hover:from-cyan-700 hover:to-cyan-600'
              : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:border-cyan-200 dark:hover:border-cyan-600 hover:bg-cyan-50/30 dark:hover:bg-cyan-900/20'
          ]"
        >
          <div
            :class="[
              'flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center transition-transform duration-200 group-hover:scale-110',
              action.primary ? 'bg-white/20' : 'bg-cyan-100 dark:bg-cyan-900/50 text-cyan-600 dark:text-cyan-400'
            ]"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <p :class="['text-sm font-medium', action.primary ? 'text-white' : 'text-slate-900 dark:text-white']">{{ action.title }}</p>
            <p :class="['text-xs mt-0.5', action.primary ? 'text-white/70' : 'text-slate-500 dark:text-slate-400']">{{ action.description }}</p>
          </div>
          <div
            v-if="action.badge && pendingApprovals > 0"
            class="absolute top-3 right-10 w-5 h-5 rounded-full bg-amber-500 text-white text-xs font-semibold flex items-center justify-center"
          >
            {{ pendingApprovals }}
          </div>
          <svg :class="['w-5 h-5 flex-shrink-0 transition-transform group-hover:translate-x-1', action.primary ? 'text-white/70' : 'text-slate-300']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>
