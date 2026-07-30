<template>
  <Modal :show="show" dialogClass="max-w-2xl" @update:show="$emit('close')">
    <div v-if="log" class="p-6 space-y-6">
      <!-- Modal Header -->
      <div class="flex items-start justify-between gap-4 border-b border-slate-100 dark:border-slate-800 pb-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-lg shrink-0 shadow-xs"
            :class="badgeIconBg(log.action_type)">
            <i :class="badgeIcon(log.action_type)"></i>
          </div>
          <div>
            <div class="flex items-center gap-2">
              <h3 class="text-base font-black text-slate-900 dark:text-white">Audit Log #{{ log.id }}</h3>
              <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider"
                :class="badgeStyle(log.action_type)">
                {{ log.action_type_str || actionTypeLabel(log.action_type) }}
              </span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
              Detailed audit trail and field value comparison
            </p>
          </div>
        </div>
        <button type="button" @click="$emit('close')"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Overview Metadata Grid -->
      <div
        class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 rounded-xl bg-slate-50/70 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800/80">
        <div>
          <p class="text-[9px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Performed By</p>
          <p class="text-xs font-bold text-slate-800 dark:text-slate-200 mt-1 truncate">{{ log.createdby || 'System' }}
          </p>
        </div>
        <div>
          <p class="text-[9px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Date & Time</p>
          <p class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200 mt-1">{{
            formatDateTime(log.created_at || (log.date + ' ' + log.time)) }}</p>
        </div>
        <div>
          <p class="text-[9px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">Module</p>
          <p class="text-xs font-bold text-slate-800 dark:text-slate-200 mt-1 truncate">{{ log.module || 'System' }}</p>
        </div>
        <div>
          <p class="text-[9px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest">IP Address</p>
          <p class="text-xs font-mono font-bold text-slate-600 dark:text-slate-400 mt-1">{{ log.ip_address ||
            '127.0.0.1' }}</p>
        </div>
      </div>

      <!-- Action Description -->
      <div>
        <p class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Description /
          Action Taken</p>
        <div
          class="p-4 rounded-xl bg-slate-50/80 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 font-mono text-xs text-slate-800 dark:text-slate-200 leading-relaxed wrap-break-word"
          v-html="log.action"></div>
      </div>

      <!-- Value Changes Section -->
      <div>
        <div class="flex items-center justify-between mb-2">
          <p class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-wider">
            Field Value Comparisons (Before vs After)
          </p>
          <span class="text-[10px] text-slate-400 dark:text-slate-500 font-mono">
            {{ parsedDiffs.length }} {{ parsedDiffs.length === 1 ? 'field change' : 'field changes' }}
          </span>
        </div>

        <div
          class="border border-slate-200/60 dark:border-slate-800 rounded-xl overflow-hidden divide-y divide-slate-100 dark:divide-slate-800 max-h-60 overflow-y-auto">
          <div v-for="(diff, idx) in parsedDiffs" :key="idx"
            class="grid grid-cols-12 gap-3 p-3 text-xs bg-white dark:bg-slate-900 hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
            <div class="col-span-4 font-bold text-slate-700 dark:text-slate-300 truncate text-[11px]"
              :title="diff.label">
              {{ diff.label }}
            </div>
            <div class="col-span-8 flex flex-wrap items-center gap-2 font-mono text-[11px]">
              <template v-if="log.action_type === 1">
                <span
                  class="px-2 py-0.5 rounded bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 line-through decoration-rose-400/50">
                  {{ formatVal(diff.old, diff.rawKey) }}
                </span>
                <i class="mdi mdi-arrow-right text-slate-400 text-xs"></i>
                <span
                  class="px-2 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 font-bold">
                  {{ formatVal(diff.new, diff.rawKey) }}
                </span>
              </template>
              <template v-else-if="log.action_type === 0">
                <span
                  class="px-2 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 font-bold">
                  {{ formatVal(diff.new, diff.rawKey) }}
                </span>
              </template>
              <template v-else-if="log.action_type === 2">
                <span
                  class="px-2 py-0.5 rounded bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 line-through decoration-rose-400/50">
                  {{ formatVal(diff.old, diff.rawKey) }}
                </span>
              </template>
            </div>
          </div>

          <div v-if="parsedDiffs.length === 0"
            class="p-6 text-center text-xs text-slate-400 dark:text-slate-500 italic bg-white dark:bg-slate-900">
            No specific field property modifications recorded for this log.
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3">
        <button type="button" @click="$emit('close')"
          class="px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition-all cursor-pointer">
          Close
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';

