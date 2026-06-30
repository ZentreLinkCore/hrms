<template>
  <Modal
    :show="isOpen"
    @update:show="$emit('close')"
    dialogClass="max-w-lg overflow-hidden flex flex-col max-h-[90vh]"
  >
    <template v-if="employee && details">
      <!-- Modal Header -->
      <div class="shrink-0 px-6 py-4 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/30">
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
          class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700/80 flex items-center justify-center text-slate-500 hover:text-slate-800 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Content Area -->
      <div class="flex-1 overflow-y-auto p-6 space-y-6">
        <!-- Employee Profile Block -->
        <div class="flex items-center gap-4 bg-slate-50 dark:bg-slate-900/40 p-4 rounded-xl border border-slate-200/60 dark:border-slate-700/80 shadow-xs">
          <div class="w-11 h-11 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-sm font-black text-teal-600 dark:text-teal-400">
            {{ employee.name.charAt(0) }}{{ employee.name.split(' ')[1]?.charAt(0) || '' }}
          </div>
          <div>
            <h3 class="text-xs font-black text-slate-800 dark:text-white">{{ employee.name }}</h3>
            <p class="text-[10px] font-bold text-slate-400 mt-0.5 tracking-wide uppercase">{{ employee.id }}</p>
            <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 mt-0.5">{{ employee.position }} • {{ employee.department }}</p>
          </div>
        </div>

        <!-- Detail / Info Mode -->
        <div v-if="!isEditing" class="space-y-5">
          <div class="grid grid-cols-2 gap-4">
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
              <div class="mt-1 text-xs text-slate-600 dark:text-slate-300 font-bold flex items-center gap-0.5">
                <i class="mdi mdi-map-marker text-slate-400 dark:text-slate-500 text-sm"></i>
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
            <span class="detail-label">Publishing Status</span>
            <div class="mt-1.5">
              <span
                class="px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider border"
                :class="details.status === 'Draft' 
                  ? 'bg-amber-500/10 text-amber-600 border-amber-500/20' 
                  : 'bg-teal-500/10 text-teal-600 border-teal-500/20'"
              >
                {{ details.status }}
              </span>
            </div>
          </div>

          <div>
            <span class="detail-label">Schedule Notes / Guidelines</span>
            <p class="mt-1.5 text-xs text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-900/60 p-3 rounded-lg border border-slate-200/80 dark:border-slate-700/80 leading-relaxed font-medium">
              {{ details.notes || 'No remarks or specific notes added.' }}
            </p>
          </div>
        </div>

        <!-- Edit Form Mode -->
        <div v-else class="space-y-4">
          <!-- Shift Type Dropdown -->
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1">Shift Type</label>
            <CSelect
              v-model="editForm.shiftName"
              :options="shiftOptions"
              placeholder="Select Shift"
              :clearable="false"
            />
          </div>

          <!-- Location Selector -->
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1">Work Location</label>
            <CSelect
              v-model="editForm.location"
              :options="locationOptions"
              placeholder="Select Location"
              :clearable="false"
            />
          </div>

          <!-- Roster Status Selector -->
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1">Publishing Status</label>
            <div class="flex items-center gap-4 mt-2">
              <label class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                <input
                  type="radio"
                  value="Draft"
                  v-model="editForm.status"
                  class="w-4 h-4 text-teal-600 focus:ring-teal-500 border-slate-300 dark:border-slate-600"
                />
                Draft (Unpublished)
              </label>
              <label class="flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                <input
                  type="radio"
                  value="Published"
                  v-model="editForm.status"
                  class="w-4 h-4 text-teal-600 focus:ring-teal-500 border-slate-300 dark:border-slate-600"
                />
                Published (Active)
              </label>
            </div>
          </div>

          <!-- Notes Textarea -->
          <div>
            <label class="block text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-wider mb-1">Handover Notes / Instructions</label>
            <textarea
              v-model="editForm.notes"
              rows="3"
              placeholder="Add specific site instructions or notes for this shift assignment..."
              class="w-full p-3 text-xs font-semibold rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700/80 focus:border-teal-500 dark:focus:border-teal-600 focus:outline-none dark:text-white"
            ></textarea>
          </div>
        </div>
      </div>

      <!-- Action Footer -->
      <div class="shrink-0 px-6 py-4 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-900/30 flex items-center justify-between gap-3">
        <!-- Delete Button (Only shown in Details Mode or Edit Mode) -->
        <button
          type="button"
          class="flex items-center gap-1 px-4 py-2 border border-rose-200 hover:bg-rose-50 dark:border-rose-950 dark:hover:bg-rose-950/30 rounded-xl text-xs font-bold text-rose-600 dark:text-rose-400 transition-colors"
          @click="handleDelete"
        >
          <i class="mdi mdi-trash-can-outline text-sm"></i> Delete Assignment
        </button>

        <div class="flex items-center gap-2">
          <!-- Cancel/Back Button -->
          <button
            v-if="isEditing"
            type="button"
            class="px-4 py-2 border border-slate-200 dark:border-slate-700/80 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
            @click="isEditing = false"
          >
            Cancel
          </button>
          
          <!-- Primary Actions (Edit vs Save) -->
          <button
            v-if="!isEditing"
            type="button"
            class="px-5 py-2 bg-slate-800 hover:bg-slate-900 dark:bg-slate-700 dark:hover:bg-slate-650 text-white rounded-xl text-xs font-bold transition-colors"
            @click="startEditing"
          >
            <i class="mdi mdi-pencil-outline mr-0.5"></i> Edit Schedule
          </button>
          <button
            v-else
            type="button"
            class="px-5 py-2 bg-teal-600 hover:bg-teal-500 text-white rounded-xl text-xs font-bold shadow-sm transition-colors"
            @click="handleSave"
          >
            Save Changes
          </button>
        </div>
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { ref, watch, computed } from "vue";
import Modal from "@/src/components/Modal.vue";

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
  status: "Published"
});

const shiftOptions = computed(() => {
  return props.shiftsList.map((s) => ({
    value: s.name,
    label: `${s.name} (${s.timeRange})`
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
    status: props.details.status || "Published"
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
  color: #64748b; /* slate-500 */
}
</style>
