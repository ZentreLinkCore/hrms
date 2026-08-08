<template>
  <Modal :show="show" dialog-class="max-w-3xl" @update:show="$emit('update:show', $event)">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <i class="mdi mdi-pencil-box-outline text-amber-500"></i>
        Apply Change Request
      </h3>
      <button @click="$emit('update:show', false)" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <div class="p-6 space-y-6 max-h-[70vh] overflow-y-auto">
      <!-- Personal Details Form Section -->
      <div class="border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-4 bg-slate-50/40 dark:bg-slate-800/40">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-3 flex items-center gap-1.5">
          <i class="mdi mdi-account-edit-outline text-amber-500"></i>
          Personal Details
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">First Name</label>
            <input type="text" v-model="form.fname" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-amber-500" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Last Name</label>
            <input type="text" v-model="form.lname" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-amber-500" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Middle Name</label>
            <input type="text" v-model="form.mname" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-amber-500" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Suffix</label>
            <input type="text" v-model="form.suffix" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-amber-500" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Nickname</label>
            <input type="text" v-model="form.nickname" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-amber-500" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Marital Status</label>
            <select v-model="form.mstatus" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-amber-500">
              <option value="Single">Single</option>
              <option value="Married">Married</option>
              <option value="Widowed">Widowed</option>
              <option value="Live In">Live In</option>
              <option value="Separated">Separated</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Dependents Manager Section -->
      <div class="border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-4 bg-slate-50/40 dark:bg-slate-800/40">
        <div class="flex items-center justify-between mb-3">
          <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
            <i class="mdi mdi-human-male-female-child text-amber-500"></i>
            Dependents
          </h4>
          <button
            type="button"
            @click="$emit('add-dependent')"
            class="px-2.5 py-1 text-xs font-semibold text-amber-700 dark:text-amber-300 bg-amber-100 dark:bg-amber-900/40 hover:bg-amber-200 rounded-lg transition-colors flex items-center gap-1"
          >
            <i class="mdi mdi-plus text-sm"></i>
            Add Child
          </button>
        </div>

        <div v-if="form.children.length === 0" class="text-xs text-slate-400 text-center py-3">
          No dependent children added yet. Click "Add Child" to include dependents.
        </div>

        <div v-else class="space-y-2">
          <div v-for="(child, idx) in form.children" :key="idx" class="flex flex-col sm:flex-row items-end gap-2 p-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
            <div class="flex-1 w-full">
              <label class="text-[11px] font-medium text-slate-500">Child's Full Name</label>
              <input type="text" v-model="child.name" class="w-full text-xs p-1.5 rounded-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800" />
            </div>
            <div class="w-full sm:w-36">
              <label class="text-[11px] font-medium text-slate-500">Birth Date</label>
              <input
                type="date"
                v-model="child.birthdate"
                @change="$emit('update-age', child)"
                class="w-full text-xs p-1.5 rounded-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800"
              />
            </div>
            <div class="w-full sm:w-20">
              <label class="text-[11px] font-medium text-slate-500">Age</label>
              <input type="number" :value="child.age" readonly class="w-full text-xs p-1.5 rounded-md border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-700 font-mono text-center" />
            </div>
            <button
              type="button"
              @click="$emit('remove-dependent', idx)"
              class="p-1.5 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-lg transition-colors self-end"
              title="Remove"
            >
              <i class="mdi mdi-trash-can-outline text-base"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Address Form Section -->
      <div class="border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-4 bg-slate-50/40 dark:bg-slate-800/40">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-3 flex items-center gap-1.5">
          <i class="mdi mdi-map-marker-outline text-amber-500"></i>
          Address
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div class="sm:col-span-2">
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Street</label>
            <input type="text" v-model="form.street" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Area / Barangay</label>
            <input type="text" v-model="form.area" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">City</label>
            <input type="text" v-model="form.city" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Province</label>
            <input type="text" v-model="form.province" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Zip Code</label>
            <input type="text" v-model="form.code" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 font-mono" />
          </div>
        </div>
      </div>

      <!-- Contact Details Form Section -->
      <div class="border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-4 bg-slate-50/40 dark:bg-slate-800/40">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-3 flex items-center gap-1.5">
          <i class="mdi mdi-phone-outline text-amber-500"></i>
          Contact Numbers & Emergency Information
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Mobile Number</label>
            <input type="text" v-model="form.contact_number" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Email Address</label>
            <input type="email" v-model="form.email_add" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Emergency Contact Person</label>
            <input type="text" v-model="form.emer_cont_name" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700" />
          </div>
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Emergency Contact Number</label>
            <input type="text" v-model="form.emer_cont_num" class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700" />
          </div>
        </div>
      </div>

      <!-- Attachment & Remarks Section (Mandatory *) -->
      <div class="border border-slate-200/60 dark:border-slate-700/80 rounded-2xl p-4 bg-slate-50/40 dark:bg-slate-800/40">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-3 flex items-center gap-1.5">
          <i class="mdi mdi-paperclip text-amber-500"></i>
          Required Attachment & Remarks <span class="text-rose-500">*</span>
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Supporting File Attachment <span class="text-rose-500">*</span></label>
            <input
              type="file"
              @change="onFileSelected"
              class="w-full text-xs p-1.5 rounded-lg bg-white dark:bg-slate-900 border"
              :class="errors.file ? 'border-rose-500 focus:ring-rose-500' : 'border-slate-200 dark:border-slate-700'"
            />
            <span v-if="errors.file" class="text-[11px] text-rose-500 mt-1 block">Supporting file is required for change requests.</span>
          </div>

          <div>
            <label class="text-xs font-medium text-slate-600 dark:text-slate-400">Remarks / Purpose of Change <span class="text-rose-500">*</span></label>
            <input
              type="text"
              v-model="form.remarks"
              placeholder="State reason for requested update..."
              class="w-full text-xs p-2 rounded-lg bg-white dark:bg-slate-900 border"
              :class="errors.remarks ? 'border-rose-500 focus:ring-rose-500' : 'border-slate-200 dark:border-slate-700'"
            />
            <span v-if="errors.remarks" class="text-[11px] text-rose-500 mt-1 block">Remarks are required.</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Footer Actions -->
    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-2 bg-slate-50 dark:bg-slate-800/50">
      <button
        type="button"
        @click="$emit('update:show', false)"
        class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors"
      >
        Cancel
      </button>

      <button
        type="button"
        @click="$emit('submit')"
        :disabled="isSubmitting"
        class="px-4 py-2 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 disabled:opacity-50 rounded-xl transition-all shadow-xs flex items-center gap-1.5"
      >
        <i v-if="isSubmitting" class="mdi mdi-loading mdi-spin"></i>
        <i v-else class="mdi mdi-send-outline"></i>
        <span>Submit Change Request</span>
      </button>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import type { DependentChild } from '../../types/employee_details.types';

const props = defineProps<{
  show: boolean;
  form: any;
  errors: { file: boolean; remarks: boolean };
  isSubmitting?: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
  (e: 'add-dependent'): void;
  (e: 'remove-dependent', index: number): void;
  (e: 'update-age', child: DependentChild): void;
  (e: 'submit'): void;
}>();

function onFileSelected(e: Event) {
  const target = e.target as HTMLInputElement;
  if (target.files && target.files[0]) {
    props.form.file = target.files[0];
  }
}
</script>
