<template>
  <Modal :show="show" dialogClass="max-w-2xl" @update:show="$emit('update:show', $event)">
    <!-- Custom Modal Slot Content -->
    <div class="flex flex-col h-full bg-white dark:bg-slate-900 rounded-2xl overflow-hidden select-none">
      
      <!-- Modal Header -->
      <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
        <div>
          <h3 class="text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="mdi mdi-bank-transfer text-indigo-650 dark:text-indigo-400 text-xl"></i>
            <span>Apply for Company Loan</span>
          </h3>
          <p class="text-xs text-slate-450 dark:text-slate-400 mt-0.5">Please complete the three-step application process below.</p>
        </div>
        <button 
          @click="handleClose" 
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Step Progress Bar -->
      <div class="px-8 py-5 bg-slate-50/50 dark:bg-slate-900/30 border-b border-slate-100 dark:border-slate-800/80">
        <div class="relative flex items-center justify-between w-full">
          <!-- Connector Lines -->
          <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-[3px] bg-slate-200 dark:bg-slate-800 z-0 rounded-full"></div>
          <div 
            class="absolute left-0 top-1/2 -translate-y-1/2 h-[3px] bg-indigo-600 transition-all duration-550 ease-out z-0 rounded-full"
            :style="{ width: progressLineWidth }"
          ></div>

          <!-- Step 1 Indicator -->
          <div class="relative z-10 flex flex-col items-center">
            <div 
              class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black transition-all duration-300 border-2"
              :class="getStepCircleClass(1)"
            >
              <i v-if="currentStep > 1" class="mdi mdi-check text-sm"></i>
              <span v-else>1</span>
            </div>
            <span class="text-[10px] font-bold mt-1.5 uppercase tracking-wider transition-colors duration-300" :class="getStepTextClass(1)">Details</span>
          </div>

          <!-- Step 2 Indicator -->
          <div class="relative z-10 flex flex-col items-center">
            <div 
              class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black transition-all duration-300 border-2"
              :class="getStepCircleClass(2)"
            >
              <i v-if="currentStep > 2" class="mdi mdi-check text-sm"></i>
              <span v-else>2</span>
            </div>
            <span class="text-[10px] font-bold mt-1.5 uppercase tracking-wider transition-colors duration-300" :class="getStepTextClass(2)">Repayment</span>
          </div>

          <!-- Step 3 Indicator -->
          <div class="relative z-10 flex flex-col items-center">
            <div 
              class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black transition-all duration-300 border-2"
              :class="getStepCircleClass(3)"
            >
              <span>3</span>
            </div>
            <span class="text-[10px] font-bold mt-1.5 uppercase tracking-wider transition-colors duration-300" :class="getStepTextClass(3)">Review</span>
          </div>
        </div>
      </div>

      <!-- Modal Content Body -->
      <div class="flex-1 overflow-y-auto px-8 py-6 max-h-[55vh]">
        
        <!-- STEP 1: LOAN DETAILS -->
        <Transition name="fade-step" mode="out-in">
          <div v-if="currentStep === 1" class="space-y-5" key="step1">
            
            <!-- Loan Type Select -->
            <div class="space-y-1.5">
              <label class="block text-xs font-extrabold text-slate-700 dark:text-slate-355 uppercase tracking-wider">Loan Type</label>
              <CSelect
                v-model="formData.loan_type"
                :options="loanTypeOptions"
                placeholder="Select a loan option..."
                :clearable="false"
                :searchable="true"
                class="w-full text-sm font-semibold"
                :class="formErrors.loan_type ? 'ring-1 ring-red-500 rounded-lg' : ''"
              />
              <p v-if="formErrors.loan_type" class="text-[11px] font-bold text-red-500 flex items-center gap-1">
                <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.loan_type }}
              </p>
              <p class="text-[10px] text-slate-400 dark:text-slate-500">Different loan types offer varying interest rates and term lengths.</p>
            </div>

            <!-- Amount Requested Input -->
            <div class="space-y-1.5">
              <label for="amount_requested" class="block text-xs font-extrabold text-slate-700 dark:text-slate-355 uppercase tracking-wider">Amount Requested</label>
              <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                  <span class="text-sm font-extrabold text-slate-400 dark:text-slate-550">₱</span>
                </div>
                <InputNumber 
                  v-model="formData.amount_requested" 
                  inputId="amount_requested" 
                  mode="decimal"
                  locale="en-US" 
                  :minFractionDigits="0" 
                  :maxFractionDigits="2" 
                  :unstyled="true"
                  placeholder="0.00" 
                  :pt="{ root: { class: 'w-full' } }" 
                  :inputClass="[
                    'w-full pl-9 pr-4 py-3 rounded-xl border text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-white outline-none transition-all focus:ring-2 focus:ring-indigo-500/20',
                    formErrors.amount_requested
                        ? 'border-red-500 focus:border-red-500'
                        : 'border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700 focus:border-indigo-650'
                  ]" 
                  @input="formErrors.amount_requested = ''" 
                />
              </div>
              <p v-if="formErrors.amount_requested" class="text-[11px] font-bold text-red-500 flex items-center gap-1">
                <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.amount_requested }}
              </p>
              <p class="text-[10px] text-slate-400 dark:text-slate-500">Minimum request is ₱1. Maximum request limit is ₱500,000.</p>
            </div>

            <!-- Reason for Loan -->
            <div class="space-y-1.5">
              <div class="flex justify-between items-center">
                <label for="reason" class="block text-xs font-extrabold text-slate-700 dark:text-slate-355 uppercase tracking-wider">Reason for Loan</label>
                <span 
                  class="text-[10px] font-bold"
                  :class="formData.reason.length > 220 ? 'text-amber-500' : 'text-slate-400'"
                >
                  {{ formData.reason.length }}/250 chars
                </span>
              </div>
              <textarea 
                id="reason"
                v-model="formData.reason"
                rows="4"
                placeholder="Explain the purpose of this loan in detail..."
                class="w-full px-4 py-3 bg-white dark:bg-slate-950 border rounded-xl text-sm font-semibold transition-all outline-none focus:ring-2 focus:ring-indigo-500/20 resize-none"
                :class="formErrors.reason ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10' : 'border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700 focus:border-indigo-650'"
              ></textarea>
              <p v-if="formErrors.reason" class="text-[11px] font-bold text-red-500 flex items-center gap-1">
                <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.reason }}
              </p>
              <p class="text-[10px] text-slate-400 dark:text-slate-500">Provide an honest summary for approval boards (minimum 10 characters).</p>
            </div>

          </div>
        </Transition>

        <!-- STEP 2: REPAYMENT PLAN -->
        <Transition name="fade-step" mode="out-in">
          <div v-if="currentStep === 2" class="space-y-6" key="step2">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <!-- Tenure Dropdown -->
              <div class="space-y-1.5">
                <label class="block text-xs font-extrabold text-slate-700 dark:text-slate-355 uppercase tracking-wider">Tenure (Months)</label>
                <CSelect
                  v-model="formData.tenure"
                  :options="tenureOptions"
                  placeholder="Select tenure length..."
                  :clearable="false"
                  :searchable="false"
                  class="w-full text-sm font-semibold"
                  :class="formErrors.tenure ? 'ring-1 ring-red-500 rounded-lg' : ''"
                />
                <p v-if="formErrors.tenure" class="text-[11px] font-bold text-red-500 flex items-center gap-1">
                  <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.tenure }}
                </p>
              </div>

              <!-- Repayment Start Date -->
              <div class="space-y-1.5">
                <label for="start_date" class="block text-xs font-extrabold text-slate-700 dark:text-slate-355 uppercase tracking-wider">Repayment Start Date</label>
                <input 
                  type="date" 
                  id="start_date"
                  v-model="formData.start_date"
                  class="w-full px-4 py-3 bg-white dark:bg-slate-950 border rounded-xl text-sm font-semibold transition-all outline-none focus:ring-2 focus:ring-indigo-500/20"
                  :class="formErrors.start_date ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10' : 'border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700 focus:border-indigo-650'"
                />
                <p v-if="formErrors.start_date" class="text-[11px] font-bold text-red-500 flex items-center gap-1">
                  <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.start_date }}
                </p>
              </div>
            </div>

            <!-- Estimated Repayment Widget -->
            <div class="border border-slate-200/60 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-950/40 rounded-2xl p-5 space-y-4">
              <div class="flex items-center justify-between border-b border-slate-200/50 dark:border-slate-800/80 pb-3">
                <span class="text-xs font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-1.5">
                  <i class="mdi mdi-calculator text-indigo-600 dark:text-indigo-400"></i>
                  Estimated Repayment Breakdown
                </span>
                <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 uppercase tracking-wide">
                  {{ calculations.ratePercentage }}% Interest Rate
                </span>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Large Deduction Display -->
                <div class="flex flex-col justify-center p-4 bg-indigo-600/5 dark:bg-indigo-500/5 rounded-xl border border-indigo-100/30 dark:border-indigo-550/10">
                  <span class="text-[10px] font-bold uppercase tracking-wider text-slate-450 dark:text-slate-500">Estimated Monthly Deduction</span>
                  <div class="text-2xl font-black text-indigo-750 dark:text-indigo-400 mt-1">
                    ₱{{ formatNumber(calculations.monthlyDeduction) }}
                  </div>
                  <span class="text-[9px] text-slate-400 dark:text-slate-500 mt-1">Deducted from semi-monthly or monthly payroll.</span>
                </div>

                <!-- Small Calculations Grid -->
                <div class="space-y-2.5 text-xs text-slate-600 dark:text-slate-400">
                  <div class="flex justify-between items-center">
                    <span>Principal Component:</span>
                    <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ formatNumber(calculations.principalDeduction) }} /mo</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span>Interest Component:</span>
                    <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ formatNumber(calculations.interestDeduction) }} /mo</span>
                  </div>
                  <div class="h-[1px] bg-slate-200 dark:bg-slate-800/85"></div>
                  <div class="flex justify-between items-center">
                    <span>Total Estimated Interest:</span>
                    <span class="font-bold text-slate-800 dark:text-slate-200">₱{{ formatNumber(calculations.totalInterest) }}</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span>Total Repayment Amount:</span>
                    <span class="font-black text-slate-900 dark:text-white">₱{{ formatNumber(calculations.totalRepayment) }}</span>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </Transition>

        <!-- STEP 3: DOCUMENT UPLOAD & REVIEW -->
        <Transition name="fade-step" mode="out-in">
          <div v-if="currentStep === 3" class="space-y-5" key="step3">
            
            <!-- Drag and Drop Zone -->
            <div class="space-y-2">
              <label class="block text-xs font-extrabold text-slate-700 dark:text-slate-355 uppercase tracking-wider">Supporting Documents</label>
              
              <div 
                class="border-2 border-dashed rounded-2xl p-6 text-center transition-all cursor-pointer select-none flex flex-col items-center justify-center group"
                :class="[
                  isDragging ? 'border-indigo-650 bg-indigo-50/20 dark:bg-indigo-900/10' : 'border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700 hover:bg-slate-50/50 dark:hover:bg-slate-950/20',
                  formErrors.documents ? 'border-red-500 bg-red-50/10 dark:bg-red-950/5' : ''
                ]"
                @dragover.prevent="isDragging = true"
                @dragleave.prevent="isDragging = false"
                @drop.prevent="handleDrop"
                @click="triggerFileInput"
              >
                <input 
                  type="file" 
                  ref="fileInputRef" 
                  multiple 
                  class="hidden" 
                  @change="handleFileChange"
                  accept=".pdf, .png, .jpg, .jpeg"
                />
                
                <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-slate-800 text-indigo-650 dark:text-indigo-400 flex items-center justify-center group-hover:scale-105 transition-transform duration-200 mb-3">
                  <i class="mdi mdi-cloud-upload text-xl"></i>
                </div>
                <p class="text-xs font-bold text-slate-700 dark:text-slate-300">
                  Drag and drop files here, or <span class="text-indigo-650 dark:text-indigo-400 hover:underline">browse files</span>
                </p>
                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">Accepts PDF, PNG, or JPG (Max 5MB each)</p>
              </div>

              <!-- Required docs hint -->
              <p v-if="formErrors.documents" class="text-[11px] font-bold text-red-500 flex items-center gap-1">
                <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.documents }}
              </p>
              
              <!-- File Queue List -->
              <div v-if="formData.documents.length > 0" class="space-y-2 mt-3">
                <div 
                  v-for="(doc, idx) in formData.documents" 
                  :key="idx"
                  class="flex items-center justify-between p-3 rounded-xl border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 text-xs transition-all hover:border-slate-200 dark:hover:border-slate-750"
                >
                  <div class="flex items-center gap-3 min-w-0 flex-1">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                      <i class="mdi" :class="getFileIcon(doc.type)"></i>
                    </div>
                    <div class="min-w-0 flex-1 pr-4">
                      <p class="font-bold text-slate-700 dark:text-slate-300 truncate" :title="doc.name">{{ doc.name }}</p>
                      <div class="flex items-center gap-2 mt-1">
                        <span class="text-[9px] text-slate-400">{{ doc.size }}</span>
                        <!-- Progress bar -->
                        <div class="w-24 h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden" v-if="doc.status === 'uploading'">
                          <div class="h-full bg-indigo-600 rounded-full transition-all duration-200" :style="{ width: doc.progress + '%' }"></div>
                        </div>
                        <span v-if="doc.status === 'done'" class="text-[9px] text-emerald-500 font-bold flex items-center gap-0.5">
                          <i class="mdi mdi-check-circle"></i> Uploaded
                        </span>
                      </div>
                    </div>
                  </div>
                  <button 
                    @click.stop="removeDocument(idx)"
                    class="p-1.5 hover:bg-red-50 dark:hover:bg-red-950/20 text-slate-400 hover:text-red-500 rounded-lg transition-colors cursor-pointer border-none bg-transparent"
                  >
                    <i class="mdi mdi-trash-can-outline text-base"></i>
                  </button>
                </div>
              </div>
            </div>

            <!-- Review Summary Box -->
            <div class="border border-slate-100 dark:border-slate-800 bg-slate-50/25 dark:bg-slate-900/20 rounded-2xl p-4.5 space-y-3.5">
              <p class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider flex items-center gap-1.5">
                <i class="mdi mdi-clipboard-text-outline text-indigo-600 dark:text-indigo-400"></i>
                Review Details
              </p>
              <div class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-xs">
                <div class="space-y-0.5">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Loan Type</span>
                  <span class="font-bold text-slate-800 dark:text-slate-200">{{ formData.loan_type }}</span>
                </div>
                <div class="space-y-0.5">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Amount Requested</span>
                  <span class="font-black text-indigo-700 dark:text-indigo-400">₱{{ formatNumber(formData.amount_requested) }}</span>
                </div>
                <div class="space-y-0.5 col-span-2 border-t border-b border-slate-100 dark:border-slate-800 py-2">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Purpose / Reason</span>
                  <span class="text-slate-600 dark:text-slate-400 font-semibold italic">{{ formData.reason }}</span>
                </div>
                <div class="space-y-0.5">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Tenure & Deduction</span>
                  <span class="font-bold text-slate-850 dark:text-slate-200">{{ formData.tenure }} Months @ ₱{{ formatNumber(calculations.monthlyDeduction) }}/mo</span>
                </div>
                <div class="space-y-0.5">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Repayment Commences</span>
                  <span class="font-bold text-slate-850 dark:text-slate-200">{{ formatDate(formData.start_date) }}</span>
                </div>
              </div>
            </div>

            <!-- Terms and Conditions Checkbox -->
            <div class="space-y-2">
              <label class="flex items-start gap-3 cursor-pointer">
                <input 
                  type="checkbox" 
                  v-model="formData.agree_to_terms"
                  class="mt-1 w-4.5 h-4.5 border border-slate-200 dark:border-slate-800 rounded bg-white dark:bg-slate-950 text-indigo-600 focus:ring-indigo-500/25 focus:ring-offset-0 transition-all cursor-pointer outline-none"
                  :class="formErrors.agree_to_terms ? 'border-red-500 ring-1 ring-red-550/20' : ''"
                />
                <span class="text-xs text-slate-600 dark:text-slate-400 font-semibold select-none leading-relaxed">
                  I agree to the <span class="text-indigo-650 dark:text-indigo-400 font-bold hover:underline" @click.stop.prevent="showTermsModal = true">Terms & Conditions</span>. I authorize payroll deductions from my salary as detailed above starting from {{ formData.start_date ? formatDate(formData.start_date) : 'repayment start date' }}.
                </span>
              </label>
              <p v-if="formErrors.agree_to_terms" class="text-[11px] font-bold text-red-500 flex items-center gap-1 pl-7">
                <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.agree_to_terms }}
              </p>
            </div>

          </div>
        </Transition>

      </div>

      <!-- Modal Footer -->
      <div class="px-8 py-4.5 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50 dark:bg-slate-900/40 flex items-center justify-between gap-3">
        <!-- Close / Cancel left alignment -->
        <button 
          @click="handleClose"
          class="px-4.5 py-2.5 text-xs font-black text-slate-700 dark:text-slate-300 hover:bg-slate-150/60 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer border border-slate-200 dark:border-slate-750 bg-white dark:bg-slate-900"
          :disabled="isSubmitting"
        >
          Cancel
        </button>

        <div class="flex items-center gap-3">
          <!-- Back Button (Step 2 and 3) -->
          <button 
            v-if="currentStep > 1"
            @click="prevStep"
            class="px-4.5 py-2.5 text-xs font-black text-slate-600 dark:text-slate-350 hover:bg-slate-150/60 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer border border-transparent flex items-center gap-1.5"
            :disabled="isSubmitting"
          >
            <i class="mdi mdi-arrow-left text-sm"></i>
            <span>Back</span>
          </button>

          <!-- Next Button (Step 1 and 2) -->
          <button 
            v-if="currentStep < 3"
            @click="nextStep"
            class="px-5 py-2.5 bg-indigo-650 hover:bg-indigo-700 active:bg-indigo-750 text-white font-extrabold rounded-xl text-xs transition-all flex items-center gap-1.5 shadow-md shadow-indigo-500/10 cursor-pointer border-none"
          >
            <span>Next Step</span>
            <i class="mdi mdi-arrow-right text-sm"></i>
          </button>

          <!-- Submit Application (Step 3) -->
          <button 
            v-else
            @click="submitApplication"
            class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-750 active:bg-emerald-800 text-white font-black rounded-xl text-xs transition-all flex items-center gap-2 shadow-md shadow-emerald-500/10 cursor-pointer border-none"
            :disabled="isSubmitting || hasUploadingFiles"
          >
            <i v-if="isSubmitting" class="mdi mdi-loading mdi-spin text-sm"></i>
            <i v-else class="mdi mdi-send text-sm"></i>
            <span>{{ isSubmitting ? 'Submitting...' : 'Submit Application' }}</span>
          </button>
        </div>
      </div>

    </div>

    <!-- T&C Inner Overlay Modal -->
    <Modal :show="showTermsModal" dialogClass="max-w-md" @update:show="showTermsModal = $event">
      <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl space-y-4 text-left">
        <h4 class="text-sm font-extrabold text-slate-900 dark:text-white flex items-center gap-2 uppercase tracking-wide">
          <i class="mdi mdi-shield-check-outline text-emerald-500 text-lg"></i>
          Terms & Conditions
        </h4>
        <div class="max-h-60 overflow-y-auto text-xs text-slate-600 dark:text-slate-400 space-y-3 pr-2 scroll-slim">
          <p class="font-bold">By applying for this loan, you explicitly agree to the following conditions:</p>
          <ul class="list-disc pl-4 space-y-2">
            <li><strong>Automatic Deduction:</strong> Repayments are executed through automatic payroll deductions. Deductions occur in regular installments on the scheduled payroll cycle.</li>
            <li><strong>Fixed Interest Rates:</strong> Rates are flat based on the loan type and fixed for the entire tenure requested.</li>
            <li><strong>Employment Standing:</strong> The applicant must remain in active employment. In the event of resignation or termination, the outstanding loan balance becomes immediately due and payable, and may be offset against final pay.</li>
            <li><strong>Supporting Verification:</strong> Documents uploaded must be authentic. Uploading fraudulent files is subject to immediate disciplinary actions.</li>
          </ul>
        </div>
        <div class="flex justify-end pt-2">
          <button 
            @click="showTermsModal = false"
            class="px-4 py-2 bg-slate-900 hover:bg-slate-850 dark:bg-slate-800 dark:hover:bg-slate-750 text-white font-extrabold text-xs rounded-xl transition-all cursor-pointer border-none"
          >
            I Understand
          </button>
        </div>
      </div>
    </Modal>
  </Modal>
