<template>
  <Modal :show="show" @update:show="$emit('close')" dialogClass="max-w-lg">
    <form class="flex flex-col w-full max-h-[90vh]" @submit.prevent="$emit('submit')">
      <div class="border-b border-slate-100 dark:border-slate-800/80 px-5 py-4 flex items-center justify-between shrink-0">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-lg bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center shadow-sm">
            <i class="mdi mdi-account-plus-outline text-indigo-600 dark:text-indigo-400 text-lg"></i>
          </div>
          <h2 class="text-base font-bold text-slate-900 dark:text-white leading-none">Create User Account</h2>
        </div>
        <button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all border-0"
          @click="$emit('close')" aria-label="Close">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <div class="p-5 md:p-6 overflow-y-auto flex-1 text-left space-y-4">
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1.5">First Name</label>
            <input v-model="form.fname" type="text" required :class="inputClass" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1.5">Last Name</label>
            <input v-model="form.lname" type="text" required :class="inputClass" />
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1.5">Middle Name</label>
          <input v-model="form.mname" type="text" :class="inputClass" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1.5">Email</label>
          <input v-model="form.email" type="email" required :class="inputClass" />
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1.5">Role</label>
          <select v-model="form.access_type_id" required :class="inputClass">
            <option value="" disabled>Select a role</option>
            <option v-for="opt in accessTypes" :key="opt.id" :value="opt.id">{{ opt.text }}</option>
          </select>
        </div>

        <div class="flex items-center gap-2 pt-1">
          <input id="generate_password" v-model="form.generate_password" type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
          <label for="generate_password" class="text-sm text-slate-600 dark:text-slate-300">Auto-generate a temporary password</label>
        </div>
        <div v-if="!form.generate_password">
          <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1.5">Password</label>
          <input v-model="form.password" type="password" minlength="8" :required="!form.generate_password" :class="inputClass" />
        </div>
      </div>

      <div class="border-t border-slate-100 dark:border-slate-800/80 px-5 py-4 flex items-center justify-end gap-2 shrink-0 bg-slate-50/50 dark:bg-slate-900/10">
        <button type="button" class="px-4 py-2 text-sm font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all"
          @click="$emit('close')">
          Cancel
        </button>
        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 text-sm font-bold rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition-all active:scale-95">
          <i class="mdi mdi-content-save-outline"></i>
          Create Account
        </button>
      </div>
    </form>
  </Modal>
</template>

<script setup>
import Modal from '@/src/components/Modal.vue';

defineProps({
  show: { type: Boolean, default: false },
  form: { type: Object, required: true },
  accessTypes: { type: Array, default: () => [] },
});

defineEmits(['close', 'submit']);

const inputClass = 'w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-sm';
</script>
