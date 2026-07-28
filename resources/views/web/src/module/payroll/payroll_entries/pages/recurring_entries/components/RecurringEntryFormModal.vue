<template>
  <Modal
    :show="show"
    dialogClass="max-w-2xl"
    @update:show="$emit('update:show', $event)"
  >
    <div class="flex flex-col h-full bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl">
      <!-- Modal Header -->
      <div class="px-6 py-4 bg-gradient-to-r from-slate-900 via-slate-800 to-cyan-950 text-white flex items-center justify-between border-b border-slate-700">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-500/20 border border-cyan-500/30 flex items-center justify-center text-cyan-400">
            <i class="mdi mdi-repeat-sync text-xl"></i>
          </div>
          <div>
            <h3 class="text-lg font-bold">
              {{ isEditing ? 'Edit Recurring Entry' : 'New Recurring Entry' }}
            </h3>
            <p class="text-xs text-slate-300">
              Set up repeating payroll template items that automatically apply each pay cycle.
            </p>
          </div>
        </div>

        <button
          type="button"
          @click="$emit('update:show', false)"
          class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-white/10 transition-colors cursor-pointer"
        >
          <i class="mdi mdi-close text-2xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <form @submit.prevent="$emit('save')" class="p-6 overflow-y-auto space-y-4 max-h-[calc(85vh-130px)]">
        <!-- Validation Error Alert Banner -->
        <div
          v-if="hasFormErrors"
          class="p-3 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-800 dark:text-rose-300 text-xs flex items-start gap-2.5 animate-fade-in"
        >
          <i class="mdi mdi-alert-circle text-lg text-rose-500 shrink-0"></i>
          <div>
            <span class="font-bold block">Validation Warning</span>
            <span>Please complete all required fields correctly before saving.</span>
          </div>
        </div>

        <!-- Target Employee Mode Selection -->
        <div class="space-y-2">
          <div class="flex items-center justify-between">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
              Target Employee(s) <span class="text-rose-500">*</span>
            </label>
            <!-- Mode Toggle -->
            <div class="flex items-center bg-slate-100 dark:bg-slate-800 p-0.5 rounded-lg border border-slate-200 dark:border-slate-700">
              <button
                type="button"
                @click="setSelectionMode('single')"
                class="px-2.5 py-1 text-[11px] font-bold rounded-md transition-all cursor-pointer"
                :class="selectionMode === 'single' ? 'bg-white dark:bg-slate-700 text-cyan-600 dark:text-cyan-400 shadow-xs' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white'"
              >
                Single Employee
              </button>
              <button
                type="button"
                @click="setSelectionMode('multiple')"
                class="px-2.5 py-1 text-[11px] font-bold rounded-md transition-all cursor-pointer flex items-center gap-1"
                :class="selectionMode === 'multiple' ? 'bg-cyan-600 text-white shadow-xs' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white'"
              >
                <i class="mdi mdi-account-group text-xs"></i>
                Multiple Employees
              </button>
            </div>
          </div>

          <!-- Single Employee Select -->
          <div v-if="selectionMode === 'single'">
            <CSelect
              v-model="formState.idacct"
              :options="employeeOptions"
              placeholder="Select Employee"
            />
          </div>

          <!-- Multiple Employees Selection Panel -->
          <div v-else class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 space-y-2.5">
            <div class="flex items-center justify-between gap-2">
              <div class="relative flex-1">
                <i class="mdi mdi-magnify absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input
                  type="text"
                  v-model="empSearchQuery"
                  placeholder="Filter employees..."
                  class="w-full pl-8 pr-3 py-1.5 text-xs rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:outline-none focus:border-cyan-500"
                />
              </div>
              <button
                type="button"
                @click="selectAllFilteredEmployees"
                class="px-2.5 py-1.5 text-[11px] font-bold rounded-lg bg-cyan-100 dark:bg-cyan-950/60 text-cyan-700 dark:text-cyan-300 hover:bg-cyan-200 transition-colors cursor-pointer shrink-0"
              >
                Select All ({{ filteredEmployees.length }})
              </button>
              <button
                type="button"
                @click="clearAllSelectedEmployees"
                class="px-2.5 py-1.5 text-[11px] font-bold rounded-lg bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-300 transition-colors cursor-pointer shrink-0"
              >
                Clear
              </button>
            </div>

            <!-- Multi Select List Box -->
            <div class="max-h-40 overflow-y-auto divide-y divide-slate-200/60 dark:divide-slate-700/60 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700 p-1">
              <label
                v-for="emp in filteredEmployees"
                :key="emp.id"
                class="flex items-center gap-2.5 px-3 py-2 text-xs rounded-md hover:bg-slate-50 dark:hover:bg-slate-800/60 cursor-pointer select-none"
              >
                <input
                  type="checkbox"
                  :value="emp.id"
                  :checked="isEmployeeSelected(emp.id)"
                  @change="toggleEmployeeSelection(emp.id)"
                  class="rounded text-cyan-600 focus:ring-cyan-500 w-4 h-4 cursor-pointer"
                />
                <span class="font-medium text-slate-900 dark:text-slate-100">{{ emp.full_name }}</span>
                <span class="font-mono text-slate-400 text-[11px]">({{ emp.empid }})</span>
                <span class="ml-auto text-[10px] text-slate-400 font-mono">{{ emp.department }}</span>
              </label>
            </div>

            <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400 px-1 font-mono">
              <span>Selected Employees: <strong class="text-cyan-600 dark:text-cyan-400 font-bold">{{ formState.idaccts.length }}</strong></span>
              <span v-if="formState.idaccts.length === 0" class="text-rose-500 font-bold">Please select at least 1 employee</span>
            </div>
          </div>

          <!-- Inline Error -->
          <span v-if="formErrors?.idacct" class="text-rose-500 dark:text-rose-400 text-[11px] font-bold mt-1 flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline"></i>
            {{ formErrors.idacct }}
          </span>
        </div>

        <!-- Transaction Type Select -->
        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
            Transaction Item <span class="text-rose-500">*</span>
          </label>
          <CSelect
            v-model="formState.idtranstype"
            :options="transactionTypeOptions"
            placeholder="Select Item"
            @update:modelValue="onTransTypeChange"
          />
          <span v-if="formErrors?.idtranstype" class="text-rose-500 dark:text-rose-400 text-[11px] font-bold mt-1 flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline"></i>
            {{ formErrors.idtranstype }}
          </span>
        </div>

        <!-- Kind & Amount -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Kind Badge Preview -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Entry Kind <span class="text-rose-500">*</span>
            </label>
            <div class="grid grid-cols-2 gap-1.5 p-1 bg-slate-100 dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 h-10">
              <button
                type="button"
                @click="formState.kind = 'earning'"
                class="flex items-center justify-center gap-1 text-xs font-bold rounded-md transition-all cursor-pointer"
                :class="formState.kind === 'earning' ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
              >
                <i class="mdi mdi-arrow-up-bold text-xs"></i>
                Earning
              </button>
              <button
                type="button"
                @click="formState.kind = 'deduction'"
                class="flex items-center justify-center gap-1 text-xs font-bold rounded-md transition-all cursor-pointer"
                :class="formState.kind === 'deduction' ? 'bg-rose-500 text-white shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
              >
                <i class="mdi mdi-arrow-down-bold text-xs"></i>
                Deduction
              </button>
            </div>
          </div>

          <!-- Fixed Amount -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Fixed Amount (₱) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 pointer-events-none z-10 font-mono">
                ₱
              </span>
              <InputNumber
                :modelValue="formState.amount || null"
                @update:modelValue="formState.amount = $event ?? 0"
                inputId="recurring-entry-fixed-amount"
                mode="decimal"
                locale="en-US"
                :minFractionDigits="2"
                :maxFractionDigits="2"
                :unstyled="true"
                placeholder="0.00"
                :pt="{ root: { class: 'w-full' } }"
                :inputClass="'w-full pl-7 pr-3 py-2 text-xs font-mono font-bold bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-lg text-slate-900 dark:text-white focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/10 transition-all'"
              />
            </div>
            <span v-if="formErrors?.amount" class="text-rose-500 dark:text-rose-400 text-[11px] font-bold mt-1 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i>
              {{ formErrors.amount }}
            </span>
          </div>
        </div>

        <!-- Frequency & Active Status -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Frequency -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Cutoff Frequency <span class="text-rose-500">*</span>
            </label>
            <CSelect
              v-model="formState.frequency"
              :options="frequencyOptions"
              placeholder="Select Frequency"
            />
          </div>

          <!-- Active Toggle -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Template Status
            </label>
            <div class="h-10 px-3 flex items-center justify-between bg-slate-50 dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700">
              <span class="text-xs font-medium text-slate-700 dark:text-slate-300">
                {{ formState.active === 1 ? 'Active (Will Generate)' : 'Inactive (Suspended)' }}
              </span>
              <button
                type="button"
                @click="formState.active = formState.active === 1 ? 0 : 1"
                :class="[
                  'relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none',
                  formState.active === 1 ? 'bg-emerald-500' : 'bg-slate-300 dark:bg-slate-600'
                ]"
              >
                <span
                  :class="[
                    'pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out',
                    formState.active === 1 ? 'translate-x-4' : 'translate-x-0'
                  ]"
                />
              </button>
            </div>
          </div>
        </div>

        <!-- Effective Period Window (Start & End) -->
        <div class="space-y-1">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50/70 dark:bg-slate-800/50 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
                Start Period <span class="text-slate-400 font-normal">(Optional)</span>
              </label>
              <CSelect
                v-model="formState.start_period"
                :options="periodOptions"
                placeholder="Immediate / Open Start"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
                End Period <span class="text-slate-400 font-normal">(Optional)</span>
              </label>
              <CSelect
                v-model="formState.end_period"
                :options="periodOptions"
                placeholder="Open-ended / No End"
              />
            </div>
          </div>

          <span v-if="formErrors?.periods" class="text-rose-500 dark:text-rose-400 text-[11px] font-bold mt-1 flex items-center gap-1 px-1">
            <i class="mdi mdi-alert-circle-outline"></i>
            {{ formErrors.periods }}
          </span>
        </div>

        <!-- Remarks -->
        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
            Remarks / Instructions
          </label>
          <textarea
            v-model="formState.remarks"
            rows="2"
            placeholder="Add internal notes regarding this recurring entry..."
            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none"
          ></textarea>
        </div>
      </form>

      <!-- Modal Footer -->
      <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800/80 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between">
        <button
          type="button"
          @click="$emit('update:show', false)"
          class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-lg transition-colors cursor-pointer"
        >
          Cancel
        </button>

        <button
          type="button"
          :disabled="isSaving"
          @click="$emit('save')"
          class="px-5 py-2 text-xs font-bold bg-gradient-to-r from-cyan-600 to-sky-600 hover:from-cyan-700 hover:to-sky-700 text-white rounded-lg transition-all flex items-center gap-1.5 shadow-md shadow-cyan-600/20 cursor-pointer"
        >
          <i v-if="isSaving" class="mdi mdi-loading mdi-spin"></i>
          <i v-else class="mdi mdi-check"></i>
          {{ isEditing ? 'Update Entry' : 'Save Recurring Entry' }}
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import InputNumber from 'primevue/inputnumber';
import Modal from '@/src/components/Modal.vue';
import type {
  TransactionTypeOption,
  EmployeeOption,
  PayPeriodOption,
  RecurringEntryKind,
  RecurringEntryFrequency,
} from '../types/types.recurring_entries';