</template>

<script setup>
import { ref, computed } from "vue";
import Modal from "@/src/components/Modal.vue";
import CSelect from "@/src/components/select/CSelect.vue";

const loanTypeOptions = computed(() => {
  return Object.keys(props.interestRates).map(name => ({
    value: name,
    label: `${name} (${(props.interestRates[name] * 100).toFixed(1)}% Interest)`
  }));
});

const tenureOptions = [
  { value: 3, label: "3 Months" },
  { value: 6, label: "6 Months" },
  { value: 12, label: "12 Months" },
  { value: 18, label: "18 Months" },
  { value: 24, label: "24 Months" }
];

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
  currentStep: {
    type: Number,
    required: true
  },
  isSubmitting: {
    type: Boolean,
    required: true
  },
  calculations: {
    type: Object,
    required: true
  },
  interestRates: {
    type: Object,
    required: true
  }
});

const emit = defineEmits([
  "update:show",
  "next",
  "prev",
  "submit",
  "add-docs",
  "remove-doc",
  "reset"
]);

const fileInputRef = ref(null);
const isDragging = ref(false);
const showTermsModal = ref(false);

// Width calculation for step progress indicator bar
const progressLineWidth = computed(() => {
  if (props.currentStep === 1) return "0%";
  if (props.currentStep === 2) return "50%";
  return "100%";
});

