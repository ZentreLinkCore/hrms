<template>
  <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full min-w-[900px] border-collapse text-sm">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
            <th class="pl-6 pr-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Employee</th>
            <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Email</th>
            <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Role</th>
            <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Unit</th>
            <th class="px-4 py-3 text-center text-[10px] font-black text-slate-400 uppercase tracking-wider">Status</th>
            <th class="pl-4 pr-6 py-3 text-right text-[10px] font-black text-slate-400 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
          <tr v-for="row in rows" :key="row.id" class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
            <td class="pl-6 pr-4 py-3 whitespace-nowrap">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-400 to-violet-600 flex items-center justify-center text-white text-[11px] font-black shadow-sm shrink-0">
                  {{ getInitials(row.fullname) }}
                </div>
                <div>
                  <p class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ row.fullname }}</p>
                  <p class="text-[11px] text-slate-400 dark:text-slate-500">{{ row.empid }}</p>
                </div>
              </div>
            </td>
            <td class="px-4 py-3 whitespace-nowrap text-slate-600 dark:text-slate-400">{{ row.email }}</td>
            <td class="px-4 py-3 whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold tracking-wide bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400">
                {{ row.access_type || '—' }}
              </span>
            </td>
            <td class="px-4 py-3 whitespace-nowrap text-slate-600 dark:text-slate-400">{{ row.unit || '—' }}</td>
            <td class="px-4 py-3 text-center whitespace-nowrap">
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest"
                :class="statusBadgeClass(row.status)">
                <span class="w-1.5 h-1.5 rounded-full" :class="statusDotClass(row.status)"></span>
                {{ statusLabel(row.status) }}
              </span>
            </td>
            <td class="pl-4 pr-6 py-3 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-1.5 opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200">
                <button type="button" title="Change Role"
                  class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/60 hover:text-indigo-600 dark:hover:text-indigo-400 border border-slate-200/80 dark:border-slate-700/60 hover:border-indigo-200/80 dark:hover:border-indigo-800/60 transition-all shadow-sm"
                  @click="$emit('change-role', row)">
                  <i class="mdi mdi-shield-account-outline text-sm"></i>
                </button>
                <button type="button" title="Change Status"
                  class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-amber-50 dark:hover:bg-amber-950/60 hover:text-amber-600 dark:hover:text-amber-400 border border-slate-200/80 dark:border-slate-700/60 hover:border-amber-200/80 dark:hover:border-amber-800/60 transition-all shadow-sm"
                  @click="$emit('change-status', row)">
                  <i class="mdi mdi-toggle-switch-outline text-sm"></i>
                </button>
                <button type="button" title="Reset Password"
                  class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:text-rose-600 dark:hover:text-rose-400 border border-slate-200/80 dark:border-slate-700/60 hover:border-rose-200/80 dark:hover:border-rose-800/60 transition-all shadow-sm"
                  @click="$emit('reset-password', row)">
                  <i class="mdi mdi-lock-reset text-sm"></i>
                </button>
              </div>
            </td>
          </tr>

          <tr v-if="!rows?.length">
            <td colspan="6" class="px-6 py-24 text-center">
              <div class="flex flex-col items-center">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-700/80 flex items-center justify-center mb-5 shadow-inner">
                  <i class="mdi mdi-account-off-outline text-4xl text-slate-400 dark:text-slate-500"></i>
                </div>
                <p class="text-base font-black text-slate-700 dark:text-slate-300 tracking-tight">No user accounts found</p>
                <p class="text-sm text-slate-400 dark:text-slate-500 mt-1.5 max-w-xs leading-relaxed">
                  Try adjusting your filters or add a new user to get started.
                </p>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
function getInitials(name) {
  return String(name || '')
    .split(/\s+/)
    .slice(0, 2)
    .map((w) => w[0]?.toUpperCase() ?? '')
    .join('');
}

function statusLabel(status) {
  if (status === 1) return 'Active';
  if (status === 2) return 'Inactive';
  return 'Resigned';
}

function statusBadgeClass(status) {
  if (status === 1) return 'bg-emerald-500/10 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400';
  if (status === 2) return 'bg-slate-500/10 text-slate-600 dark:bg-slate-500/15 dark:text-slate-400';
  return 'bg-rose-500/10 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400';
}

function statusDotClass(status) {
  if (status === 1) return 'bg-emerald-500 animate-pulse';
  if (status === 2) return 'bg-slate-400';
  return 'bg-rose-400';
}

defineProps({
  rows: { type: Array, default: () => [] },
});

defineEmits(['change-role', 'change-status', 'reset-password']);
</script>
