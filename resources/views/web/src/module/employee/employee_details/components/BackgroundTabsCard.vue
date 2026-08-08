<template>
  <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700 overflow-hidden mb-6">
    <!-- Header with Sub-tabs -->
    <div class="px-6 pt-4 pb-0 border-b border-slate-200/60 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800/50">
      <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-3">
        <i class="mdi mdi-school-outline text-amber-500 text-lg"></i>
        Background & Qualifications
      </h3>

      <!-- Tab Buttons -->
      <div class="flex items-center gap-2 overflow-x-auto no-scrollbar border-b border-transparent">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          type="button"
          @click="activeTab = tab.id"
          class="px-4 py-2 text-xs font-semibold rounded-t-xl transition-colors whitespace-nowrap border-b-2 flex items-center gap-1.5"
          :class="activeTab === tab.id ? 'bg-white dark:bg-slate-800 text-amber-600 dark:text-amber-400 border-amber-500 shadow-xs' : 'text-slate-500 dark:text-slate-400 border-transparent hover:text-slate-700 dark:hover:text-slate-300'"
        >
          <i :class="tab.icon"></i>
          <span>{{ tab.label }}</span>
        </button>
      </div>
    </div>

    <!-- Tab Content Panels -->
    <div class="p-6">
      <!-- Search Filter Bar -->
      <div class="flex flex-col sm:flex-row items-center justify-between gap-3 mb-4">
        <div class="relative w-full sm:w-64">
          <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
          <input
            type="text"
            v-model="searchQuery"
            placeholder="Search records..."
            class="w-full pl-9 pr-4 py-1.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-amber-500 text-slate-800 dark:text-slate-200"
          />
        </div>
        <span class="text-xs text-slate-400 font-medium">
          Showing {{ filteredData.length }} records
        </span>
      </div>

      <!-- Educational Background Tab -->
      <div v-if="activeTab === 'education'" class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 font-semibold uppercase">
              <th class="p-3 w-12 text-center">#</th>
              <th class="p-3">Attainment Level</th>
              <th class="p-3">School / Institution</th>
              <th class="p-3">School Year (From - To)</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
            <tr v-for="(row, idx) in filteredData" :key="idx" class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30">
              <td class="p-3 text-center text-slate-400 font-mono">{{ idx + 1 }}</td>
              <td class="p-3 font-semibold text-slate-800 dark:text-slate-200">{{ row.lvl }}</td>
              <td class="p-3 text-slate-600 dark:text-slate-300">{{ row.school }}</td>
              <td class="p-3 font-mono text-slate-500 dark:text-slate-400">{{ row.from }} - {{ row.to }}</td>
            </tr>
            <tr v-if="filteredData.length === 0">
              <td colspan="4" class="p-6 text-center text-slate-400">No educational background records found.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Employment History Tab -->
      <div v-if="activeTab === 'experience'" class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 font-semibold uppercase">
              <th class="p-3 w-12 text-center">#</th>
              <th class="p-3">Company</th>
              <th class="p-3">Position</th>
              <th class="p-3">Year Range</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
            <tr v-for="(row, idx) in filteredData" :key="idx" class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30">
              <td class="p-3 text-center text-slate-400 font-mono">{{ idx + 1 }}</td>
              <td class="p-3 font-semibold text-slate-800 dark:text-slate-200">{{ row.company }}</td>
              <td class="p-3 text-slate-600 dark:text-slate-300">{{ row.position }}</td>
              <td class="p-3 font-mono text-slate-500 dark:text-slate-400">{{ row.from_to }}</td>
            </tr>
            <tr v-if="filteredData.length === 0">
              <td colspan="4" class="p-6 text-center text-slate-400">No employment history records found.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Trainings Taken Tab -->
      <div v-if="activeTab === 'training'" class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 font-semibold uppercase">
              <th class="p-3 w-12 text-center">#</th>
              <th class="p-3">Date</th>
              <th class="p-3">Organization</th>
              <th class="p-3">Description</th>
              <th class="p-3">Location</th>
              <th class="p-3">Facilitator</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
            <tr v-for="(row, idx) in filteredData" :key="idx" class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30">
              <td class="p-3 text-center text-slate-400 font-mono">{{ idx + 1 }}</td>
              <td class="p-3 font-mono text-slate-500 dark:text-slate-400">{{ row.date }}</td>
              <td class="p-3 font-semibold text-slate-800 dark:text-slate-200">{{ row.issueorg }}</td>
              <td class="p-3 text-slate-600 dark:text-slate-300">{{ row.description }}</td>
              <td class="p-3 text-slate-500 dark:text-slate-400">{{ row.location }}</td>
              <td class="p-3 text-slate-500 dark:text-slate-400">{{ row.facilitator }}</td>
            </tr>
            <tr v-if="filteredData.length === 0">
              <td colspan="6" class="p-6 text-center text-slate-400">No training records found.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Exams Taken Tab -->
      <div v-if="activeTab === 'exams'" class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 font-semibold uppercase">
              <th class="p-3 w-12 text-center">#</th>
              <th class="p-3">Date</th>
              <th class="p-3">Organization</th>
              <th class="p-3">Description</th>
              <th class="p-3">Location</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
            <tr v-for="(row, idx) in filteredData" :key="idx" class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30">
              <td class="p-3 text-center text-slate-400 font-mono">{{ idx + 1 }}</td>
              <td class="p-3 font-mono text-slate-500 dark:text-slate-400">{{ row.date }}</td>
              <td class="p-3 font-semibold text-slate-800 dark:text-slate-200">{{ row.issueorg }}</td>
              <td class="p-3 text-slate-600 dark:text-slate-300">{{ row.description }}</td>
              <td class="p-3 text-slate-500 dark:text-slate-400">{{ row.location }}</td>
            </tr>
            <tr v-if="filteredData.length === 0">
              <td colspan="5" class="p-6 text-center text-slate-400">No exam records found.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Awards Tab -->
      <div v-if="activeTab === 'award'" class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 font-semibold uppercase">
              <th class="p-3 w-12 text-center">#</th>
              <th class="p-3">Award Title</th>
              <th class="p-3">Date Awarded</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
            <tr v-for="(row, idx) in filteredData" :key="idx" class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30">
              <td class="p-3 text-center text-slate-400 font-mono">{{ idx + 1 }}</td>
              <td class="p-3 font-semibold text-slate-800 dark:text-slate-200">{{ row.title }}</td>
              <td class="p-3 font-mono text-slate-500 dark:text-slate-400">{{ row.date }}</td>
            </tr>
            <tr v-if="filteredData.length === 0">
              <td colspan="3" class="p-6 text-center text-slate-400">No award records found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import type { BackgroundData } from '../types/employee_details.types';

