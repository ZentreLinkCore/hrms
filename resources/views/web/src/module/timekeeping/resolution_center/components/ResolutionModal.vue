<template>
  <Modal 
    :show="show" 
    @update:show="close"
    dialogClass="max-w-lg"
  >
    <div v-if="exception">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700/60 flex items-center justify-between">
        <h3 class="text-sm font-black uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-1.5">
          <i class="mdi mdi-auto-fix text-lg text-blue-500"></i>
          <span>Resolve Exception: {{ exception.id }}</span>
        </h3>
        <button 
          type="button" 
          @click="close" 
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="px-6 py-6 space-y-5 text-slate-700 dark:text-slate-350 text-xs">
        <!-- Target Employee Card -->
        <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-850 rounded-xl">
          <div class="w-8 h-8 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-450 font-bold flex items-center justify-center shrink-0 border border-blue-500/15">
            {{ exception.fullname.charAt(0) }}
          </div>
          <div class="min-w-0">
            <p class="font-bold text-slate-900 dark:text-white leading-tight truncate">{{ exception.fullname }}</p>
            <p class="text-[10px] text-slate-400 mt-0.5 truncate">{{ exception.empid }} • {{ exception.position }}</p>
          </div>
        </div>

        <!-- Discrepancy details -->
        <div class="space-y-1 bg-amber-500/5 border border-amber-500/10 p-3 rounded-xl">
          <p class="font-black text-slate-900 dark:text-white flex items-center gap-1 text-[10px] uppercase tracking-wider">
            <i class="mdi mdi-alert-circle text-amber-500"></i>
            <span>Discrepancy Details ({{ exception.date }})</span>
          </p>
          <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-normal">
            {{ exception.description }}
          </p>
        </div>

        <!-- Strategy Selection Selector -->
        <div class="space-y-2">
          <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
            Select Resolution Strategy
          </label>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <!-- Autofill Strategy Card -->
            <button 
              type="button"
              class="flex flex-col items-center gap-1.5 p-3 rounded-xl border text-center transition-all cursor-pointer"
              :class="form.strategy === 'autofill' 
                ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/15 text-blue-600 dark:text-blue-400' 
                : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/40 text-slate-500 dark:text-slate-400'"
              @click="form.strategy = 'autofill'"
            >
              <i class="mdi mdi-clock-check-outline text-xl"></i>
              <span class="font-bold text-[10px] uppercase tracking-wide">Auto-Fill Shift</span>
            </button>

            <!-- Custom Strategy Card -->
            <button 
              type="button"
              class="flex flex-col items-center gap-1.5 p-3 rounded-xl border text-center transition-all cursor-pointer"
              :class="form.strategy === 'custom' 
                ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/15 text-blue-600 dark:text-blue-400' 
                : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/40 text-slate-500 dark:text-slate-400'"
              @click="form.strategy = 'custom'"
            >
              <i class="mdi mdi-clock-edit-outline text-xl"></i>
              <span class="font-bold text-[10px] uppercase tracking-wide">Custom Punches</span>
            </button>

            <!-- Ignore Strategy Card -->
            <button 
              type="button"
              class="flex flex-col items-center gap-1.5 p-3 rounded-xl border text-center transition-all cursor-pointer"
              :class="form.strategy === 'ignore' 
                ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/15 text-blue-600 dark:text-blue-400' 
                : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800/40 text-slate-500 dark:text-slate-400'"
              @click="form.strategy = 'ignore'"
            >
              <i class="mdi mdi-close-octagon-outline text-xl"></i>
              <span class="font-bold text-[10px] uppercase tracking-wide">Ignore Discrepancy</span>
            </button>
          </div>
        </div>

        <!-- Custom Strategy Inputs -->
        <div v-if="form.strategy === 'custom'" class="grid grid-cols-2 gap-3 p-3 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-100 dark:border-slate-850">
          <div>
            <label class="block font-black text-slate-450 uppercase tracking-widest text-[9px] mb-1">
              Manual Punch-In
            </label>
            <input 
              type="time" 
              v-model="form.punchIn"
              class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-800 border border-slate-250 dark:border-slate-750 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
            />
          </div>
          <div>
            <label class="block font-black text-slate-450 uppercase tracking-widest text-[9px] mb-1">
              Manual Punch-Out
            </label>
            <input 
              type="time" 
              v-model="form.punchOut"
              class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-800 border border-slate-250 dark:border-slate-750 rounded-lg focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
            />
          </div>
        </div>

        <!-- Audit Comments text area -->
        <div class="space-y-1">
          <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
            Audit Justification Comments <span v-if="form.strategy === 'ignore'" class="text-rose-500">*</span>
          </label>
          <textarea 
            rows="3" 
            v-model="form.remark"
            placeholder="Type reason/notes for this payroll adjustment overrides..."
            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
          ></textarea>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-750/80 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/40">
        <button 
          type="button" 
          @click="close"
          class="px-4 py-2 rounded-lg font-bold text-xs uppercase tracking-wider text-slate-650 hover:bg-slate-100 dark:text-slate-350 dark:hover:bg-slate-850/50 border border-slate-200 dark:border-slate-700 transition-colors cursor-pointer"
        >
          Cancel
        </button>
        <button 
          type="button" 
          class="flex items-center gap-1.5 px-4 py-2 rounded-lg font-bold text-xs uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-500 transition-all cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed"
          :disabled="isLoading"
          @click="submit"
        >
          <i v-if="isLoading" class="mdi mdi-loading mdi-spin text-sm"></i>
          <i v-else class="mdi mdi-check-bold text-sm"></i>
          <span>Save Resolution</span>
        </button>
      </div>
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
  exception: {
    type: Object,
    default: null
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

const emit = defineEmits(["update:show", "submit-resolution"]);

function close() {
  emit("update:show", false);
}

function submit() {
  emit("submit-resolution");
}
</script>
