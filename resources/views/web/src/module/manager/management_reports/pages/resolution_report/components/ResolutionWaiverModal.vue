<template>
  <Modal
    :show="isOpen"
    dialog-class="max-w-lg"
    @update:show="$emit('close')"
  >
    <div class="flex flex-col">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50/60 dark:bg-slate-800/40">
        <div class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-950/50 flex items-center justify-center text-teal-600 dark:text-teal-400">
            <i class="mdi mdi-shield-edit-outline text-lg"></i>
          </div>
          <div>
            <span class="text-[10px] font-mono font-bold text-slate-400 uppercase tracking-wider">Manager Action</span>
            <h3 class="text-sm font-black text-slate-900 dark:text-white">
              File Attendance Waiver
            </h3>
          </div>
        </div>
        <button
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
          @click="$emit('close')"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 space-y-4 text-xs max-h-[70vh] overflow-y-auto">
        <!-- 1. Team Employee Selector -->
        <div>
          <label class="text-[10px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider block mb-1.5">
            Select Team Member <span class="text-rose-500">*</span>
          </label>
          <CSelect
            v-model="form.emp_id"
            :options="employeeSelectOptions"
            placeholder="Search or choose employee"
            :clearable="false"
          />
        </div>

        <!-- 2. Date of Incident (v-date-picker) -->
        <div>
          <label class="text-[10px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider block mb-1.5">
            Date of Log / Incident <span class="text-rose-500">*</span>
          </label>
          <v-date-picker
            v-model:value="form.date"
            format="YYYY-MM-DD"
            valueType="format"
            placeholder="Select date of incident"
            class="w-full"
            inputClass="w-full px-3.5 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition-all outline-none"
          />
        </div>

        <!-- 3. Quick Reason Tags -->
        <div>
          <label class="text-[10px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider block mb-1.5">
            Quick Suggestions
          </label>
          <div class="flex flex-wrap gap-1.5">
            <button
              v-for="tag in quickTags"
              :key="tag"
              type="button"
              class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 dark:bg-slate-800 hover:bg-teal-50 dark:hover:bg-teal-950/40 text-slate-700 dark:text-slate-300 hover:text-teal-600 dark:hover:text-teal-400 border border-slate-200/60 dark:border-slate-700/60 transition-colors cursor-pointer"
              @click="applyQuickTag(tag)"
            >
              + {{ tag }}
            </button>
          </div>
        </div>

        <!-- 4. Justification / Explanation -->
        <div>
          <label class="text-[10px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider block mb-1.5">
            Manager Justification & Reason <span class="text-rose-500">*</span>
          </label>
          <textarea
            v-model="form.reason"
            rows="3"
            placeholder="Provide context or explanation for why this attendance log is being adjusted..."
            class="w-full p-3 text-xs rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:border-teal-500 dark:focus:border-teal-400 focus:outline-none dark:text-white placeholder-slate-400 transition-colors"
          ></textarea>
        </div>

        <!-- Error Feedback -->
        <div v-if="validationError" class="p-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 text-xs font-semibold flex items-center gap-2">
          <i class="mdi mdi-alert-circle text-base"></i>
          <span>{{ validationError }}</span>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between gap-3 bg-slate-50/60 dark:bg-slate-800/40">
        <button
          type="button"
          class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer"
          :disabled="isSubmitting"
          @click="$emit('close')"
        >
          Cancel
        </button>

        <button
          type="button"
          class="px-4 py-2 rounded-xl text-xs font-black bg-teal-600 hover:bg-teal-700 text-white shadow-xs hover:shadow-md transition-all active:scale-95 cursor-pointer disabled:opacity-50 inline-flex items-center gap-1.5"
          :disabled="isSubmitting"
          @click="handleSubmit"
        >
          <i class="mdi mdi-check-circle text-sm" :class="{ 'animate-spin': isSubmitting }"></i>
          <span>Submit & Approve Waiver</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, computed, reactive, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import CSelect from '@/src/components/select/CSelect.vue';
import type { WaiverPayload } from '../../../types/types.management_reports';

const props = defineProps<{
  isOpen: boolean;
  teamEmployees?: Array<{ empid: string; fullname: string; position?: string; unit?: string; db_id?: number }>;
  isSubmitting?: boolean;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'submit', payload: WaiverPayload): void;
}>();

const form = reactive({
  emp_id: '',
  date: new Date().toISOString().slice(0, 10),
  reason: ''
});

const validationError = ref('');

const quickTags = [
  'Biometrics Machine Offline',
  'Official Business Fieldwork',
  'Approved Late Waiver',
  'Client On-site Meeting',
  'System Login Discrepancy'
];

function applyQuickTag(tag: string) {
  if (!form.reason) {
    form.reason = tag;
  } else {
    form.reason += ` - ${tag}`;
  }
}

const employeeSelectOptions = computed(() => {
  if (!props.teamEmployees || props.teamEmployees.length === 0) {
    return [];
  }
  return props.teamEmployees.map((e) => ({
    value: e.empid || String(e.db_id),
    label: `${e.fullname} (${e.empid ? strPad(e.empid) : 'No ID'}) - ${e.position || 'Employee'}`
  }));
});

function strPad(id: string | number): string {
  const s = String(id).trim();
  return /^\d+$/.test(s) ? s.padStart(5, '0') : s;
}

watch(
  () => props.isOpen,
  (val) => {
    if (val) {
      validationError.value = '';
      form.reason = '';
      form.date = new Date().toISOString().slice(0, 10);
      if (props.teamEmployees && props.teamEmployees.length > 0 && !form.emp_id) {
        form.emp_id = props.teamEmployees[0].empid || String(props.teamEmployees[0].db_id);
      }
    }
  }
);

function handleSubmit() {
  if (!form.emp_id) {
    validationError.value = 'Please select a team member.';
    return;
  }
  if (!form.date) {
    validationError.value = 'Please specify the date of the incident.';
    return;
  }
  if (!form.reason.trim()) {
    validationError.value = 'Please enter a reason or justification for the waiver.';
    return;
  }

  validationError.value = '';
  emit('submit', {
    emp_id: form.emp_id,
    date: form.date,
    reason: form.reason.trim()
  });
}
</script>
