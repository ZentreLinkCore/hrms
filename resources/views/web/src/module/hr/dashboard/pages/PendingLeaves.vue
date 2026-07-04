<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  leaves: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false }
});

defineEmits(['approve', 'decline', 'view-details']);

const safeLeaves = computed(() => (Array.isArray(props.leaves) ? props.leaves : []));
const displayed = computed(() => safeLeaves.value.filter((l) => l.status === 0).slice(0, 5));
</script>

<template>
  <div class="card flex flex-col h-full overflow-hidden">
    <div class="p-5 md:p-6 border-b border-slate-100 dark:border-slate-700">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Pending Leave Requests</h3>
          <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Applications awaiting HR approval</p>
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
          <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">No pending leave requests</p>
      </div>

      <table v-else class="w-full text-left border-collapse hidden md:table">
        <thead>
          <tr class="bg-slate-50/50 dark:bg-slate-900/20 text-[10px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100 dark:border-slate-800">
            <th class="px-5 py-3.5">Employee</th>
            <th class="px-5 py-3.5">Leave Type</th>
            <th class="px-5 py-3.5">Date / Duration</th>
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
              <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400">
                {{ item.leaveType }}
              </span>
            </td>
            <td class="px-5 py-3.5">
              <p class="text-sm text-slate-700 dark:text-slate-300">{{ item.date }}</p>
              <p class="text-xs text-slate-400 mt-0.5">{{ item.duration }}</p>
            </td>
            <td class="px-5 py-3.5 text-right">
              <div class="flex items-center justify-end gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                <button @click="$emit('decline', item)" class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-rose-600 border border-rose-200 hover:bg-rose-50 transition-colors">Decline</button>
                <button @click="$emit('approve', item)" class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition-colors">Approve</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="!loading && displayed.length > 0" class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
        <article v-for="item in displayed" :key="item.id" class="p-4">
          <p class="text-sm font-medium text-slate-900 dark:text-white">{{ item.employeeName }}</p>
          <p class="text-xs text-slate-500">{{ item.leaveType }} · {{ item.date }}</p>
          <div class="flex gap-2 mt-2">
            <button @click="$emit('approve', item)" class="px-3 py-1 text-[10px] font-bold text-white bg-emerald-600 rounded-lg">Approve</button>
            <button @click="$emit('decline', item)" class="px-3 py-1 text-[10px] font-bold text-rose-600 border border-rose-200 rounded-lg">Decline</button>
          </div>
        </article>
      </div>
    </div>
  </div>
</template>