const props = defineProps<{
  show: boolean;
  isSaving: boolean;
  isEditing: boolean;
  formState: {
    id?: number;
    idacct: number | string;
    idaccts: number[];
    idtranstype: number | string;
    kind: RecurringEntryKind;
    amount: number;
    frequency: RecurringEntryFrequency;
    start_period: number | null;
    end_period: number | null;
    active: number;
    remarks: string;
  };
  formErrors?: {
    idacct?: string;
    idtranstype?: string;
    amount?: string;
    periods?: string;
  };
  transactionTypes: TransactionTypeOption[];
  employees: EmployeeOption[];
  periods: PayPeriodOption[];
}>();

defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'save'): void;
}>();

const selectionMode = ref<'single' | 'multiple'>('single');
const empSearchQuery = ref('');

const hasFormErrors = computed(() => {
  if (!props.formErrors) return false;
  return Object.values(props.formErrors).some((msg) => !!msg);
});

function setSelectionMode(mode: 'single' | 'multiple') {
  selectionMode.value = mode;
  if (mode === 'single' && props.employees.length > 0 && !props.formState.idacct) {
    props.formState.idacct = props.employees[0].id;
  }
}

watch(
  () => props.show,
  (isOpen) => {
    if (isOpen) {
      if (props.formState.idaccts && props.formState.idaccts.length > 1) {
        selectionMode.value = 'multiple';
      } else {
        selectionMode.value = 'single';
      }
    }
  },
  { immediate: true }
);

