<template>
  <div class="page-content p-4 md:p-6 lg:p-8 space-y-6">
    <LoadingState
      :is-visible="isParsing || isSaving"
      :message="isSaving ? 'Importing validated roster schedules…' : 'Validating spreadsheet rows…'"
    />

    <!-- Header Area (Breadcrumb + Manager Red Hero Banner) -->
    <HeaderBanner
      portal="manager"
      :breadcrumbs="breadcrumbs"
      title="Bulk Roster Uploader"
      description="Import bulk employee shift schedules via Excel (.xlsx) or CSV format with automated pre-validation."
      icon-class="mdi-cloud-upload-outline"
    >
      <template #actions>
        <!-- Back to Roster Button -->
        <button
          type="button"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white shadow-xs transition-all active:scale-95 cursor-pointer backdrop-blur-md"
          title="Back to Duty Roster"
          @click="router.push('/manager/staff-scheduler/duty-roster')"
        >
          <i class="mdi mdi-arrow-left text-base"></i>
          <span>Back to Roster</span>
        </button>

        <div class="h-5 w-px bg-white/20 hidden sm:block"></div>

        <!-- Download Template Button -->
        <button
          type="button"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold rounded-xl bg-white text-red-600 hover:bg-red-50 shadow-md transition-all active:scale-95 cursor-pointer"
          title="Download Excel Roster Template"
          @click="downloadTemplate"
        >
          <i class="mdi mdi-download text-base"></i>
          <span>Download Template</span>
        </button>
      </template>
    </HeaderBanner>

    <!-- Main Grid: Left Upload Dropzone & Right Validation Results -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Left Column: Upload Dropzone & Instructions (5 cols) -->
      <div class="lg:col-span-5 space-y-6">
        <!-- Dropzone Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs p-5 md:p-6 space-y-4">
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-sm font-black text-slate-900 dark:text-white">Roster File Upload</h2>
              <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Select or drop your filled spreadsheet</p>
            </div>
            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-red-50 dark:bg-red-950/40 text-red-600 dark:text-red-400 border border-red-200/60 dark:border-red-800/40">
              .XLSX / .CSV
            </span>
          </div>

          <!-- Drag & Drop Zone -->
          <div
            class="border-2 border-dashed rounded-2xl p-6 md:p-8 flex flex-col items-center justify-center text-center cursor-pointer transition-all duration-200 min-h-[220px]"
            :class="[
              isDragOver
                ? 'border-red-500 bg-red-50/50 dark:bg-red-950/30 ring-4 ring-red-500/10'
                : selectedFile
                  ? 'border-red-500/60 bg-red-50/20 dark:bg-red-950/10'
                  : 'border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 hover:border-red-400 dark:hover:border-red-500/60 hover:bg-red-50/10'
            ]"
            @dragover.prevent="isDragOver = true"
            @dragleave="isDragOver = false"
            @drop.prevent="handleFileDrop"
            @click="triggerFileInput"
          >
            <!-- Hidden File Input -->
            <input
              ref="fileInputRef"
              type="file"
              class="hidden"
              accept=".csv, .xlsx, .xls"
              @change="handleFileSelect"
            />

            <!-- Empty File Prompt -->
            <template v-if="!selectedFile">
              <div class="w-14 h-14 rounded-2xl bg-red-50 dark:bg-red-950/40 border border-red-200/60 dark:border-red-800/40 flex items-center justify-center text-red-600 dark:text-red-400 text-2xl mb-3 shadow-xs">
                <i class="mdi mdi-cloud-upload-outline"></i>
              </div>
              <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                Drag and drop your roster sheet here
              </p>
              <p class="text-[11px] text-slate-400 dark:text-slate-500 font-medium mt-1">
                or <span class="text-red-600 dark:text-red-400 font-bold underline">browse file</span> from your computer
              </p>
              <p class="text-[10px] text-slate-400 font-semibold mt-3">
                Supports Excel (.xlsx, .xls) or CSV up to 10MB
              </p>
            </template>

            <!-- File Selected State -->
            <template v-else>
              <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-500 to-rose-600 text-white flex items-center justify-center text-2xl mb-3 shadow-md shadow-red-500/20">
                <i class="mdi mdi-file-excel-outline"></i>
              </div>
              <p class="text-xs font-black text-slate-900 dark:text-white truncate max-w-[280px]">
                {{ selectedFile.name }}
              </p>
              <p class="text-[11px] font-mono font-bold text-slate-400 mt-1">
                {{ formatBytes(selectedFile.size) }}
              </p>

              <div class="flex items-center gap-2 mt-4">
                <button
                  type="button"
                  class="px-3 py-1 text-[11px] font-bold rounded-lg bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-900/40 hover:bg-rose-100 transition-colors cursor-pointer"
                  @click.stop="clearSelectedFile"
                >
                  <i class="mdi mdi-close text-xs mr-0.5"></i> Remove
                </button>
              </div>
            </template>
          </div>

          <!-- Parse / Validate Button -->
          <div v-if="selectedFile && !isParsing" class="pt-2">
            <button
              type="button"
              class="w-full py-2.5 px-4 bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 text-white rounded-xl text-xs font-bold shadow-md shadow-red-600/20 active:scale-98 transition-all flex items-center justify-center gap-2 cursor-pointer"
              @click="parseFile"
            >
              <i class="mdi mdi-file-check-outline text-base"></i>
              <span>Validate & Parse Spreadsheet</span>
            </button>
          </div>
        </div>

        <!-- Guidelines & References Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs p-5 md:p-6 space-y-4">
          <div class="flex items-center justify-between">
            <h3 class="text-xs font-black uppercase text-slate-400 dark:text-slate-500 tracking-wider">
              Template Mapping Guidelines
            </h3>
            <i class="mdi mdi-information-outline text-slate-400 text-base"></i>
          </div>

          <ul class="space-y-2.5 text-xs text-slate-600 dark:text-slate-300 font-medium">
            <li class="flex items-start gap-2">
              <i class="mdi mdi-check-circle text-emerald-500 text-sm mt-0.5 shrink-0"></i>
              <span>Required Headers: <strong class="text-slate-900 dark:text-white font-mono text-[11px]">Employee ID, Fullname, Date, Shift Code, Location</strong>.</span>
            </li>
            <li class="flex items-start gap-2">
              <i class="mdi mdi-check-circle text-emerald-500 text-sm mt-0.5 shrink-0"></i>
              <span>Date column format: <strong class="text-red-600 dark:text-red-400 font-mono text-[11px]">YYYY-MM-DD</strong> (e.g. 2026-06-22).</span>
            </li>
            <li class="flex items-start gap-2">
              <i class="mdi mdi-check-circle text-emerald-500 text-sm mt-0.5 shrink-0"></i>
              <span>Employee IDs must match registered team members under your unit.</span>
            </li>
          </ul>

          <!-- Shift Codes Reference Table -->
          <div class="p-3.5 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-200/60 dark:border-slate-700/60 space-y-2">
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Shift Code Reference Table</div>
            <div class="grid grid-cols-2 gap-2 text-[11px] font-semibold text-slate-700 dark:text-slate-300">
              <div><code class="text-amber-700 bg-amber-50 dark:bg-amber-950/40 dark:text-amber-400 px-1.5 py-0.5 rounded font-mono font-bold text-[10px]">MORN</code> : Morning Shift</div>
              <div><code class="text-purple-700 bg-purple-50 dark:bg-purple-950/40 dark:text-purple-400 px-1.5 py-0.5 rounded font-mono font-bold text-[10px]">EVEN</code> : Evening Shift</div>
              <div><code class="text-indigo-700 bg-indigo-50 dark:bg-indigo-950/40 dark:text-indigo-400 px-1.5 py-0.5 rounded font-mono font-bold text-[10px]">NIGH</code> : Night Shift</div>
              <div><code class="text-slate-700 bg-slate-100 dark:bg-slate-800 dark:text-slate-300 px-1.5 py-0.5 rounded font-mono font-bold text-[10px]">REST</code> : Rest Day</div>
              <div><code class="text-emerald-700 bg-emerald-50 dark:bg-emerald-950/40 dark:text-emerald-400 px-1.5 py-0.5 rounded font-mono font-bold text-[10px]">WFH</code> : Work From Home</div>
              <div><code class="text-rose-700 bg-rose-50 dark:bg-rose-950/40 dark:text-rose-400 px-1.5 py-0.5 rounded font-mono font-bold text-[10px]">LEAV</code> : On Leave</div>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 dark:border-slate-700/60">
            <button
              type="button"
              class="inline-flex items-center gap-1.5 text-xs font-bold text-red-600 hover:text-red-700 dark:text-red-400 cursor-pointer"
              @click="downloadTemplate"
            >
              <i class="mdi mdi-file-download-outline text-base"></i>
              <span>Download Excel Roster Template (.xlsx)</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Right Column: Validation Preview Grid (7 cols) -->
      <div class="lg:col-span-7 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-xs p-5 md:p-6 min-h-[500px] flex flex-col">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700/60">
          <div>
            <h2 class="text-sm font-black text-slate-900 dark:text-white">Spreadsheet Validation Preview</h2>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Pre-import integrity checks for shift overlaps and invalid IDs</p>
          </div>
          <span v-if="parseResults" class="text-xs font-bold text-slate-400">
            {{ parseResults.summary?.totalRows || 0 }} Rows
          </span>
        </div>

        <!-- No Data State (Before Upload) -->
        <div
          v-if="!parseResults && !isParsing"
          class="flex-1 flex flex-col items-center justify-center text-center py-16 px-4"
        >
          <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-700/60 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-400 text-3xl mb-4 shadow-2xs">
            <i class="mdi mdi-file-table-box-multiple-outline"></i>
          </div>
          <h3 class="text-sm font-black text-slate-800 dark:text-slate-100">Ready for Validation</h3>
          <p class="text-xs text-slate-400 dark:text-slate-500 max-w-sm mt-1">
            Upload your spreadsheet and click <strong class="text-slate-700 dark:text-slate-300">Validate & Parse</strong> to review each shift schedule row before saving to duty roster.
          </p>
        </div>

        <!-- Parsed Results Container -->
        <div v-else-if="parseResults" class="flex-1 flex flex-col justify-between space-y-4 pt-4">
          <!-- Summary Metric Cards -->
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-200/60 dark:border-slate-700/60 text-center relative overflow-hidden">
              <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Rows</span>
              <span class="text-xl font-black text-slate-900 dark:text-white mt-0.5 block">{{ parseResults.summary?.totalRows ?? 0 }}</span>
              <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-400"></div>
            </div>

            <div class="p-3 bg-emerald-50/50 dark:bg-emerald-950/20 rounded-xl border border-emerald-200/60 dark:border-emerald-900/40 text-center relative overflow-hidden">
              <span class="block text-[10px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Valid</span>
              <span class="text-xl font-black text-emerald-600 dark:text-emerald-400 mt-0.5 block">{{ parseResults.summary?.successCount ?? 0 }}</span>
              <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-500"></div>
            </div>

            <div class="p-3 bg-amber-50/50 dark:bg-amber-950/20 rounded-xl border border-amber-200/60 dark:border-amber-900/40 text-center relative overflow-hidden">
              <span class="block text-[10px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400">Warnings</span>
              <span class="text-xl font-black text-amber-600 dark:text-amber-400 mt-0.5 block">{{ parseResults.summary?.warningCount ?? 0 }}</span>
              <div class="absolute bottom-0 left-0 right-0 h-1 bg-amber-500"></div>
            </div>

            <div class="p-3 bg-rose-50/50 dark:bg-rose-950/20 rounded-xl border border-rose-200/60 dark:border-rose-900/40 text-center relative overflow-hidden">
              <span class="block text-[10px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400">Errors</span>
              <span class="text-xl font-black text-rose-600 dark:text-rose-400 mt-0.5 block">{{ parseResults.summary?.errorCount ?? 0 }}</span>
              <div class="absolute bottom-0 left-0 right-0 h-1 bg-rose-500"></div>
            </div>
          </div>

          <!-- Alert Notification Banners -->
          <div
            v-if="(parseResults.summary?.errorCount ?? 0) > 0"
            class="p-3.5 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/50 text-rose-800 dark:text-rose-300 rounded-xl text-xs font-semibold flex items-start gap-2.5"
          >
            <i class="mdi mdi-alert-circle text-rose-600 text-lg shrink-0 mt-0.5"></i>
            <div>
              <p class="font-bold">Critical errors detected.</p>
              <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-0.5">Rows with errors cannot be imported. Please resolve the issues in your spreadsheet and re-upload.</p>
            </div>
          </div>

          <div
            v-else
            class="p-3.5 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-900/50 text-emerald-800 dark:text-emerald-300 rounded-xl text-xs font-semibold flex items-start gap-2.5"
          >
            <i class="mdi mdi-check-decagram text-emerald-600 text-lg shrink-0 mt-0.5"></i>
            <div>
              <p class="font-bold">Validation successful!</p>
              <p class="text-[11px] text-emerald-600 dark:text-emerald-400 mt-0.5">All rows are valid and ready to be imported into the duty roster.</p>
            </div>
          </div>

          <!-- Toolbar: Search + Status Tabs -->
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
            <!-- Search Inside Results -->
            <div class="relative flex-1 max-w-xs">
              <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base pointer-events-none"></i>
              <input
                v-model="previewSearch"
                type="text"
                placeholder="Search row, ID, name, shift…"
                class="w-full pl-9 pr-8 py-1.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/10 transition-all"
              />
              <button
                v-if="previewSearch"
                type="button"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs cursor-pointer"
                @click="previewSearch = ''"
              >
                <i class="mdi mdi-close-circle"></i>
              </button>
            </div>

            <!-- Validation Status Tabs -->
            <div class="flex items-center gap-1 p-1 bg-slate-100/90 dark:bg-slate-900/90 rounded-xl border border-slate-200/60 dark:border-slate-700/60 overflow-x-auto scrollbar-none shrink-0">
              <button
                v-for="tab in statusTabs"
                :key="tab.value"
                type="button"
                :class="[
                  'px-2.5 py-1 rounded-lg text-xs font-bold whitespace-nowrap transition-all duration-150 cursor-pointer select-none inline-flex items-center gap-1',
                  statusTab === tab.value
                    ? 'bg-white dark:bg-slate-800 text-red-600 dark:text-red-400 shadow-xs ring-1 ring-slate-200/80 dark:ring-slate-700'
                    : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'
                ]"
                @click="statusTab = tab.value"
              >
                <span v-if="tab.dot" :class="['w-1.5 h-1.5 rounded-full shrink-0', tab.dot]"></span>
                <span>{{ tab.label }}</span>
              </button>
            </div>
          </div>

          <!-- Table Container with Mouse Drag-to-Scroll -->
          <div
            ref="tableContainer"
            class="overflow-x-auto max-h-[360px] border border-slate-200/70 dark:border-slate-700/70 rounded-xl scrollbar-thin cursor-grab active:cursor-grabbing select-none"
            @mousedown="startDrag"
          >
            <table class="w-full text-left text-xs border-collapse min-w-[650px]">
              <thead>
                <tr class="bg-slate-50/90 dark:bg-slate-900/60 border-b border-slate-200/70 dark:border-slate-700/70 text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 sticky top-0 z-10 backdrop-blur-md">
                  <th scope="col" class="py-2.5 px-3 w-14 text-center">Row</th>
                  <th scope="col" class="py-2.5 px-4">Employee</th>
                  <th scope="col" class="py-2.5 px-3">Date</th>
                  <th scope="col" class="py-2.5 px-3">Shift</th>
                  <th scope="col" class="py-2.5 px-3">Location</th>
                  <th scope="col" class="py-2.5 px-4 text-right">Validation</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-xs">
                <tr
                  v-for="row in filteredPreviewRows"
                  :key="row.row"
                  class="hover:bg-slate-50/80 dark:hover:bg-slate-750/40 transition-colors"
                >
                  <td class="py-2.5 px-3 text-center font-mono font-bold text-slate-400">{{ row.row }}</td>

                  <!-- Employee -->
                  <td class="py-2.5 px-4">
                    <p class="font-bold text-slate-900 dark:text-white leading-tight">{{ row.name || '—' }}</p>
                    <p class="font-mono text-[10px] font-bold text-red-600 dark:text-red-400 mt-0.5">{{ row.empId }}</p>
                  </td>

                  <!-- Date -->
                  <td class="py-2.5 px-3 font-mono font-bold text-slate-700 dark:text-slate-300 whitespace-nowrap">{{ row.date }}</td>

                  <!-- Shift Code & Name -->
                  <td class="py-2.5 px-3 whitespace-nowrap">
                    <span class="px-2 py-0.5 rounded-md font-mono font-bold text-[10px] bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-slate-600">
                      {{ row.shiftCode }}
                    </span>
                    <span class="block text-[10px] text-slate-400 mt-0.5">{{ row.shiftName || '' }}</span>
                  </td>

                  <!-- Location -->
                  <td class="py-2.5 px-3 text-slate-600 dark:text-slate-300 whitespace-nowrap">{{ row.location || 'Main Office' }}</td>

                  <!-- Validation Status Badge & Message -->
                  <td class="py-2.5 px-4 text-right whitespace-nowrap">
                    <span
                      class="px-2 py-0.5 rounded-full text-[10px] font-bold border inline-flex items-center gap-1"
                      :class="getStatusBadgeClass(row.status)"
                    >
                      <i class="mdi" :class="getStatusBadgeIcon(row.status)"></i>
                      {{ formatStatus(row.status) }}
                    </span>
                    <span
                      v-if="row.status !== 'valid' && row.message"
                      class="block text-[10px] font-medium text-rose-500 dark:text-rose-400 mt-0.5 max-w-[220px] ml-auto leading-tight truncate"
                      :title="row.message"
                    >
                      {{ row.message }}
                    </span>
                  </td>
                </tr>

                <tr v-if="filteredPreviewRows.length === 0">
                  <td colspan="6" class="py-8 text-center text-xs text-slate-400">
                    No rows match your search or status filter.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Bottom Action Buttons -->
          <div class="flex items-center justify-between pt-3 border-t border-slate-100 dark:border-slate-700/60">
            <button
              type="button"
              class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 cursor-pointer transition-colors"
              @click="clearSelectedFile"
            >
              Reset / Cancel
            </button>

            <button
              type="button"
              :disabled="(parseResults.summary?.errorCount ?? 0) > 0 || isSaving"
              class="px-5 py-2.5 bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 disabled:opacity-40 disabled:cursor-not-allowed text-white rounded-xl text-xs font-bold shadow-md shadow-red-600/20 active:scale-98 transition-all flex items-center gap-2 cursor-pointer"
              @click="saveRoster"
            >
              <i v-if="isSaving" class="mdi mdi-loading mdi-spin text-sm"></i>
              <i v-else class="mdi mdi-check-bold text-sm"></i>
              <span>Import Valid Roster Schedules</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { useToast } from 'vue-toastification';
