<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50/30 dark:bg-slate-900/10">
    <!-- Header & Breadcrumbs -->
    <header class="mb-6 space-y-4">
      <nav aria-label="Breadcrumb">
        <ol class="flex items-center gap-2 text-sm">
          <li>
            <router-link to="/manager/staff-scheduler/duty-roster" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
              <i class="mdi mdi-home text-base"></i>
            </router-link>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <router-link to="/manager/staff-scheduler/duty-roster" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors uppercase font-bold tracking-wider text-[10px]">
              Duty Roster
            </router-link>
          </li>
          <li class="text-slate-300 dark:text-slate-600">/</li>
          <li>
            <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Roster Uploader</span>
          </li>
        </ol>
      </nav>

      <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center shrink-0 shadow-xs border border-teal-100 dark:border-teal-900/40">
          <i class="mdi mdi-cloud-upload text-2xl text-teal-600 dark:text-teal-400"></i>
        </div>
        <div>
          <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Bulk Roster Uploader</h1>
          <p class="text-slate-500 dark:text-slate-400 text-xs font-semibold mt-1">
            Import bulk team rosters via CSV or Excel sheets. Get real-time validation checks instantly.
          </p>
        </div>
      </div>
    </header>

    <!-- Content layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Left Column: Upload Dropzone & Guidelines (5 cols) -->
      <section class="lg:col-span-5 space-y-6">
        <!-- Drag & Drop Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs p-6 space-y-5">
          <h2 class="text-xs font-black uppercase text-slate-450 tracking-wider"> Roster Sheet Upload </h2>
          
          <div 
            class="border-2 border-dashed rounded-xl p-8 flex flex-col items-center justify-center text-center cursor-pointer transition-all duration-300 min-h-[220px]"
            :class="[
              isDragOver ? 'border-teal-500 bg-teal-50/50 dark:bg-teal-950/20' : 'border-slate-200 hover:border-teal-550 dark:border-slate-700 hover:bg-slate-50/20',
              selectedFile ? 'border-teal-550 bg-teal-50/10 dark:bg-teal-950/5' : ''
            ]"
            @dragover.prevent="isDragOver = true"
            @dragleave="isDragOver = false"
            @drop.prevent="handleFileDrop"
            @click="triggerFileInput"
          >
            <!-- Hidden input -->
            <input 
              type="file" 
              ref="fileInputRef" 
              class="hidden" 
              accept=".csv, .xlsx, .xls"
              @change="handleFileSelect"
            />
            
            <template v-if="!selectedFile">
              <div class="w-12 h-12 rounded-full bg-teal-50 dark:bg-teal-950 flex items-center justify-center text-teal-600 dark:text-teal-400 text-2xl mb-3 shadow-inner">
                <i class="mdi mdi-upload"></i>
              </div>
              <p class="text-xs font-bold text-slate-700 dark:text-slate-200">
                Drag and drop your roster sheet here
              </p>
              <p class="text-[10px] text-slate-450 font-semibold mt-1">
                Supports Excel (.xlsx) or CSV format up to 5MB
              </p>
            </template>
            
            <template v-else>
              <div class="w-12 h-12 rounded-full bg-teal-500/10 flex items-center justify-center text-teal-600 text-2xl mb-3 border border-teal-500/20">
                <i class="mdi mdi-file-excel-outline"></i>
              </div>
              <p class="text-xs font-black text-slate-800 dark:text-white truncate max-w-[280px]">
                {{ selectedFile.name }}
              </p>
              <p class="text-[10px] text-slate-400 font-bold mt-1">
                {{ formatBytes(selectedFile.size) }}
              </p>
              <button 
                type="button" 
                class="mt-4 text-[10px] font-black uppercase text-rose-500 hover:text-rose-600"
                @click.stop="clearSelectedFile"
              >
                Remove File
              </button>
            </template>
          </div>

          <div v-if="selectedFile && !isParsing && !parseResults" class="flex justify-end pt-2">
            <button 
              type="button" 
              class="px-5 py-2.5 bg-teal-600 hover:bg-teal-500 text-white rounded-xl text-xs font-bold shadow-md shadow-teal-500/10 transition-colors"
              @click="parseFile"
            >
              Parse & Validate Sheet
            </button>
          </div>
        </div>

        <!-- Instructions Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs p-5 md:p-6 space-y-4">
          <h3 class="text-xs font-black uppercase text-slate-400 tracking-wider">Instructions & Mapping guidelines</h3>
          
          <ul class="space-y-2.5 text-xs text-slate-500 font-semibold">
            <li class="flex items-start gap-2">
              <i class="mdi mdi-check-circle text-teal-500 text-sm mt-0.5"></i>
              <span>Ensure your columns match: <strong class="text-slate-700 dark:text-slate-350">Employee ID, Fullname, Date, Shift Code, Location</strong>.</span>
            </li>
            <li class="flex items-start gap-2">
              <i class="mdi mdi-check-circle text-teal-500 text-sm mt-0.5"></i>
              <span>Dates must match <strong class="text-slate-700 dark:text-slate-350">YYYY-MM-DD</strong> format (e.g. 2026-06-22).</span>
            </li>
          </ul>

          <div class="p-3 bg-slate-50 dark:bg-slate-900/50 rounded-xl border border-slate-200/40">
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2">Shift Code References</div>
            <div class="grid grid-cols-2 gap-2 text-[10px] font-bold text-slate-600 dark:text-slate-400">
              <div><code class="text-teal-600 bg-teal-50 dark:bg-teal-950 px-1 rounded">MORN</code>: Morning Shift</div>
              <div><code class="text-purple-600 bg-purple-50 dark:bg-purple-950 px-1 rounded">EVEN</code>: Evening Shift</div>
              <div><code class="text-indigo-600 bg-indigo-50 dark:bg-indigo-950 px-1 rounded">NIGH</code>: Night Shift</div>
              <div><code class="text-slate-600 bg-slate-100 dark:bg-slate-900 px-1 rounded">REST</code>: Rest Day</div>
              <div><code class="text-emerald-600 bg-emerald-50 dark:bg-emerald-950 px-1 rounded">WFH</code>: WFH Shift</div>
              <div><code class="text-rose-600 bg-rose-50 dark:bg-rose-950 px-1 rounded">LEAV</code>: On Leave</div>
            </div>
          </div>

          <div class="pt-2 border-t border-slate-100 dark:border-slate-750">
            <a 
              href="#" 
              class="inline-flex items-center gap-1 text-xs font-bold text-teal-600 hover:text-teal-700 dark:text-teal-400"
              @click.prevent="toast.info('Downloading template file...')"
            >
              <i class="mdi mdi-download text-sm"></i> Download Excel Roster Template (.xlsx)
            </a>
          </div>
        </div>
      </section>

      <!-- Right Column: Parsing Preview (7 cols) -->
      <section class="lg:col-span-7 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs p-5 md:p-6 min-h-[400px] flex flex-col">
        <h2 class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-4">
          Sheet Validation Preview
        </h2>

        <!-- Loader -->
        <div v-if="isParsing" class="flex-1 flex flex-col items-center justify-center py-16">
          <i class="mdi mdi-loading mdi-spin text-4xl text-teal-600 mb-3"></i>
          <span class="text-xs font-black text-slate-700 dark:text-slate-300">Parsing spreadsheet rows...</span>
          <p class="text-[10px] text-slate-400 font-semibold mt-1">Checking employee directories and shift overlaps...</p>
        </div>

        <!-- No data state -->
        <div v-else-if="!parseResults" class="flex-1 flex flex-col items-center justify-center text-center py-16 px-4 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl">
          <i class="mdi mdi-file-check-outline text-4xl text-slate-350 dark:text-slate-550 mb-3"></i>
          <h3 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">Ready for validation</h3>
          <p class="text-[10px] text-slate-550 mt-1.5 max-w-xs font-medium">
            Once you drag or browse a file, press "Parse & Validate" to check rows for shift rules.
          </p>
        </div>

        <!-- Parsed preview container -->
        <div v-else class="flex-1 flex flex-col justify-between space-y-5">
          <!-- Summary statistics -->
          <div class="grid grid-cols-4 gap-3 bg-slate-50 dark:bg-slate-900/50 p-4 rounded-xl border border-slate-200/40">
            <div class="text-center">
              <span class="block text-xs font-extrabold text-slate-500">Total Rows</span>
              <span class="text-lg font-black text-slate-800 dark:text-white">{{ parseResults.summary.totalRows }}</span>
            </div>
            <div class="text-center border-l border-slate-200 dark:border-slate-700">
              <span class="block text-xs font-extrabold text-slate-500">Valid</span>
              <span class="text-lg font-black text-emerald-600">{{ parseResults.summary.successCount }}</span>
            </div>
            <div class="text-center border-l border-slate-200 dark:border-slate-700">
              <span class="block text-xs font-extrabold text-slate-500">Warnings</span>
              <span class="text-lg font-black text-amber-500">{{ parseResults.summary.warningCount }}</span>
            </div>
            <div class="text-center border-l border-slate-200 dark:border-slate-700">
              <span class="block text-xs font-extrabold text-slate-500">Errors</span>
              <span class="text-lg font-black text-rose-500">{{ parseResults.summary.errorCount }}</span>
            </div>
          </div>

          <!-- Error Alert Banner -->
          <div v-if="parseResults.summary.errorCount > 0" class="p-3 bg-rose-500/10 border border-rose-500/20 text-rose-800 dark:text-rose-400 rounded-xl text-[10px] font-bold flex items-start gap-2">
            <i class="mdi mdi-alert-circle text-sm leading-none"></i>
            <div>
              <strong>Sheet validation failed.</strong> Critical errors were found in some rows. Please resolve the errors inside the spreadsheet and re-upload before submitting.
            </div>
          </div>

          <!-- Parse grid list -->
          <div class="overflow-x-auto grow max-h-[300px] border border-slate-100 dark:border-slate-800 rounded-xl">
            <table class="w-full text-left text-xs border-collapse">
              <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-900/60 border-b border-slate-100 dark:border-slate-800 font-extrabold text-slate-500">
                  <th class="p-2 w-[60px] text-center">Row</th>
                  <th class="p-2">Employee ID</th>
                  <th class="p-2">Date</th>
                  <th class="p-2">Shift Code</th>
                  <th class="p-2">Validation Result</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                <tr v-for="row in parseResults.data" :key="row.row" class="hover:bg-slate-50/50 dark:hover:bg-slate-900/20">
                  <td class="p-2 text-center text-slate-400 font-bold">{{ row.row }}</td>
                  <td class="p-2 font-bold">{{ row.empId }} <span class="block text-[9px] font-medium text-slate-500 mt-0.5">{{ row.name }}</span></td>
                  <td class="p-2 font-bold">{{ row.date }}</td>
                  <td class="p-2"><span class="px-1.5 py-0.5 bg-slate-100 dark:bg-slate-700/80 rounded font-mono font-bold text-[10px]">{{ row.shiftCode }}</span></td>
                  <td class="p-2">
                    <span 
                      class="px-2 py-0.5 rounded-md text-[9px] font-black uppercase border tracking-wider inline-flex items-center gap-0.5"
                      :class="getStatusBadgeClass(row.status)"
                    >
                      <i class="mdi" :class="getStatusBadgeIcon(row.status)"></i>
                      {{ row.status }}
                    </span>
                    <span v-if="row.status !== 'valid'" class="block text-[9px] font-bold text-slate-500 mt-1 max-w-[200px] leading-tight">{{ row.message }}</span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Bottom CTAs -->
          <div class="flex items-center justify-end gap-2 border-t border-slate-100 dark:border-slate-750 pt-4 mt-2">
            <button 
              type="button" 
              class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-350 hover:bg-slate-50 dark:hover:bg-slate-700"
              @click="clearSelectedFile"
            >
              Reset
            </button>
            <button 
              type="button" 
              class="px-5 py-2.5 bg-teal-600 hover:bg-teal-500 text-white rounded-xl text-xs font-bold shadow-md shadow-teal-500/10 border border-teal-400/20 transition-all disabled:opacity-50 disabled:pointer-events-none hover:shadow-lg active:scale-95"
              :disabled="parseResults.summary.errorCount > 0 || isSaving"
              @click="saveRoster"
            >
              <i v-if="isSaving" class="mdi mdi-loading mdi-spin mr-1"></i>
              Import Roster Schedules
            </button>
          </div>
        </div>
      </section>
    </div>
  </main>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useToast } from "vue-toastification";
