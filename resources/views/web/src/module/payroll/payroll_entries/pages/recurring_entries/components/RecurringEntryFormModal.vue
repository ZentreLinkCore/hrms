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
        <!-- Target Employee & Transaction Type -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Employee Select -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Target Employee <span class="text-rose-500">*</span>
            </label>
            <CSelect
              v-model="formState.idacct"
              :options="employeeOptions"
              placeholder="Select Employee"
            />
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
          </div>
        </div>

        <!-- Kind & Amount -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Kind Badge Preview -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Entry Kind
            </label>
            <div class="h-10 px-3 flex items-center bg-slate-50 dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700">
              <span
                v-if="formState.kind === 'earning'"
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800"
              >
                <i class="mdi mdi-arrow-up-bold text-xs"></i>
                Earning (Added to Pay)
              </span>
              <span
                v-else
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300 border border-rose-300 dark:border-rose-800"
              >
                <i class="mdi mdi-arrow-down-bold text-xs"></i>
                Deduction (Subtracted from Pay)
              </span>
            </div>
          </div>

          <!-- Fixed Amount -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">
              Fixed Amount (₱) <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
              <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 font-mono text-xs">
                ₱
              </span>
              <input
                type="number"
                step="0.01"
                min="0"
                v-model.number="formState.amount"
                placeholder="0.00"
                class="w-full pl-7 pr-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 font-mono focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none"
                required
              />
            </div>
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
import { computed } from 'vue';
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
    idtranstype: number | string;
    kind: RecurringEntryKind;
    amount: number;
    frequency: RecurringEntryFrequency;
    start_period: number | null;
    end_period: number | null;
    active: number;
    remarks: string;
  };
  transactionTypes: TransactionTypeOption[];
  employees: EmployeeOption[];
  periods: PayPeriodOption[];
}>();

defineEmits<{
  (e: 'update:show', val: boolean): void;
  (e: 'save'): void;
}>();

const employeeOptions = computed(() =>
  props.employees.map((emp) => ({
    value: emp.id,
    label: `${emp.full_name} (${emp.empid})`,
  }))
);

const transactionTypeOptions = computed(() =>
  props.transactionTypes.map((tt) => ({
    value: tt.id,
    label: `${tt.description} [${tt.code}] (${tt.kind})`,
  }))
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
