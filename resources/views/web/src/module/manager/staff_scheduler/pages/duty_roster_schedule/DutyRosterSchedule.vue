<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50/50 dark:bg-slate-900/30 space-y-6">
    <!-- 1. Global Portal Header Banner -->
    <HeaderBanner
      portal="manager"
      title="Assign Duty Shifts"
      description="Configure shift patterns, specify work locations, and batch assign schedules to multiple team members."
      icon-class="mdi-calendar-edit"
      :breadcrumbs="breadcrumbs"
    >
      <template #actions>
        <router-link
          to="/manager/staff-scheduler/duty-roster"
          class="h-10 px-4 inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 text-white font-bold text-xs rounded-xl backdrop-blur-xs border border-white/20 transition-all cursor-pointer active:scale-95 shadow-xs"
        >
          <i class="mdi mdi-arrow-left text-base"></i>
          <span>Back to Duty Roster</span>
        </router-link>
      </template>
    </HeaderBanner>

    <!-- 2. Two-Column Layout for Configuration & Preview -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Left Panel: Form & Settings (7 cols) -->
      <section class="lg:col-span-7 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs p-5 md:p-6 space-y-6">
        <div class="flex items-center justify-between">
          <h2 class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 flex items-center gap-2">
            <span class="w-5 h-5 rounded-full bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 flex items-center justify-center text-[10px] font-black border border-rose-100 dark:border-rose-900/40">1</span>
            Roster Configuration
          </h2>
          <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500">
            Step 1 of 2
          </span>
        </div>

        <!-- Step 1: Select Team Members -->
        <div class="space-y-3">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <label class="block text-[11px] font-black uppercase text-slate-600 dark:text-slate-300 tracking-wider">
                1. Select Team Members
              </label>
              <span class="px-2 py-0.5 rounded-md bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 text-[10px] font-extrabold border border-rose-100 dark:border-rose-900/30">
                {{ selectedEmployeeIds.length }} / {{ employeesList.length }} Selected
              </span>
            </div>
            <div class="flex items-center gap-3">
              <button 
                type="button" 
                class="text-[11px] font-black uppercase text-rose-600 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300 transition-colors cursor-pointer"
                @click="toggleSelectAll"
              >
                {{ isAllSelected ? 'Deselect All' : 'Select All' }}
              </button>
            </div>
          </div>

          <!-- Quick Search Filter for Team Members -->
          <div class="relative">
            <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-sm"></i>
            <input
              v-model="employeeSearch"
              type="text"
              placeholder="Search team members by name, ID, or position..."
              class="w-full pl-9 pr-8 py-2 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700/80 focus:border-rose-500 dark:focus:border-rose-500 focus:outline-none dark:text-white transition-colors"
            />
            <button
              v-if="employeeSearch"
              type="button"
              class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-xs cursor-pointer"
              @click="employeeSearch = ''"
            >
              <i class="mdi mdi-close"></i>
            </button>
          </div>
          
          <!-- Team Member Selection Grid -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-52 overflow-y-auto p-2 bg-slate-50/70 dark:bg-slate-900/50 rounded-xl border border-slate-200/60 dark:border-slate-700/80 scrollbar-thin">
            <div 
              v-for="emp in filteredEmployeesList" 
              :key="emp.id"
              class="flex items-center gap-2.5 p-2 rounded-lg transition-all cursor-pointer border"
              :class="selectedEmployeeIds.includes(emp.id)
                ? 'bg-rose-50/80 dark:bg-rose-950/30 border-rose-200 dark:border-rose-800/60 shadow-2xs'
                : 'bg-white dark:bg-slate-800 hover:bg-slate-100/70 dark:hover:bg-slate-750 border-slate-200/50 dark:border-slate-700/60'"
              @click="toggleEmployeeSelection(emp.id)"
            >
              <input 
                type="checkbox" 
                :checked="selectedEmployeeIds.includes(emp.id)"
                class="w-4 h-4 text-rose-600 focus:ring-rose-500 dark:focus:ring-rose-600 border-slate-300 dark:border-slate-600 rounded-sm cursor-pointer accent-rose-600"
                @click.stop="toggleEmployeeSelection(emp.id)"
              />
              <div class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-black text-[10px] flex items-center justify-center shrink-0 uppercase">
                {{ (emp.name || 'EM').substring(0, 2) }}
              </div>
              <div class="min-w-0 flex-1">
                <div class="flex items-center gap-1.5 min-w-0">
                  <span class="text-xs font-black text-slate-800 dark:text-white truncate">{{ emp.name }}</span>
                  <span
                    v-if="emp.is_locked"
                    class="inline-flex items-center gap-0.5 px-1.5 py-0.2 rounded text-[9px] font-black uppercase bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800/60 shrink-0"
                    title="Unit roster is locked for this pay period"
                  >
                    <i class="mdi mdi-lock text-[10px]"></i>
                    Locked
                  </span>
                </div>
                <div class="text-[9px] text-slate-400 dark:text-slate-500 font-extrabold uppercase mt-0.5 truncate">
                  {{ emp.empid || emp.id }} • {{ emp.position || 'Team Member' }}
                </div>
              </div>
            </div>

            <!-- Empty Search State -->
            <div v-if="filteredEmployeesList.length === 0" class="col-span-full py-6 text-center text-slate-400 text-xs font-semibold">
              <i class="mdi mdi-account-search-outline text-2xl block mb-1 text-slate-300 dark:text-slate-600"></i>
              No team members match "<span class="font-bold text-slate-600 dark:text-slate-300">{{ employeeSearch }}</span>"
            </div>
          </div>

          <p v-if="validationErrors.employees" class="text-[11px] font-bold text-rose-500 flex items-center gap-1 mt-1">
            <i class="mdi mdi-alert-circle text-sm"></i> {{ validationErrors.employees }}
          </p>
        </div>

        <div class="h-px bg-slate-100 dark:bg-slate-700/60" />

        <!-- Step 2: Redesigned Start Date & End Date Selector -->
        <div class="space-y-3.5">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <label class="block text-[11px] font-black uppercase text-slate-600 dark:text-slate-300 tracking-wider">
                2. Schedule Duration
              </label>
              <span v-if="totalDaysScheduled > 0" class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700/80 text-slate-700 dark:text-slate-200 text-[10px] font-extrabold">
                <i class="mdi mdi-calendar-range text-xs mr-0.5 text-rose-600 dark:text-rose-400"></i>
                {{ totalDaysScheduled }} {{ totalDaysScheduled === 1 ? 'day' : 'days' }} selected
              </span>
            </div>

            <!-- Quick Duration Presets -->
            <div class="flex flex-wrap items-center gap-1">
              <button
                type="button"
                class="px-2 py-1 rounded-md text-[10px] font-bold bg-slate-100 dark:bg-slate-700/70 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-slate-600 dark:text-slate-300 hover:text-rose-600 dark:hover:text-rose-400 transition-colors cursor-pointer"
                @click="setThisWeek"
              >
                This Week
              </button>
              <button
                type="button"
                class="px-2 py-1 rounded-md text-[10px] font-bold bg-slate-100 dark:bg-slate-700/70 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-slate-600 dark:text-slate-300 hover:text-rose-600 dark:hover:text-rose-400 transition-colors cursor-pointer"
                @click="setNextWeek"
              >
                Next Week
              </button>
              <button
                type="button"
                class="px-2 py-1 rounded-md text-[10px] font-bold bg-slate-100 dark:bg-slate-700/70 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-slate-600 dark:text-slate-300 hover:text-rose-600 dark:hover:text-rose-400 transition-colors cursor-pointer"
                @click="setCurrentCutoff"
              >
                Cutoff
              </button>
              <button
                type="button"
                class="px-2 py-1 rounded-md text-[10px] font-bold bg-slate-100 dark:bg-slate-700/70 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-slate-600 dark:text-slate-300 hover:text-rose-600 dark:hover:text-rose-400 transition-colors cursor-pointer"
                @click="setFullMonth"
              >
                Month
              </button>
            </div>
          </div>

          <!-- Date Input Cards -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <!-- Start Date Card -->
            <div class="p-3 bg-slate-50/80 dark:bg-slate-900/40 rounded-xl border border-slate-200/70 dark:border-slate-700/80 space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-[10px] font-extrabold uppercase text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                  <i class="mdi mdi-calendar-start text-sm text-rose-600 dark:text-rose-400"></i>
                  <span>Start Date</span>
                </label>
                <span v-if="startDate" class="text-[10px] font-bold text-slate-400 dark:text-slate-500">
                  {{ formatHumanDate(startDate) }}
                </span>
              </div>
              <VDatePicker
                v-model:value="startDate"
                format="YYYY-MM-DD"
                valueType="format"
                placeholder="Select start date"
                class="w-full"
                input-class="w-full h-10 px-3.5 text-xs font-bold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/40 focus:border-rose-500 transition-all cursor-pointer"
              />
            </div>

            <!-- End Date Card -->
            <div class="p-3 bg-slate-50/80 dark:bg-slate-900/40 rounded-xl border border-slate-200/70 dark:border-slate-700/80 space-y-2">
              <div class="flex items-center justify-between">
                <label class="text-[10px] font-extrabold uppercase text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                  <i class="mdi mdi-calendar-end text-sm text-rose-600 dark:text-rose-400"></i>
                  <span>End Date</span>
                </label>
                <span v-if="endDate" class="text-[10px] font-bold text-slate-400 dark:text-slate-500">
                  {{ formatHumanDate(endDate) }}
                </span>
              </div>
              <VDatePicker
                v-model:value="endDate"
                format="YYYY-MM-DD"
                valueType="format"
                placeholder="Select end date"
                class="w-full"
                input-class="w-full h-10 px-3.5 text-xs font-bold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/40 focus:border-rose-500 transition-all cursor-pointer"
              />
            </div>
          </div>

          <p v-if="validationErrors.dates" class="text-[11px] font-bold text-rose-500 flex items-center gap-1 mt-1">
            <i class="mdi mdi-alert-circle text-sm"></i> {{ validationErrors.dates }}
          </p>
        </div>

        <div class="h-px bg-slate-100 dark:bg-slate-700/60" />

        <!-- Step 3: Shift & Location Settings -->
        <div class="space-y-3">
          <label class="block text-[11px] font-black uppercase text-slate-600 dark:text-slate-300 tracking-wider">
            3. Shift Pattern & Location
          </label>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
              <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400">
                Shift Pattern
              </label>
              <CSelect
                v-model="selectedShift"
                :options="shiftOptions"
                placeholder="Select Shift"
                :clearable="false"
              />
            </div>
            <div class="space-y-1.5">
              <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400">
                Work Site Location
              </label>
              <CSelect
                v-model="selectedLocation"
                :options="locationOptions"
                placeholder="Select Site Location"
                :clearable="false"
              />
            </div>
          </div>
        </div>

        <div class="h-px bg-slate-100 dark:bg-slate-700/60" />

        <!-- Step 4: Remarks / Instructions -->
        <div class="space-y-2.5">
          <div class="flex items-center justify-between">
            <label class="block text-[11px] font-black uppercase text-slate-600 dark:text-slate-300 tracking-wider">
              4. Remarks & Instructions
            </label>
            <!-- Quick Remarks Preset Chips -->
            <div class="flex items-center gap-1">
              <button
                type="button"
                class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-slate-700/70 hover:bg-rose-50 text-slate-600 dark:text-slate-300 hover:text-rose-600 transition-colors cursor-pointer"
                @click="appendRemark('Regular Schedule')"
              >
                + Regular
              </button>
              <button
                type="button"
                class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-slate-700/70 hover:bg-rose-50 text-slate-600 dark:text-slate-300 hover:text-rose-600 transition-colors cursor-pointer"
                @click="appendRemark('Shift Rotation')"
              >
                + Rotation
              </button>
              <button
                type="button"
                class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-slate-700/70 hover:bg-rose-50 text-slate-600 dark:text-slate-300 hover:text-rose-600 transition-colors cursor-pointer"
                @click="appendRemark('Overtime Coverage')"
              >
                + OT Coverage
              </button>
            </div>
          </div>
          <textarea
            v-model="notes"
            rows="3"
            placeholder="Provide handover notes, instructions, or rationale for these assigned schedules..."
            class="w-full p-3 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700/80 focus:border-rose-500 dark:focus:border-rose-500 focus:outline-none dark:text-white transition-colors"
          ></textarea>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-700/70 pt-4 mt-2">
          <button 
            type="button"
            class="px-4 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 dark:hover:text-white transition-colors cursor-pointer"
            @click="resetForm"
          >
            Clear Settings
          </button>
          
          <button 
            type="button"
            class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-black shadow-md shadow-rose-900/10 transition-all hover:shadow-lg active:scale-95 border border-rose-500/20 cursor-pointer inline-flex items-center gap-1.5"
            @click="generatePreview"
          >
            <i class="mdi mdi-play-circle-outline text-sm"></i>
            <span>Apply Schedule Preview</span>
          </button>
        </div>
      </section>

      <!-- Right Panel: Preview & Validation (5 cols) -->
      <section class="lg:col-span-5 flex flex-col gap-6">
        <!-- Roster Preview Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs p-5 md:p-6 flex flex-col min-h-105">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-xs font-black uppercase tracking-wider text-slate-400 dark:text-slate-500 flex items-center gap-2">
              <span class="w-5 h-5 rounded-full bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 flex items-center justify-center text-[10px] font-black border border-rose-100 dark:border-rose-900/40">2</span>
              Roster Preview & Validation
            </h2>
            <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500">
              Step 2 of 2
            </span>
          </div>

          <!-- Generating Loader -->
          <div v-if="isGenerating" class="flex-1 flex flex-col items-center justify-center py-16">
            <i class="mdi mdi-loading mdi-spin text-3xl text-rose-600 dark:text-rose-400 mb-2"></i>
            <span class="text-xs font-bold text-slate-500 dark:text-slate-400">Processing shift rules & checking conflicts...</span>
          </div>

          <!-- Empty Preview state -->
          <div v-else-if="!showPreview" class="flex-1 flex flex-col items-center justify-center text-center py-14 px-4 border-2 border-dashed border-slate-200/80 dark:border-slate-700/80 rounded-2xl">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-900/80 flex items-center justify-center mb-3 text-slate-400 dark:text-slate-500">
              <i class="mdi mdi-calendar-search text-2xl"></i>
            </div>
            <h3 class="text-xs font-black text-slate-800 dark:text-white uppercase tracking-wider">No Preview Applied</h3>
            <p class="text-[11px] text-slate-400 dark:text-slate-500 font-semibold mt-1 max-w-60">
              Configure team members and date duration on the left, then click <strong class="text-rose-600 dark:text-rose-400">"Apply Schedule Preview"</strong>.
            </p>
          </div>

          <!-- Roster Preview Content -->
          <div v-else class="flex-1 flex flex-col justify-between space-y-4">
            <div class="space-y-3.5 overflow-y-auto max-h-95 pr-1 scrollbar-thin">
              <!-- Validation Warnings (if any) -->
              <div v-if="validationLogs.length > 0" class="p-3.5 bg-amber-500/10 text-amber-800 dark:text-amber-300 border border-amber-500/20 rounded-xl space-y-1.5">
                <h4 class="text-xs font-black uppercase tracking-wider flex items-center gap-1.5 text-amber-700 dark:text-amber-400">
                  <i class="mdi mdi-alert text-base"></i> Shift Notice ({{ validationLogs.length }})
                </h4>
                <ul class="list-disc pl-4 text-[10px] font-semibold space-y-0.5">
                  <li v-for="(log, idx) in validationLogs" :key="idx">{{ log }}</li>
                </ul>
              </div>

              <!-- Summary Metrics -->
              <div class="grid grid-cols-2 gap-2 bg-slate-50 dark:bg-slate-900/40 p-3.5 rounded-xl border border-slate-200/60 dark:border-slate-700/60">
                <div class="text-[10px] font-bold text-slate-500">Selected Members: <span class="text-slate-800 dark:text-slate-100 font-black ml-1">{{ selectedEmployeeIds.length }}</span></div>
                <div class="text-[10px] font-bold text-slate-500">Days Scheduled: <span class="text-slate-800 dark:text-slate-100 font-black ml-1">{{ totalDaysScheduled }}</span></div>
                <div class="text-[10px] font-bold text-slate-500 col-span-2 mt-1 truncate">Shift: <span class="text-rose-600 dark:text-rose-400 font-black ml-1">{{ selectedShift }}</span></div>
                <div class="text-[10px] font-bold text-slate-500 col-span-2 truncate">Location: <span class="text-slate-700 dark:text-slate-300 font-black ml-1">{{ selectedLocation }}</span></div>
              </div>

              <!-- Preview shifts scroll -->
              <div class="space-y-2.5">
                <div class="flex items-center justify-between">
                  <h4 class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Assignment Preview</h4>
                  <span class="text-[10px] font-bold text-slate-400">{{ totalAssignmentsCount }} total entries</span>
                </div>

                <div 
                  v-for="empId in selectedEmployeeIds" 
                  :key="empId"
                  class="p-3 bg-white dark:bg-slate-800/80 border border-slate-200/70 dark:border-slate-700/80 rounded-xl space-y-2 shadow-2xs"
                >
                  <div class="flex items-center justify-between">
                    <div class="text-xs font-black text-slate-800 dark:text-white flex items-center gap-1.5">
                      <i class="mdi mdi-account-circle text-sm text-rose-600 dark:text-rose-400"></i>
                      <span>{{ getEmployeeName(empId) }}</span>
                    </div>
                    <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                      {{ enumeratedDates.length }} days
                    </span>
                  </div>

                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                    <div 
                      v-for="date in enumeratedDates" 
                      :key="date"
                      class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-800 text-[10px] font-bold"
                    >
                      <span class="text-slate-500">{{ date }}</span>
                      <span class="text-rose-600 dark:text-rose-400 font-extrabold truncate max-w-28">{{ selectedShift }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Confirm & Actions -->
            <div class="border-t border-slate-100 dark:border-slate-700/70 pt-4 mt-2 flex items-center justify-end gap-2.5">
              <button 
                type="button" 
                class="px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                @click="showPreview = false"
              >
                Go Back
              </button>
              <button 
                type="button" 
                class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-black shadow-md shadow-rose-900/10 transition-all hover:shadow-lg active:scale-95 border border-rose-500/20 cursor-pointer inline-flex items-center gap-1.5"
                :disabled="isSaving"
                @click="saveRoster"
              >
                <i v-if="isSaving" class="mdi mdi-loading mdi-spin mr-1"></i>
                <i v-else class="mdi mdi-check-circle-outline"></i>
                <span>{{ isSaving ? 'Saving Schedules...' : 'Confirm & Save Schedules' }}</span>
              </button>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from "vue";
import { useRouter } from "vue-router";
import { useToast } from "vue-toastification";
import { useStaffSchedulerApi } from "../../api/staff_scheduler.api";
import HeaderBanner from "@/src/components/HeaderBanner.vue";
import CSelect from "@/src/components/select/CSelect.vue";
import type { RosterEmployee } from "../../types/types.staff_scheduler";

const router = useRouter();
const toast = useToast();
const apiRequest = useStaffSchedulerApi();

// Breadcrumbs configuration
const breadcrumbs = [
  { label: "Staff Scheduler", link: "/manager/staff-scheduler/duty-roster" },
  { label: "Assign Shifts" }
];

// Format Date YYYY-MM-DD
function formatDate(d: Date): string {
  const yyyy = d.getFullYear();
  const mm = String(d.getMonth() + 1).padStart(2, "0");
  const dd = String(d.getDate()).padStart(2, "0");
  return `${yyyy}-${mm}-${dd}`;
}

function getWeekRange(offsetWeeks = 0) {
  const now = new Date();
  const day = now.getDay();
  const diffToMonday = (day === 0 ? -6 : 1 - day) + (offsetWeeks * 7);
  const monday = new Date(now.getFullYear(), now.getMonth(), now.getDate() + diffToMonday);
  const friday = new Date(monday.getFullYear(), monday.getMonth(), monday.getDate() + 4);
  return {
    start: formatDate(monday),
    end: formatDate(friday)
  };
}

const initialWeekRange = getWeekRange(0);

// Form States
const employeesList = ref<RosterEmployee[]>([]);
const employeeSearch = ref("");
const selectedEmployeeIds = ref<(string | number)[]>([]);
const startDate = ref(initialWeekRange.start);
const endDate = ref(initialWeekRange.end);
const selectedShift = ref("Morning Shift");
const selectedLocation = ref("Main Office");
const notes = ref("");

// Filter metadata
const shiftOptions = ref<{ value: string; label: string }[]>([]);
const locationOptions = ref<{ value: string; label: string }[]>([]);

// UI States
const isGenerating = ref(false);
const isSaving = ref(false);
const showPreview = ref(false);
const validationLogs = ref<string[]>([]);
const validationErrors = ref<{ employees?: string; dates?: string }>({});

// Format Human Readable Date
function formatHumanDate(dateStr: string): string {
  if (!dateStr) return "";
  try {
    const parts = dateStr.split("-").map(Number);
    const d = new Date(parts[0], parts[1] - 1, parts[2]);
    const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    const weekdays = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
    return `${weekdays[d.getDay()]}, ${months[d.getMonth()]} ${d.getDate()}`;
  } catch {
    return dateStr;
  }
}

// Quick Presets
function setThisWeek() {
  const range = getWeekRange(0);
  startDate.value = range.start;
  endDate.value = range.end;
}

function setNextWeek() {
  const range = getWeekRange(1);
  startDate.value = range.start;
  endDate.value = range.end;
}

function setCurrentCutoff() {
  const now = new Date();
  const year = now.getFullYear();
  const month = now.getMonth();
  const date = now.getDate();
  
  if (date <= 15) {
    startDate.value = `${year}-${String(month + 1).padStart(2, "0")}-01`;
    endDate.value = `${year}-${String(month + 1).padStart(2, "0")}-15`;
  } else {
    const lastDay = new Date(year, month + 1, 0).getDate();
    startDate.value = `${year}-${String(month + 1).padStart(2, "0")}-16`;
    endDate.value = `${year}-${String(month + 1).padStart(2, "0")}-${lastDay}`;
  }
}

function setFullMonth() {
  const now = new Date();
  const year = now.getFullYear();
  const month = now.getMonth();
  const lastDay = new Date(year, month + 1, 0).getDate();
  
  startDate.value = `${year}-${String(month + 1).padStart(2, "0")}-01`;
  endDate.value = `${year}-${String(month + 1).padStart(2, "0")}-${lastDay}`;
}

function appendRemark(text: string) {
  if (!notes.value) {
    notes.value = text;
  } else if (!notes.value.includes(text)) {
    notes.value += ` • ${text}`;
  }
}

// Filtered employee list based on search query
const filteredEmployeesList = computed(() => {
  if (!employeeSearch.value.trim()) return employeesList.value;
  const q = employeeSearch.value.toLowerCase().trim();
  return employeesList.value.filter((e) => {
    const nameMatch = (e.name || "").toLowerCase().includes(q);
    const empidMatch = (e.empid || String(e.id)).toLowerCase().includes(q);
    const posMatch = (e.position || "").toLowerCase().includes(q);
    return nameMatch || empidMatch || posMatch;
  });
});

const isAllSelected = computed(() => {
  return employeesList.value.length > 0 && selectedEmployeeIds.value.length === employeesList.value.length;
});

// Helper for dates enumeration
const enumeratedDates = computed(() => {
  if (!startDate.value || !endDate.value) return [];
  const start = new Date(startDate.value + "T00:00:00");
  const end = new Date(endDate.value + "T00:00:00");
  const dates: string[] = [];
  
  const cur = new Date(start);
  while (cur <= end) {
    dates.push(formatDate(cur));
    cur.setDate(cur.getDate() + 1);
  }
  return dates;
});

const totalDaysScheduled = computed(() => enumeratedDates.value.length);
const totalAssignmentsCount = computed(() => selectedEmployeeIds.value.length * enumeratedDates.value.length);

onMounted(async () => {
  try {
    const rosterRes = await apiRequest.getRosterData({ page: 1, entries: 50, team_only: 1 });
    employeesList.value = rosterRes.employees || [];
    
    const sRes = await apiRequest.getShifts();
    shiftOptions.value = (sRes.shifts || []).map((s: any) => ({
      value: s.name || s.type || `Shift #${s.id}`,
      label: s.time ? `${s.name || s.type} (${s.time})` : (s.name || s.type)
    }));
    selectedShift.value = shiftOptions.value?.[0]?.value || "Morning Shift";
    
    const lRes = await apiRequest.getLocations();
    locationOptions.value = (lRes.locations || []).map((l: any) => ({
      value: l.name || `Location #${l.id}`,
      label: l.name || `Location #${l.id}`
    }));
    selectedLocation.value = locationOptions.value?.[0]?.value || "Main Office";
  } catch (err) {
    console.error("Error loading roster assign page metadata:", err);
  }
});

// Toggle selections
function toggleEmployeeSelection(empId: string | number) {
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

function getEmployeeName(empId: string | number) {
  const emp = employeesList.value.find((e) => e.id === empId);
  return emp ? emp.name : String(empId);
}

function resetForm() {
  selectedEmployeeIds.value = [];
  employeeSearch.value = "";
  setThisWeek();
  notes.value = "";
  validationErrors.value = {};
  showPreview.value = false;
}

// Generate schedule preview and check validation rules
async function generatePreview() {
  validationErrors.value = {};
  let valid = true;
  
  if (selectedEmployeeIds.value.length === 0) {
    validationErrors.value.employees = "Please select at least one team member.";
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
  
  // Validation checks simulation
  await new Promise((resolve) => setTimeout(resolve, 350));
  isGenerating.value = false;
  
  const logs: string[] = [];
  
  // Rule 1: check if rest day is being scheduled
  if (selectedShift.value === "Rest Day") {
    logs.push("Rest Days scheduled. Shifts will register as Rest Days (No standard hours).");
  } else {
    // Check if dates overlap weekends
    enumeratedDates.value.forEach((d) => {
      const day = new Date(d + "T00:00:00").getDay();
      if (day === 0 || day === 6) {
        logs.push(`Weekend assignment: You are assigning a working shift on weekend (${d}).`);
      }
    });
  }

  // Rule 2: Overlap check with approved leaves (sample mock for EMP-003)
  selectedEmployeeIds.value.forEach((empId) => {
    const empName = getEmployeeName(empId);
    if (empId === "EMP-003" || empId === 3) {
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
    for (const empId of selectedEmployeeIds.value) {
      for (const d of enumeratedDates.value) {
        await apiRequest.saveShiftAssignment(empId, d, {
          shiftName: selectedShift.value,
          location: selectedLocation.value,
          notes: notes.value,
          status: "Draft"
        });
      }
    }
    
    toast.success(`Successfully assigned roster shifts to ${selectedEmployeeIds.value.length} team members.`);
    isSaving.value = false;
    
    // Redirect back to main roster
    router.push("/manager/staff-scheduler/duty-roster");
  } catch (err: any) {
    console.error("Save roster error:", err);
    toast.error(err?.response?.data?.message || err?.message || "Failed to commit shift assignments.");
    isSaving.value = false;
  }
}
</script>

<style>
/* Clean integration for VDatePicker within modern form inputs */
.mx-datepicker {
  width: 100% !important;
}
.mx-input-wrapper {
  width: 100% !important;
}
.mx-input {
  box-shadow: none !important;
  font-family: inherit !important;
}
.dark .mx-input {
  background-color: rgb(30 41 59) !important;
  color: rgb(241 245 249) !important;
  border-color: rgb(51 65 85 / 0.8) !important;
}
.dark .mx-datepicker-popup {
  background-color: rgb(30 41 59) !important;
  border-color: rgb(51 65 85) !important;
  color: rgb(241 245 249) !important;
}
.dark .mx-calendar-content .cell {
  color: rgb(203 213 225) !important;
}
.dark .mx-calendar-content .cell:hover {
  background-color: rgb(51 65 85) !important;
  color: #fff !important;
}
.dark .mx-calendar-content .cell.active {
  background-color: rgb(225 29 72) !important; /* Rose 600 */
  color: #fff !important;
}
</style>