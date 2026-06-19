<template>
  <Modal
    v-model:show="visible"
    dialogClass="max-w-lg overflow-hidden flex flex-col max-h-[90vh]"
  >
    <template v-if="employee && details">
      <!-- Header -->
      <div class="shrink-0 px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/30">
        <div>
          <h2 class="text-base font-black text-slate-900 dark:text-white uppercase tracking-wider">
            {{ isEditing ? 'Edit Assignment' : (isSwapping ? 'Swap Shift Assignment' : 'Schedule Inspector') }}
          </h2>
          <p class="text-xs text-slate-600 dark:text-slate-300 font-semibold mt-0.5">
            {{ formatDateLabel(date) }}
          </p>
        </div>
        <button
          type="button"
          class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-500 hover:text-slate-800 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
          @click="handleClose"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Content Area -->
      <div class="flex-1 overflow-y-auto p-6 space-y-6">
        <!-- Employee Info -->
        <div class="flex items-center gap-4 bg-slate-50 dark:bg-slate-900/40 p-4 rounded-xl border border-slate-200/60 dark:border-slate-700">
          <div class="w-11 h-11 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-sm font-black text-slate-700 dark:text-slate-300">
            {{ employee.name.charAt(0) }}{{ employee.name.split(' ')[1]?.charAt(0) || '' }}
          </div>
          <div>
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">{{ employee.name }}</h3>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mt-0.5">{{ employee.id }}</p>
            <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">{{ employee.position }} • {{ employee.department }}</p>
          </div>
        </div>

        <!-- Standard Shift Info View -->
        <div v-if="!isEditing && !isSwapping" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <span class="detail-label">Assigned Shift</span>
              <div class="mt-1 font-bold text-sm text-slate-900 dark:text-white flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full shrink-0" :class="getShiftDotClass(details.shiftCode)"></span>
                {{ details.shiftName }}
              </div>
            </div>
            <div>
              <span class="detail-label">Schedule Hours</span>
              <div class="mt-1 text-sm text-slate-700 dark:text-slate-200 font-semibold">
                {{ details.timeRange }}
              </div>
            </div>
            <div>
              <span class="detail-label">Location / Site</span>
              <div class="mt-1 text-sm text-slate-700 dark:text-slate-200 font-semibold flex items-center gap-1">
                <i class="mdi mdi-map-marker text-slate-500 dark:text-slate-400"></i>
                {{ details.location }}
              </div>
            </div>
            <div>
              <span class="detail-label">Supervisor</span>
              <div class="mt-1 text-sm text-slate-700 dark:text-slate-200 font-semibold">
                {{ details.supervisor }}
              </div>
            </div>
          </div>

          <div>
            <span class="detail-label">Approval Status</span>
            <div class="mt-1.5">
              <span
                class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider border"
                :class="getStatusBadgeClass(details.status)"
              >
                {{ details.status }}
              </span>
            </div>
          </div>

          <div>
            <span class="detail-label">Schedule Notes</span>
            <p class="mt-1.5 text-sm text-slate-700 dark:text-slate-300 bg-slate-50 dark:bg-slate-900/60 p-3 rounded-lg border border-slate-200 dark:border-slate-700 leading-relaxed">
              {{ details.notes || 'No notes added for this assignment.' }}
            </p>
          </div>

          <div class="border-t border-slate-100 dark:border-slate-700 pt-4">
            <span class="detail-label">Update Logs & History</span>
            <div class="mt-3 space-y-3">
              <div
                v-for="(log, idx) in details.history"
                :key="idx"
                class="flex gap-3 text-xs"
              >
                <div class="flex flex-col items-center">
                  <div class="w-2 h-2 rounded-full bg-slate-400 dark:bg-slate-500 mt-1"></div>
                  <div v-if="idx < details.history.length - 1" class="w-0.5 grow bg-slate-200 dark:bg-slate-600 my-1"></div>
                </div>
                <div>
                  <div class="text-slate-900 dark:text-white font-bold">{{ log.action }}</div>
                  <div class="text-slate-600 dark:text-slate-400 mt-0.5 font-medium">
                    by {{ log.user }} on {{ log.date }}
                  </div>
                </div>
              </div>
              <div v-if="!details.history || details.history.length === 0" class="text-xs text-slate-500 dark:text-slate-400 italic">
                No adjustments logged.
              </div>
            </div>
          </div>
        </div>

        <!-- Edit Form -->
        <div v-else-if="isEditing" class="space-y-4">
          <div>
            <label class="form-label">Shift Type</label>
            <select v-model="editState.shiftName" class="form-select mt-1">
              <option value="Morning Shift">Morning Shift (08:00 AM - 05:00 PM)</option>
              <option value="Night Shift">Night Shift (10:00 PM - 07:00 AM)</option>
              <option value="Work From Home">Work From Home (09:00 AM - 06:00 PM)</option>
              <option value="Rest Day">Rest Day</option>
              <option value="On Leave">On Leave</option>
            </select>
          </div>
          <div>
            <label class="form-label">Work Location</label>
            <select v-model="editState.location" class="form-select mt-1">
              <option value="Main Office">Main Office</option>
              <option value="Warehouse A">Warehouse A</option>
              <option value="Remote">Remote / Home Office</option>
            </select>
          </div>
          <div>
            <label class="form-label">Schedule Status</label>
            <select
              v-model="editState.status"
              class="form-select mt-1"
              :disabled="editState.shiftName === 'Rest Day' || editState.shiftName === 'On Leave'"
            >
              <option value="Scheduled">Scheduled</option>
              <option value="Approved">Approved</option>
              <option value="Pending">Pending Approval</option>
            </select>
          </div>
          <div>
            <label class="form-label">Internal Notes / Reason</label>
            <textarea
              v-model="editState.notes"
              rows="3"
              placeholder="e.g. Assigned to operational coverage, annual leaves, WFH pilot project..."
              class="form-textarea mt-1"
            ></textarea>
          </div>
        </div>

        <!-- Swap Form -->
        <div v-else-if="isSwapping" class="space-y-4 bg-amber-500/2 dark:bg-amber-950/2 border border-amber-500/20 p-4 rounded-xl">
          <div class="text-sm font-semibold text-slate-800 dark:text-slate-200 flex items-center gap-1.5 mb-2">
            <i class="mdi mdi-swap-horizontal text-lg text-amber-500"></i>
            <span>Configure Shift Swap parameters</span>
          </div>
          <div>
            <label class="form-label">Swap With Employee</label>
            <select v-model="swapState.targetEmployeeId" class="form-select mt-1">
              <option value="" disabled>Select target employee...</option>
              <option v-for="e in otherEmployees" :key="e.id" :value="e.id">
                {{ e.name }} ({{ e.id }})
              </option>
            </select>
          </div>
          <div>
            <label class="form-label">Swap With Date</label>
            <select v-model="swapState.targetDate" class="form-select mt-1">
              <option value="" disabled>Select target date...</option>
              <option v-for="d in availableSwapDates" :key="d" :value="d">
                {{ formatDateLabel(d) }}
              </option>
            </select>
          </div>
          <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 font-medium leading-relaxed">
            * Shift swaps exchange schedule details between these two cells. Update log history entries will be written automatically.
          </p>
        </div>
      </div>

      <!-- Footer -->
      <div class="shrink-0 px-6 py-4 border-t border-slate-100 dark:border-slate-700 flex items-center justify-end gap-2 bg-slate-50/50 dark:bg-slate-900/30">
        <template v-if="!isEditing && !isSwapping">
          <button
            v-if="details.shiftCode !== 'NONE'"
            type="button"
            class="px-4 py-2 border border-rose-200 dark:border-rose-800 rounded-lg text-xs font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-500 hover:text-white dark:hover:bg-rose-700 dark:hover:text-white transition-all cursor-pointer mr-auto"
            @click="triggerDelete"
          >
            Remove Schedule
          </button>
          <button
            v-if="details.shiftCode !== 'NONE'"
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-600 rounded-lg text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
            @click="startSwap"
          >
            Swap Shift
          </button>
          <button
            type="button"
            class="px-5 py-2 bg-slate-800 dark:bg-slate-200 hover:bg-slate-700 dark:hover:bg-white text-white dark:text-slate-900 rounded-lg text-xs font-bold transition-colors cursor-pointer"
            @click="startEdit"
          >
            Adjust Shift
          </button>
        </template>

        <template v-else-if="isEditing">
          <button
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-600 rounded-lg text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
            @click="isEditing = false"
          >
            Cancel
          </button>
          <button
            type="button"
            class="px-5 py-2 bg-teal-600 hover:bg-teal-500 text-white rounded-lg text-xs font-bold transition-colors shadow-sm"
            @click="saveEdit"
          >
            Save Changes
          </button>
        </template>

        <template v-else-if="isSwapping">
          <button
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-600 rounded-lg text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
            @click="isSwapping = false"
          >
            Cancel
          </button>
          <button
            type="button"
            class="px-5 py-2 bg-amber-600 hover:bg-amber-500 text-white rounded-lg text-xs font-bold transition-colors shadow-sm"
            :disabled="!swapState.targetEmployeeId || !swapState.targetDate"
            :class="{ 'opacity-50 cursor-not-allowed': !swapState.targetEmployeeId || !swapState.targetDate }"
            @click="saveSwap"
          >
            Confirm Swap
          </button>
        </template>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref, watch, computed } from "vue";
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
  isOpen: {
    type: Boolean,
    required: true
  },
  employee: {
    type: Object,
    default: null
  },
  date: {
    type: String,
    default: ""
  },
  details: {
    type: Object,
    default: () => ({
      shiftName: "Unassigned",
      shiftCode: "NONE",
      timeRange: "N/A",
      location: "N/A",
      status: "Missing Schedule",
      supervisor: "Unassigned",
      notes: "",
      history: []
    })
  },
  allEmployees: {
    type: Array,
    default: () => []
  },
  activePeriodDays: {
    type: Array,
    default: () => []
  }
});

