<template>
  <Modal :show="show" dialog-class="max-w-2xl" @update:show="emit('update:show', $event)">
    <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ isEditing ? 'Edit Shift Template' : 'Create Shift Template' }}</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Define the template details and preview the resulting time band.</p>
      </div>
      <button type="button" class="rounded-full p-2 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800" @click="emit('update:show', false)">
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <form class="px-6 py-6 space-y-6" @submit.prevent="emit('submit')">
      <div class="grid gap-6 md:grid-cols-2">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Code</label>
          <input v-model="form.code" type="text" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Name</label>
          <input v-model="form.name" type="text" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
      </div>

      <div class="grid gap-6 md:grid-cols-2">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Start time</label>
          <input v-model="form.startTime" type="time" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">End time</label>
          <input v-model="form.endTime" type="time" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
      </div>

      <div class="grid gap-6 md:grid-cols-3">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Regular hours</label>
          <input v-model.number="form.regularHours" type="number" min="0" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Break start</label>
          <input v-model="form.breakStart" type="time" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Break minutes</label>
          <input v-model.number="form.breakMinutes" type="number" min="0" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none" />
        </div>
      </div>

      <div class="grid gap-6 md:grid-cols-2">
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Color tag</label>
          <select v-model="form.color" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none">
            <option value="emerald">Emerald</option>
            <option value="blue">Blue</option>
            <option value="indigo">Indigo</option>
            <option value="slate">Slate</option>
            <option value="amber">Amber</option>
          </select>
        </div>
        <div>
          <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Status</label>
          <select v-model="form.status" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60 px-3 py-2.5 text-sm text-slate-700 dark:text-slate-200 focus:border-blue-500 focus:outline-none">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>

      <div class="rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/40 p-4">
        <div class="flex items-center justify-between gap-3">
          <div>
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Live preview</p>
            <p class="mt-1 text-sm font-semibold text-slate-700 dark:text-slate-200">{{ previewBand }} shift</p>
          </div>
          <div class="flex items-center gap-2">
            <span class="h-3 w-3 rounded-full" :class="chipClass(form.color)"></span>
            <span class="rounded-full border border-slate-200 dark:border-slate-700 px-3 py-1 text-sm font-semibold text-slate-700 dark:text-slate-200">{{ form.code || 'CODE' }}</span>
          </div>
        </div>
        <label class="mt-4 flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300">
          <input v-model="form.isNightShift" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
          Flag as night shift / NSD eligible
        </label>
        <p v-if="breakWarning" class="mt-3 text-xs text-amber-600">{{ breakWarning }}</p>
      </div>

      <div class="flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-800 pt-4">
        <button type="button" class="rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-2.5 text-sm font-semibold text-slate-600 dark:text-slate-300" @click="emit('update:show', false)">Cancel</button>
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white" :disabled="isSaving">
          <i v-if="isSaving" class="mdi mdi-loading mdi-spin"></i>
          <span>{{ isSaving ? 'Saving…' : isEditing ? 'Save Changes' : 'Create Shift' }}</span>
        </button>
      </div>
    </form>
  </Modal>
</template>

<script setup>
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';

const props = defineProps({
  show: { type: Boolean, required: true },
  form: { type: Object, required: true },
  isSaving: { type: Boolean, default: false },
  isEditing: { type: Boolean, default: false }
});

const emit = defineEmits(['update:show', 'submit']);

const previewBand = computed(() => {
  if (props.form.isNightShift) return 'Night';
  if (props.form.color === 'indigo') return 'Night';
  if (props.form.color === 'blue') return 'Evening';
  if (props.form.color === 'slate') return 'Rest';
  return 'Day';
});

const breakWarning = computed(() => {
  if (!props.form.breakStart || !props.form.breakEnd) return '';
  const breakStart = props.form.breakStart;
  const breakEnd = props.form.breakEnd;
  if (breakStart >= breakEnd) return 'Break window falls outside the selected shift hours.';
  return '';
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
