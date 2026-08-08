<template>
  <div class="bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 shadow-sm rounded-xl p-5 transition-all duration-200">
    <!-- Header with search & category filters -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          Pending Applications Queue
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Read-only summary of pending employee requests. Click view to act on the owning page.
        </p>
      </div>

      <!-- Controls: Category Dropdown / Tabs + Search -->
      <div class="flex flex-wrap items-center gap-2.5">
        <div class="relative min-w-[140px]">
          <select v-model="selectedCategory"
            class="w-full text-xs rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-750 text-slate-700 dark:text-slate-200 py-1.5 px-2.5 font-medium focus:ring-blue-500 focus:border-blue-500">
            <option value="all">All Categories</option>
            <option value="logsheet">Missed Punch In</option>
            <option value="overtime">Overtime</option>
            <option value="change-shift">Change Shift</option>
            <option value="leaves">Leaves</option>
            <option value="obt">Official Business</option>
          </select>
        </div>

        <div class="relative">
          <input v-model="searchQueryModel" type="text" placeholder="Search applicant / ID…"
            class="w-44 sm:w-52 text-xs rounded-lg border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-750 text-slate-800 dark:text-slate-200 placeholder-slate-400 py-1.5 pl-8 pr-2.5 focus:ring-blue-500 focus:border-blue-500" />
          <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>
      </div>
    </div>

    <!-- Table Container with Mouse Drag-to-Scroll Support -->
    <div ref="scrollContainer"
      class="overflow-x-auto cursor-grab active:cursor-grabbing select-none border border-slate-200/60 dark:border-slate-700/60 rounded-lg"
      @mousedown="startDrag" @mousemove="onMouseMove" @mouseup="stopDrag" @mouseleave="stopDrag">
      
      <table v-if="items.length > 0" class="w-full text-left border-collapse min-w-[700px]">
        <thead>
          <tr class="bg-slate-50 dark:bg-slate-750/70 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider border-b border-slate-200/60 dark:border-slate-700">
            <th class="py-2.5 px-3.5">Document #</th>
            <th class="py-2.5 px-3.5">Category</th>
            <th class="py-2.5 px-3.5">Employee</th>
            <th class="py-2.5 px-3.5">Date & Remarks</th>
            <th class="py-2.5 px-3.5">Filed At</th>
            <th class="py-2.5 px-3.5 text-right">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs">
          <tr v-for="item in items" :key="item.id"
            class="hover:bg-slate-50/80 dark:hover:bg-slate-750/50 transition-colors">
            <!-- Document # -->
            <td class="py-3 px-3.5 whitespace-nowrap">
              <span class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                {{ item.docNumber }}
              </span>
            </td>

            <!-- Category -->
            <td class="py-3 px-3.5 whitespace-nowrap">
              <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold"
                :class="getCategoryBadgeClass(item.category)">
                {{ item.categoryLabel }}
              </span>
            </td>

            <!-- Employee -->
            <td class="py-3 px-3.5">
              <div class="flex items-center gap-2.5">
                <!-- Initials Avatar Fallback -->
                <div v-if="!item.profile"
                  class="w-7 h-7 rounded-full bg-blue-100 dark:bg-blue-900/60 text-blue-700 dark:text-blue-300 font-bold text-[11px] flex items-center justify-center shrink-0 border border-blue-200 dark:border-blue-800">
                  {{ getInitials(item.employeeName) }}
                </div>
                <img v-else :src="item.profile" :alt="item.employeeName" class="w-7 h-7 rounded-full object-cover shrink-0" />

                <div>
                  <span class="font-semibold text-slate-800 dark:text-slate-100 block">{{ item.employeeName }}</span>
                  <span class="text-[10px] text-slate-400 dark:text-slate-500 block truncate max-w-[150px]">
                    {{ item.empId }} · {{ item.position }}
                  </span>
                </div>
              </div>
            </td>

            <!-- Date & Remarks -->
            <td class="py-3 px-3.5 max-w-[220px]">
              <span class="font-medium text-slate-700 dark:text-slate-300 block text-[11px]">{{ item.date }}</span>
              <span class="text-[11px] text-slate-400 dark:text-slate-500 block truncate" :title="item.remarks">
                {{ item.remarks }}
              </span>
            </td>

            <!-- Filed At -->
            <td class="py-3 px-3.5 whitespace-nowrap text-slate-500 dark:text-slate-400 text-[11px]">
              {{ item.filedAt }}
            </td>

            <!-- Action Deep-Link -->
            <td class="py-3 px-3.5 whitespace-nowrap text-right">
              <router-link :to="{ name: item.routeName || 'tk_timesheet_adjustment' }"
                class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400 hover:underline px-2.5 py-1 rounded bg-blue-50 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900/50">
                View Request
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
              </router-link>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Empty State when filtered out -->
      <div v-else class="py-10 text-center">
        <EmptyState title="No pending applications"
          description="All applications in this category have been processed or no matching requests found." />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import type { ApprovalQueueItem } from '../types/types.dashboard';

const props = defineProps<{
  items: ApprovalQueueItem[];
  categoryFilter: string;
  searchQuery: string;
}>();

const emit = defineEmits<{
  (e: 'update:categoryFilter', value: string): void;
  (e: 'update:searchQuery', value: string): void;
}>();

const selectedCategory = computed({
  get: () => props.categoryFilter,
  set: (val: string) => emit('update:categoryFilter', val)
});

const searchQueryModel = computed({
  get: () => props.searchQuery,
  set: (val: string) => emit('update:searchQuery', val)
});

function getInitials(name: string): string {
  if (!name) return 'EMP';
  return name.split(' ').map((n) => n[0]).join('').slice(0, 2).toUpperCase();
}

function getCategoryBadgeClass(category: string): string {
  switch (category) {
    case 'overtime':
      return 'bg-purple-50 text-purple-700 dark:bg-purple-950/50 dark:text-purple-300 border border-purple-200 dark:border-purple-800';
    case 'logsheet':
      return 'bg-blue-50 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300 border border-blue-200 dark:border-blue-800';
    case 'change-shift':
      return 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800';
    case 'leaves':
      return 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300 border border-amber-200 dark:border-amber-800';
    case 'obt':
      return 'bg-sky-50 text-sky-700 dark:bg-sky-950/50 dark:text-sky-300 border border-sky-200 dark:border-sky-800';
    default:
      return 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300';
  }
}

// Mouse Drag-to-Scroll implementation per Decision Playbook
const scrollContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!scrollContainer.value) return;
  isDragging = true;
  startX = e.pageX - scrollContainer.value.offsetLeft;
  scrollLeft = scrollContainer.value.scrollLeft;
}

function onMouseMove(e: MouseEvent) {
  if (!isDragging || !scrollContainer.value) return;
  e.preventDefault();
  const x = e.pageX - scrollContainer.value.offsetLeft;
  const walk = (x - startX) * 1.5;
  scrollContainer.value.scrollLeft = scrollLeft - walk;
}

function stopDrag() {
  isDragging = false;
}
</script>
