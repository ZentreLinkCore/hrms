<template>
  <Modal :show="show" @update:show="$emit('update:show', $event)" dialogClass="max-w-lg">
    <form @submit.prevent="handleSubmit" class="flex flex-col">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <i class="mdi mdi-plus-box-multiple text-xl text-blue-600 dark:text-blue-400"></i>
          <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">File Timesheet Adjustment</h3>
        </div>
        <button 
          type="button"
          @click="close"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="px-6 py-5 space-y-4 text-xs overflow-y-auto max-h-[70vh] text-slate-700 dark:text-slate-355">
        
        <!-- Employee Selection -->
        <div class="flex flex-col gap-1.5">
          <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
            Select Employee *
          </label>
          <select
            v-model="form.empid"
            required
            @change="handleEmployeeChange"
            class="w-full px-3.5 py-2.5 bg-slate-50 hover:bg-slate-100/50 focus:bg-white dark:bg-slate-950/40 dark:hover:bg-slate-950/60 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer"
          >
            <option value="" disabled>-- Select Employee --</option>
            <option 
              v-for="emp in employees" 
              :key="emp.empid" 
              :value="emp.empid"
            >
              {{ emp.fullname }} ({{ emp.empid }}) • {{ emp.unit }}
            </option>
          </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <!-- Adjustment Type -->
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              Adjustment Type *
            </label>
            <select
              v-model="form.adjustment_type"
              required
              @change="handleTypeChange"
              class="w-full px-3.5 py-2.5 bg-slate-50 hover:bg-slate-100/50 focus:bg-white dark:bg-slate-950/40 dark:hover:bg-slate-950/60 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer"
            >
              <option value="Change Shift">Change Shift</option>
              <option value="Logsheet">Logsheet (Missed logs)</option>
              <option value="Overtime">Overtime Claim</option>
              <option value="Official Business Trip">Official Business</option>
              <option value="Leaves">Leaves Correction</option>
            </select>
          </div>

          <!-- Target Date -->
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              Target Date *
            </label>
            <input
              v-model="form.date"
              type="date"
              required
              class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white dark:bg-slate-950/40 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
            />
          </div>
        </div>

        <div class="h-px bg-slate-100 dark:bg-slate-800/80 my-2"></div>

        <!-- DYNAMIC FIELDS -->
        
        <!-- 1. Overtime dynamic fields -->
        <div v-if="form.adjustment_type === 'Overtime'" class="grid grid-cols-2 gap-4 animate-fade-in">
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              Claimed OT Hours *
            </label>
            <input
              v-model.number="dynamicFields.ot_hours"
              type="number"
              step="0.5"
              min="0.5"
              required
              @input="generateDetails"
              class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white dark:bg-slate-950/40 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
            />
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              OT Type *
            </label>
            <select
              v-model="dynamicFields.ot_type"
              @change="generateDetails"
              class="w-full px-3.5 py-2.5 bg-slate-50 hover:bg-slate-100/50 focus:bg-white dark:bg-slate-950/40 dark:hover:bg-slate-950/60 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer"
            >
              <option value="Regular Day">Regular Work Day OT</option>
              <option value="Rest Day">Rest Day OT</option>
              <option value="Special Holiday">Special Holiday OT</option>
              <option value="Legal Holiday">Legal Holiday OT</option>
            </select>
          </div>
        </div>

        <!-- 2. Change Shift dynamic fields -->
        <div v-if="form.adjustment_type === 'Change Shift'" class="grid grid-cols-2 gap-4 animate-fade-in">
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              Original Shift Schedule
            </label>
            <input
              v-model="dynamicFields.original_shift"
              type="text"
              placeholder="e.g. Regular (08:00 - 17:00)"
              @input="generateDetails"
              class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white dark:bg-slate-950/40 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
            />
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              New Shift Schedule *
            </label>
            <input
              v-model="dynamicFields.new_shift"
              type="text"
              placeholder="e.g. Night (22:00 - 07:00)"
              required
              @input="generateDetails"
              class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white dark:bg-slate-950/40 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
            />
          </div>
        </div>

        <!-- 3. Logsheet dynamic fields -->
        <div v-if="form.adjustment_type === 'Logsheet'" class="grid grid-cols-2 gap-4 animate-fade-in">
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              Punch Type *
            </label>
            <select
              v-model="dynamicFields.punch_type"
              @change="generateDetails"
              class="w-full px-3.5 py-2.5 bg-slate-50 hover:bg-slate-100/50 focus:bg-white dark:bg-slate-950/40 dark:hover:bg-slate-950/60 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer"
            >
              <option value="Time-In">Missed Time-In (08:00)</option>
              <option value="Time-Out">Missed Time-Out (17:00)</option>
              <option value="Break-Out">Missed Break-Out</option>
              <option value="Break-In">Missed Break-In</option>
            </select>
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              Actual Time Observed *
            </label>
            <input
              v-model="dynamicFields.actual_time"
              type="time"
              required
              @input="generateDetails"
              class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white dark:bg-slate-950/40 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
            />
          </div>
        </div>

        <!-- 4. Official Business Trip dynamic fields -->
        <div v-if="form.adjustment_type === 'Official Business Trip'" class="grid grid-cols-2 gap-4 animate-fade-in">
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              Destination/Branch *
            </label>
            <input
              v-model="dynamicFields.destination"
              type="text"
              placeholder="e.g. Cebu Corporate HQ"
              required
              @input="generateDetails"
              class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white dark:bg-slate-950/40 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
            />
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              Nature of Visit *
            </label>
            <input
              v-model="dynamicFields.visit_nature"
              type="text"
              placeholder="e.g. Audit Consulting"
              required
              @input="generateDetails"
              class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white dark:bg-slate-950/40 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
            />
          </div>
        </div>

        <!-- 5. Leaves dynamic fields -->
        <div v-if="form.adjustment_type === 'Leaves'" class="grid grid-cols-2 gap-4 animate-fade-in">
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              Credit Offset Qty (Days) *
            </label>
            <input
              v-model.number="dynamicFields.leave_days"
              type="number"
              step="0.5"
              min="0.5"
              required
              @input="generateDetails"
              class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white dark:bg-slate-950/40 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
            />
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
              Leave Category *
            </label>
            <select
              v-model="dynamicFields.leave_type"
              @change="generateDetails"
              class="w-full px-3.5 py-2.5 bg-slate-50 hover:bg-slate-100/50 focus:bg-white dark:bg-slate-950/40 dark:hover:bg-slate-950/60 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all cursor-pointer"
            >
              <option value="Vacation Leave">Vacation Leave (VL)</option>
              <option value="Sick Leave">Sick Leave (SL)</option>
              <option value="Emergency Leave">Emergency Leave (EL)</option>
              <option value="Bereavement Leave">Bereavement Leave</option>
            </select>
          </div>
        </div>

        <!-- Detail Summary (calculated or customized) -->
        <div class="flex flex-col gap-1.5">
          <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
            Adjustment details Summary *
          </label>
          <textarea
            v-model="form.details"
            required
            rows="2"
            placeholder="Auto-generated detailed statement (edit if necessary)..."
            class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white dark:bg-slate-950/40 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 placeholder-slate-400 dark:placeholder-slate-500 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
          ></textarea>
        </div>

        <!-- Reason / Justification -->
        <div class="flex flex-col gap-1.5">
          <label class="text-[10px] font-black uppercase tracking-wider text-slate-450 dark:text-slate-500">
            Reason / Justification *
          </label>
          <textarea
            v-model="form.reason"
            required
            rows="3"
            placeholder="Enter reason for filing this adjustment request..."
            class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white dark:bg-slate-950/40 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-750 dark:text-slate-300 placeholder-slate-400 dark:placeholder-slate-500 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
          ></textarea>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-end gap-2.5 bg-slate-50/50 dark:bg-slate-900/30">
        <button 
          type="button"
          @click="close"
          class="px-4 py-2.5 text-xs font-bold text-slate-750 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all border border-slate-200 dark:border-slate-800 cursor-pointer active:scale-97"
        >
          Close
        </button>
        <button
          type="submit"
          :disabled="isActionLoading"
          class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all duration-150 cursor-pointer disabled:opacity-50 active:scale-97 shadow-md shadow-blue-500/10"
        >
          Submit Adjustment
        </button>
      </div>
    </form>
  </Modal>