import * as XLSX from 'xlsx';

import HeaderBanner from '@/src/components/HeaderBanner.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import { useStaffSchedulerApi } from '../../api/staff_scheduler.api';
import type { BulkRosterPayload } from '../../types/types.staff_scheduler';

interface ParsedScheduleRow {
  row: number;
  empId: string;
  name: string;
  date: string;
  shiftCode: string;
  shiftName?: string;
  location?: string;
  status: 'valid' | 'warning' | 'error' | string;
  message?: string;
}

interface ParseSummary {
  totalRows: number;
  successCount: number;
  warningCount: number;
  errorCount: number;
}

interface ParseResponseData {
  success: boolean;
  data: ParsedScheduleRow[];
  summary: ParseSummary;
}

const router = useRouter();
const toast = useToast();
const api = useStaffSchedulerApi();

const breadcrumbs = [
  { label: 'Manager Access', to: '/manager/dashboard' },
  { label: 'Staff Scheduler', to: '/manager/staff-scheduler/duty-roster' },
  { label: 'Duty Roster', to: '/manager/staff-scheduler/duty-roster' },
  { label: 'Bulk Roster Uploader' },
];

// Dropzone states
const fileInputRef = ref<HTMLInputElement | null>(null);
const selectedFile = ref<File | null>(null);
const isDragOver = ref(false);

