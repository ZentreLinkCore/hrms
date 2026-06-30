<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  approvals: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

defineEmits(['view-details', 'approve', 'decline']);

const activeFilter = ref('pending');

const filters = [
  { id: 'pending', label: 'Pending' },
  { id: 'all', label: 'All' }
];

const safeApprovals = computed(() => (Array.isArray(props.approvals) ? props.approvals : []));

const filteredApprovals = computed(() => {
  let list = safeApprovals.value;
  if (activeFilter.value === 'pending') list = list.filter(a => a.status === 0);
  return list.slice(0, 5);
});

const getAppIcon = (type) => {
  const icons = {
    cs: 'mdi-swap-horizontal',
    ot: 'mdi-clock-fast',
    obt: 'mdi-briefcase-outline',
    leave: 'mdi-calendar-check',
    aa: 'mdi-clock-alert-outline'
  };
  return icons[type] || 'mdi-file-document-outline';
};

const getIconBg = (type) => {
  const backgrounds = {
    cs: 'bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400',
    ot: 'bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400',
    obt: 'bg-purple-100 dark:bg-purple-900/50 text-purple-600 dark:text-purple-400',
    leave: 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400',
    aa: 'bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400'
  };
  return backgrounds[type] || 'bg-slate-100 dark:bg-slate-800 text-slate-600';
};

const getStatusText = (status) => {
  const statuses = { 0: 'Pending', 1: 'Approved', 2: 'Declined', 3: 'Cancelled' };
  return statuses[status] || 'Unknown';
};

const getStatusClass = (status) => {
  if (status === 0) return 'bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-400';
  if (status === 1) return 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400';
  if (status === 2) return 'bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-400';
  return 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400';
};
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Pending Approvals</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Team requests waiting for your decision</p>
        </div>

        <div class="flex items-center gap-1 overflow-x-auto pb-1 -mb-1">
          <button
            v-for="filter in filters"
            :key="filter.id"
            @click="activeFilter = filter.id"
            :class="[
              'px-3 py-1.5 text-xs font-medium rounded-full whitespace-nowrap transition-all duration-200',
              activeFilter === filter.id
                ? 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-400'
                : 'bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700'
            ]"
          >
            {{ filter.label }}
          </button>
        </div>
      </div>
    </div>

    <div class="flex-1 overflow-x-auto min-h-[280px]">
      <div v-if="loading" class="p-6 space-y-4">
        <div v-for="i in 3" :key="i" class="animate-pulse flex items-center gap-4 py-3">
          <div class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3.5 w-32 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-3 w-20 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
          <div class="h-6 w-16 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
        </div>
      </div>

      <div v-else-if="filteredApprovals.length === 0" class="flex flex-col items-center justify-center py-16 text-center px-6">
        <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center border border-slate-200 dark:border-slate-700 mb-4">
          <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">No pending approvals</p>
        <p class="text-xs text-slate-400 mt-1">All team requests have been processed</p>
      </div>

      <table v-else class="w-full text-left border-collapse hidden md:table">
        <thead>
          <tr class="bg-slate-50/50 dark:bg-slate-900/20 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider border-b border-slate-100 dark:border-slate-800">
            <th class="px-5 py-3.5">Employee</th>
            <th class="px-5 py-3.5">Request</th>
            <th class="px-5 py-3.5">Date / Duration</th>
            <th class="px-5 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          <tr
            v-for="app in filteredApprovals"
            :key="app.id"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors group"
          >
            <td class="px-5 py-3.5">
              <div class="min-w-0">
                <p class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ app.employee_name }}</p>
                <p class="text-xs text-slate-400 mt-0.5">{{ app.empid }}</p>
              </div>
            </td>
            <td class="px-5 py-3.5">
              <div class="flex items-center gap-3">
                <div :class="['w-9 h-9 rounded-xl flex items-center justify-center shrink-0', getIconBg(app.type)]">
                  <i :class="['mdi', getAppIcon(app.type), 'text-lg']"></i>
                </div>
                <div class="min-w-0">
                  <p class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ app.str_type }}</p>
                  <p class="text-xs text-slate-400 mt-0.5">#{{ app.id }}</p>
                </div>
              </div>
            </td>
            <td class="px-5 py-3.5">
              <p class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ app.date }}</p>
              <p v-if="app.sub_text" class="text-xs text-slate-400 mt-0.5">{{ app.sub_text }}</p>
            </td>
            <td class="px-5 py-3.5">
              <span :class="['inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider', getStatusClass(app.status)]">
                {{ getStatusText(app.status) }}
              </span>
            </td>
            <td class="px-5 py-3.5 text-right">
              <div class="flex items-center justify-end gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                <button
                  v-if="app.status === 0"
                  @click="$emit('approve', app)"
                  class="inline-flex items-center justify-center px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors"
                  title="Approve"
                >
                  Approve
                </button>
                <button
                  v-if="app.status === 0"
                  @click="$emit('decline', app)"
                  class="inline-flex items-center justify-center px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-rose-600 border border-rose-200 dark:border-rose-800 hover:bg-rose-50 dark:hover:bg-rose-900/20 transition-colors"
                  title="Decline"
                >
                  Decline
                </button>
                <button
                  @click="$emit('view-details', app)"
                  class="inline-flex items-center justify-center p-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-500 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 hover:border-indigo-200 dark:hover:border-indigo-800 hover:text-indigo-600 transition-all"
                  title="View Details"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="!loading && filteredApprovals.length > 0" class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
        <article
          v-for="app in filteredApprovals"
          :key="app.id"
          class="p-4"
        >
          <div class="flex items-start gap-3">
            <div :class="['w-10 h-10 rounded-xl flex items-center justify-center shrink-0', getIconBg(app.type)]">
              <i :class="['mdi', getAppIcon(app.type)]"></i>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-slate-900 dark:text-white">{{ app.employee_name }}</p>
              <p class="text-xs text-slate-500">{{ app.str_type }} · {{ app.date }}</p>
              <div v-if="app.status === 0" class="flex gap-2 mt-2">
                <button
                  @click="$emit('approve', app)"
                  class="px-3 py-1 text-[10px] font-bold text-white bg-emerald-600 rounded-lg"
                >
                  Approve
                </button>
                <button
                  @click="$emit('decline', app)"
                  class="px-3 py-1 text-[10px] font-bold text-rose-600 border border-rose-200 rounded-lg"
                >
                  Decline
                </button>
                <button
                  @click="$emit('view-details', app)"
                  class="px-3 py-1 text-[10px] font-bold text-indigo-600 border border-indigo-200 rounded-lg"
                >
                  Details
                </button>
              </div>
            </div>
          </div>
        </article>
      </div>
    </div>

    <div class="p-4 md:px-6 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
      <router-link
        to="/manager/myteam/filing-in-behalf"
        class="w-full py-2 text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors flex items-center justify-center gap-1"
      >
        View All Team Requests
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </router-link>
    </div>
  </div>
</template>
