<template>
  <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full min-w-[900px] border-collapse text-sm">
        <thead>
          <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-200 dark:border-slate-700">
            <th class="pl-6 pr-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-wider">Role</th>
            <th v-for="col in portalColumns" :key="col.flag" class="px-3 py-3 text-center text-[10px] font-black text-slate-400 uppercase tracking-wider">{{ col.label }}</th>
            <th class="px-4 py-3 text-center text-[10px] font-black text-slate-400 uppercase tracking-wider">Accounts</th>
            <th class="pl-4 pr-6 py-3 text-right text-[10px] font-black text-slate-400 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
          <tr v-for="row in rows" :key="row.id" class="group hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
            <td class="pl-6 pr-4 py-3 whitespace-nowrap">
              <div class="flex items-center gap-2">
                <span class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ row.type }}</span>
                <span v-if="row.id === 1" class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wide bg-slate-100 text-slate-500 dark:bg-slate-700 dark:text-slate-400">
                  System
                </span>
              </div>
            </td>
            <td v-for="col in portalColumns" :key="col.flag" class="px-3 py-3 text-center">
              <i v-if="row[col.flag]" class="mdi mdi-check-circle text-emerald-500 text-lg"></i>
              <i v-else class="mdi mdi-minus text-slate-300 dark:text-slate-600 text-lg"></i>
            </td>
            <td class="px-4 py-3 text-center whitespace-nowrap text-slate-600 dark:text-slate-400">{{ row.accounts_count ?? 0 }}</td>
            <td class="pl-4 pr-6 py-3 text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-1.5" :class="row.id === 1 ? 'opacity-30 pointer-events-none' : 'opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200'">
                <button type="button" title="Edit" :disabled="row.id === 1"
                  class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/60 hover:text-indigo-600 dark:hover:text-indigo-400 border border-slate-200/80 dark:border-slate-700/60 hover:border-indigo-200/80 dark:hover:border-indigo-800/60 transition-all shadow-sm"
                  @click="$emit('edit', row)">
                  <i class="mdi mdi-pencil text-sm"></i>
                </button>
                <button type="button" title="Delete" :disabled="row.id === 1"
                  class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 hover:text-rose-600 dark:hover:text-rose-400 border border-slate-200/80 dark:border-slate-700/60 hover:border-rose-200/80 dark:hover:border-rose-800/60 transition-all shadow-sm"
                  @click="$emit('delete', row)">
                  <i class="mdi mdi-trash-can-outline text-sm"></i>
                </button>
              </div>
            </td>
          </tr>

          <tr v-if="!rows?.length">
            <td :colspan="portalColumns.length + 3" class="px-6 py-24 text-center">
              <p class="text-base font-black text-slate-700 dark:text-slate-300 tracking-tight">No roles found</p>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
const portalColumns = [
  { flag: 'employees_portal_access', label: 'Employee' },
  { flag: 'manager_portal_access', label: 'Manager' },
  { flag: 'hr_portal_access', label: 'HR' },
  { flag: 'tk_portal_access', label: 'Timekeeping' },
  { flag: 'payroll_portal_access', label: 'Payroll' },
  { flag: 'adm_portal_access', label: 'Admin' },
];

defineProps({
  rows: { type: Array, default: () => [] },
});

defineEmits(['edit', 'delete']);
</script>
