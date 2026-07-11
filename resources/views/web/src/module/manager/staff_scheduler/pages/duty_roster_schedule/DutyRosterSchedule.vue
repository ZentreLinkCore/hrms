<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50/30 dark:bg-slate-900/10">
    <!-- Breadcrumb & Header -->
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
            <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Assign Shifts</span>
          </li>
        </ol>
      </nav>

      <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center shrink-0 shadow-xs border border-teal-100 dark:border-teal-900/40">
          <i class="mdi mdi-calendar-edit text-2xl text-teal-600 dark:text-teal-400"></i>
        </div>
        <div>
          <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Assign Duty Shifts</h1>
          <p class="text-slate-500 dark:text-slate-400 text-xs font-semibold mt-1">
            Configure shift patterns, specify work locations, and assign schedules to multiple team members.
          </p>
        </div>
      </div>
    </header>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Left Panel: Form & Settings (7 cols) -->
      <section class="lg:col-span-7 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs p-5 md:p-6 space-y-6">
        <h2 class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 flex items-center gap-1.5">
          <span class="w-5 h-5 rounded-full bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 flex items-center justify-center text-[10px] font-black">1</span>
          Roster Configuration
        </h2>

        <!-- Step 1: Select Employees -->
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">Select Team Members</label>
            <button 
              type="button" 
              class="text-[10px] font-black uppercase text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300"
              @click="toggleSelectAll"
            >
              {{ isAllSelected ? 'Deselect All' : 'Select All' }}
            </button>
          </div>
          
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-[180px] overflow-y-auto p-2 bg-slate-50 dark:bg-slate-900/50 rounded-xl border border-slate-200/60 dark:border-slate-700/80">
            <div 
              v-for="emp in employeesList" 
              :key="emp.id"
              class="flex items-center gap-2 p-2 rounded-lg hover:bg-white dark:hover:bg-slate-800 transition-all cursor-pointer"
              @click="toggleEmployeeSelection(emp.id)"
            >
              <input 
                type="checkbox" 
                :checked="selectedEmployeeIds.includes(emp.id)"
                @click.stop="toggleEmployeeSelection(emp.id)"
                class="w-4 h-4 text-teal-600 focus:ring-teal-500 border-slate-300 dark:border-slate-600 rounded-sm cursor-pointer"
              />
              <div class="min-w-0">
                <div class="text-xs font-black text-slate-800 dark:text-white truncate">{{ emp.name }}</div>
                <div class="text-[9px] text-slate-400 dark:text-slate-500 font-extrabold uppercase mt-0.5">{{ emp.id }} • {{ emp.position }}</div>
              </div>
            </div>
          </div>
          <p v-if="validationErrors.employees" class="text-[10px] font-bold text-rose-500 flex items-center gap-0.5">
            <i class="mdi mdi-alert-circle"></i> {{ validationErrors.employees }}
          </p>
        </div>

        <div class="h-px bg-slate-100 dark:bg-slate-700/55" />

        <!-- Step 2: Date Selector -->
        <div class="space-y-3">
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider">Date Duration</label>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 mb-1">Start Date</label>
              <VDatePicker
                v-model:value="startDate"
                format="YYYY-MM-DD"
                valueType="format"
                placeholder="YYYY-MM-DD"
                style="width: 100% !important;"
                :input-class="'form-input-control bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700'"
              />
            </div>
            <div>
              <label class="block text-[10px] font-bold text-slate-400 dark:text-slate-500 mb-1">End Date</label>
              <VDatePicker
                v-model:value="endDate"
                format="YYYY-MM-DD"
                valueType="format"
                placeholder="YYYY-MM-DD"
                style="width: 100% !important;"
                :input-class="'form-input-control bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700'"
              />
            </div>
          </div>
          <p v-if="validationErrors.dates" class="text-[10px] font-bold text-rose-500 flex items-center gap-0.5">
            <i class="mdi mdi-alert-circle"></i> {{ validationErrors.dates }}
          </p>
        </div>

        <div class="h-px bg-slate-100 dark:bg-slate-700/55" />

        <!-- Step 3: Shift & Location Settings -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Shift Pattern</label>
            <CSelect
              v-model="selectedShift"
              :options="shiftOptions"
              placeholder="Select Shift"
              :clearable="false"
            />
          </div>
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Site Location</label>
            <CSelect
              v-model="selectedLocation"
              :options="locationOptions"
              placeholder="Select Site Location"
              :clearable="false"
            />
          </div>
        </div>

        <!-- Step 4: Remarks / Instructions -->
        <div>
          <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Shift Remarks / handover instructions</label>
          <textarea
            v-model="notes"
            rows="3"
            placeholder="Provide shift handover instructions or comments for these assignments..."
            class="w-full p-3 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700/80 focus:border-teal-500 dark:focus:border-teal-600 focus:outline-none dark:text-white"
          ></textarea>
        </div>

        <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-700 pt-4 mt-2">
          <button 
            type="button"
            class="px-4 py-2 text-xs font-bold text-slate-500 hover:text-slate-800 dark:hover:text-white transition-colors"
            @click="resetForm"
          >
            Clear Settings
          </button>
          
          <button 
            type="button"
            class="px-5 py-2.5 bg-linear-to-b from-teal-500 to-teal-600 hover:from-teal-400 hover:to-teal-500 text-white rounded-xl text-xs font-bold shadow-md shadow-teal-900/10 transition-all hover:shadow-lg active:scale-95 border border-teal-400/20"
            @click="generatePreview"
          >
            Apply Schedule Preview
          </button>
        </div>
      </section>

      <!-- Right Panel: Preview & Validation (5 cols) -->
      <section class="lg:col-span-5 flex flex-col gap-6">
        <!-- Roster Preview Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-xs p-5 md:p-6 flex flex-col min-h-[400px]">
          <h2 class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-4 flex items-center gap-1.5">
            <span class="w-5 h-5 rounded-full bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 flex items-center justify-center text-[10px] font-black">2</span>
            Roster Preview & Warnings
          </h2>

          <!-- Generating Loader -->
          <div v-if="isGenerating" class="flex-1 flex flex-col items-center justify-center py-12">
            <i class="mdi mdi-loading mdi-spin text-3xl text-teal-600 dark:text-teal-400 mb-2"></i>
            <span class="text-xs font-bold text-slate-500 dark:text-slate-400">Processing shift rules...</span>
          </div>

          <!-- Empty Preview state -->
          <div v-else-if="!showPreview" class="flex-1 flex flex-col items-center justify-center text-center py-12 px-4 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl">
            <i class="mdi mdi-calendar-search text-3xl text-slate-350 dark:text-slate-550 mb-2"></i>
            <h3 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">No Preview Applied</h3>
            <p class="text-[10px] text-slate-500 font-bold mt-1 max-w-[200px]">
              Set the employees and date ranges on the left, then click "Apply Schedule Preview" to run validation rules.
            </p>
          </div>

          <!-- Roster Preview List -->
          <div v-else class="flex-1 flex flex-col justify-between space-y-4">
            <div class="space-y-3 overflow-y-auto max-h-[380px] pr-1">
              <!-- Validation Warnings (if any) -->
              <div v-if="validationLogs.length > 0" class="p-3 bg-amber-500/10 text-amber-800 dark:text-amber-400 border border-amber-500/20 rounded-xl space-y-1.5">
                <h4 class="text-xs font-black uppercase tracking-wider flex items-center gap-1">
                  <i class="mdi mdi-alert"></i> Shift Warning Alert ({{ validationLogs.length }})
                </h4>
                <ul class="list-disc pl-4 text-[10px] font-semibold space-y-0.5">
                  <li v-for="(log, idx) in validationLogs" :key="idx">{{ log }}</li>
                </ul>
              </div>

              <!-- General stats -->
              <div class="grid grid-cols-2 gap-2 bg-slate-50 dark:bg-slate-900/30 p-3 rounded-xl border border-slate-200/40">
                <div class="text-[10px] font-bold text-slate-500">Selected Members: <span class="text-slate-800 dark:text-slate-200 font-extrabold">{{ selectedEmployeeIds.length }}</span></div>
                <div class="text-[10px] font-bold text-slate-500">Days Scheduled: <span class="text-slate-800 dark:text-slate-200 font-extrabold">{{ totalDaysScheduled }}</span></div>
                <div class="text-[10px] font-bold text-slate-500 col-span-2 mt-1">Shift Applied: <span class="text-teal-600 dark:text-teal-400 font-extrabold">{{ selectedShift }}</span></div>
              </div>

              <!-- Preview shifts scroll -->
              <div class="space-y-2">
                <h4 class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Preview Assignments</h4>
                <div 
                  v-for="empId in selectedEmployeeIds" 
                  :key="empId"
                  class="p-2 border border-slate-100 dark:border-slate-700/80 rounded-xl space-y-1.5"
                >
                  <div class="text-xs font-black text-slate-800 dark:text-white">
                    {{ getEmployeeName(empId) }}
                  </div>
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                    <div 
                      v-for="date in enumeratedDates" 
                      :key="date"
                      class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50/50 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-800 text-[10px] font-bold"
                    >
                      <span class="text-slate-500">{{ date }}</span>
                      <span class="text-slate-700 dark:text-slate-350">{{ selectedShift }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Confirm Buttons -->
            <div class="border-t border-slate-100 dark:border-slate-700 pt-4 mt-2 flex items-center justify-end gap-2">
              <button 
                type="button" 
                class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700"
                @click="showPreview = false"
              >
                Go Back
              </button>
              <button 
                type="button" 
                class="px-5 py-2.5 bg-teal-600 hover:bg-teal-500 text-white rounded-xl text-xs font-bold shadow-md shadow-teal-900/10 transition-all hover:shadow-lg active:scale-95 border border-teal-400/20"
                :disabled="isSaving"
                @click="saveRoster"
              >
                <i v-if="isSaving" class="mdi mdi-loading mdi-spin mr-1"></i>
                Confirm & Save Schedules
              </button>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { useRouter } from "vue-router";
import { useToast } from "vue-toastification";
import { useStaffSchedulerApi } from "../../api/staff_scheduler.api";
import CSelect from "@/src/components/select/CSelect.vue";

const router = useRouter();
const toast = useToast();
const apiRequest = useStaffSchedulerApi();

// Form States
const employeesList = ref([]);
const selectedEmployeeIds = ref([]);
const startDate = ref("2026-06-22");
const endDate = ref("2026-06-26");
const selectedShift = ref("Morning Shift");
const selectedLocation = ref("Main Office");
const notes = ref("");

// Filter metadata
const shiftOptions = ref([]);
const locationOptions = ref([]);

// UI States
const isGenerating = ref(false);
const isSaving = ref(false);
const showPreview = ref(false);
const validationLogs = ref([]);
const validationErrors = ref({});

const isAllSelected = computed(() => {
  return employeesList.value.length > 0 && selectedEmployeeIds.value.length === employeesList.value.length;
});

// Helper for dates enumeration
const enumeratedDates = computed(() => {
  if (!startDate.value || !endDate.value) return [];
  const start = new Date(startDate.value);
  const end = new Date(endDate.value);
  const dates = [];
  
  let cur = new Date(start);
  while (cur <= end) {
    const yyyy = cur.getFullYear();
    const mm = String(cur.getMonth() + 1).padStart(2, "0");
    const dd = String(cur.getDate()).padStart(2, "0");
    dates.push(`${yyyy}-${mm}-${dd}`);
    cur.setDate(cur.getDate() + 1);
  }
  return dates;
});

const totalDaysScheduled = computed(() => enumeratedDates.value.length);

onMounted(async () => {
  // Load metadata
  try {
    const rosterRes = await apiRequest.getRosterData({ page: 1, entries: 50, team_only: 1 });
    employeesList.value = rosterRes.employees || [];
    
    const sRes = await apiRequest.getShifts();
    shiftOptions.value = (sRes.shifts || []).map((s) => ({ value: s.name, label: `${s.name} (${s.timeRange})` }));
    selectedShift.value = sRes.shifts?.[0]?.name || "Morning Shift";
    
    const lRes = await apiRequest.getLocations();
    locationOptions.value = (lRes.locations || []).map((l) => ({ value: l.name, label: l.name }));
    selectedLocation.value = lRes.locations?.[0]?.name || "Main Office";
  } catch (err) {
    console.error("Error loading roster assign page metadata:", err);
  }
});

// Toggle selects
function toggleEmployeeSelection(empId) {
  const idx = selectedEmployeeIds.value.indexOf(empId);
  if (idx > -1) {
    selectedEmployeeIds.value.splice(idx, 1);
  } else {
    selectedEmployeeIds.value.push(empId);
  }
}

function toggleSelectAll() {
  if (isAllSelected.value) {
    selectedEmployeeIds.value = [];
  } else {
    selectedEmployeeIds.value = employeesList.value.map((e) => e.id);
  }
}

function getEmployeeName(empId) {
  const emp = employeesList.value.find((e) => e.id === empId);
  return emp ? emp.name : empId;
}

function resetForm() {
  selectedEmployeeIds.value = [];
  startDate.value = "2026-06-22";
  endDate.value = "2026-06-26";
  notes.value = "";
  validationErrors.value = {};
  showPreview.value = false;
}

// Generate schedule preview and check rules
async function generatePreview() {
  validationErrors.value = {};
  let valid = true;
  
  if (selectedEmployeeIds.value.length === 0) {
    validationErrors.value.employees = "Please select at least one employee.";
    valid = false;
  }
  if (!startDate.value || !endDate.value) {
    validationErrors.value.dates = "Please select a valid date range.";
    valid = false;
  } else if (new Date(startDate.value) > new Date(endDate.value)) {
    validationErrors.value.dates = "Start Date cannot be after End Date.";
    valid = false;
  }
  
  if (!valid) return;
  
  isGenerating.value = true;
  showPreview.value = true;
  validationLogs.value = [];
  
  // Simulate client-side validation rules checker
  await new Promise((resolve) => setTimeout(resolve, 600));
  isGenerating.value = false;
  
  // Generate mock logs
  const logs = [];
  
  // Rule 1: check if rest day is being scheduled on shift
  if (selectedShift.value === "Rest Day") {
    logs.push("Rest Days scheduled. Shifts will register as Rest Days (No standard hours).");
  } else {
    // Check if dates overlap weekends
    enumeratedDates.value.forEach((d) => {
      const day = new Date(d).getDay();
      if (day === 0 || day === 6) {
        logs.push(`Warning: You are assigning a working shift on weekend (${d}).`);
      }
    });
  }

  // Rule 2: Overlap check with approved leaves
  selectedEmployeeIds.value.forEach((empId) => {
    const empName = getEmployeeName(empId);
    
    // Check specific mock leaves in June 15-17 for EMP-003
    if (empId === "EMP-003") {
      const overlaps = enumeratedDates.value.filter((d) => d >= "2026-06-15" && d <= "2026-06-17");
      overlaps.forEach((o) => {
        logs.push(`Overlap Alert: ${empName} has an approved leave request on ${o}.`);
      });
    }
  });

  validationLogs.value = logs;
}

// Commit to DB
async function saveRoster() {
  isSaving.value = true;
  try {
    // Save shifts iteratively for each selected employee and date
    for (const empId of selectedEmployeeIds.value) {
      for (const d of enumeratedDates.value) {
        await apiRequest.saveShiftAssignment(empId, d, {
          shiftName: selectedShift.value,
          location: selectedLocation.value,
          notes: notes.value,
          status: "Published",
          supervisor: "James Harrison"
        });
      }
    }
    
    toast.success(`Successfully assigned roster shifts to ${selectedEmployeeIds.value.length} employees.`);
    isSaving.value = false;
    
    // Redirect back to dashboard
    router.push("/manager/staff-scheduler/duty-roster");
  } catch (err) {
    console.error("Save roster error:", err);
    toast.error("Failed to commit shift assignments.");
    isSaving.value = false;
  }
}
</script>