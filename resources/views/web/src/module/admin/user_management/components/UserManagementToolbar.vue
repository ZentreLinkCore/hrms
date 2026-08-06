<template>
  <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
    <div class="px-5 py-3 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
      <div class="flex flex-wrap items-center gap-2.5">
        <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-900 rounded-lg px-3 py-2 border border-slate-200 dark:border-slate-700">
          <i class="mdi mdi-shield-account-outline text-slate-400 dark:text-slate-500 text-base"></i>
          <select :value="accessType" class="bg-transparent text-sm font-semibold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
            @change="$emit('update:accessType', $event.target.value)">
            <option value="">All Roles</option>
            <option v-for="opt in accessTypes" :key="opt.id" :value="opt.id">{{ opt.text }}</option>
          </select>
        </div>

        <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-900 rounded-lg px-3 py-2 border border-slate-200 dark:border-slate-700">
          <i class="mdi mdi-toggle-switch-outline text-slate-400 dark:text-slate-500 text-base"></i>
          <select :value="status" class="bg-transparent text-sm font-semibold text-slate-700 dark:text-slate-200 focus:outline-none cursor-pointer"
            @change="$emit('update:status', $event.target.value)">
            <option value="">All Statuses</option>
            <option value="1">Active</option>
            <option value="2">Inactive</option>
            <option value="3">Resigned</option>
          </select>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
        <form @submit.prevent="$emit('search')" class="relative flex-1 sm:w-80 lg:w-96">
          <i class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg pointer-events-none"></i>
          <input :value="search" type="search" placeholder="Search name, employee ID, or email..."
            class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none shadow-sm"
            @input="$emit('update:search', $event.target.value)" />
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  search: { type: String, default: '' },
  accessType: { type: [String, Number], default: '' },
  status: { type: [String, Number], default: '' },
  accessTypes: { type: Array, default: () => [] },
});

defineEmits(['update:search', 'update:accessType', 'update:status', 'search']);
</script>