// Parsing & Saving states
const isParsing = ref(false);
const isSaving = ref(false);
const parseResults = ref<ParseResponseData | null>(null);

// Preview Filter & Search
const previewSearch = ref('');
const statusTab = ref<'all' | 'valid' | 'warning' | 'error'>('all');

const statusTabs = [
  { value: 'all', label: 'All' },
  { value: 'valid', label: 'Valid', dot: 'bg-emerald-500' },
  { value: 'warning', label: 'Warnings', dot: 'bg-amber-500' },
  { value: 'error', label: 'Errors', dot: 'bg-rose-500' },
];

const filteredPreviewRows = computed<ParsedScheduleRow[]>(() => {
  if (!parseResults.value?.data) return [];
  let rows = parseResults.value.data;

  if (statusTab.value !== 'all') {
    rows = rows.filter((r) => r.status === statusTab.value);
  }

  const q = previewSearch.value.trim().toLowerCase();
  if (q) {
    rows = rows.filter(
      (r) =>
        r.empId.toLowerCase().includes(q) ||
        (r.name && r.name.toLowerCase().includes(q)) ||
        r.date.toLowerCase().includes(q) ||
        r.shiftCode.toLowerCase().includes(q) ||
        (r.shiftName && r.shiftName.toLowerCase().includes(q)) ||
        (r.location && r.location.toLowerCase().includes(q)) ||
        (r.message && r.message.toLowerCase().includes(q)) ||
        String(r.row).includes(q)
    );
  }

  return rows;
});

