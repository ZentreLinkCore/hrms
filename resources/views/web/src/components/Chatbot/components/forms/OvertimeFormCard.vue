<template>
  <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800">
    <div v-if="!msg.submitted && msg.formData"
      class="bg-slate-50 dark:bg-slate-950/70 p-3.5 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-3 shadow-xs">
      
      <!-- Card Header -->
      <div class="flex items-center justify-between pb-2 border-b border-slate-200/60 dark:border-slate-800">
        <div class="flex items-center gap-2">
          <div class="w-6 h-6 rounded-lg bg-blue-500/10 text-blue-500 flex items-center justify-center text-sm font-bold">
            <i class="mdi mdi-timer-outline"></i>
          </div>
          <div>
            <h4 class="text-xs font-bold text-slate-800 dark:text-slate-100">Apply for Overtime</h4>
            <p class="text-[9.5px] text-slate-400">File overtime hours rendered</p>
          </div>
        </div>
        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
          OT
        </span>
      </div>

      <!-- Form Inputs -->
      <div class="space-y-2.5">
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-calendar text-blue-500 text-xs"></i> Date
            </label>
            <input type="date" v-model="msg.formData.date"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
          </div>
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-comment-text-outline text-blue-500 text-xs"></i> Reason
            </label>
            <input type="text" v-model="msg.formData.reason" placeholder="Project completion..."
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all placeholder:text-slate-400 dark:placeholder:text-slate-500" />
          </div>
        </div>

        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-clock-start text-blue-500 text-xs"></i> Start Time
            </label>
            <input type="time" v-model="msg.formData.start_time"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
          </div>
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-clock-end text-blue-500 text-xs"></i> End Time
            </label>
            <input type="time" v-model="msg.formData.end_time"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
          </div>
        </div>
      </div>

      <!-- Action Button -->
      <button @click="submit" :disabled="msg.submitting"
        class="w-full py-2 bg-linear-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 active:scale-[0.99] text-white rounded-xl font-bold text-xs tracking-wide transition-all shadow-sm hover:shadow-blue-500/20 flex items-center justify-center gap-1.5 disabled:opacity-50 disabled:cursor-not-allowed">
        <span v-if="msg.submitting" class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
        <i v-else class="mdi mdi-send text-xs"></i>
        <span>Submit Overtime Request</span>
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
        <h4 class="font-bold text-xs text-emerald-800 dark:text-emerald-200">Overtime Submitted</h4>
        <p class="text-[10.5px] text-emerald-600 dark:text-emerald-400 leading-snug">
          Your overtime request has been forwarded to your manager for review.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { fileApplication, planHoursOf } from '../../script/useChatbotApplication';

const props = defineProps({
  msg: { type: Object, required: true }
});

const emit = defineEmits(['submitted']);

const submit = async () => {
  const msg = props.msg;
  msg.formError = '';
  msg.submitting = true;
  try {
    const res = await fileApplication({
      type: 'ot',
      startDate: msg.formData.date,
      endDate: msg.formData.date,
      remarks: msg.formData.reason,
      decorate: (events) => {
        const ev = Array.isArray(events) ? events[0] : events;
        if (!ev) return;
        if (msg.formData.start_time) ev.stime = msg.formData.start_time;
        if (msg.formData.end_time) ev.etime = msg.formData.end_time;
        ev.planhrs = planHoursOf(ev);
      }
    });

    if (res.status === 200 || res.status === 201) {
      msg.submitted = true;
      emit('submitted', msg);
    } else {
      msg.formError = res.data?.message || 'Submission failed.';
    }
  } catch (err) {
    msg.formError = err.response?.data?.message || err.message || 'Error submitting Overtime request.';
  } finally {
    msg.submitting = false;
  }
};
</script>
