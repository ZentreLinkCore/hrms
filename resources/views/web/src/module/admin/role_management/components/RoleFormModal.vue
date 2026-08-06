<template>
  <Modal :show="show" @update:show="$emit('close')" dialogClass="max-w-lg">
    <form class="flex flex-col w-full max-h-[90vh]" @submit.prevent="$emit('submit')">
      <div class="border-b border-slate-100 dark:border-slate-800/80 px-5 py-4 flex items-center justify-between shrink-0">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-lg bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center shadow-sm">
            <i :class="['mdi', mode === 'create' ? 'mdi-shield-plus-outline' : 'mdi-pencil-outline', 'text-indigo-600 dark:text-indigo-400', 'text-lg']"></i>
          </div>
          <h2 class="text-base font-bold text-slate-900 dark:text-white leading-none">
            {{ mode === 'create' ? 'Create Role' : 'Update Role' }}
          </h2>
        </div>
        <button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border-0"
          @click="$emit('close')" aria-label="Close">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <div class="p-5 md:p-6 overflow-y-auto flex-1 text-left space-y-4">
        <div>
          <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1.5">Role Name</label>
          <input v-model="form.type" type="text" required
            class="w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-sm" />
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-2">Portal Access</label>
          <div class="grid grid-cols-2 gap-2.5">
            <label v-for="col in portalColumns" :key="col.flag"
              class="flex items-center gap-2 px-3 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 cursor-pointer">
              <input v-model="form[col.flag]" type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
              <span class="text-sm text-slate-700 dark:text-slate-200">{{ col.label }}</span>
            </label>
          </div>
        </div>
      </div>

      <div class="border-t border-slate-100 dark:border-slate-800/80 px-5 py-4 flex items-center justify-end gap-2 shrink-0 bg-slate-50/50 dark:bg-slate-900/10">
        <button type="button" class="px-4 py-2 text-sm font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all"
          @click="$emit('close')">
          Cancel
        </button>
        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 text-sm font-bold rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition-all active:scale-95">
          <i class="mdi mdi-content-save-outline"></i>
          {{ mode === 'create' ? 'Save Role' : 'Update Role' }}
        </button>
      </div>
    </form>
  </Modal>
</template>

<script setup>
import Modal from '@/src/components/Modal.vue';

const portalColumns = [
  { flag: 'employees_portal_access', label: 'Employee Portal' },
  { flag: 'manager_portal_access', label: 'Manager Portal' },
  { flag: 'hr_portal_access', label: 'HR Portal' },
  { flag: 'tk_portal_access', label: 'Timekeeping Portal' },
  { flag: 'payroll_portal_access', label: 'Payroll Portal' },
  { flag: 'adm_portal_access', label: 'Admin Portal' },
];

defineProps({
  show: { type: Boolean, default: false },
  mode: { type: String, default: 'create' },
  form: { type: Object, required: true },
});

defineEmits(['close', 'submit']);
</script>
