<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-sm overflow-hidden">
    <!-- Drag to Scroll Container -->
    <div
      ref="tableContainer"
      class="overflow-x-auto cursor-grab active:cursor-grabbing select-none scrollbar-thin"
      @mousedown="startDrag"
    >
      <table class="w-full text-left text-xs border-collapse min-w-[800px]">
        <thead>
          <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-700/80 text-[10px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-wider">
            <th class="py-3.5 px-4 sticky left-0 z-10 bg-slate-50 dark:bg-slate-900">Emp ID</th>
            <th class="py-3.5 px-4">Employee Name</th>
            <th class="py-3.5 px-4">Department / Unit</th>
            <th class="py-3.5 px-4 text-center">Log Date</th>
            <th class="py-3.5 px-4 text-center">Recorded Temperature</th>
            <th class="py-3.5 px-4 text-center">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
          <tr
            v-for="emp in items"
            :key="emp.id || emp.empid"
            class="hover:bg-slate-50/70 dark:hover:bg-slate-700/30 transition-colors group"
          >
            <!-- Emp ID (Sticky) -->
            <td class="py-3.5 px-4 sticky left-0 z-1 bg-white dark:bg-slate-800 group-hover:bg-slate-50/70 dark:group-hover:bg-slate-700/30 whitespace-nowrap">
              <span class="inline-flex items-center gap-1 font-mono text-[11px] font-bold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-700/60 px-2 py-0.5 rounded-md border border-slate-200 dark:border-slate-600">
                {{ emp.empid }}
              </span>
            </td>

            <!-- Employee Avatar + Name -->
            <td class="py-3.5 px-4 whitespace-nowrap">
              <div class="flex items-center gap-2.5">
                <div class="h-8 w-8 rounded-full ring-1 ring-slate-200 dark:ring-slate-700 overflow-hidden shrink-0 bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-xs font-bold text-slate-600 dark:text-slate-300">
                  <img
                    v-if="emp.profile"
                    :src="emp.profile.startsWith('http') || emp.profile.startsWith('/') ? emp.profile : `/assets/images/profile/${emp.profile}`"
                    class="h-full w-full object-cover"
                    alt=""
                  />
                  <span v-else>{{ emp.fullname?.charAt(0) || 'E' }}</span>
                </div>
                <div class="min-w-0">
                  <p class="font-bold text-slate-900 dark:text-white truncate">
                    {{ emp.fullname }}
                  </p>
                </div>
              </div>
            </td>

            <!-- Department / Classification -->
            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300 whitespace-nowrap font-medium">
              <span v-if="emp.unit" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 border border-slate-200/60 dark:border-slate-600">
                {{ emp.unit }}
              </span>
              <span v-else class="text-slate-400">-</span>
            </td>

            <!-- Date -->
            <td class="py-3.5 px-4 text-center font-mono text-xs font-semibold text-slate-600 dark:text-slate-400 whitespace-nowrap">
              {{ emp.date || '-' }}
            </td>

            <!-- Temperature Reading Badge -->
            <td class="py-3.5 px-4 text-center whitespace-nowrap">
              <span
                :class="[
                  'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold font-mono border',
                  parseFloat(String(emp.temp)) >= 37.5
                    ? 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border-rose-200/60 dark:border-rose-800/40'
                    : 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border-emerald-200/60 dark:border-emerald-800/40'
                ]"
              >
                <i :class="parseFloat(String(emp.temp)) >= 37.5 ? 'mdi mdi-thermometer-high text-rose-500' : 'mdi mdi-thermometer-low text-emerald-500'"></i>
                <span>{{ emp.temp || '0.0' }}°C</span>
              </span>
            </td>

            <!-- Status Indicator -->
            <td class="py-3.5 px-4 text-center whitespace-nowrap">
              <span
                v-if="parseFloat(String(emp.temp)) >= 37.5"
                class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-300"
              >
                <i class="mdi mdi-alert-circle text-xs"></i>
                Fever
              </span>
              <span
                v-else
                class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300"
              >
                <i class="mdi mdi-check-circle text-xs"></i>
                Normal
              </span>
            </td>
          </tr>

          <!-- Empty State -->
          <tr v-if="items.length === 0">
            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800">
              <div class="flex flex-col items-center justify-center gap-2">
                <i class="mdi mdi-thermometer-off text-3xl text-slate-300 dark:text-slate-600"></i>
                <span class="font-semibold">No daily temperature logs found matching the filters.</span>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from "vue";
import type { DailyTemperatureItem } from "../types/types.daily_temperature";

defineProps<{
  items: DailyTemperatureItem[];
}>();

const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent) {
  if (!tableContainer.value) return;
  const target = e.target as HTMLElement;
  if (target.closest("select") || target.closest("input") || target.closest("button") || target.closest("a")) return;

  isDragging = true;
  startX = e.pageX - tableContainer.value.offsetLeft;
  scrollLeft = tableContainer.value.scrollLeft;

  const onMouseMove = (moveEvent: MouseEvent) => {
    if (!isDragging || !tableContainer.value) return;
    moveEvent.preventDefault();
    const x = moveEvent.pageX - tableContainer.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainer.value.scrollLeft = scrollLeft - walk;
  };

  const onMouseUp = () => {
    isDragging = false;
    window.removeEventListener("mousemove", onMouseMove);
    window.removeEventListener("mouseup", onMouseUp);
  };

  window.addEventListener("mousemove", onMouseMove);
  window.addEventListener("mouseup", onMouseUp);
}
</script>
