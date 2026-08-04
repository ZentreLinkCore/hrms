<template>
  <Modal :show="show" dialogClass="max-w-lg" @update:show="close">
    <div class="flex flex-col">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
        <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
          <i class="mdi mdi-plus-minus-box text-blue-600 dark:text-blue-400 text-xl"></i>
          <span>Adjust Leave Balance</span>
        </h3>
        <button @click="close" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <form @submit.prevent="submit" class="p-6 space-y-4">
        <!-- Target Employee Card with useInitialProfile avatar -->
        <div v-if="employee" class="bg-slate-50 dark:bg-slate-900/60 p-4 rounded-xl border border-slate-200/50 dark:border-slate-800 flex items-center gap-3">
          <div v-if="hasCustomProfile(employee.profile)" class="w-10 h-10 rounded-full shadow-xs overflow-hidden shrink-0 border border-slate-200/60 dark:border-slate-700">
            <img class="w-full h-full object-cover" :src="getProfileImage(employee.profile)" :alt="`${employee.fullname} profile`" />
          </div>
          <div v-else class="w-10 h-10 rounded-full bg-blue-500/10 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm shrink-0 uppercase">
            {{ getInitials(employee.fullname) }}
          </div>
          <div class="min-w-0">
            <span class="text-xs font-black text-slate-900 dark:text-white block truncate">{{ employee.fullname }}</span>
            <span class="text-[10px] text-slate-450 font-mono block">{{ employee.empid }} • {{ employee.unit }}</span>
          </div>
        </div>

        <!-- Leave Type Selection -->
        <div class="space-y-1.5">
          <label class="text-[10px] font-black uppercase text-slate-450 dark:text-slate-400 tracking-wider">Leave Category</label>
          <div class="grid grid-cols-3 gap-2">
            <button 
              v-for="type in ['VL', 'SL', 'EL']" 
              :key="type"
              type="button"
              class="py-2.5 px-3 rounded-xl border text-xs font-extrabold transition-all cursor-pointer"
              :class="form.leaveType === type 
                ? 'bg-blue-600 border-blue-600 text-white shadow-xs shadow-blue-500/10' 
                : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/60'"
              @click="form.leaveType = type"
            >
              {{ type === 'VL' ? 'Vacation Leave' : type === 'SL' ? 'Sick Leave' : 'Emergency Leave' }} ({{ type }})
            </button>
          </div>
        </div>

        <!-- Current Available Info Row -->
        <div v-if="employee" class="flex justify-between items-center text-[11px] font-bold text-slate-500 dark:text-slate-400 px-1">
          <span>Current balance:</span>
          <span class="font-mono text-slate-900 dark:text-white bg-slate-100 dark:bg-slate-900 px-2 py-0.5 rounded font-bold">
            {{ getCurrentBalance(form.leaveType) }} days
          </span>
        </div>

        <!-- Operation Toggle (Add or Deduct) -->
        <div class="space-y-1.5">
          <label class="text-[10px] font-black uppercase text-slate-450 dark:text-slate-400 tracking-wider">Adjustment Type</label>
          <div class="grid grid-cols-2 gap-2">
            <button 
              type="button"
              class="py-2 px-3 rounded-xl border text-xs font-extrabold transition-all flex items-center justify-center gap-1.5 cursor-pointer"
              :class="form.operation === 'Add'
                ? 'bg-emerald-600 border-emerald-600 text-white shadow-xs'
                : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/60'"
              @click="form.operation = 'Add'"
            >
              <i class="mdi mdi-plus-circle text-sm"></i>
              <span>Add Credits (+)</span>
            </button>

            <button 
              type="button"
              class="py-2 px-3 rounded-xl border text-xs font-extrabold transition-all flex items-center justify-center gap-1.5 cursor-pointer"
              :class="form.operation === 'Deduct'
                ? 'bg-rose-600 border-rose-600 text-white shadow-xs'
                : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/60'"
              @click="form.operation = 'Deduct'"
            >
              <i class="mdi mdi-minus-circle text-sm"></i>
              <span>Deduct Credits (-)</span>
            </button>
          </div>
        </div>

        <!-- Amount (Credits Days) -->
        <div class="space-y-1.5">
          <label for="adjust_amount" class="text-[10px] font-black uppercase text-slate-450 dark:text-slate-400 tracking-wider">Number of Days</label>
          <div class="relative">
            <input 
              id="adjust_amount"
              v-model="form.amount"
              type="number"
              step="0.1"
              min="0.1"
              placeholder="e.g. 1.0 or 0.5"
              required
              class="w-full pl-3 pr-12 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-xs font-mono"
            />
            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] uppercase font-bold text-slate-400">days</span>
          </div>
        </div>

        <!-- Justification / Comments -->
        <div class="space-y-1.5">
          <label for="adjust_remarks" class="text-[10px] font-black uppercase text-slate-450 dark:text-slate-400 tracking-wider">Justification Remarks</label>
          <textarea 
            id="adjust_remarks"
            v-model="form.comments"
            rows="3"
            placeholder="Provide specific reason for adjustment..."
            required
            class="w-full p-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-xs leading-relaxed"
          ></textarea>
        </div>

        <!-- Expected New Balance Preview -->
        <div v-if="previewNewBalance !== null" class="p-3 bg-blue-50/50 dark:bg-blue-950/20 border border-blue-100/30 dark:border-blue-900/20 rounded-xl flex items-center justify-between">
          <span class="text-xs font-bold text-blue-600 dark:text-blue-400">New Expected Balance YTD:</span>
          <span class="text-xs font-mono font-black text-blue-600 dark:text-blue-400">
            {{ previewNewBalance.toFixed(1) }} days
          </span>
        </div>

        <!-- Modal Footer Actions -->
        <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2">
          <button 
            type="button" 
            @click="close"
            class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all border border-slate-200 dark:border-slate-700 cursor-pointer"
          >
            Cancel
          </button>
          
          <button 
            type="submit"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-1 cursor-pointer"
            :disabled="isLoading"
          >
            <i class="mdi mdi-content-save-outline text-base"></i>
            <span>Confirm Adjustment</span>
          </button>
        </div>
      </form>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { computed } from "vue";
import Modal from "@/src/components/Modal.vue";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  employee: {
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

const emit = defineEmits(["update:show", "submit-adjustment"]);

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

function close() {
  emit("update:show", false);
}

function submit() {
  emit("submit-adjustment");
}

function getCurrentBalance(leaveType: string) {
  if (!props.employee) return 0;
  const key = leaveType.toLowerCase();
  return props.employee[key] !== undefined ? props.employee[key] : 0;
}

// Compute new expected balance
const previewNewBalance = computed(() => {
  if (!props.employee) return null;
  const current = getCurrentBalance(props.form.leaveType);
  const amt = parseFloat(props.form.amount);
  if (isNaN(amt) || amt <= 0) return null;
  
  const sign = props.form.operation === "Deduct" ? -1 : 1;
  const newVal = current + amt * sign;
  return Math.max(0, newVal);
});
</script>