// Check if any documents are still uploading
const hasUploadingFiles = computed(() => {
  return props.formData.documents.some(doc => doc.status === "uploading");
});

// Custom utility styling for steps
function getStepCircleClass(step) {
  if (props.currentStep === step) {
    return "bg-indigo-600 border-indigo-650 text-white shadow-md shadow-indigo-600/20";
  }
  if (props.currentStep > step) {
    return "bg-emerald-500 border-emerald-500 text-white";
  }
  return "bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-400 dark:text-slate-600";
}

function getStepTextClass(step) {
  if (props.currentStep === step) {
    return "text-indigo-600 dark:text-indigo-400 font-extrabold";
  }
  if (props.currentStep > step) {
    return "text-emerald-500 font-extrabold";
  }
  return "text-slate-400 dark:text-slate-500 font-bold";
}

// Drag & Drop handlers
function triggerFileInput() {
  fileInputRef.value?.click();
}

function handleFileChange(e) {
  if (e.target.files) {
    emit("add-docs", e.target.files);
    e.target.value = ""; // Reset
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

function handleClose() {
  if (!props.isSubmitting) {
    emit("update:show", false);
    emit("reset");
  }
}

// Submissions validation trigger
function nextStep() {
  emit("next");
}

function prevStep() {
  emit("prev");
}

function submitApplication() {
  emit("submit");
}

// Utility styling and helpers
function getFileIcon(type) {
  if (type === "application/pdf") return "mdi-file-pdf-box text-red-500";
  return "mdi-file-image-outline text-blue-500";
}

function formatNumber(val) {
  if (val === undefined || val === null || isNaN(val)) return "0.00";
  return val.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatDate(dateStr) {
  if (!dateStr) return "-";
  const options = { year: 'numeric', month: 'long', day: 'numeric' };
  return new Date(dateStr).toLocaleDateString("en-US", options);
}
</script>

<style scoped>
.fade-step-enter-active,
.fade-step-leave-active {
  transition: opacity 0.25s ease, transform 0.25s ease;
}

.fade-step-enter-from {
  opacity: 0;
  transform: translateY(8px);
}

.fade-step-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}

.scroll-slim::-webkit-scrollbar {
  width: 4px;
}
.scroll-slim::-webkit-scrollbar-track {
  background: transparent;
}
.scroll-slim::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 9999px;
}
.dark .scroll-slim::-webkit-scrollbar-thumb {
  background: #334155;
}
</style>