const props = defineProps({
  show: { type: Boolean, default: false },
  log: { type: Object, default: null },
});

defineEmits(['close']);

const FIELD_LABEL_MAP: Record<string, string> = {
  idacct: 'Employee / Account',
  idpayperiod: 'Pay Period ID',
  idtranstype: 'Transaction Type',
  idclass: 'Transaction Class',
  idtclass: 'Transaction Class',
  coaids: 'Chart of Account',
  idcoa: 'Chart of Account',
  ttype_desc: 'Description',
  tclass_desc: 'Description',
  desc: 'Description',
  ttype_code: 'Code',
  code: 'Code',
  createdby: 'Created By',
  isdef: 'Default Setting',
  entrytype: 'Entry Type',
  status: 'Status',
  flags: 'Status Flag',
  monthly_salary: 'Monthly Salary',
  empid: 'Employee ID',
  emp_code: 'Employee Code',
  fname: 'First Name',
  lname: 'Last Name',
  mname: 'Middle Name',
  bdate: 'Birth Date',
  cnumber: 'Contact Number',
  pnumber: 'Phone Number',
  rule_code: 'Rule Code',
  multiplier: 'Multiplier Rate',
  bank_name: 'Bank Name',
  bankid: 'Bank ID',
  account_number: 'Account Number',
  account_type: 'Account Type',
  cost_center: 'Cost Center',
  department: 'Department',
  position: 'Position',
  time_in: 'Time In',
  time_out: 'Time Out',
  late_minutes: 'Late (Minutes)',
  under_time: 'Undertime (Minutes)',
  overtime_hours: 'Overtime (Hours)',
  leave_type: 'Leave Type',
  gross_pay: 'Gross Pay',
  net_pay: 'Net Pay',
  philhealth_rate: 'PhilHealth Rate',
  sss_rate: 'SSS Rate',
  pag_ibig_rate: 'Pag-IBIG Rate',
  ip_address: 'IP Address',
  mac_address: 'MAC Address',
  value: 'Modified Value',
};

const EXCLUDED_FIELDS = new Set([
  'created_at',
  'updated_at',
  'deleted_at',
  'remember_token',
  'password',
  '_token',
]);

function humanizeKey(rawKey: string): string {
  if (!rawKey) return '';
  const key = rawKey.trim();

  if (FIELD_LABEL_MAP[key]) {
    return FIELD_LABEL_MAP[key];
  }

  const formatted = key
    .replace(/^id([a-z])/i, '$1')
    .replace(/([a-z])([A-Z])/g, '$1 $2')
    .replace(/_/g, ' ')
    .trim();

  return formatted
    .split(' ')
    .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
    .join(' ');
}

function normalizeVal(val: any): Record<string, any> {
  if (val === null || val === undefined) return {};
  if (typeof val === 'object' && !Array.isArray(val)) return val;
  if (Array.isArray(val)) {
    return val.length === 1 && typeof val[0] !== 'object'
      ? { value: val[0] }
      : Object.assign({}, val);
  }
  return { value: val };
}