import { useStaffSchedulerApi } from "../../api/staff_scheduler.api";

const router = useRouter();
const toast = useToast();
const apiRequest = useStaffSchedulerApi();

// File drop/upload refs
const fileInputRef = ref(null);
const selectedFile = ref(null);
const isDragOver = ref(false);

// Parsing states
const isParsing = ref(false);
const isSaving = ref(false);
const parseResults = ref(null);

function triggerFileInput() {
  fileInputRef.value.click();
}

function handleFileSelect(e) {
  const file = e.target.files?.[0];
  if (file) {
    selectedFile.value = file;
    parseResults.value = null;
  }
}

function handleFileDrop(e) {
  isDragOver.value = false;
  const file = e.dataTransfer?.files?.[0];
  if (file) {
    selectedFile.value = file;
    parseResults.value = null;
  }
}

function clearSelectedFile() {
  selectedFile.value = null;
  parseResults.value = null;
  if (fileInputRef.value) {
    fileInputRef.value.value = "";
  }
}

async function parseFile() {
  if (!selectedFile.value) return;
  isParsing.value = true;
  try {
    const res = await apiRequest.parseRosterFile(selectedFile.value.name, selectedFile.value);
    parseResults.value = res;
    isParsing.value = false;
    
    if (res.summary.errorCount > 0) {
      toast.error(`Spreadsheet parsed with errors. Please fix lines highlighted in red.`);
    } else if (res.summary.warningCount > 0) {
      toast.warning(`Sheet validated with warnings. Review lines before committing.`);
    } else {
      toast.success(`Roster spreadsheet validated successfully! All rows are green.`);
    }
  } catch (err) {
    console.error(err);
    toast.error("An error occurred during file parsing.");
    isParsing.value = false;
  }
}

