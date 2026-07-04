<script setup>
import { computed } from 'vue';

const props = defineProps({
  items: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

defineEmits(['approve', 'decline']);

const safeItems = computed(() => (Array.isArray(props.items) ? props.items : []));
const displayed = computed(() => safeItems.value.filter((i) => i.status === 0).slice(0, 5));
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Approval Center</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Pending requests across all modules</p>
        </div>
      </div>
    </div>

    <div class="flex-1 overflow-x-auto min-h-[240px]">
      <div v-if="loading" class="p-6 space-y-4">
        <div v-for="i in 3" :key="i" class="animate-pulse flex items-center gap-4 py-3">
          <div class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3.5 w-32 bg-slate-200 dark:bg-slate-700 rounded"></div>
            <div class="h-3 w-20 bg-slate-200 dark:bg-slate-700 rounded"></div>
          </div>
        </div>
      </div>

      <div v-else-if="displayed.length === 0" class="flex flex-col items-center justify-center py-16 text-center px-6">
        <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center border border-slate-200 dark:border-slate-700 mb-4">
          <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">No pending approvals</p>
      </div>

      <table v-else class="w-full text-left border-collapse hidden md:table">
        <thead>
          <tr class="bg-slate-50/50 dark:bg-slate-900/20 text-[10px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100 dark:border-slate-800">
            <th class="px-5 py-3.5">Employee</th>
            <th class="px-5 py-3.5">Request Type</th>
            <th class="px-5 py-3.5">Date / Detail</th>
            <th class="px-5 py-3.5 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          <tr v-for="item in displayed" :key="item.id" class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors group">
            <td class="px-5 py-3.5">
              <p class="text-sm font-medium text-slate-900 dark:text-white">{{ item.employeeName }}</p>
              <p class="text-xs text-slate-400 mt-0.5">{{ item.department }}</p>
            </td>
            <td class="px-5 py-3.5">
              <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-400">
                {{ item.requestType }}
              </span>
            </td>
            <td class="px-5 py-3.5">
              <p class="text-sm text-slate-700 dark:text-slate-300">{{ item.date }}</p>
              <p class="text-xs text-slate-400 mt-0.5">{{ item.detail }}</p>
            </td>
            <td class="px-5 py-3.5 text-right">
              <div class="flex items-center justify-end gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                <button @click="$emit('decline', item)" class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-rose-600 border border-rose-200 hover:bg-rose-50 transition-colors">Reject</button>
                <button @click="$emit('approve', item)" class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors">Approve</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="!loading && displayed.length > 0" class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
        <article v-for="item in displayed" :key="item.id" class="p-4">
          <p class="text-sm font-medium text-slate-900 dark:text-white">{{ item.employeeName }}</p>
          <p class="text-xs text-slate-500">{{ item.requestType }} · {{ item.date }}</p>
          <div class="flex gap-2 mt-2">
            <button @click="$emit('approve', item)" class="px-3 py-1 text-[10px] font-bold text-white bg-emerald-600 rounded-lg">Approve</button>
            <button @click="$emit('decline', item)" class="px-3 py-1 text-[10px] font-bold text-rose-600 border border-rose-200 rounded-lg">Reject</button>
          </div>
        </article>
      </div>
    </div>
  </div>
</template>