</template>

<script setup>
import { reactive, watch } from "vue";
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
  show: { type: Boolean, required: true },
  employees: { type: Array, required: true },
  isActionLoading: { type: Boolean, default: false }
});

const emit = defineEmits(["update:show", "submit"]);

// Initial reactive state
const form = reactive({
  empid: "",
  fullname: "",
  unit: "",
  adjustment_type: "Change Shift",
  date: new Date().toISOString().substring(0, 10),
  details: "",
  reason: ""
});

// Dynamic auxiliary inputs for each type
const dynamicFields = reactive({
  ot_hours: 1,
  ot_type: "Regular Day",
  original_shift: "Regular (08:00 - 17:00)",
  new_shift: "Night Shift (22:00 - 07:00)",
  punch_type: "Time-Out",
  actual_time: "17:00",
  destination: "Cebu Office",
  visit_nature: "Onsite Audit",
  leave_days: 1,
  leave_type: "Vacation Leave"
});

// Reset forms when show state changes
watch(() => props.show, (val) => {
  if (val) {
    form.empid = "";
    form.fullname = "";
    form.unit = "";
    form.adjustment_type = "Change Shift";
    form.date = new Date().toISOString().substring(0, 10);
    form.details = "";
    form.reason = "";
    
    dynamicFields.ot_hours = 1;
    dynamicFields.ot_type = "Regular Day";
    dynamicFields.original_shift = "Regular (08:05 - 17:05)";
    dynamicFields.new_shift = "";
    dynamicFields.punch_type = "Time-Out";
    dynamicFields.actual_time = "";
    dynamicFields.destination = "";
    dynamicFields.visit_nature = "";
    dynamicFields.leave_days = 1;
    dynamicFields.leave_type = "Vacation Leave";
    
    generateDetails();
  }
});

