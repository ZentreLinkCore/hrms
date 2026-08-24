<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs p-4">
    <!-- Top Row: Employee Selector, Cutoff Period Picker, View Switcher & Actions -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <!-- Left: Employee Selector & Period Navigator -->
      <div class="flex flex-wrap items-center gap-3">
        <!-- Employee Selector Dropdown -->
        <div class="relative w-full sm:w-80" ref="dropdownRef">
          <button
            type="button"
            class="w-full flex items-center justify-between gap-3 px-3.5 py-2 bg-slate-50 dark:bg-slate-900/90 border border-slate-200 dark:border-slate-700 rounded-xl hover:border-red-500/80 dark:hover:border-red-500/80 focus:outline-none focus:ring-4 focus:ring-red-500/10 transition-all text-left shadow-xs cursor-pointer"
            @click="isDropdownOpen = !isDropdownOpen"
          >
            <div class="flex items-center gap-2.5 min-w-0" v-if="selectedEmployee">
              <div
                class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-500 to-rose-600 text-white font-black text-xs flex items-center justify-center shadow-xs overflow-hidden shrink-0"
              >
                <img
                  v-if="hasCustomProfile(selectedEmployee.profile)"
                  class="w-full h-full object-cover"
                  :src="getProfileImage(selectedEmployee.profile)"
                  :alt="selectedEmployee.fullname"
                />
                <span v-else>{{ getInitials(selectedEmployee.fullname) }}</span>
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate leading-tight">
                  {{ selectedEmployee.fullname }}
                </p>
                <p class="text-[10px] font-semibold text-slate-400 dark:text-slate-500 mt-0.5 truncate uppercase tracking-wider font-mono">
                  {{ selectedEmployee.empid }} <span class="font-sans text-slate-300 dark:text-slate-600">•</span> {{ selectedEmployee.position }}
                </p>
              </div>
            </div>

            <div class="flex items-center gap-2 text-slate-400" v-else>
              <i class="mdi mdi-account-search text-base"></i>
              <span class="text-xs font-medium">Select Team Member…</span>
            </div>

            <i
              class="mdi mdi-chevron-down text-slate-400 dark:text-slate-500 text-lg transition-transform duration-200"
              :class="{ 'rotate-180 text-red-600 dark:text-red-400': isDropdownOpen }"
            ></i>
          </button>

          <!-- Dropdown Popover Menu -->
          <transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="transform scale-95 opacity-0 -translate-y-1"
            enter-to-class="transform scale-100 opacity-100 translate-y-0"
            leave-active-class="transition duration-100 ease-in"
            leave-from-class="transform scale-100 opacity-100 translate-y-0"
            leave-to-class="transform scale-95 opacity-0 -translate-y-1"
          >
            <div
              v-show="isDropdownOpen"
              class="absolute left-0 right-0 z-50 mt-2 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-xl overflow-hidden flex flex-col max-h-[380px]"
            >
              <!-- Search bar inside dropdown -->
              <div class="p-3 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/70 dark:bg-slate-900/40 sticky top-0">
                <div class="relative">
                  <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
                  <input
                    :value="searchQuery"
                    type="text"
                    placeholder="Search by name, ID or position…"
                    class="w-full pl-9 pr-8 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10 transition-all shadow-xs"
                    @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
                    @click.stop
                  />
                  <button
                    v-if="searchQuery"
                    type="button"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-sm cursor-pointer"
                    @click.stop="$emit('update:searchQuery', '')"
                  >
                    <i class="mdi mdi-close-circle"></i>
                  </button>
                </div>
              </div>

              <!-- Scrollable Employee Options List -->
              <div class="overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700/50 grow scrollbar-thin">
                <div
                  v-for="item in employees"
                  :key="item.empid"
                  class="flex items-center gap-3 p-3 hover:bg-slate-50 dark:hover:bg-slate-700/40 cursor-pointer transition-colors"
                  :class="{
                    'bg-red-50/70 dark:bg-red-950/20 border-l-4 border-red-500 pl-2': selectedEmployee?.empid === item.empid
                  }"
                  @click="handleSelect(item)"
                >
                  <div
                    class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-500 to-rose-600 text-white font-black text-xs flex items-center justify-center shadow-xs overflow-hidden shrink-0"
                  >
                    <img
                      v-if="hasCustomProfile(item.profile)"
                      class="w-full h-full object-cover"
                      :src="getProfileImage(item.profile)"
                      :alt="item.fullname"
                    />
                    <span v-else>{{ getInitials(item.fullname) }}</span>
                  </div>

                  <div class="min-w-0 flex-1">
                    <p
                      class="text-xs font-bold truncate leading-tight"
                      :class="selectedEmployee?.empid === item.empid ? 'text-red-600 dark:text-red-400' : 'text-slate-800 dark:text-white'"
                    >
                      {{ item.fullname }}
                    </p>
                    <div class="flex items-center gap-1.5 mt-0.5 text-[10px] text-slate-400 dark:text-slate-500 font-semibold uppercase">
                      <span class="tracking-wider font-mono">{{ item.empid }}</span>
                      <span>•</span>
                      <span class="truncate max-w-[120px]">{{ item.position }}</span>
                      <span v-if="item.unit">•</span>
                      <span v-if="item.unit" class="text-red-600/70 dark:text-red-400/70 truncate max-w-[90px]">{{ item.unit }}</span>
                    </div>
                  </div>

                  <i
                    v-if="selectedEmployee?.empid === item.empid"
                    class="mdi mdi-check-circle text-red-500 text-base shrink-0"
                  ></i>
                </div>

                <div
                  v-if="employees.length === 0"
                  class="p-8 text-center text-slate-400 dark:text-slate-500 text-xs font-medium"
                >
                  <i class="mdi mdi-account-search-outline text-2xl block mb-1"></i>
                  No matching team members found
                </div>
              </div>
            </div>
          </transition>
        </div>

        <!-- Cutoff Period Component Picker -->
        <PeriodComponent
          :change_period_flag="period?.check_period_flag ?? false"
          :data="{
            period: period,
            selectedCutoffPeriod: selectedCutoffPeriod,
          }"
          @periodChanged="$emit('period-changed', $event)"
        />
      </div>

      <!-- Right: View Mode Tabs & Advanced Filter Trigger -->
      <div class="flex items-center gap-2.5 flex-wrap sm:flex-nowrap justify-between lg:justify-end">
        <!-- Work Hours vs Applications Tab Switcher -->
        <div class="flex items-center bg-slate-100/90 dark:bg-slate-900/90 border border-slate-200/60 dark:border-slate-700/60 rounded-xl p-1 shrink-0">
          <button
            type="button"
            class="px-3 py-1.5 rounded-lg text-xs font-black transition-all duration-150 flex items-center gap-1.5 cursor-pointer select-none"
            :class="
              activeTab === 1
                ? 'bg-white dark:bg-slate-800 text-red-600 dark:text-red-400 shadow-xs ring-1 ring-slate-200/80 dark:ring-slate-700'
                : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'
            "
            @click="$emit('update:activeTab', 1)"
          >
            <i class="mdi mdi-calendar-text text-sm"></i>
            <span>Timesheet</span>
          </button>

          <button
            type="button"
            class="px-3 py-1.5 rounded-lg text-xs font-black transition-all duration-150 flex items-center gap-1.5 cursor-pointer select-none"
            :class="
              activeTab === 2
                ? 'bg-white dark:bg-slate-800 text-red-600 dark:text-red-400 shadow-xs ring-1 ring-slate-200/80 dark:ring-slate-700'
                : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'
            "
            @click="$emit('update:activeTab', 2)"
          >
            <i class="mdi mdi-clipboard-text-clock-outline text-sm"></i>
            <span>Applications</span>
          </button>
        </div>

        <!-- Advanced Filters Button -->
        <button
          type="button"
          class="px-3.5 py-2 border rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer shadow-xs"
          :class="
            isFilterOpen || hasActiveFilters
              ? 'bg-red-500/10 text-red-600 dark:text-red-400 border-red-500/30'
              : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800'
          "
          @click="isFilterOpen = !isFilterOpen"
        >
          <i class="mdi mdi-filter-cog-outline text-base"></i>
          <span class="hidden sm:inline">Filters</span>
          <span v-if="hasActiveFilters" class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
        </button>

        <!-- Reset Filter Button (Only when filters active) -->
        <button
          v-if="hasActiveFilters"
          type="button"
          class="inline-flex items-center gap-1 px-3 py-2 border border-red-200 dark:border-red-900/40 bg-red-50 dark:bg-red-950/20 text-red-600 dark:text-red-400 text-xs font-bold rounded-xl hover:bg-red-100/80 dark:hover:bg-red-950/40 transition-colors cursor-pointer"
          @click="$emit('reset-filters')"
          title="Reset Active Filters"
        >
          <i class="mdi mdi-restore text-sm"></i>
          <span>Reset</span>
        </button>
      </div>
    </div>

    <!-- Collapsible Filter Panel -->
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform -translate-y-2 opacity-0 max-h-0"
      enter-to-class="transform translate-y-0 opacity-100 max-h-[160px]"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="transform translate-y-0 opacity-100 max-h-[160px]"
      leave-to-class="transform -translate-y-2 opacity-0 max-h-0"
    >
      <div v-show="isFilterOpen" class="pt-3 border-t border-slate-100 dark:border-slate-700/60">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <!-- Unit / Office filter -->
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">
              Unit / Office
            </label>
            <select
              :value="selectedDepartment"
              class="w-full px-3 py-2 text-xs border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10 cursor-pointer transition-all"
              @change="$emit('update:selectedDepartment', ($event.target as HTMLSelectElement).value)"
            >
              <option value="">All Units / Offices</option>
              <option v-for="dept in uniqueDepartments" :key="dept" :value="dept">{{ dept }}</option>
            </select>
          </div>

          <!-- Status filter -->
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">
              Account Status
            </label>
            <select
              :value="selectedStatus"
              class="w-full px-3 py-2 text-xs border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10 cursor-pointer transition-all"
              @change="$emit('update:selectedStatus', ($event.target as HTMLSelectElement).value)"
            >
              <option value="">All Statuses</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>

          <!-- Employment Type filter -->
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-1.5">
              Employment Type
            </label>
            <select
              :value="selectedEmployeeType"
              class="w-full px-3 py-2 text-xs border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:outline-none focus:border-red-500 focus:ring-4 focus:ring-red-500/10 cursor-pointer transition-all"
              @change="$emit('update:selectedEmployeeType', ($event.target as HTMLSelectElement).value)"
            >
              <option value="">All Types</option>
              <option v-for="type in uniqueEmployeeTypes" :key="type" :value="type">{{ type }}</option>
            </select>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { onClickOutside } from '@vueuse/core';
