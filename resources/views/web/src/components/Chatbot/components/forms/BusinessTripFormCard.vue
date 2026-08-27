<template>
  <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800">
    <div v-if="!msg.submitted && msg.formData"
      class="bg-slate-50 dark:bg-slate-950/70 p-3.5 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-3 shadow-xs">
      
      <!-- Card Header -->
      <div class="flex items-center justify-between pb-2 border-b border-slate-200/60 dark:border-slate-800">
        <div class="flex items-center gap-2">
          <div class="w-6 h-6 rounded-lg bg-teal-500/10 text-teal-500 flex items-center justify-center text-sm font-bold">
            <i class="mdi mdi-airplane-takeoff"></i>
          </div>
          <div>
            <h4 class="text-xs font-bold text-slate-800 dark:text-slate-100">Official Business Trip (OBT)</h4>
            <p class="text-[9.5px] text-slate-400">File official business travel or client meeting</p>
          </div>
        </div>
        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-teal-500/10 text-teal-600 dark:text-teal-400 border border-teal-500/20">
          OBT
        </span>
      </div>

      <!-- Form Inputs -->
      <div class="space-y-2.5">
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-calendar text-teal-500 text-xs"></i> Date
            </label>
            <input type="date" v-model="msg.formData.date"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
          </div>
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-briefcase-outline text-teal-500 text-xs"></i> Trip Type
            </label>
            <select v-model="msg.formData.type"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all">
              <option value="Client Visit" class="dark:bg-slate-900 dark:text-slate-100">Client Visit</option>
              <option value="Training" class="dark:bg-slate-900 dark:text-slate-100">Training</option>
              <option value="Seminar" class="dark:bg-slate-900 dark:text-slate-100">Seminar</option>
              <option value="Partner Meeting" class="dark:bg-slate-900 dark:text-slate-100">Partner Meeting</option>
              <option value="Other" class="dark:bg-slate-900 dark:text-slate-100">Other</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-clock-start text-teal-500 text-xs"></i> Start Time
            </label>
            <input type="time" v-model="msg.formData.start_time"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
          </div>
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-clock-end text-teal-500 text-xs"></i> End Time
            </label>
            <input type="time" v-model="msg.formData.end_time"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
          </div>
        </div>

        <div>
          <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
            <i class="mdi mdi-comment-text-outline text-teal-500 text-xs"></i> Remarks / Destination
          </label>
          <input type="text" v-model="msg.formData.reason" placeholder="Client site, purpose, location..."
            class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all placeholder:text-slate-400 dark:placeholder:text-slate-500" />
        </div>

        <!-- Attachment Field -->
        <div>
          <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
            <i class="mdi mdi-attachment text-teal-500 text-xs"></i> Attachment
          </label>
          <div v-if="!msg.formData.file">
            <label class="group relative flex items-center justify-center gap-2 px-3 py-2 border border-dashed border-slate-300 dark:border-slate-700 hover:border-teal-500/80 dark:hover:border-teal-500/80 bg-white/60 dark:bg-slate-900/60 hover:bg-teal-50/30 dark:hover:bg-teal-950/20 rounded-xl cursor-pointer transition-all duration-200">
              <i class="mdi mdi-cloud-upload-outline text-slate-400 group-hover:text-teal-500 transition-colors text-sm"></i>
              <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">Attach Travel Order / Itinerary</span>
              <input type="file" class="hidden" @change="(e) => handleFileChange(e, msg)" />
            </label>
          </div>
          <div v-else class="flex items-center justify-between px-2.5 py-1.5 bg-teal-50/70 dark:bg-teal-950/40 border border-teal-200 dark:border-teal-800/80 rounded-xl text-xs text-teal-800 dark:text-teal-300">
            <div class="flex items-center gap-1.5 truncate max-w-[85%]">
              <i class="mdi mdi-file-check-outline text-teal-600 text-sm shrink-0"></i>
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
        class="w-full py-2 bg-linear-to-r from-teal-600 to-cyan-600 hover:from-teal-500 hover:to-cyan-500 active:scale-[0.99] text-white rounded-xl font-bold text-xs tracking-wide transition-all shadow-sm hover:shadow-teal-500/20 flex items-center justify-center gap-1.5 disabled:opacity-50 disabled:cursor-not-allowed">
        <span v-if="msg.submitting" class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
        <i v-else class="mdi mdi-send text-xs"></i>
        <span>Submit Business Trip</span>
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
        <h4 class="font-bold text-xs text-emerald-800 dark:text-emerald-200">Business Trip Submitted</h4>
        <p class="text-[10.5px] text-emerald-600 dark:text-emerald-400 leading-snug">
          Your official business trip request has been forwarded to your manager for review.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { fileApplication, handleFileChange, removeFile } from '../../script/useChatbotApplication';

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
      type: 'obt',
      startDate: msg.formData.date,
      endDate: msg.formData.date,
      remarks: msg.formData.reason,
      extraAdditional: { obt_type: msg.formData.type },
      file: msg.formData.file,
      decorate: (events) => {
        const ev = Array.isArray(events) ? events[0] : events;
        if (!ev) return;
        ev.type = msg.formData.type;
        if (msg.formData.start_time) ev.stime = msg.formData.start_time;
        if (msg.formData.end_time) ev.ftime = msg.formData.end_time;
      }
    });

    if (res.status === 200 || res.status === 201) {
      msg.submitted = true;
      emit('submitted', msg);
    } else {
      msg.formError = res.data?.message || 'Submission failed.';
    }
  } catch (err) {
    msg.formError = err.response?.data?.message || err.message || 'Error submitting Business Trip request.';
  } finally {
    msg.submitting = false;
  }
};
</script>
