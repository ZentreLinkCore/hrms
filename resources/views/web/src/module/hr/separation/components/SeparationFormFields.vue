<template>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Employee</label>
            <c-select v-model="form.idacct" :options="employees" placeholder="Select employee" searchable :disabled="mode === 'edit'" />
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Separation Type</label>
            <c-select v-model="form.separation_type" :options="typeOptions" placeholder="Select type" />
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Date Filed</label>
            <VDatePicker v-model:value="form.filed_date" valueType="format" format="YYYY-MM-DD" placeholder="Select date filed" :inputClass="inputClass" class="w-full" />
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Last Working Day</label>
            <VDatePicker v-model:value="form.last_working_day" valueType="format" format="YYYY-MM-DD" placeholder="Select last working day" :inputClass="inputClass" class="w-full" />
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Effectivity Date</label>
            <VDatePicker v-model:value="form.effective_date" valueType="format" format="YYYY-MM-DD" placeholder="Select effective date" :inputClass="inputClass" class="w-full" />
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Reason</label>
            <textarea v-model="form.reason" rows="2" :class="inputClass" placeholder="Reason for separation..."></textarea>
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Remarks <span class="text-slate-400 normal-case font-normal">(optional)</span></label>
            <textarea v-model="form.remarks" rows="2" :class="inputClass" placeholder="Internal notes..."></textarea>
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
