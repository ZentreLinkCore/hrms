<template>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Unit Type</label>
            <c-select v-model="form.unittype" :options="options.unittype" placeholder="Select unit type" searchable />
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Classification Name</label>
            <input v-model="form.name" :class="inputClass" placeholder="Enter name" />
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Head</label>
            <c-select v-model="form.idhead" :options="options.empname" placeholder="Select employee" searchable />
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Classification Under</label>
            <c-select v-model="form.idunder" :options="options.units" placeholder="Select classification" searchable />
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Site</label>
            <c-select v-model="form.site" :options="options.site" placeholder="Select site" />
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Status</label>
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