function triggerFileInput(): void {
  fileInputRef.value?.click();
}

function handleFileSelect(e: Event): void {
  const target = e.target as HTMLInputElement;
  const file = target.files?.[0];
  if (file) {
    selectedFile.value = file;
    parseResults.value = null;
  }
}

function handleFileDrop(e: DragEvent): void {
  isDragOver.value = false;
  const file = e.dataTransfer?.files?.[0];
  if (file) {
    selectedFile.value = file;
    parseResults.value = null;
  }
}

function clearSelectedFile(): void {
  selectedFile.value = null;
  parseResults.value = null;
  previewSearch.value = '';
  statusTab.value = 'all';
  if (fileInputRef.value) {
    fileInputRef.value.value = '';
  }
}

async function parseFile(): Promise<void> {
  if (!selectedFile.value) return;
  isParsing.value = true;
  try {
    const res = await api.parseRosterFile(selectedFile.value.name, selectedFile.value);
    parseResults.value = res as unknown as ParseResponseData;

    const summary = parseResults.value?.summary;
    if ((summary?.errorCount ?? 0) > 0) {
      toast.error('Spreadsheet parsed with errors. Please resolve lines highlighted in red.');
    } else if ((summary?.warningCount ?? 0) > 0) {
      toast.warning('Spreadsheet validated with warnings. Review lines before importing.');
    } else {
      toast.success('Roster spreadsheet validated successfully! All rows are green.');
    }
  } catch (err: any) {
    console.error('Error parsing roster file:', err);
    toast.error(err?.response?.data?.message || err?.message || 'An error occurred during file parsing.');
  } finally {
    isParsing.value = false;
  }
}