watch(
  () => props.formState.idacct,
  (newId) => {
    if (newId && selectionMode.value === 'single') {
      props.formState.idaccts = [Number(newId)];
    }
  },
  { immediate: true }
);

const filteredEmployees = computed(() => {
  const q = empSearchQuery.value.trim().toLowerCase();
  if (!q) return props.employees;
  return props.employees.filter(
    (e) =>
      e.full_name.toLowerCase().includes(q) ||
      e.empid.toLowerCase().includes(q) ||
      (e.department && e.department.toLowerCase().includes(q))
  );
});

function isEmployeeSelected(id: number): boolean {
  return props.formState.idaccts.includes(id);
}

function toggleEmployeeSelection(id: number) {
  const idx = props.formState.idaccts.indexOf(id);
  if (idx >= 0) {
    props.formState.idaccts.splice(idx, 1);
  } else {
    props.formState.idaccts.push(id);
  }
}

function selectAllFilteredEmployees() {
  const ids = filteredEmployees.value.map((e) => e.id);
  props.formState.idaccts = Array.from(new Set([...props.formState.idaccts, ...ids]));
}

function clearAllSelectedEmployees() {
  props.formState.idaccts = [];
}

const employeeOptions = computed(() =>
  props.employees.map((emp) => ({
    value: emp.id,
    label: `${emp.full_name} (${emp.empid})`,
  }))
);

