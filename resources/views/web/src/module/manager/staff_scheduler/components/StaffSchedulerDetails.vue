<template>
  <Modal
    :show="isOpen"
    dialog-class="max-w-lg overflow-hidden flex flex-col max-h-[90vh] rounded-2xl"
    @update:show="$emit('close')"
  >
    <template v-if="employee && details">
      <!-- Modal Header -->
      <div class="shrink-0 px-6 py-4.5 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between bg-slate-50/80 dark:bg-slate-900/40">
        <div>
          <h2 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">
            {{ isEditing ? 'Edit Shift Schedule' : 'Schedule Inspector' }}
          </h2>
          <p class="text-xs text-slate-500 dark:text-slate-400 font-extrabold mt-0.5 tracking-wide">
            {{ formatDateLabel(date) }}
          </p>
        </div>
        <button
          type="button"
          class="w-8 h-8 rounded-xl border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Content Area -->
      <div class="flex-1 overflow-y-auto p-6 space-y-5">
        <!-- Employee Profile Block -->
        <div class="flex items-center gap-3.5 bg-slate-50 dark:bg-slate-900/50 p-4 rounded-2xl border border-slate-200/70 dark:border-slate-700/80 shadow-xs">
          <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-100 dark:border-rose-900/50 flex items-center justify-center text-sm font-black text-rose-700 dark:text-rose-400 uppercase shrink-0 shadow-xs">
            {{ employee.name.charAt(0) }}{{ employee.name.split(' ')[1]?.charAt(0) || '' }}
          </div>
          <div class="min-w-0">
            <h3 class="text-sm font-black text-slate-900 dark:text-white truncate">{{ employee.name }}</h3>
            <p class="text-[10px] font-extrabold text-slate-400 dark:text-slate-500 mt-0.5 tracking-wide uppercase">{{ employee.id }}</p>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mt-0.5 truncate">{{ employee.position }} • {{ employee.department }}</p>
          </div>
        </div>

        <!-- Locked Schedule Notice Banner -->
        <div
          v-if="details?.is_locked || employee?.is_locked"
          class="flex items-center gap-2.5 p-3.5 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/50 rounded-xl text-amber-800 dark:text-amber-300 text-xs font-semibold"
        >
          <i class="mdi mdi-lock text-lg text-amber-600 dark:text-amber-400 shrink-0"></i>
          <div>
            <span class="font-black uppercase tracking-wider block text-[10px] text-amber-700 dark:text-amber-400">Roster Locked</span>
            <span>This duty roster schedule is locked for this pay period. Modifications and schedule changes are disabled.</span>
          </div>
        </div>

        <!-- Detail / Info Mode -->
        <div v-if="!isEditing" class="space-y-4">
          <div class="grid grid-cols-2 gap-4 p-4 rounded-2xl bg-white dark:bg-slate-800/80 border border-slate-200/70 dark:border-slate-700/80">
            <div>
              <span class="detail-label">Duty Shift</span>
              <div class="mt-1 font-bold text-xs text-slate-800 dark:text-white flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full shrink-0" :class="getShiftDotClass(details.shiftCode)"></span>
                {{ details.shiftName }}
              </div>
            </div>
            <div>
              <span class="detail-label">Schedule Hours</span>
              <div class="mt-1 text-xs text-slate-600 dark:text-slate-300 font-bold">
                {{ details.timeRange }}
              </div>
            </div>
            <div>
              <span class="detail-label">Location / Site</span>
              <div class="mt-1 text-xs text-slate-600 dark:text-slate-300 font-bold flex items-center gap-1">
                <i class="mdi mdi-map-marker text-rose-500 text-sm"></i>
                {{ details.location }}
              </div>
            </div>
            <div>
              <span class="detail-label">Supervisor</span>
              <div class="mt-1 text-xs text-slate-600 dark:text-slate-300 font-bold">
                {{ details.supervisor || 'James Harrison' }}
              </div>
            </div>
          </div>

          <div>
            <span class="detail-label mb-1.5">Workflow Status</span>
            <div>
              <span
                class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider border inline-flex items-center gap-1"
                :class="getStatusBadgeClass(details.status)"
              >
                <span class="w-1.5 h-1.5 rounded-full" :class="getStatusDotClass(details.status)"></span>
                {{ details.status }}
              </span>
            </div>
          </div>

          <div>
            <span class="detail-label mb-1.5">Schedule Notes / Instructions</span>
            <p class="text-xs text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-900/60 p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-700/80 leading-relaxed font-semibold">
              {{ details.notes || 'No remarks or specific notes added.' }}
            </p>
          </div>
        </div>

        <!-- Edit Form Mode -->
        <div v-else class="space-y-4">
          <!-- Shift Type Dropdown using CSelect -->
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Shift Type</label>
            <CSelect
              v-model="editForm.shiftName"
              :options="shiftOptions"
              placeholder="Select Shift"
              :clearable="false"
            />
          </div>

          <!-- Location Selector using CSelect -->
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Work Location</label>
            <CSelect
              v-model="editForm.location"
              :options="locationOptions"
              placeholder="Select Location"
              :clearable="false"
            />
          </div>

          <!-- Notes Textarea -->
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1.5">Handover Notes / Instructions</label>
            <textarea
              v-model="editForm.notes"
              rows="3"
              placeholder="Add specific site instructions or notes for this shift assignment..."
              class="w-full p-3 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 focus:border-rose-500 dark:focus:border-rose-500 focus:outline-none dark:text-white transition-colors"
            ></textarea>
          </div>
        </div>
      </div>

      <!-- Action Footer -->
      <div class="shrink-0 px-6 py-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/70 dark:bg-slate-900/40 flex items-center justify-between gap-3">
        <!-- Delete Button (Only visible if the schedule on that date is in Draft status and NOT locked) -->
        <button
          v-if="details?.status === 'Draft' && !details?.is_locked && !employee?.is_locked"
          type="button"
          class="flex items-center gap-1.5 px-4 py-2 border border-rose-200 hover:bg-rose-50 dark:border-rose-900/50 dark:hover:bg-rose-950/30 rounded-xl text-xs font-black text-rose-600 dark:text-rose-400 transition-all active:scale-95 cursor-pointer"
          @click="handleDelete"
        >
          <i class="mdi mdi-trash-can-outline text-sm"></i>
          <span>Delete Assignment</span>
        </button>
        <div v-else></div>

        <div class="flex items-center gap-2">
          <!-- Cancel/Back Button -->
          <button
            v-if="isEditing"
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all active:scale-95 cursor-pointer"
            @click="isEditing = false"
          >
            Cancel
          </button>
          
          <!-- Primary Actions (Edit vs Save vs Locked) -->
          <button
            v-if="!isEditing && !details?.is_locked && !employee?.is_locked"
            type="button"
            class="flex items-center gap-1.5 px-4 py-2 bg-slate-900 hover:bg-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl text-xs font-black transition-all active:scale-95 cursor-pointer shadow-xs"
            @click="startEditing"
          >
            <i class="mdi mdi-pencil-outline text-sm"></i>
            <span>Edit Schedule</span>
          </button>
          <button
            v-else-if="isEditing"
            type="button"
            class="flex items-center gap-1.5 px-4 py-2 bg-rose-600 hover:bg-rose-500 text-white rounded-xl text-xs font-black shadow-md hover:shadow-lg transition-all active:scale-95 cursor-pointer"
            @click="handleSave"
          >
            <i class="mdi mdi-content-save-outline text-sm"></i>
            <span>Save Changes</span>
          </button>
          <span
            v-else-if="details?.is_locked || employee?.is_locked"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700"
          >
            <i class="mdi mdi-lock text-xs text-amber-500"></i>
            <span>Locked</span>
          </span>
        </div>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref, watch, computed } from "vue";
