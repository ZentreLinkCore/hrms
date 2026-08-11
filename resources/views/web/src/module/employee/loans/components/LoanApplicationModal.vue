<template>
  <Modal :show="show" dialogClass="max-w-2xl" @update:show="$emit('update:show', $event)">
    <!-- Custom Modal Slot Content -->
    <div class="flex flex-col h-full bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-2xl">

      <!-- Modal Header -->
      <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/50">
        <div>
          <h3 class="text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="mdi mdi-cash-plus text-amber-600 dark:text-amber-400 text-2xl"></i>
            <span>Apply for Company Loan</span>
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Please complete the three-step application process below.</p>
        </div>
        <button 
          @click="handleClose"
          type="button"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer border-none bg-transparent"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Step Progress Bar (Segmented Step Pills) -->
      <div class="px-6 py-4 bg-slate-50/80 dark:bg-slate-900/80 border-b border-slate-200/60 dark:border-slate-800">
        <div class="grid grid-cols-3 gap-2 sm:gap-3 max-w-xl mx-auto">

          <!-- Step 1 Pill -->
          <div
            class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl transition-all duration-300 select-none border text-xs font-extrabold"
            :class="[
              currentStep === 1
                ? 'bg-amber-600 text-white border-amber-600 shadow-sm shadow-amber-600/20'
                : currentStep > 1
                  ? 'bg-amber-500/10 text-amber-700 dark:text-amber-400 border-amber-500/20'
                  : 'bg-slate-100 dark:bg-slate-800/60 text-slate-400 dark:text-slate-500 border-slate-200/60 dark:border-slate-800'
            ]"
          >
            <div
              class="w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-black shrink-0"
              :class="[
                currentStep === 1
                  ? 'bg-white/20 text-white'
                  : currentStep > 1
                    ? 'bg-amber-600 text-white'
                    : 'bg-slate-200 dark:bg-slate-700 text-slate-500'
              ]"
            >
              <i v-if="currentStep > 1" class="mdi mdi-check text-xs font-black"></i>
              <span v-else>1</span>
            </div>
            <span class="truncate">1. Details</span>
          </div>

          <!-- Step 2 Pill -->
          <div
            class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl transition-all duration-300 select-none border text-xs font-extrabold"
            :class="[
              currentStep === 2
                ? 'bg-amber-600 text-white border-amber-600 shadow-sm shadow-amber-600/20'
                : currentStep > 2
                  ? 'bg-amber-500/10 text-amber-700 dark:text-amber-400 border-amber-500/20'
                  : 'bg-slate-100 dark:bg-slate-800/60 text-slate-400 dark:text-slate-500 border-slate-200/60 dark:border-slate-800'
            ]"
          >
            <div
              class="w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-black shrink-0"
              :class="[
                currentStep === 2
                  ? 'bg-white/20 text-white'
                  : currentStep > 2
                    ? 'bg-amber-600 text-white'
                    : 'bg-slate-200 dark:bg-slate-700 text-slate-500'
              ]"
            >
              <i v-if="currentStep > 2" class="mdi mdi-check text-xs font-black"></i>
              <span v-else>2</span>
            </div>
            <span class="truncate">2. Repayment</span>
          </div>

          <!-- Step 3 Pill -->
          <div
            class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl transition-all duration-300 select-none border text-xs font-extrabold"
            :class="[
              currentStep === 3
                ? 'bg-amber-600 text-white border-amber-600 shadow-sm shadow-amber-600/20'
                : 'bg-slate-100 dark:bg-slate-800/60 text-slate-400 dark:text-slate-500 border-slate-200/60 dark:border-slate-800'
            ]"
          >
            <div
              class="w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-black shrink-0"
              :class="[
                currentStep === 3
                  ? 'bg-white/20 text-white'
                  : 'bg-slate-200 dark:bg-slate-700 text-slate-500'
              ]"
            >
              <span>3</span>
            </div>
            <span class="truncate">3. Review & Docs</span>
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
              <label class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                Loan Category <span class="text-rose-500">*</span>
              </label>
              <CSelect
                v-model="formData.loan_type"
                :options="loanTypeOptions"
                placeholder="Select a loan option..."
                :clearable="false"
                :searchable="true"
                class="w-full text-sm font-semibold"
                :class="formErrors.loan_type ? 'ring-2 ring-rose-500/50 rounded-xl' : ''"
              />
              <p v-if="formErrors.loan_type" class="text-[11px] font-bold text-rose-500 flex items-center gap-1 mt-1">
                <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.loan_type }}
              </p>
              <p class="text-[10px] text-slate-400 dark:text-slate-500">
                Interest rates and repayment tenure limits vary by loan category.
              </p>
            </div>

            <!-- Amount Requested Input -->
            <div class="space-y-1.5">
              <label for="amount_requested" class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                Amount Requested <span class="text-rose-500">*</span>
              </label>
              <div class="relative rounded-xl shadow-xs">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                  <span class="text-sm font-black text-amber-600 dark:text-amber-400">₱</span>
                </div>
                <input
                  id="amount_requested"
                  type="number"
                  v-model.number="formData.amount_requested"
                  placeholder="0.00"
                  step="500"
                  min="1"
                  max="500000"
                  class="w-full pl-9 pr-4 py-3 rounded-xl border text-sm font-bold bg-white dark:bg-slate-950 text-slate-900 dark:text-white outline-none transition-all focus:ring-2 focus:ring-amber-500/20"
                  :class="[
                    formErrors.amount_requested
                      ? 'border-rose-500 focus:border-rose-500'
                      : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 focus:border-amber-600'
                  ]"
                  @input="formErrors.amount_requested = null"
                />
              </div>
              <p v-if="formErrors.amount_requested" class="text-[11px] font-bold text-rose-500 flex items-center gap-1 mt-1">
                <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.amount_requested }}
              </p>
              <p class="text-[10px] text-slate-400 dark:text-slate-500">
                Minimum request is ₱1. Maximum allowed loan limit is ₱500,000.
              </p>
            </div>

            <!-- Reason for Loan -->
            <div class="space-y-1.5">
              <div class="flex justify-between items-center">
                <label for="reason" class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                  Reason for Loan <span class="text-rose-500">*</span>
                </label>
                <span class="text-[10px] font-bold" :class="(formData.reason || '').length > 220 ? 'text-amber-600' : 'text-slate-400'">
                  {{ (formData.reason || '').length }}/250 chars
                </span>
              </div>
              <textarea
                id="reason"
                v-model="formData.reason"
                rows="4"
                placeholder="Explain the purpose of this loan request in detail..."
                class="w-full px-4 py-3 bg-white dark:bg-slate-950 border rounded-xl text-sm font-semibold text-slate-800 dark:text-slate-200 transition-all outline-none focus:ring-2 focus:ring-amber-500/20 resize-none"
                :class="[
                  formErrors.reason
                    ? 'border-rose-500 focus:border-rose-500'
                    : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 focus:border-amber-600'
                ]"
              ></textarea>
              <p v-if="formErrors.reason" class="text-[11px] font-bold text-rose-500 flex items-center gap-1 mt-1">
                <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.reason }}
              </p>
              <p class="text-[10px] text-slate-400 dark:text-slate-500">
                Provide clear justification for administrative review (minimum 10 characters).
              </p>
            </div>

          </div>
        </Transition>

        <!-- STEP 2: REPAYMENT PLAN -->
        <Transition name="fade-step" mode="out-in">
          <div v-if="currentStep === 2" class="space-y-6" key="step2">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <!-- Tenure Dropdown -->
              <div class="space-y-1.5">
                <label class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                  Tenure (Months) <span class="text-rose-500">*</span>
                </label>
                <CSelect
                  v-model="formData.tenure"
                  :options="tenureOptions"
                  placeholder="Select tenure length..."
                  :clearable="false"
                  :searchable="false"
                  class="w-full text-sm font-semibold"
                  :class="formErrors.tenure ? 'ring-2 ring-rose-500/50 rounded-xl' : ''"
                />
                <p v-if="formErrors.tenure" class="text-[11px] font-bold text-rose-500 flex items-center gap-1 mt-1">
                  <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.tenure }}
                </p>
              </div>

              <!-- Start Pay Period (Period Date Selector) -->
              <div class="space-y-1.5">
                <label class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                  Start Pay Period <span class="text-rose-500">*</span>
                </label>
                <CSelect
                  v-model="formData.start_date"
                  :options="payPeriodOptions"
                  placeholder="Select start pay period..."
                  :clearable="false"
                  :searchable="true"
                  class="w-full text-sm font-semibold"
                  :class="formErrors.start_date ? 'ring-2 ring-rose-500/50 rounded-xl' : ''"
                />
                <p v-if="formErrors.start_date" class="text-[11px] font-bold text-rose-500 flex items-center gap-1 mt-1">
                  <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.start_date }}
                </p>
              </div>
            </div>

            <!-- Estimated Repayment Widget -->
            <div class="border border-amber-500/20 dark:border-amber-500/30 bg-amber-50/40 dark:bg-amber-950/20 rounded-2xl p-5 space-y-4">
              <div class="flex items-center justify-between border-b border-amber-200/60 dark:border-amber-900/40 pb-3">
                <span class="text-xs font-black text-amber-900 dark:text-amber-300 uppercase tracking-wider flex items-center gap-1.5">
                  <i class="mdi mdi-calculator text-amber-600 dark:text-amber-400 text-base"></i>
                  Estimated Repayment Breakdown
                </span>
                <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 uppercase tracking-wide border border-amber-200 dark:border-amber-800/50">
                  {{ calculations.ratePercentage }}% Interest Rate
                </span>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Large Monthly Amortization Display -->
                <div class="flex flex-col justify-center p-4 bg-white dark:bg-slate-900 rounded-xl border border-amber-200/50 dark:border-amber-800/30 shadow-xs">
                  <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Estimated Monthly Amortization</span>
                  <div class="text-2xl font-black text-amber-600 dark:text-amber-400 mt-1">
                    ₱{{ formatNumber(calculations.monthlyDeduction) }}
                  </div>
                  <span class="text-[9px] text-slate-400 dark:text-slate-500 mt-1">
                    Split across scheduled payroll cycles.
                  </span>
                </div>

                <!-- Detailed Breakdown List -->
                <div class="space-y-2 text-xs text-slate-600 dark:text-slate-300 flex flex-col justify-center">
                  <div class="flex justify-between items-center">
                    <span>Monthly Principal:</span>
                    <span class="font-bold text-slate-900 dark:text-slate-100">₱{{ formatNumber(calculations.principalDeduction) }}</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span>Monthly Interest:</span>
                    <span class="font-bold text-slate-900 dark:text-slate-100">₱{{ formatNumber(calculations.interestDeduction) }}</span>
                  </div>
                  <div class="h-[1px] bg-amber-200/60 dark:bg-amber-900/40 my-1"></div>
                  <div class="flex justify-between items-center">
                    <span>Total Interest Charge:</span>
                    <span class="font-bold text-slate-900 dark:text-slate-100">₱{{ formatNumber(calculations.totalInterest) }}</span>
                  </div>
                  <div class="flex justify-between items-center font-black text-slate-900 dark:text-white pt-0.5">
                    <span>Total Loan Repayment:</span>
                    <span class="text-amber-700 dark:text-amber-400">₱{{ formatNumber(calculations.totalRepayment) }}</span>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </Transition>

        <!-- STEP 3: DOCUMENT UPLOAD & REVIEW -->
        <Transition name="fade-step" mode="out-in">
          <div v-if="currentStep === 3" class="space-y-5" key="step3">

            <!-- Drag and Drop File Zone -->
            <div class="space-y-2">
              <label class="block text-xs font-extrabold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                Supporting Verification Documents
              </label>

              <div
                class="border-2 border-dashed rounded-2xl p-6 text-center transition-all cursor-pointer flex flex-col items-center justify-center group"
                :class="[
                  isDragging 
                    ? 'border-amber-500 bg-amber-50/40 dark:bg-amber-950/20' 
                    : 'border-slate-200 dark:border-slate-700 hover:border-amber-400 dark:hover:border-amber-600 hover:bg-slate-50/50 dark:hover:bg-slate-950/20',
                  formErrors.documents ? 'border-rose-500 bg-rose-50/10 dark:bg-rose-950/10' : ''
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

                <div class="w-12 h-12 rounded-2xl bg-amber-100 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 flex items-center justify-center group-hover:scale-105 transition-transform duration-200 mb-3 border border-amber-200 dark:border-amber-800/40">
                  <i class="mdi mdi-cloud-upload text-2xl"></i>
                </div>
                <p class="text-xs font-bold text-slate-700 dark:text-slate-200">
                  Drag and drop files here, or <span class="text-amber-600 dark:text-amber-400 hover:underline">browse computer</span>
                </p>
                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">
                  Supported formats: PDF, PNG, JPG (Maximum 5MB per file)
                </p>
              </div>

              <!-- Required docs error hint -->
              <p v-if="formErrors.documents" class="text-[11px] font-bold text-rose-500 flex items-center gap-1 mt-1">
                <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.documents }}
              </p>

              <!-- File Queue List -->
              <div v-if="formData.documents.length > 0" class="space-y-2 mt-3">
                <div
                  v-for="(doc, idx) in formData.documents"
                  :key="idx"
                  class="flex items-center justify-between p-3 rounded-xl border border-slate-200/60 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 text-xs transition-all hover:border-slate-300 dark:hover:border-slate-700"
                >
                  <div class="flex items-center gap-3 min-w-0 flex-1">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 border border-amber-200/50 dark:border-amber-800/30">
                      <i class="mdi" :class="getFileIcon(doc.type)"></i>
                    </div>
                    <div class="min-w-0 flex-1 pr-4">
                      <p class="font-bold text-slate-800 dark:text-slate-200 truncate" :title="doc.name">
                        {{ doc.name }}
                      </p>
                      <div class="flex items-center gap-2 mt-1">
                        <span class="text-[9px] text-slate-400 font-semibold">{{ doc.size }}</span>
                        <!-- Progress bar -->
                        <div class="w-24 h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden" v-if="doc.status === 'uploading'">
                          <div class="h-full bg-amber-600 rounded-full transition-all duration-200" :style="{ width: doc.progress + '%' }"></div>
                        </div>
                        <span v-if="doc.status === 'done'" class="text-[9px] text-emerald-600 dark:text-emerald-400 font-bold flex items-center gap-0.5">
                          <i class="mdi mdi-check-circle"></i> Ready
                        </span>
                      </div>
                    </div>
                  </div>
                  <button
                    type="button"
                    @click.stop="removeDocument(idx)"
                    class="p-1.5 hover:bg-rose-50 dark:hover:bg-rose-950/20 text-slate-400 hover:text-rose-500 rounded-lg transition-colors cursor-pointer border-none bg-transparent"
                  >
                    <i class="mdi mdi-trash-can-outline text-base"></i>
                  </button>
                </div>
              </div>
            </div>

            <!-- Review Summary Box -->
            <div class="border border-slate-200/60 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30 rounded-2xl p-4.5 space-y-3.5">
              <p class="text-xs font-black text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-1.5">
                <i class="mdi mdi-clipboard-text-outline text-amber-600 dark:text-amber-400"></i>
                Application Summary
              </p>
              <div class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-xs">
                <div class="space-y-0.5">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Loan Category</span>
                  <span class="font-bold text-slate-800 dark:text-slate-200">{{ formData.loan_type || '-' }}</span>
                </div>
                <div class="space-y-0.5">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Requested Amount</span>
                  <span class="font-black text-amber-600 dark:text-amber-400">₱{{ formatNumber(formData.amount_requested) }}</span>
                </div>
                <div class="space-y-0.5 col-span-2 border-t border-b border-slate-200/50 dark:border-slate-800/80 py-2">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Reason / Purpose</span>
                  <span class="text-slate-700 dark:text-slate-300 font-semibold italic">{{ formData.reason || '-' }}</span>
                </div>
                <div class="space-y-0.5">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Tenure & Amortization</span>
                  <span class="font-bold text-slate-800 dark:text-slate-200">
                    {{ formData.tenure || 0 }} Mos @ ₱{{ formatNumber(calculations.monthlyDeduction) }}/mo
                  </span>
                </div>
                <div class="space-y-0.5">
                  <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wide">Start Pay Period</span>
                  <span class="font-bold text-slate-800 dark:text-slate-200">{{ formatDate(formData.start_date) }}</span>
                </div>
              </div>
            </div>

            <!-- Terms and Conditions Checkbox -->
            <div class="space-y-2 pt-1">
              <label class="flex items-start gap-3 cursor-pointer">
                <input
                  type="checkbox"
                  v-model="formData.agree_to_terms"
                  class="mt-0.5 w-4 h-4 border border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-slate-950 text-amber-600 focus:ring-amber-500/25 focus:ring-offset-0 transition-all cursor-pointer"
                  :class="formErrors.agree_to_terms ? 'border-rose-500 ring-1 ring-rose-500/20' : ''"
                />
                <span class="text-xs text-slate-600 dark:text-slate-400 font-semibold leading-relaxed">
                  I agree to the <button type="button" @click.stop.prevent="showTermsModal = true" class="text-amber-600 dark:text-amber-400 font-bold hover:underline bg-transparent border-none p-0 cursor-pointer">Terms & Conditions</button>. 
                  I authorize automatic payroll deductions from my salary starting on {{ formData.start_date ? formatDate(formData.start_date) : 'the agreed start date' }}.
                </span>
              </label>
              <p v-if="formErrors.agree_to_terms" class="text-[11px] font-bold text-rose-500 flex items-center gap-1 pl-7">
                <i class="mdi mdi-alert-circle-outline"></i> {{ formErrors.agree_to_terms }}
              </p>
            </div>

          </div>
        </Transition>

      </div>

      <!-- Modal Footer -->
      <div class="px-8 py-4 border-t border-slate-200/60 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/60 flex items-center justify-between gap-3">
        <!-- Cancel Button -->
        <button
          type="button"
          @click="handleClose"
          class="px-4.5 py-2.5 text-xs font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-200/60 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900"
          :disabled="isSubmitting"
        >
          Cancel
        </button>

        <div class="flex items-center gap-3">
          <!-- Back Button (Step 2 and 3) -->
          <button
            v-if="currentStep > 1"
            type="button"
            @click="prevStep"
            class="px-4.5 py-2.5 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-200/60 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer border border-slate-200 dark:border-slate-700 flex items-center gap-1.5 bg-white dark:bg-slate-900"
            :disabled="isSubmitting"
          >
            <i class="mdi mdi-arrow-left text-sm"></i>
            <span>Back</span>
          </button>

          <!-- Next Button (Step 1 and 2) -->
          <button
            v-if="currentStep < 3"
            type="button"
            @click="nextStep"
            class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 active:bg-amber-800 text-white font-extrabold rounded-xl text-xs transition-all flex items-center gap-1.5 shadow-md shadow-amber-600/20 cursor-pointer border-none"
          >
            <span>Next Step</span>
            <i class="mdi mdi-arrow-right text-sm"></i>
          </button>

          <!-- Submit Application (Step 3) -->
          <button
            v-else
            type="button"
            @click="submitApplication"
            class="px-6 py-2.5 bg-amber-600 hover:bg-amber-700 active:bg-amber-800 text-white font-black rounded-xl text-xs transition-all flex items-center gap-2 shadow-md shadow-amber-600/20 cursor-pointer border-none disabled:opacity-50"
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
          <i class="mdi mdi-shield-check-outline text-amber-600 dark:text-amber-400 text-lg"></i>
          Loan Terms & Conditions
        </h4>
        <div class="max-h-60 overflow-y-auto text-xs text-slate-600 dark:text-slate-400 space-y-3 pr-2 scroll-slim">
          <p class="font-bold">By submitting a loan application, you acknowledge and agree to the following:</p>
          <ul class="list-disc pl-4 space-y-2">
            <li><strong>Automatic Salary Deductions:</strong> Loan amortizations will be deducted automatically from semi-monthly or monthly payroll disbursements.</li>
            <li><strong>Interest Rate Policy:</strong> Interest rates are flat and fixed for the entire duration of the loan tenure.</li>
            <li><strong>Employment Status:</strong> If employment is separated or terminated prior to full loan settlement, any remaining outstanding loan balance will be offset against final pay.</li>
            <li><strong>Document Verification:</strong> Attached documents must be authentic and subject to HR validation.</li>
          </ul>
        </div>
        <div class="flex justify-end pt-2">
          <button
            type="button"
            @click="showTermsModal = false"
            class="px-4 py-2 bg-slate-900 hover:bg-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 text-white font-extrabold text-xs rounded-xl transition-all cursor-pointer border-none"
          >
            I Understand
          </button>
        </div>
      </div>
    </Modal>
  </Modal>
