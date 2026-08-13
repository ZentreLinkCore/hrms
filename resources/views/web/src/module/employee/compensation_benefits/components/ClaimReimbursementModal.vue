<template>
  <Modal :show="show" dialogClass="max-w-xl" @update:show="handleClose">
    <div class="flex flex-col h-full bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-xl border border-slate-200/60 dark:border-slate-700">

      <!-- Modal Header -->
      <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/80 flex items-center justify-between">
        <div>
          <h3 class="text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="mdi mdi-receipt text-amber-600 dark:text-amber-400 text-xl"></i>
            <span>File Reimbursement Claim</span>
          </h3>
          <p class="text-xs text-slate-400 dark:text-slate-400 mt-0.5">Please provide receipts and invoice descriptions to request credit.</p>
        </div>
        <button @click="handleClose"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer border-none bg-transparent">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="flex-1 overflow-y-auto px-8 py-6 max-h-[60vh] space-y-5">

        <!-- Row 1: Claim Type & Amount -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

          <!-- Claim Type selector -->
          <div class="space-y-1.5">
            <label class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Benefit Type</label>
            <CSelect v-model="formData.claim_type" :options="claimTypeOptions" placeholder="Select benefit type..."
              :clearable="false" :searchable="false" class="w-full text-sm font-semibold"
              :class="formErrors.claim_type ? 'ring-1 ring-red-500 rounded-lg' : ''" />
            <p v-if="formErrors.claim_type" class="text-[11px] font-bold text-red-500 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.claim_type }}
            </p>
          </div>

          <!-- Claim Amount -->
          <div class="space-y-1.5">
            <label for="amount" class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Amount Claimed</label>
            <div class="relative rounded-xl shadow-sm">
              <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                <span class="text-sm font-extrabold text-slate-400 dark:text-slate-500">₱</span>
              </div>
              <InputNumber v-model="formData.amount" inputId="amount" mode="decimal" locale="en-US"
                :minFractionDigits="0" :maxFractionDigits="2" :unstyled="true" placeholder="0.00"
                :pt="{ root: { class: 'w-full' } }" :inputClass="[
                  'w-full pl-9 pr-4 py-3 rounded-xl border text-sm bg-white dark:bg-slate-900 text-slate-900 dark:text-white outline-none transition-all focus:ring-2 focus:ring-amber-500/20',
                  formErrors.amount
                    ? 'border-red-500 focus:border-red-500'
                    : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 focus:border-amber-500'
                ]" @input="formErrors.amount = ''" />
            </div>
            <p v-if="formErrors.amount" class="text-[11px] font-bold text-red-500 flex items-center gap-1">
              <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.amount }}
            </p>
          </div>

        </div>

        <!-- Row 2: Date -->
        <div class="space-y-1.5">
          <label for="claim_date" class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Date of Invoice / Service</label>
          <input type="date" id="claim_date" v-model="formData.claim_date"
            class="w-full px-4 py-3 bg-white dark:bg-slate-900 border rounded-xl text-sm font-semibold transition-all outline-none focus:ring-2 focus:ring-amber-500/20 text-slate-900 dark:text-white"
            :class="formErrors.claim_date ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 focus:border-amber-500'" />
          <p v-if="formErrors.claim_date" class="text-[11px] font-bold text-red-500 flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.claim_date }}
          </p>
        </div>

        <!-- Row 3: Description -->
        <div class="space-y-1.5">
          <label for="description" class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Description of Claim</label>
          <textarea id="description" v-model="formData.description" rows="3"
            placeholder="Provide context (doctor prescription details, service details, clinics etc.)..."
            class="w-full px-4 py-3 bg-white dark:bg-slate-900 border rounded-xl text-sm font-semibold transition-all outline-none focus:ring-2 focus:ring-amber-500/20 resize-none text-slate-900 dark:text-white"
            :class="formErrors.description ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 focus:border-amber-500'"></textarea>
          <p v-if="formErrors.description" class="text-[11px] font-bold text-red-500 flex items-center gap-1">
            <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.description }}
          </p>
        </div>

        <!-- Row 4: Upload Receipt -->
        <div class="space-y-2">
          <label class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Attach Receipt / Proof of Payment</label>

          <div
            class="border-2 border-dashed rounded-2xl p-5 text-center transition-all cursor-pointer flex flex-col items-center justify-center group"
            :class="[
              isDragging ? 'border-amber-500 bg-amber-50/20 dark:bg-amber-900/10' : 'border-slate-200 dark:border-slate-700 hover:border-amber-500/50 dark:hover:border-amber-500/50 hover:bg-amber-50/10 dark:hover:bg-slate-900/40',
              formErrors.documents ? 'border-red-500 bg-red-50/10 dark:bg-red-950/5' : ''
            ]" @dragover.prevent="isDragging = true" @dragleave.prevent="isDragging = false" @drop.prevent="handleDrop"
            @click="triggerFileInput">
            <input type="file" ref="fileInputRef" multiple class="hidden" @change="handleFileChange"
              accept=".pdf, .png, .jpg, .jpeg" />

            <div
              class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 flex items-center justify-center group-hover:scale-105 transition-transform duration-200 mb-2">
              <i class="mdi mdi-file-document-outline text-xl"></i>
            </div>
            <p class="text-xs font-bold text-slate-700 dark:text-slate-300">
              Drag and drop invoice receipt files, or <span class="text-amber-600 dark:text-amber-400 hover:underline">browse files</span>
            </p>
            <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">Accepts PDF, PNG, or JPG (Max 5MB each)</p>
          </div>

          <!-- File Queue List -->
          <div v-if="formData.documents.length > 0" class="space-y-2 mt-3">
            <div v-for="(doc, idx) in formData.documents" :key="idx"
              class="flex items-center justify-between p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-xs font-semibold">
              <div class="flex items-center gap-3 min-w-0 flex-1">
                <div
                  class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-slate-800 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                  <i class="mdi" :class="getFileIcon(doc.type)"></i>
                </div>
                <div class="min-w-0 flex-1 pr-3">
                  <p class="font-bold text-slate-700 dark:text-slate-300 truncate">{{ doc.name }}</p>
                  <div class="flex items-center gap-2 mt-0.5">
                    <span class="text-[9px] text-slate-400">{{ doc.size }}</span>
                    <!-- Progress bar -->
                    <div class="w-20 h-1 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden"
                      v-if="doc.status === 'uploading'">
                      <div class="h-full bg-amber-500 rounded-full transition-all duration-150"
                        :style="{ width: doc.progress + '%' }"></div>
                    </div>
                    <span v-if="doc.status === 'done'"
                      class="text-[9px] text-emerald-500 font-bold flex items-center gap-0.5">
                      <i class="mdi mdi-check-circle"></i> Enqueued
                    </span>
                  </div>
                </div>
              </div>
              <button @click.stop="removeDocument(idx)"
                class="p-1 hover:bg-red-50 dark:hover:bg-red-950/20 text-slate-400 hover:text-red-500 rounded-lg transition-colors cursor-pointer border-none bg-transparent">
                <i class="mdi mdi-trash-can-outline text-base"></i>
              </button>
            </div>
          </div>
        </div>

      </div>

      <!-- Modal Footer -->
      <div
        class="px-8 py-4.5 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/80 dark:bg-slate-900/60 flex items-center justify-between gap-3">
        <button @click="handleClose"
          class="px-4.5 py-2.5 text-xs font-black text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-all cursor-pointer border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800"
          :disabled="isSubmitting">
          Cancel
        </button>

        <button @click="submitClaim"
          class="px-6 py-2.5 bg-amber-600 hover:bg-amber-500 active:bg-amber-700 text-white font-black rounded-xl text-xs transition-all flex items-center gap-2 shadow-md shadow-amber-500/20 cursor-pointer border-none"
          :disabled="isSubmitting || hasUploadingFiles">
          <i v-if="isSubmitting" class="mdi mdi-loading mdi-spin text-sm"></i>
          <i v-else class="mdi mdi-cloud-upload-outline text-sm"></i>
          <span>{{ isSubmitting ? 'Filing Claim...' : 'Submit Claim' }}</span>
        </button>
      </div>

    </div>
  </Modal>