const emit = defineEmits(["close", "save-assignment", "delete-assignment", "swap-shifts", "toast"]);

const isEditing = ref(false);
const editState = ref({
  shiftName: "Morning Shift",
  location: "Main Office",
  status: "Scheduled",
  notes: ""
});

const isSwapping = ref(false);
const swapState = ref({
  targetEmployeeId: "",
  targetDate: ""
});

const visible = computed({
  get: () => props.isOpen,
  set: (val) => {
    if (!val) handleClose();
  }
});

watch(
  () => props.isOpen,
  (newVal) => {
    if (newVal) {
      isEditing.value = false;
      isSwapping.value = false;
    }
  }
);

const otherEmployees = computed(() => {
  if (!props.employee) return [];
  return props.allEmployees.filter((e) => e.id !== props.employee.id);
});

const availableSwapDates = computed(() => props.activePeriodDays || []);

function formatDateLabel(dateStr) {
  if (!dateStr) return "";
  const d = new Date(dateStr);
  return d.toLocaleDateString("en-US", { weekday: "long", month: "short", day: "numeric", year: "numeric" });
}

function handleClose() {
  if (isEditing.value) {
    isEditing.value = false;
  } else if (isSwapping.value) {
    isSwapping.value = false;
  } else {
    emit("close");
  }
}

