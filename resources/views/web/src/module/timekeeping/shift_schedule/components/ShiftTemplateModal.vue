<template>
  <Modal :show="show" dialog-class="max-w-2xl" @update:show="emit('update:show', $event)">
    <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ isEditing ? 'Edit Shift Template' : 'Create Shift Template' }}</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Define the template details, shift code selections, weekly day schedule patterns, and time windows.</p>
      </div>
      <button type="button" class="rounded-full p-2 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800" @click="emit('update:show', false)">
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <form class="px-6 py-6 space-y-6" @submit.prevent="emit('submit')">
      <!-- Basic Info -->
      <div class="grid gap-6 md:grid-cols-2">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Shift Code</label>
          <CSelect
            v-model="form.code"
            :options="shiftCodeSelectOptions"
            placeholder="Select Shift Code"
            :searchable="true"
          />
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Shift Name</label>
          <input v-model="form.name" type="text" placeholder="e.g. OP 12:00AM - 8:00AM" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
      </div>

      <!-- Start & End Time (12-hour AM/PM format display) -->
      <div class="grid gap-6 md:grid-cols-2">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Start Time</label>
          <input v-model="form.startTime" type="time" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
          <p class="mt-1 text-[11px] text-slate-500 font-semibold">12-hr: {{ format12Hr(form.startTime) }}</p>
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">End Time</label>
          <input v-model="form.endTime" type="time" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
          <p class="mt-1 text-[11px] text-slate-500 font-semibold">12-hr: {{ format12Hr(form.endTime) }}</p>
        </div>
      </div>

      <!-- Regular Hours & Break Details -->
      <div class="grid gap-6 md:grid-cols-3">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Regular Hours</label>
          <input v-model.number="form.regularHours" type="number" min="0" step="0.5" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Break Start</label>
          <input v-model="form.breakStart" type="time" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Break Duration (Mins)</label>
          <input v-model.number="form.breakMinutes" type="number" min="0" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
      </div>

      <!-- Weekly Shift Pattern Selection Dropdowns (Sun - Sat) using CSelect -->
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/40 p-4 space-y-4">
        <div class="flex items-center justify-between">
          <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Weekly Shift Pattern Setup</p>
          <span class="text-[11px] text-blue-600 dark:text-blue-400 font-semibold">Select Day Shift Options</span>
        </div>
        
        <div class="grid gap-3 sm:grid-cols-2 md:grid-cols-4">
          <!-- Sun Shift CSelect -->
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase mb-1">Sun Shift</label>
            <CSelect
              v-model="form.sunShift"
              :options="dayPatternSelectOptions"
              placeholder="Select Sun Shift"
              :searchable="true"
            />
          </div>

          <!-- Mon Shift CSelect -->
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase mb-1">Mon Shift</label>
            <CSelect
              v-model="form.monShift"
              :options="dayPatternSelectOptions"
              placeholder="Select Mon Shift"
              :searchable="true"
            />
          </div>

          <!-- Tue Shift CSelect -->
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase mb-1">Tue Shift</label>
            <CSelect
              v-model="form.tueShift"
              :options="dayPatternSelectOptions"
              placeholder="Select Tue Shift"
              :searchable="true"
            />
          </div>

          <!-- Wed Shift CSelect -->
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase mb-1">Wed Shift</label>
            <CSelect
              v-model="form.wedShift"
              :options="dayPatternSelectOptions"
              placeholder="Select Wed Shift"
              :searchable="true"
            />
          </div>

          <!-- Thu Shift CSelect -->
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase mb-1">Thu Shift</label>
            <CSelect
              v-model="form.thuShift"
              :options="dayPatternSelectOptions"
              placeholder="Select Thu Shift"
              :searchable="true"
            />
          </div>

          <!-- Fri Shift CSelect -->
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase mb-1">Fri Shift</label>
            <CSelect
              v-model="form.friShift"
              :options="dayPatternSelectOptions"
              placeholder="Select Fri Shift"
              :searchable="true"
            />
          </div>

          <!-- Sat Shift CSelect -->
          <div>
            <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase mb-1">Sat Shift</label>
            <CSelect
              v-model="form.satShift"
              :options="dayPatternSelectOptions"
              placeholder="Select Sat Shift"
              :searchable="true"
            />
          </div>
        </div>
      </div>

      <!-- Color Tag & Status using CSelect -->
      <div class="grid gap-6 md:grid-cols-2">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Color Tag</label>
          <CSelect
            v-model="form.color"
            :options="colorSelectOptions"
            placeholder="Select Color Tag"
            :searchable="false"
          />
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Status</label>
          <CSelect
            v-model="form.status"
            :options="statusSelectOptions"
            placeholder="Select Status"
            :searchable="false"
          />
        </div>
      </div>

      <!-- Live Preview -->
      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/40 p-4">
        <div class="flex items-center justify-between gap-3">
          <div>
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Live preview</p>
            <p class="mt-1 text-sm font-semibold text-slate-700 dark:text-slate-200">
              {{ previewBand }} Shift • {{ format12Hr(form.startTime) }} – {{ format12Hr(form.endTime) }}
            </p>
          </div>
          <div class="flex items-center gap-2">
            <span class="h-3 w-3 rounded-full" :class="chipClass(form.color)"></span>
            <span class="rounded-full border border-slate-200 dark:border-slate-700 px-3 py-1 text-sm font-semibold text-slate-700 dark:text-slate-200">{{ form.code || 'CODE' }}</span>
          </div>
        </div>
        <label class="mt-4 flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300 cursor-pointer">
          <input v-model="form.isNightShift" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
          Flag as night shift / NSD eligible
        </label>
      </div>

      <!-- Footer Buttons -->
      <div class="flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-800 pt-4">
        <button type="button" class="rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-2.5 text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer" @click="emit('update:show', false)">Cancel</button>
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 transition-all cursor-pointer" :disabled="isSaving">
          <i v-if="isSaving" class="mdi mdi-loading mdi-spin"></i>
          <span>{{ isSaving ? 'Saving…' : isEditing ? 'Save Changes' : 'Create Shift' }}</span>
        </button>
      </div>
    </form>
  </Modal>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import CSelect from '@/src/components/select/CSelect.vue';