async function saveRoster() {
  if (!parseResults.value) return;
  isSaving.value = true;
  try {
    const listToSave = parseResults.value.data.filter((item) => item.status !== "error");
    const res = await apiRequest.saveBulkRoster(listToSave);
    if (res.success) {
      toast.success(`Roster imported successfully! Created/updated ${res.count} shifts.`);
      isSaving.value = false;
      // Navigate to roster view
      router.push("/manager/staff-scheduler/duty-roster");
    }
  } catch (err) {
    console.error(err);
    toast.error("Failed to import bulk roster entries.");
    isSaving.value = false;
  }
}

// Helpers
function formatBytes(bytes) {
  if (bytes === 0) return "0 Bytes";
  const k = 1024;
  const sizes = ["Bytes", "KB", "MB"];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
}

function getStatusBadgeClass(status) {
  switch (status) {
    case "valid":
      return "bg-emerald-500/10 text-emerald-600 border-emerald-500/20";
    case "warning":
      return "bg-amber-500/10 text-amber-600 border-amber-500/20";
    case "error":
      return "bg-rose-500/10 text-rose-600 border-rose-500/20";
    default:
      return "bg-slate-500/10 text-slate-650 border-slate-550/20";
  }
}

function getStatusBadgeIcon(status) {
  switch (status) {
    case "valid": return "mdi-check-circle-outline";
    case "warning": return "mdi-alert-outline";
    case "error": return "mdi-close-circle-outline";
    default: return "mdi-information-outline";
  }
}
</script>