function close() {
  emit("update:show", false);
}

function handleEmployeeChange() {
  const selected = props.employees.find(e => e.empid === form.empid);
  if (selected) {
    form.fullname = selected.fullname;
    form.unit = selected.unit;
  }
  generateDetails();
}

function handleTypeChange() {
  generateDetails();
}

function generateDetails() {
  if (form.adjustment_type === "Overtime") {
    form.details = `Overtime Claim: ${dynamicFields.ot_hours} hour(s) of ${dynamicFields.ot_type} requested for target date ${form.date}.`;
  } else if (form.adjustment_type === "Change Shift") {
    form.details = `Shift Adjustment: Modify shift from [${dynamicFields.original_shift || 'Regular'}] to [${dynamicFields.new_shift || 'Night'}] on ${form.date}.`;
  } else if (form.adjustment_type === "Logsheet") {
    form.details = `Punch correction log: Missed ${dynamicFields.punch_type}. Actual clock observed at ${dynamicFields.actual_time || '--:--'} on ${form.date}.`;
  } else if (form.adjustment_type === "Official Business Trip") {
    form.details = `Official Business Trip adjustment: Onsite destination: ${dynamicFields.destination}. Purpose: ${dynamicFields.visit_nature}.`;
  } else if (form.adjustment_type === "Leaves") {
    form.details = `Leave credit correction: Adjusting ${dynamicFields.leave_type} balance override by adding/deducting ${dynamicFields.leave_days} day(s).`;
  }
}

function handleSubmit() {
  // Enforce employee selection
  if (!form.empid) return;
  emit("submit", { ...form });
}
</script>
