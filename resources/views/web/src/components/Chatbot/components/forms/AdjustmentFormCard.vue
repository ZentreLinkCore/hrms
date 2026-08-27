<template>
  <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800">
    <div v-if="!msg.submitted && msg.formData"
      class="bg-slate-50 dark:bg-slate-950/70 p-3.5 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-3 shadow-xs">
      
      <!-- Card Header -->
      <div class="flex items-center justify-between pb-2 border-b border-slate-200/60 dark:border-slate-800">
        <div class="flex items-center gap-2">
          <div class="w-6 h-6 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center text-sm font-bold">
            <i class="mdi mdi-clipboard-edit-outline"></i>
          </div>
          <div>
            <h4 class="text-xs font-bold text-slate-800 dark:text-slate-100">Attendance Adjustment</h4>
            <p class="text-[9.5px] text-slate-400">Correct missing or inaccurate time logs</p>
          </div>
        </div>
        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
          Adjustment
        </span>
      </div>

      <!-- Form Inputs -->
      <div class="space-y-2.5">
        <div>
          <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
            <i class="mdi mdi-calendar text-amber-500 text-xs"></i> Log Date
          </label>
          <input type="date" v-model="msg.formData.date"
            class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
        </div>

        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-clock-in text-amber-500 text-xs"></i> Time In
            </label>
            <input type="time" v-model="msg.formData.timein"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
          </div>
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-clock-out text-amber-500 text-xs"></i> Time Out
            </label>
            <input type="time" v-model="msg.formData.timeout"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
          </div>
        </div>

        <div class="flex items-center gap-1 text-[9px] text-slate-400 dark:text-slate-500 leading-snug px-1">
          <i class="mdi mdi-information-outline text-xs text-amber-500"></i>
          <span>Overnight shifts crossing midnight are automatically handled.</span>
        </div>

        <div>
          <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
            <i class="mdi mdi-comment-text-outline text-amber-500 text-xs"></i> Reason for Correction
          </label>
          <input type="text" v-model="msg.formData.reason" placeholder="Biometrics offline, forgot to clock out..."
            class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all placeholder:text-slate-400 dark:placeholder:text-slate-500" />
        </div>

        <!-- Attachment Field -->
        <div>
          <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
            <i class="mdi mdi-attachment text-amber-500 text-xs"></i> Attachment
          </label>
          <div v-if="!msg.formData.file">
            <label class="group relative flex items-center justify-center gap-2 px-3 py-2 border border-dashed border-slate-300 dark:border-slate-700 hover:border-amber-500/80 dark:hover:border-amber-500/80 bg-white/60 dark:bg-slate-900/60 hover:bg-amber-50/30 dark:hover:bg-amber-950/20 rounded-xl cursor-pointer transition-all duration-200">
              <i class="mdi mdi-cloud-upload-outline text-slate-400 group-hover:text-amber-500 transition-colors text-sm"></i>
              <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400 group-hover:text-amber-600 dark:group-hover:text-amber-400 transition-colors">Attach Timecard / Image Proof</span>
              <input type="file" class="hidden" @change="(e) => handleFileChange(e, msg)" />
            </label>
          </div>
          <div v-else class="flex items-center justify-between px-2.5 py-1.5 bg-amber-50/70 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/80 rounded-xl text-xs text-amber-800 dark:text-amber-300">
            <div class="flex items-center gap-1.5 truncate max-w-[85%]">
              <i class="mdi mdi-file-check-outline text-amber-600 text-sm shrink-0"></i>
              <span class="truncate font-medium text-[11px]">{{ msg.formData.fileName }}</span>
            </div>
            <button type="button" @click="removeFile(msg)" class="text-slate-400 hover:text-rose-500 p-0.5 rounded-md transition-colors" title="Remove attachment">
              <i class="mdi mdi-close text-sm"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Action Button -->
      <button @click="submit" :disabled="msg.submitting"
        class="w-full py-2 bg-linear-to-r from-amber-600 to-orange-600 hover:from-amber-500 hover:to-orange-500 active:scale-[0.99] text-white rounded-xl font-bold text-xs tracking-wide transition-all shadow-sm hover:shadow-amber-500/20 flex items-center justify-center gap-1.5 disabled:opacity-50 disabled:cursor-not-allowed">
        <span v-if="msg.submitting" class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
        <i v-else class="mdi mdi-send text-xs"></i>
        <span>Submit Adjustment</span>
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
        <h4 class="font-bold text-xs text-emerald-800 dark:text-emerald-200">Adjustment Submitted</h4>
        <p class="text-[10.5px] text-emerald-600 dark:text-emerald-400 leading-snug">
          Your attendance correction request has been forwarded to your manager for review.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { calculateHours } from '@/src/module/employee/timekeeping_applications/utils/timekeeping_applications.utils';
import { fileApplication, to12Hour, handleFileChange, removeFile } from '../../script/useChatbotApplication';

const props = defineProps({
  msg: { type: Object, required: true }
});

const emit = defineEmits(['submitted']);

const submit = async () => {
  const msg = props.msg;
  msg.formError = '';

  if (!msg.formData.timein || !msg.formData.timeout) {
    msg.formError = 'Enter both a time in and a time out.';
    return;
  }

  msg.submitting = true;
  try {
    const res = await fileApplication({
      type: 'aa',
      startDate: msg.formData.date,
      endDate: msg.formData.date,
      remarks: msg.formData.reason,
      file: msg.formData.file,
      decorate: (events) => {
        (Array.isArray(events) ? events : [events]).forEach((aa) => {
          aa.timein = to12Hour(msg.formData.timein);
          aa.timeout = to12Hour(msg.formData.timeout);
          aa.hrs = calculateHours(Number(aa.break) || 0, aa.timein, aa.timeout);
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
    msg.formError = err.response?.data?.message || err.message || 'Error submitting Attendance Adjustment request.';
  } finally {
    msg.submitting = false;
  }
};
</script>