async function saveRoster(): Promise<void> {
  if (!parseResults.value?.data) return;
  isSaving.value = true;
  try {
    const validList: BulkRosterPayload[] = parseResults.value.data
      .filter((item) => item.status !== 'error')
      .map((item) => ({
        employeeId: item.empId,
        date: item.date,
        shiftCode: item.shiftCode,
        shiftName: item.shiftName || '',
        location: item.location || 'Main Office',
        status: item.status,
      }));

    const res = await api.saveBulkRoster(validList);
    if (res.success) {
      toast.success(`Roster imported successfully! Created/updated ${res.count || validList.length} shifts.`);
      router.push('/manager/staff-scheduler/duty-roster');
    } else {
      toast.error(res.message || 'Failed to import roster schedules.');
    }
  } catch (err: any) {
    console.error('Error importing bulk roster:', err);
    toast.error(err?.response?.data?.message || err?.message || 'Failed to import bulk roster entries.');
  } finally {
    isSaving.value = false;
  }
}

function downloadTemplate(): void {
  try {
    const sampleData = [
      {
        'Employee ID': 'EMP-001',
        'Fullname': 'Maria Santos',
        'Date': '2026-06-22',
        'Shift Code': 'MORN',
        'Location': 'Main Office',
        'Notes': 'Morning Shift Assignment',
      },
      {
        'Employee ID': 'EMP-002',
        'Fullname': 'John Dela Cruz',
        'Date': '2026-06-22',
        'Shift Code': 'EVEN',
        'Location': 'Main Office',
        'Notes': 'Evening Shift Assignment',
      },
      {
        'Employee ID': 'EMP-003',
        'Fullname': 'Anna Reyes',
        'Date': '2026-06-22',
        'Shift Code': 'REST',
        'Location': 'OFF',
        'Notes': 'Scheduled Rest Day',
      },
      {
        'Employee ID': 'EMP-004',
        'Fullname': 'Carlos Mendoza',
        'Date': '2026-06-22',
        'Shift Code': 'WFH',
        'Location': 'Remote',
        'Notes': 'Work From Home Assignment',
      },
    ];

    const worksheet = XLSX.utils.json_to_sheet(sampleData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Roster_Template');
    XLSX.writeFile(workbook, 'Duty_Roster_Upload_Template.xlsx');
    toast.success('Duty Roster template downloaded successfully.');
  } catch (err) {
    console.error('Error downloading template:', err);
    toast.error('Failed to generate template file.');
  }
}

function formatBytes(bytes: number): string {
  if (bytes === 0) return '0 Bytes';
  const k = 1024;
  const sizes = ['Bytes', 'KB', 'MB', 'GB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function getStatusBadgeClass(status?: string): string {
  switch (status) {
    case 'valid':
      return 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-900/40';
    case 'warning':
      return 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/30 dark:text-amber-400 dark:border-amber-900/40';
    case 'error':
      return 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/30 dark:text-rose-400 dark:border-rose-900/40';
    default:
      return 'bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700';
  }
}

function getStatusBadgeIcon(status?: string): string {
  switch (status) {
    case 'valid':
      return 'mdi-check-circle text-emerald-500';
    case 'warning':
      return 'mdi-alert-circle text-amber-500';
    case 'error':
      return 'mdi-close-circle text-rose-500';
    default:
      return 'mdi-information text-slate-400';
  }
}

function formatStatus(status?: string): string {
  if (!status) return 'Unknown';
  return status.charAt(0).toUpperCase() + status.slice(1);
}

// Table Mouse Drag-to-Scroll
const tableContainer = ref<HTMLElement | null>(null);
let isDragging = false;
let startX = 0;
let scrollLeft = 0;

function startDrag(e: MouseEvent): void {
  if (!tableContainer.value) return;
  const target = e.target as HTMLElement;
  if (['BUTTON', 'A', 'INPUT', 'SELECT', 'I'].includes(target.tagName)) return;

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
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
  };

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', onMouseUp);
}

onUnmounted(() => {
  isDragging = false;
});
</script>

<style scoped>
.page-content {
  width: 100%;
}
</style>