import Modal from "@/src/components/Modal.vue";
import CSelect from "@/src/components/select/CSelect.vue";

const props = defineProps({
  isOpen: { type: Boolean, required: true },
  employee: { type: Object, default: null },
  date: { type: String, default: "" },
  details: { type: Object, default: null },
  shiftsList: { type: Array, default: () => [] },
  locationsList: { type: Array, default: () => [] }
});

const emit = defineEmits(["close", "save-assignment", "delete-assignment"]);

const isEditing = ref(false);

const editForm = ref({
  employeeId: "",
  date: "",
  shiftName: "",
  location: "",
  notes: "",
  status: "Draft"
});

const shiftOptions = computed(() => {
  return props.shiftsList.map((s) => ({
    value: s.name,
    label: `${s.name} (${s.time})`
  }));
});

const locationOptions = computed(() => {
  return props.locationsList.map((l) => ({
    value: l.name,
    label: l.name
  }));
});

watch(
  () => props.isOpen,
  (newVal) => {
    if (!newVal) {
      isEditing.value = false;
    }
  }
);

function startEditing() {
  editForm.value = {
    employeeId: props.employee.id,
    date: props.date,
    shiftName: props.details.shiftName,
    location: props.details.location,
    notes: props.details.notes || "",
    status: props.details.status || "Draft"
  };
  isEditing.value = true;
}

function handleSave() {
  emit("save-assignment", editForm.value);
  isEditing.value = false;
}

function handleDelete() {
  emit("delete-assignment", props.employee.id, props.date);
}

function formatDateLabel(dateStr) {
  if (!dateStr) return "";
  const d = new Date(dateStr);
  const weekday = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"][d.getDay()];
  const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
  return `${weekday}, ${months[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()}`;
}

function getStatusBadgeClass(status) {
  switch (status) {
    case "Draft":
      return "bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20";
    case "Pending":
      return "bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-500/20";
    case "Approved":
    case "Published":
      return "bg-teal-500/10 text-teal-600 dark:text-teal-400 border-teal-500/20";
    case "Disapproved":
      return "bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-500/20";
    default:
      return "bg-slate-500/10 text-slate-600 dark:text-slate-400 border-slate-500/20";
  }
}

function getStatusDotClass(status) {
  switch (status) {
    case "Draft": return "bg-amber-500";
    case "Pending": return "bg-slate-500";
    case "Approved":
    case "Published": return "bg-teal-500";
    case "Disapproved": return "bg-rose-500";
    default: return "bg-slate-500";
  }
}

function getShiftDotClass(code) {
  switch (code) {
    case "MORN": return "bg-blue-500";
    case "EVEN": return "bg-purple-500";
    case "NIGH":
    case "NGHT": return "bg-indigo-500";
    case "REST": return "bg-slate-400";
    case "LEAV": return "bg-rose-500";
    case "WFH": return "bg-teal-500";
    default: return "bg-slate-500";
  }
}
</script>

<style scoped>
.detail-label {
  display: block;
  font-size: 9px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #64748b;
}
</style>