function startEdit() {
  editState.value = {
    shiftName: props.details.shiftName === "Unassigned" || props.details.shiftCode === "NONE" ? "Morning Shift" : props.details.shiftName,
    location: props.details.location === "N/A" ? (props.employee?.location || "Main Office") : props.details.location,
    status: props.details.status === "Missing Schedule" ? "Scheduled" : props.details.status,
    notes: props.details.notes || ""
  };
  isEditing.value = true;
}

function saveEdit() {
  emit("save-assignment", {
    employeeId: props.employee.id,
    date: props.date,
    shiftName: editState.value.shiftName,
    location: editState.value.location,
    status: editState.value.status,
    supervisor: props.details.supervisor === "Unassigned" ? "James Harrison" : props.details.supervisor,
    notes: editState.value.notes
  });
  isEditing.value = false;
}

function startSwap() {
  swapState.value = { targetEmployeeId: "", targetDate: props.date };
  isSwapping.value = true;
}

function saveSwap() {
  emit("swap-shifts", props.employee.id, props.date, swapState.value.targetEmployeeId, swapState.value.targetDate);
  isSwapping.value = false;
  emit("close");
}

function triggerDelete() {
  if (confirm(`Are you sure you want to remove ${props.employee?.name}'s duty schedule on ${props.date}?`)) {
    emit("delete-assignment", props.employee.id, props.date);
  }
}