import PeriodComponent from '@/src/components/custom/PeriodComponent.vue';
import { useInitialProfile } from '@/src/composables/useInitialProfile';
import type { EmployeeListItem, TimesheetPeriod } from '../../../types/types.myteam';

defineProps<{
  employees: EmployeeListItem[];
  selectedEmployee?: EmployeeListItem | null;
  searchQuery: string;
  selectedDepartment: string;
  selectedStatus: string;
  selectedEmployeeType: string;
  uniqueDepartments: string[];
  uniqueEmployeeTypes: string[];
  period?: TimesheetPeriod;
  selectedCutoffPeriod: Date[];
  activeTab: number;
  hasActiveFilters: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:searchQuery', val: string): void;
  (e: 'update:selectedDepartment', val: string): void;
  (e: 'update:selectedStatus', val: string): void;
  (e: 'update:selectedEmployeeType', val: string): void;
  (e: 'update:activeTab', val: number): void;
  (e: 'select-employee', item: EmployeeListItem): void;
  (e: 'period-changed', params: Record<string, unknown>): void;
  (e: 'reset-filters'): void;
}>();

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const isDropdownOpen = ref(false);
const dropdownRef = ref<HTMLElement | null>(null);
const isFilterOpen = ref(false);

onClickOutside(dropdownRef, () => {
  isDropdownOpen.value = false;
});

function handleSelect(item: EmployeeListItem) {
  emit('select-employee', item);
  isDropdownOpen.value = false;
}
</script>