const parsedDiffs = computed(() => {
  if (!props.log) return [];

  let rawList: Array<{ key: string; old: any; new: any }> = [];

  if (Array.isArray(props.log.displayvalue) && props.log.displayvalue.length > 0) {
    rawList = props.log.displayvalue;
  } else {
    const oldval = normalizeVal(props.log.oldvalue);
    const newval = normalizeVal(props.log.newvalue);

    const keys = Array.from(new Set([...Object.keys(oldval), ...Object.keys(newval)]));
    rawList = keys.map((key) => ({
      key,
      old: oldval[key],
      new: newval[key],
    }));
  }

  return rawList
    .filter((item) => !EXCLUDED_FIELDS.has(item.key) && (item.old !== undefined || item.new !== undefined))
    .map((item) => ({
      rawKey: item.key,
      label: humanizeKey(item.key),
      old: item.old,
      new: item.new,
    }));
});

function actionTypeLabel(type: any): string {
  const t = Number(type);
  if (t === 0) return 'Insert';
  if (t === 1) return 'Update';
  if (t === 2) return 'Delete';
  return 'Log';
}

function badgeStyle(type: any): string {
  const t = Number(type);
  if (t === 0) return 'bg-emerald-500/10 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400';
  if (t === 1) return 'bg-amber-500/10 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400';
  if (t === 2) return 'bg-rose-500/10 text-rose-700 dark:bg-rose-500/20 dark:text-rose-400';
  return 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300';
}

function badgeIcon(type: any): string {
  const t = Number(type);
  if (t === 0) return 'mdi mdi-plus-circle-outline';
  if (t === 1) return 'mdi mdi-pencil-outline';
  if (t === 2) return 'mdi mdi-delete-outline';
  return 'mdi mdi-information-outline';
}

function badgeIconBg(type: any): string {
  const t = Number(type);
  if (t === 0) return 'bg-emerald-500/10 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400';
  if (t === 1) return 'bg-amber-500/10 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400';
  if (t === 2) return 'bg-rose-500/10 text-rose-600 dark:bg-rose-500/20 dark:text-rose-400';
  return 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300';
}

function formatDateTime(dateStr: string | null | undefined): string {
  if (!dateStr) return '—';
  try {
    const d = new Date(dateStr);
    if (isNaN(d.getTime())) return String(dateStr);
    return d.toLocaleString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric',
      hour: 'numeric',
      minute: '2-digit',
      hour12: true,
    });
  } catch {
    return String(dateStr);
  }
}

function formatVal(val: any, rawKey: string = ''): string {
  if (val === null || val === undefined || val === '') return '—';
  if (typeof val === 'object') return JSON.stringify(val);

  const key = rawKey.toLowerCase().trim();

  // Status & Flags
  if (key === 'status' || key === 'flags') {
    const s = String(val);
    if (s === '1') return 'Active';
    if (s === '0' || s === '2') return 'Disabled';
    if (s === '3') return 'Resigned / Suspended';
  }

  // Booleans & Default Flags
  if (key === 'isdef' || key === 'is_active' || key === 'iscorp' || key === 'isprivacy') {
    const b = String(val);
    if (b === '1' || b === 'true') return 'Yes (Default)';
    if (b === '0' || b === 'false') return 'No';
  }

  // Entry Types
  if (key === 'entrytype') {
    const etMap: Record<string, string> = {
      B: 'Batch Entry',
      R: 'Recurring Entry',
      BN: 'Bonus Entry',
    };
    if (etMap[String(val).toUpperCase()]) {
      return etMap[String(val).toUpperCase()];
    }
  }

  // ISO or Standard Date String formatting (e.g. 2026-07-15)
  if (typeof val === 'string' && /^\d{4}-\d{2}-\d{2}/.test(val)) {
    try {
      const d = new Date(val);
      if (!isNaN(d.getTime())) {
        return d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
      }
    } catch {
      // keep raw if parse fails
    }
  }

  // Foreign Key IDs (e.g. idpayperiod: 4 -> Record #4)
  if ((key.startsWith('id') || key.endsWith('id')) && typeof val === 'number') {
    return `Record #${val}`;
  }

  return String(val);
}
</script>
