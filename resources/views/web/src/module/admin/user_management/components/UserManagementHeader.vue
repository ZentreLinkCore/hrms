<template>
  <HeaderBanner portal="admin" :breadcrumbs="[
    { label: 'Admin', link: '/admin/dashboard' },
    { label: 'User & Access Management' },
    { label: 'User Management' }
  ]" title="User Management"
    description="Create user accounts, assign roles, change status, and reset passwords across the system."
    icon-class="mdi-account-multiple-outline">
    <template #actions>
      <button type="button"
        class="flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-indigo-700 shadow-sm"
        @click="$emit('create')">
        <i class="mdi mdi-account-plus-outline"></i>
        Add User
      </button>
    </template>
  </HeaderBanner>

  <div class="grid gap-4 md:grid-cols-3 mt-5">
    <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
      <div class="w-10 h-10 rounded-lg bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center shrink-0">
        <i class="mdi mdi-account-group text-indigo-600 dark:text-indigo-400 text-xl"></i>
      </div>
      <div>
        <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ stats.total }}</p>
        <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1.5">Total Accounts</p>
      </div>
    </div>
    <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
      <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0">
        <i class="mdi mdi-check-circle text-emerald-600 dark:text-emerald-400 text-xl"></i>
      </div>
      <div>
        <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ stats.active }}</p>
        <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1.5">Active</p>
      </div>
    </div>
    <div class="flex items-center gap-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm p-4">
      <div class="w-10 h-10 rounded-lg bg-rose-50 dark:bg-rose-900/40 flex items-center justify-center shrink-0">
        <i class="mdi mdi-close-circle text-rose-600 dark:text-rose-400 text-xl"></i>
      </div>
      <div>
        <p class="text-xl font-black text-slate-900 dark:text-white leading-none">{{ stats.inactive }}</p>
        <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mt-1.5">Inactive / Resigned</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import HeaderBanner from '@/src/components/HeaderBanner.vue';

defineProps({
  stats: { type: Object, required: true },
});

defineEmits(['create']);
</script>