</template>

<script setup>
import { ref, computed } from "vue";
import Modal from "@/src/components/Modal.vue";
import CSelect from "@/src/components/select/CSelect.vue";

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  formData: {
    type: Object,
    required: true
  },
  formErrors: {
    type: Object,
    required: true
  },
  isSubmitting: {
    type: Boolean,
    required: true
  }
});

const emit = defineEmits([
  "update:show",
  "submit",
  "add-docs",
  "remove-doc",
  "reset"
]);

const fileInputRef = ref(null);
const isDragging = ref(false);

const claimTypeOptions = [
  { value: "Medical Reimbursement", label: "Medical Reimbursement" },
  { value: "Dental Claim", label: "Dental Claim" },
  { value: "Optical Claim", label: "Optical Claim" },
  { value: "Wellness Benefit", label: "Wellness Benefit" }
];

const hasUploadingFiles = computed(() => {
  return props.formData.documents.some(doc => doc.status === "uploading");
});

function handleClose() {
  if (!props.isSubmitting) {
    emit("update:show", false);
    emit("reset");
  }
}

function triggerFileInput() {
  fileInputRef.value?.click();
}

function handleFileChange(e) {
  if (e.target.files) {
    emit("add-docs", e.target.files);
    e.target.value = "";
  }
}

function handleDrop(e) {
  isDragging.value = false;
  if (e.dataTransfer?.files) {
    emit("add-docs", e.dataTransfer.files);
  }
}

function removeDocument(idx) {
  emit("remove-doc", idx);
}

function submitClaim() {
  emit("submit");
}

function getFileIcon(type) {
  if (type === "application/pdf") return "mdi-file-pdf-box text-red-500";
  return "mdi-file-image-outline text-blue-500";
}
</script>

