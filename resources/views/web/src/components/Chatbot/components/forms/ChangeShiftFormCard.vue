<template>
  <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800">
    <div v-if="!msg.submitted && msg.formData"
      class="bg-slate-50 dark:bg-slate-950/70 p-3.5 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-3 shadow-xs">
      
      <!-- Card Header -->
      <div class="flex items-center justify-between pb-2 border-b border-slate-200/60 dark:border-slate-800">
        <div class="flex items-center gap-2">
          <div class="w-6 h-6 rounded-lg bg-indigo-500/10 text-indigo-500 flex items-center justify-center text-sm font-bold">
            <i class="mdi mdi-calendar-sync"></i>
          </div>
          <div>
            <h4 class="text-xs font-bold text-slate-800 dark:text-slate-100">Change Shift Schedule</h4>
            <p class="text-[9.5px] text-slate-400">Request a new work shift assignment</p>
          </div>
        </div>
        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-500/20">
          Shift
        </span>
      </div>

      <!-- Form Inputs -->
      <div class="space-y-2.5">
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-calendar text-indigo-500 text-xs"></i> Effective Date
            </label>
            <input type="date" v-model="msg.formData.date"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
          </div>
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-comment-text-outline text-indigo-500 text-xs"></i> Reason
            </label>
            <input type="text" v-model="msg.formData.reason" placeholder="Personal shift change..."
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all placeholder:text-slate-400 dark:placeholder:text-slate-500" />
          </div>
        </div>

        <div>
          <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
            <i class="mdi mdi-clock-outline text-indigo-500 text-xs"></i> Desired Shift
          </label>
          <select v-model="msg.formData.new_shift_id"
            class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all">
            <option v-for="opt in shiftOptions" :key="'new-' + opt.id" :value="opt.id" class="dark:bg-slate-900 dark:text-slate-100">{{ opt.text }}</option>
          </select>
        </div>
      </div>

      <!-- Action Button -->
      <button @click="submit" :disabled="msg.submitting"
        class="w-full py-2 bg-linear-to-r from-indigo-600 to-blue-600 hover:from-indigo-500 hover:to-blue-500 active:scale-[0.99] text-white rounded-xl font-bold text-xs tracking-wide transition-all shadow-sm hover:shadow-indigo-500/20 flex items-center justify-center gap-1.5 disabled:opacity-50 disabled:cursor-not-allowed">
        <span v-if="msg.submitting" class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
        <i v-else class="mdi mdi-send text-xs"></i>
        <span>Submit Shift Change</span>
      </button>
      <p v-if="msg.formError" class="text-[10px] text-red-500 font-semibold mt-1 flex items-center gap-1">
        <i class="mdi mdi-alert-circle text-xs"></i> {{ msg.formError }}
      </p>
    </div>

    <!-- Success State -->
    <div v-else
      class="p-3 bg-emerald-500/10 dark:bg-emerald-950/30 border border-emerald-500/25 dark:border-emerald-800/60 rounded-2xl flex items-start gap-2.5 text-emerald-700 dark:text-emerald-300 shadow-xs">
      <div class="w-7 h-7 rounded-xl bg-emerald-500/20 text-emerald-500 flex items-center justify-center shrink-0 text-base font-bold">
        <i class="mdi mdi-check-circle"></i>
      </div>
      <div class="space-y-0.5">
        <h4 class="font-bold text-xs text-emerald-800 dark:text-emerald-200">Shift Change Submitted</h4>
        <p class="text-[10.5px] text-emerald-600 dark:text-emerald-400 leading-snug">
          Your change shift request has been forwarded to your manager for review.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { fileApplication } from '../../script/useChatbotApplication';

const props = defineProps({
  msg: { type: Object, required: true },
  shiftOptions: { type: Array, default: () => [] }
});

const emit = defineEmits(['submitted']);

const submit = async () => {
  const msg = props.msg;
  msg.formError = '';
  msg.submitting = true;
  try {
    const res = await fileApplication({
      type: 'cs',
      startDate: msg.formData.date,
      endDate: msg.formData.date,
      remarks: msg.formData.reason,
      decorate: (events) => {
        (Array.isArray(events) ? events : [events]).forEach((cs) => {
          cs.newshift = msg.formData.new_shift_id;
        });
      }
    });

    if (res.status === 200 || res.status === 201) {
      msg.submitted = true;
      emit('submitted', msg);
    } else {
      msg.formError = res.data?.message || 'Submission failed.';
    }
  } catch (err) {
    msg.formError = err.response?.data?.message || err.message || 'Error submitting Shift Change request.';
  } finally {
    msg.submitting = false;
  }
};
</script>
