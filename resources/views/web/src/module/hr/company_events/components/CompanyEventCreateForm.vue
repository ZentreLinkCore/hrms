<template>
    <div class="space-y-5">
        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Title</label>
            <input v-model="form.title" :class="inputClass" placeholder="Enter event title" />
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Description</label>
            <textarea
                v-model="form.description"
                rows="4"
                :class="[inputClass, 'resize-y min-h-[100px]']"
                placeholder="Enter description"
            ></textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Start Date</label>
                <v-date-picker v-model:value="form.start_date" value-type="format" format="YYYY-MM-DD" input-class="inline-bottom" placeholder="Select start date" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">End Date</label>
                <v-date-picker v-model:value="form.end_date" value-type="format" format="YYYY-MM-DD" input-class="inline-bottom" placeholder="Select end date" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Time Start</label>
                <v-date-picker v-model:value="form.time_start" format="hh:mm a" value-type="format" type="time" input-class="inline-bottom" placeholder="Select start time" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Organizer</label>
                <input v-model="form.organizer" :class="inputClass" placeholder="Enter organizer" />
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Location</label>
            <input v-model="form.location" :class="inputClass" placeholder="Enter location" />
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Attachment</label>
            <div class="border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl p-4 bg-slate-50 dark:bg-slate-900/40">
                <input
                    type="file"
                    class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer"
                    @change="$emit('file-change', $event)"
                />
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    form: { type: Object, required: true },
    inputClass: { type: String, required: true },
});

defineEmits(["file-change"]);
</script>