const props = defineProps<{
  background: BackgroundData;
}>();

const activeTab = ref<'education' | 'experience' | 'training' | 'exams' | 'award'>('education');
const searchQuery = ref('');

const tabs = [
  { id: 'education', label: 'Educational Background', icon: 'mdi mdi-school-outline' },
  { id: 'experience', label: 'Employment History', icon: 'mdi mdi-briefcase-clock-outline' },
  { id: 'training', label: 'Trainings Taken', icon: 'mdi mdi-certificate-outline' },
  { id: 'exams', label: 'Exams Taken', icon: 'mdi mdi-file-document-edit-outline' },
  { id: 'award', label: 'Awards', icon: 'mdi mdi-trophy-outline' },
];

const currentRawData = computed(() => {
  const bg = props.background || {};
  switch (activeTab.value) {
    case 'education':
      return bg.education?.data || [];
    case 'experience':
      return bg.experience?.data || [];
    case 'training':
      return bg.training?.data || [];
    case 'exams':
      return bg.exams?.data || [];
    case 'award':
      return bg.award?.data || [];
    default:
      return [];
  }
});

const filteredData = computed(() => {
  const q = searchQuery.value.trim().toLowerCase();
  if (!q) return currentRawData.value;

  return currentRawData.value.filter((item: any) => {
    return Object.values(item).some((val) => String(val).toLowerCase().includes(q));
  });
});
</script>
