<template>
  <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800">
    <div v-if="!msg.submitted && msg.formData"
      class="bg-slate-50 dark:bg-slate-950/70 p-3.5 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-3 shadow-xs">
      
      <!-- Card Header -->
      <div class="flex items-center justify-between pb-2 border-b border-slate-200/60 dark:border-slate-800">
        <div class="flex items-center gap-2">
          <div class="w-6 h-6 rounded-lg bg-cyan-500/10 text-cyan-500 flex items-center justify-center text-sm font-bold">
            <i class="mdi mdi-calendar-cursor"></i>
          </div>
          <div>
            <h4 class="text-xs font-bold text-slate-800 dark:text-slate-100">Apply for Leave</h4>
            <p class="text-[9.5px] text-slate-400">Direct self-service filing</p>
          </div>
        </div>
        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20">
          Leave
        </span>
      </div>

      <!-- Form Inputs -->
      <div class="space-y-2.5">
        <div>
          <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
            <i class="mdi mdi-format-list-bulleted text-cyan-500 text-xs"></i> Leave Type
          </label>
          <select v-model="msg.formData.idleave"
            class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all">
            <option v-if="!leaveTypeOptions.length" :value="null" disabled class="dark:bg-slate-900 dark:text-slate-400">
              {{ leaveTypesLoading ? 'Loading…' : 'No leave credits available' }}
            </option>
            <option v-for="lt in leaveTypeOptions" :key="lt.idleave" :value="lt.idleave" class="dark:bg-slate-900 dark:text-slate-100">
              {{ lt.leavetype }} {{ lt.isUnpaid || lt.idleave === 3 ? '(Unpaid)' : `(${lt.balance} left)` }}
            </option>
          </select>
        </div>

        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-calendar-start text-cyan-500 text-xs"></i> Start Date
            </label>
            <input type="date" v-model="msg.formData.start"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
          </div>
          <div>
            <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
              <i class="mdi mdi-calendar-end text-cyan-500 text-xs"></i> End Date
            </label>
            <input type="date" v-model="msg.formData.end"
              class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all" />
          </div>
        </div>

        <div>
          <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
            <i class="mdi mdi-comment-text-outline text-cyan-500 text-xs"></i> Reason
          </label>
          <input type="text" v-model="msg.formData.reason" placeholder="Personal emergency, family event..."
            class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/15 rounded-xl px-2.5 py-1.5 text-xs text-slate-800 dark:text-slate-100 outline-none transition-all placeholder:text-slate-400 dark:placeholder:text-slate-500" />
        </div>

        <!-- Attachment Field -->
        <div>
          <label class="flex items-center gap-1 text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">
            <i class="mdi mdi-attachment text-cyan-500 text-xs"></i> Attachment
          </label>
          <div v-if="!msg.formData.file">
            <label class="group relative flex items-center justify-center gap-2 px-3 py-2 border border-dashed border-slate-300 dark:border-slate-700 hover:border-cyan-500/80 dark:hover:border-cyan-500/80 bg-white/60 dark:bg-slate-900/60 hover:bg-cyan-50/30 dark:hover:bg-cyan-950/20 rounded-xl cursor-pointer transition-all duration-200">
              <i class="mdi mdi-cloud-upload-outline text-slate-400 group-hover:text-cyan-500 transition-colors text-sm"></i>
              <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400 group-hover:text-cyan-600 dark:group-hover:text-cyan-400 transition-colors">Attach Medical Certificate / Proof</span>
              <input type="file" class="hidden" @change="(e) => handleFileChange(e, msg)" />
            </label>
          </div>
          <div v-else class="flex items-center justify-between px-2.5 py-1.5 bg-cyan-50/70 dark:bg-cyan-950/40 border border-cyan-200 dark:border-cyan-800/80 rounded-xl text-xs text-cyan-800 dark:text-cyan-300">
            <div class="flex items-center gap-1.5 truncate max-w-[85%]">
              <i class="mdi mdi-file-check-outline text-cyan-600 text-sm shrink-0"></i>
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
        class="w-full py-2 bg-linear-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 active:scale-[0.99] text-white rounded-xl font-bold text-xs tracking-wide transition-all shadow-sm hover:shadow-cyan-500/20 flex items-center justify-center gap-1.5 disabled:opacity-50 disabled:cursor-not-allowed">
        <span v-if="msg.submitting" class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
        <i v-else class="mdi mdi-send text-xs"></i>
        <span>Submit Leave Request</span>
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
        <h4 class="font-bold text-xs text-emerald-800 dark:text-emerald-200">Application Received</h4>
        <p class="text-[10.5px] text-emerald-600 dark:text-emerald-400 leading-snug">
          Request for <strong>{{ leaveTypeName }}</strong> has been forwarded to your manager's approval queue.
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { fileApplication, handleFileChange, removeFile } from '../../script/useChatbotApplication';

const props = defineProps({
  msg: { type: Object, required: true },
  leaveTypeOptions: { type: Array, default: () => [] },
  leaveTypesLoading: { type: Boolean, default: false }
});

const emit = defineEmits(['submitted']);

const leaveTypeName = computed(() => {
  const idleave = props.msg.formData?.idleave;
  if (!idleave) return 'Leave';
  if (idleave === 3) return 'Leave Without Pay';
  const found = props.leaveTypeOptions.find((opt) => opt.idleave === idleave);
  return found?.leavetype || 'Leave';
});

const submit = async () => {
  const msg = props.msg;
  msg.formError = '';
  msg.submitting = true;
  try {
    const idleave = msg.formData?.idleave;
    if (!idleave) {
      msg.formError = 'Select a leave type first.';
      msg.submitting = false;
      return;
    }

    const res = await fileApplication({
      type: 'leave',
      startDate: msg.formData.start,
      endDate: msg.formData.end,
      remarks: msg.formData.reason,
      file: msg.formData.file,
      decorate: (events) => {
        (Array.isArray(events) ? events : [events]).forEach((leave) => { leave.idleave = idleave; });
      }
    });

    if (res.status === 200 || res.status === 201) {
      msg.submitted = true;
      emit('submitted', msg);
    } else {
      msg.formError = res.data?.message || 'Submission failed.';
    }
  } catch (err) {
    msg.formError = err.response?.data?.message || err.message || 'Error submitting leave request.';
  } finally {
    msg.submitting = false;
  }
};
</script>
