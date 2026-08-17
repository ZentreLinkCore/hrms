<template>
    <div class="space-y-5">
        <!-- Section: Employee Details -->
        <div>
            <div class="flex items-center gap-1.5 mb-3">
                <i class="mdi mdi-account-circle-outline text-emerald-600 dark:text-emerald-400 text-sm"></i>
                <h3 class="text-[11px] font-black uppercase tracking-wider text-slate-700 dark:text-slate-300">
                    Employee Selection
                </h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Target Employee <span class="text-rose-500">*</span>
                    </label>
                    <c-select
                        v-model="form.idacct"
                        :options="employees"
                        placeholder="Search & select employee..."
                        searchable
                        :disabled="mode === 'edit'" />
                    <p v-if="mode === 'edit'" class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">
                        Employee assignment is locked during modification.
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Separation Classification <span class="text-rose-500">*</span>
                    </label>
                    <c-select
                        v-model="form.separation_type"
                        :options="typeOptions"
                        placeholder="Select separation type..." />
                </div>
            </div>
        </div>

        <div class="border-t border-slate-100 dark:border-slate-800"></div>

        <!-- Section: Timeline Schedule -->
        <div>
            <div class="flex items-center gap-1.5 mb-3">
                <i class="mdi mdi-calendar-range text-emerald-600 dark:text-emerald-400 text-sm"></i>
                <h3 class="text-[11px] font-black uppercase tracking-wider text-slate-700 dark:text-slate-300">
                    Timeline &amp; Rendering Schedule
                </h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div>
                    <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Date Filed <span class="text-rose-500">*</span>
                    </label>
                    <VDatePicker
                        v-model:value="form.filed_date"
                        valueType="format"
                        format="YYYY-MM-DD"
                        placeholder="YYYY-MM-DD"
                        :inputClass="inputClass"
                        class="w-full" />
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Last Working Day <span class="text-rose-500">*</span>
                    </label>
                    <VDatePicker
                        v-model:value="form.last_working_day"
                        valueType="format"
                        format="YYYY-MM-DD"
                        placeholder="YYYY-MM-DD"
                        :inputClass="inputClass"
                        class="w-full" />
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Effective Date <span class="text-rose-500">*</span>
                    </label>
                    <VDatePicker
                        v-model:value="form.effective_date"
                        valueType="format"
                        format="YYYY-MM-DD"
                        placeholder="YYYY-MM-DD"
                        :inputClass="inputClass"
                        class="w-full" />
                </div>
            </div>
            <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-2 flex items-center gap-1">
                <i class="mdi mdi-information-outline text-emerald-600 dark:text-emerald-400"></i>
                Approval sets the rendering period; the employee transitions to Resigned on the effective date.
            </p>
        </div>

        <div class="border-t border-slate-100 dark:border-slate-800"></div>

        <!-- Section: Cause & Notes -->
        <div>
            <div class="flex items-center gap-1.5 mb-3">
                <i class="mdi mdi-text-box-outline text-emerald-600 dark:text-emerald-400 text-sm"></i>
                <h3 class="text-[11px] font-black uppercase tracking-wider text-slate-700 dark:text-slate-300">
                    Reason &amp; Remarks
                </h3>
            </div>
            <div class="space-y-3.5">
                <div>
                    <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Reason for Separation
                    </label>
                    <textarea
                        v-model="form.reason"
                        rows="2"
                        :class="inputClass"
                        placeholder="Detailed narrative or cause of separation..."></textarea>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Internal Remarks <span class="text-slate-400 normal-case font-normal">(optional)</span>
                    </label>
                    <textarea
                        v-model="form.remarks"
                        rows="2"
                        :class="inputClass"
                        placeholder="Internal administrative notes or clearances memo..."></textarea>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    form: { type: Object, required: true },
    inputClass: { type: String, required: true },
    employees: { type: Array, default: () => [] },
    mode: { type: String, default: "create" },
});

const typeOptions = [
    { id: "Resignation", text: "Resignation" },
    { id: "Termination", text: "Termination" },
    { id: "Retirement", text: "Retirement" },
    { id: "End of Contract", text: "End of Contract" },
    { id: "AWOL", text: "AWOL" },
];
</script>
