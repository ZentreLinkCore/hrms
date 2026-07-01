<template>
  <Modal 
    :show="show" 
    @update:show="close"
    dialogClass="max-w-md"
  >
    <div>
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700/60 flex items-center justify-between">
        <h3 class="text-sm font-black uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-1.5">
          <i class="mdi mdi-table-edit text-lg text-blue-500"></i>
          <span>{{ isEdit ? 'Edit Policy Configuration' : 'Create New Leave Policy' }}</span>
        </h3>
        <button 
          type="button" 
          @click="close" 
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body Form -->
      <form @submit.prevent="submit" class="px-6 py-6 space-y-4 text-xs text-slate-700 dark:text-slate-350">
        <!-- Policy Code & Name row -->
        <div class="grid grid-cols-3 gap-3">
          <div class="space-y-1">
            <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
              Code <span class="text-rose-500">*</span>
            </label>
            <input 
              type="text" 
              v-model="form.code"
              placeholder="e.g. VL"
              maxlength="10"
              class="w-full px-3.5 py-2.5 text-xs bg-slate-55 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 uppercase font-bold transition-colors disabled:opacity-60 disabled:cursor-not-allowed"
              :disabled="isEdit"
              required
            />
          </div>
          <div class="col-span-2 space-y-1">
            <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
              Policy Name <span class="text-rose-500">*</span>
            </label>
            <input 
              type="text" 
              v-model="form.name"
              placeholder="e.g. Vacation Leave"
              class="w-full px-3.5 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
              required
            />
          </div>
        </div>

        <!-- Credits & Accrual scheme -->
        <div class="grid grid-cols-2 gap-3">
          <div class="space-y-1">
            <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
              Annual Credit Cap
            </label>
            <input 
              type="number" 
              v-model.number="form.credits"
              step="0.5"
              min="0"
              class="w-full px-3.5 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
              required
            />
          </div>
          <div class="space-y-1">
            <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
              Accrual Scheme
            </label>
            <select 
              v-model="form.accrual"
              class="w-full px-3 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
            >
              <option value="Lump Sum">Lump Sum (Year Start)</option>
              <option value="Monthly">Monthly Accrual</option>
            </select>
          </div>
        </div>

        <!-- Paid Status and Gender Lock Eligibility rules -->
        <div class="grid grid-cols-2 gap-3">
          <div class="space-y-1">
            <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
              Gender Eligibility
            </label>
            <select 
              v-model="form.eligibility"
              class="w-full px-3 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 cursor-pointer transition-colors"
            >
              <option value="All">All Employees</option>
              <option value="Male">Male Only</option>
              <option value="Female">Female Only</option>
            </select>
          </div>
          
          <div class="flex items-center gap-2 h-full pt-4">
            <input 
              type="checkbox" 
              id="paid_leave" 
              v-model="form.paid"
              class="w-4.5 h-4.5 text-blue-600 border-slate-350 rounded-sm focus:ring-blue-500/20 cursor-pointer"
            />
            <label for="paid_leave" class="font-extrabold text-slate-700 dark:text-slate-250 cursor-pointer select-none">
              Paid Leave Policy
            </label>
          </div>
        </div>

        <!-- Document threshold rules -->
        <div class="space-y-1">
          <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
            Req Certificate threshold (Days)
          </label>
          <input 
            type="number" 
            v-model.number="form.attachment_threshold"
            min="0"
            placeholder="0 if no certificates are requested"
            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
          />
          <p class="text-[9px] text-slate-400 italic">Example: input 2 to request a medical certificate if application duration is 3 days or more.</p>
        </div>

        <!-- Description notes -->
        <div class="space-y-1">
          <label class="block font-black text-slate-800 dark:text-slate-200 text-[10px] uppercase tracking-wider">
            Policy Guidelines description
          </label>
          <textarea 
            rows="3" 
            v-model="form.description"
            placeholder="Type summary notes about this leave policy rules..."
            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
          ></textarea>
        </div>
      </form>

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
          <span>{{ isEdit ? 'Save Changes' : 'Create Policy' }}</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { computed } from "vue";
import Modal from "@/src/components/Modal.vue";

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  policy: {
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

const emit = defineEmits(["update:show", "submit-policy"]);

const isEdit = computed(() => !!props.policy);

function close() {
  emit("update:show", false);
}

function submit() {
  emit("submit-policy");
}
</script>