function getShiftDotClass(code) {
  switch (code) {
    case "MORN": return "bg-blue-500";
    case "NGHT": return "bg-indigo-500";
    case "REST": return "bg-slate-400";
    case "LEAV": return "bg-rose-500";
    case "WFH": return "bg-purple-500";
    default: return "bg-slate-500";
  }
}

function getStatusBadgeClass(status) {
  switch (status) {
    case "Approved":
      return "bg-emerald-50 border-emerald-200 text-emerald-700 dark:bg-emerald-950/20 dark:border-emerald-900/60 dark:text-emerald-400";
    case "Pending":
      return "bg-amber-50 border-amber-200 text-amber-700 dark:bg-amber-950/20 dark:border-amber-900/60 dark:text-amber-400";
    case "Rest Day":
      return "bg-slate-100 border-slate-200 text-slate-700 dark:bg-slate-700 dark:border-slate-600 dark:text-slate-200";
    case "Leave":
      return "bg-rose-50 border-rose-200 text-rose-700 dark:bg-rose-950/40 dark:border-rose-800 dark:text-rose-300";
    default:
      return "bg-blue-50 border-blue-200 text-blue-700 dark:bg-blue-950/20 dark:border-blue-900/60 dark:text-blue-400";
  }
}
</script>

<style scoped>
.detail-label {
  font-size: 11px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: rgb(100 116 139);
}
:global(.dark) .detail-label {
  color: rgb(148 163 184);
}
.form-label {
  font-size: 11px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: rgb(100 116 139);
}
:global(.dark) .form-label {
  color: rgb(148 163 184);
}
.form-select {
  width: 100%;
  padding: 0.625rem 0.75rem;
  border-radius: 0.5rem;
  border: 1px solid rgb(226 232 240);
  background-color: rgb(248 250 252);
  font-size: 0.875rem;
  line-height: 1.25rem;
  color: rgb(51 65 85);
  outline: 2px solid transparent;
  outline-offset: 2px;
  transition: all 0.15s ease;
  cursor: pointer;
}
:global(.dark) .form-select {
  border-color: rgb(51 65 85);
  background-color: rgb(15 23 42);
  color: rgb(226 232 240);
}
.form-select:focus {
  border-color: rgb(20 184 166);
  box-shadow: 0 0 0 4px rgb(20 184 166 / 0.1);
}
.form-textarea {
  width: 100%;
  padding: 0.625rem 0.75rem;
  border-radius: 0.5rem;
  border: 1px solid rgb(226 232 240);
  background-color: rgb(248 250 252);
  font-size: 0.875rem;
  line-height: 1.25rem;
  color: rgb(51 65 85);
  outline: 2px solid transparent;
  outline-offset: 2px;
  transition: all 0.15s ease;
}
:global(.dark) .form-textarea {
  border-color: rgb(51 65 85);
  background-color: rgb(15 23 42);
  color: rgb(226 232 240);
}
.form-textarea:focus {
  border-color: rgb(20 184 166);
  box-shadow: 0 0 0 4px rgb(20 184 166 / 0.1);
}
.form-textarea::placeholder {
  color: rgb(148 163 184);
}
</style>