const transactionTypeOptions = computed(() => {
  const matching = props.transactionTypes.filter((tt) => tt.kind === props.formState.kind);
  const list = matching.length > 0 ? matching : props.transactionTypes;
  return list.map((tt) => ({
    value: tt.id,
    label: `${tt.name || tt.description || tt.code} [${tt.code}]`,
  }));
});

watch(
  () => props.formState.kind,
  (newKind) => {
    const matching = props.transactionTypes.filter((tt) => tt.kind === newKind);
    if (matching.length > 0) {
      const exists = matching.some((tt) => tt.id === Number(props.formState.idtranstype));
      if (!exists) {
        props.formState.idtranstype = matching[0].id;
      }
    }
  }
);

const periodOptions = computed(() => [
  { value: null, label: 'None / Open' },
  ...props.periods.map((p) => ({
    value: p.id,
    label: `${p.period_name}${p.pay_process_status === 1 ? ' (Closed)' : ''}`,
  })),
]);

const frequencyOptions = [
  { value: 'every', label: 'Every Cutoff (1st & 2nd Half)' },
  { value: 'monthly', label: 'Monthly (Full Month Amount)' },
  { value: 'first_half', label: '1st Cutoff Only (Day 1-15)' },
  { value: 'second_half', label: '2nd Cutoff Only (Day 16-End)' },
];

function onTransTypeChange(val: string | number) {
  const tt = props.transactionTypes.find((t) => t.id === Number(val));
  if (tt) {
    props.formState.kind = tt.kind;
  }
}
</script>
