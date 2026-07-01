<template>
  <Modal :show="show" dialogClass="max-w-md" @update:show="close">
    <div class="flex flex-col">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
          <i class="mdi mdi-calendar-edit text-blue-600 dark:text-blue-450 text-xl"></i>
          <span>Request Log Adjustment</span>
        </h3>
        <button @click="close" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <form @submit.prevent="submit" class="p-6 space-y-4">
        <!-- Target Employee Card -->
        <div class="bg-slate-50 dark:bg-slate-900/60 p-4 rounded-xl border border-slate-200/50 dark:border-slate-800 flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-450 flex items-center justify-center font-bold text-sm shrink-0">
            {{ form.fullname ? form.fullname.charAt(0) : 'E' }}
          </div>
          <div>
            <span class="text-xs font-black text-slate-900 dark:text-white block">{{ form.fullname }}</span>
            <span class="text-[10px] text-slate-450 font-mono block">{{ form.empid }}</span>
          </div>
        </div>

        <!-- Target Date (Readonly/Disabled or Selectable) -->
        <div class="space-y-1.5">
          <label for="adjust_date" class="text-[10px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider">Target Log Date</label>
          <input 
            id="adjust_date"
            v-model="form.date"
            type="date"
            required
            class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-hidden focus:border-blue-500 transition-all shadow-inner"
          />
        </div>

        <!-- Log Type Selection -->
        <div class="space-y-1.5">
          <label class="text-[10px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider">Punch Type</label>
          <div class="grid grid-cols-2 gap-2">
            <button 
              type="button"
              class="py-2.5 px-3 rounded-xl border text-xs font-extrabold transition-all flex items-center justify-center gap-1.5 cursor-pointer"
              :class="form.logType === 'In'
                ? 'bg-blue-600 border-blue-600 text-white shadow-sm'
                : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/60'"
              @click="form.logType = 'In'"
            >
              <i class="mdi mdi-login text-sm"></i>
              <span>Clock-In Log</span>
            </button>

            <button 
              type="button"
              class="py-2.5 px-3 rounded-xl border text-xs font-extrabold transition-all flex items-center justify-center gap-1.5 cursor-pointer"
              :class="form.logType === 'Out'
                ? 'bg-blue-600 border-blue-600 text-white shadow-sm'
                : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/60'"
              @click="form.logType = 'Out'"
            >
              <i class="mdi mdi-logout text-sm"></i>
              <span>Clock-Out Log</span>
            </button>
          </div>
        </div>

        <!-- Adjusted Time Timestamp input -->
        <div class="space-y-1.5">
          <label for="adjust_time" class="text-[10px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider">Corrected Time</label>
          <input 
            id="adjust_time"
            v-model="form.time"
            type="text"
            placeholder="e.g. 08:30 AM or 05:30 PM"
            required
            class="w-full px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 focus:outline-hidden focus:border-blue-500 transition-all shadow-sm font-mono"
          />
        </div>

        <!-- Adjustment Reason TextArea -->
        <div class="space-y-1.5">
          <label for="adjust_reason" class="text-[10px] font-black uppercase text-slate-450 dark:text-slate-450 tracking-wider">Reason / Remarks</label>
          <textarea 
            id="adjust_reason"
            v-model="form.reason"
            rows="3"
            placeholder="Provide a detailed explanation (e.g., biometric scanner failed, client site meeting, etc.)"
            required
            class="w-full px-3.5 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-750 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-hidden focus:border-blue-500 transition-all shadow-sm resize-none"
          ></textarea>
        </div>

        <!-- Modal Footer Actions -->
        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100 dark:border-slate-750">
          <button 
            type="button" 
            class="px-4 py-2 rounded-xl text-xs font-black uppercase text-slate-500 hover:text-slate-750 dark:hover:text-slate-250 cursor-pointer"
            @click="close"
          >
            Cancel
          </button>
          
          <button 
            type="submit" 
            class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase shadow-md shadow-blue-500/15 active:scale-[0.97] transition-all cursor-pointer"
            :disabled="isLoading"
          >
            <i v-if="isLoading" class="mdi mdi-loading mdi-spin text-sm"></i>
            <span>Submit Request</span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup>
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  form: {
    type: Object,
    required: true
  },
  isLoading: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(["update:show", "submit-adjustment"]);

const close = () => {
  emit("update:show", false);
};

const submit = () => {
  emit("submit-adjustment");
};
</script>