const props = defineProps({
  show: { type: Boolean, required: true },
  form: { type: Object, required: true },
  shifts: { type: Array, default: () => [] },
  isSaving: { type: Boolean, default: false },
  isEditing: { type: Boolean, default: false }
});

const emit = defineEmits(['update:show', 'submit']);

function format12Hr(timeStr) {
  if (!timeStr || timeStr === '—') return '—';
  const parts = String(timeStr).split(':');
  if (parts.length < 2) return timeStr;
  let hrs = parseInt(parts[0], 10);
  const mins = parts[1];
  if (isNaN(hrs)) return timeStr;
  const ampm = hrs >= 12 ? 'PM' : 'AM';
  hrs = hrs % 12;
  if (hrs === 0) hrs = 12;
  return `${hrs}:${mins} ${ampm}`;
}

const shiftCodeSelectOptions = computed(() => {
  const defaults = [
    { value: 'OP001', label: 'OP001 (Operational 1)' },
    { value: 'OP002', label: 'OP002 (Operational 2)' },
    { value: 'OP003', label: 'OP003 (Operational 3)' },
    { value: 'REG01', label: 'REG01 (Regular Day Shift)' },
    { value: 'NIGHT01', label: 'NIGHT01 (Night Differential Shift)' },
    { value: 'FLEX01', label: 'FLEX01 (Flexible Shift)' },
    { value: 'REST01', label: 'REST01 (Rest Day Schedule)' },
  ];
  (props.shifts || []).forEach((s) => {
    if (s.code && !defaults.some(d => d.value === s.code)) {
      defaults.push({ value: s.code, label: `${s.code} (${s.name})` });
    }
  });
  if (props.form.code && !defaults.some(d => d.value === props.form.code)) {
    defaults.unshift({ value: props.form.code, label: props.form.code });
  }
  return defaults;
});

const currentWorkLabel = computed(() => {
  const name = props.form.name || 'Work Shift';
  const time = `${format12Hr(props.form.startTime)}–${format12Hr(props.form.endTime)}`;
  return `${name} (${time})`;
});

const dayPatternSelectOptions = computed(() => {
  const options = [
    { value: 'Rest Day', label: 'Rest Day' },
    { value: currentWorkLabel.value, label: `Work Shift (${props.form.name || 'Current'})` },
  ];
  (props.shifts || []).forEach((s) => {
    const label = `${s.name} (${format12Hr(s.startTime)}–${format12Hr(s.endTime)})`;
    if (!options.some(o => o.value === label)) {
      options.push({ value: label, label });
    }
  });
  return options;
});

const colorSelectOptions = [
  { value: 'emerald', label: 'Emerald' },
  { value: 'blue', label: 'Blue' },
  { value: 'indigo', label: 'Indigo' },
  { value: 'slate', label: 'Slate' },
  { value: 'amber', label: 'Amber' },
];

const statusSelectOptions = [
  { value: 'active', label: 'Active' },
  { value: 'inactive', label: 'Inactive' },
];

const previewBand = computed(() => {
  if (props.form.isNightShift) return 'Night';
  if (props.form.color === 'indigo') return 'Night';
  if (props.form.color === 'blue') return 'Evening';
  if (props.form.color === 'slate') return 'Rest';
  return 'Day';
});

function chipClass(color) {
  const classes = {
    emerald: 'bg-emerald-500',
    blue: 'bg-blue-500',
    indigo: 'bg-indigo-500',
    slate: 'bg-slate-500',
    amber: 'bg-amber-500'
  };
  return classes[color] || 'bg-slate-400';
}
</script>