</template>

<script setup lang="ts">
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
  },
  dbLoanTypes: {
    type: Array,
    default: () => []
  },
  dbPayPeriods: {
    type: Array,
    default: () => []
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

const fileInputRef = ref<HTMLInputElement | null>(null);
const isDragging = ref(false);
const showTermsModal = ref(false);

const loanTypeOptions = computed(() => {
  if (props.dbLoanTypes && props.dbLoanTypes.length > 0) {
    return (props.dbLoanTypes as any[]).map((lt) => ({
      value: lt.name,
      label: `${lt.name} (${lt.code})`
    }));
  }
  return Object.keys(props.interestRates || {}).map((name) => ({
    value: name,
    label: name
  }));
});

const tenureOptions = [
  { value: 3, label: "3 Months" },
  { value: 6, label: "6 Months" },
  { value: 12, label: "12 Months" },
  { value: 18, label: "18 Months" },
  { value: 24, label: "24 Months" }
];

const payPeriodOptions = computed(() => {
  if (props.dbPayPeriods && props.dbPayPeriods.length > 0) {
    return (props.dbPayPeriods as any[]).map((pp) => ({
      value: pp.value,
      label: pp.label
    }));
  }
  return [
    { value: "2026-07-15", label: "Jul 15, 2026 (1st Cutoff)" },
    { value: "2026-07-30", label: "Jul 30, 2026 (2nd Cutoff)" },
    { value: "2026-08-15", label: "Aug 15, 2026 (1st Cutoff)" },
    { value: "2026-08-30", label: "Aug 30, 2026 (2nd Cutoff)" },
    { value: "2026-09-15", label: "Sep 15, 2026 (1st Cutoff)" },
    { value: "2026-09-30", label: "Sep 30, 2026 (2nd Cutoff)" }
  ];
});

// Width calculation for step progress indicator bar
const progressLineWidth = computed(() => {
  if (props.currentStep === 1) return "0%";
  if (props.currentStep === 2) return "50%";
  return "100%";
});

// Check if any documents are still uploading
const hasUploadingFiles = computed(() => {
  return (props.formData?.documents || []).some((doc: any) => doc.status === "uploading");
});

// Custom utility styling for steps
function getStepCircleClass(step: number) {
  if (props.currentStep === step) {
    return "bg-amber-600 border-amber-600 text-white shadow-md shadow-amber-600/20";
  }
  if (props.currentStep > step) {
    return "bg-amber-600 border-amber-600 text-white";
  }
  return "bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-400 dark:text-slate-600";
}

function getStepTextClass(step: number) {
  if (props.currentStep === step) {
    return "text-amber-600 dark:text-amber-400 font-black";
  }
  if (props.currentStep > step) {
    return "text-amber-600 dark:text-amber-400 font-extrabold";
  }
  return "text-slate-400 dark:text-slate-500 font-bold";
}

// Drag & Drop handlers
function triggerFileInput() {
  fileInputRef.value?.click();
}

function handleFileChange(e: Event) {
  const target = e.target as HTMLInputElement;
  if (target.files) {
    emit("add-docs", target.files);
    target.value = ""; // Reset input
  }
}

function handleDrop(e: DragEvent) {
  isDragging.value = false;
  if (e.dataTransfer?.files) {
    emit("add-docs", e.dataTransfer.files);
  }
}

function removeDocument(idx: number) {
  emit("remove-doc", idx);
}

function handleClose() {
  if (!props.isSubmitting) {
    emit("update:show", false);
    emit("reset");
  }
}

function nextStep() {
  emit("next");
}

function prevStep() {
  emit("prev");
}

function submitApplication() {
  emit("submit");
}

function getFileIcon(type: string) {
  if (type === "application/pdf") return "mdi-file-pdf-box text-rose-500";
  return "mdi-file-image-outline text-sky-500";
}

function formatNumber(val: any) {
  if (val === undefined || val === null || isNaN(val)) return "0.00";
  return Number(val).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatDate(dateStr: string) {
  if (!dateStr) return "-";
  const options: Intl.DateTimeFormatOptions = { year: 'numeric', month: 'long', day: 'numeric' };
  return new Date(dateStr).toLocaleDateString("en-US", options);
}
</script>

<style scoped>
.fade-step-enter-active,
.fade-step-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.fade-step-enter-from {
  opacity: 0;
  transform: translateY(6px);
}

.fade-step-leave-to {
  opacity: 0;
  transform: translateY(-6px);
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
