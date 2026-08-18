<template>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4.5">
        <div>
            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">
                Unit Type <span class="text-rose-500">*</span>
            </label>
            <c-select v-model="form.unittype" :options="options.unittype" placeholder="Select unit type" searchable />
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">
                Classification Name <span class="text-rose-500">*</span>
            </label>
            <input v-model="form.name" :class="inputClass" placeholder="e.g. Sales & Marketing Division" />
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">
                Head of Unit
            </label>
            <c-select v-model="form.idhead" :options="options.empname" placeholder="Select employee" searchable />
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">
                Classification Under
            </label>
            <c-select v-model="form.idunder" :options="options.units" placeholder="Select parent classification" searchable />
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">
                Location / Site
            </label>
            <c-select v-model="form.site" :options="options.site" placeholder="Select assigned site" />
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">
                Status
            </label>
            <c-select v-model="form.status" :options="statusOptions" placeholder="Select status" />
        </div>
    </div>
</template>

<script setup>
defineProps({
    form: { type: Object, required: true },
    options: { type: Object, required: true },
    inputClass: { type: String, required: true },
    statusOptions: { type: Array, default: () => [] },
});
</script>

