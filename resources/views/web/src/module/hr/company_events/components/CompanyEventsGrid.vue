<template>
    <div>
        <div v-if="events.length" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-5">
            <EventCard
                v-for="event in events"
                :key="event.id"
                :event="event"
                :format-month="formatMonth"
                :format-day="formatDay"
                :format-date="formatDate"
                :truncate-filename="truncateFilename"
                :get-file-path="getFilePath"
                @select="$emit('select', $event)"
            />
        </div>

        <div
            v-else
            class="flex flex-col items-center justify-center py-20 px-6 text-center rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20"
        >
            <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-4">
                <i class="mdi mdi-calendar-blank-outline text-2xl text-slate-400"></i>
            </div>
            <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">No events found</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm">
                Try adjusting your filters or create a new activity or event.
            </p>
            <button
                type="button"
                class="mt-5 inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm transition-all"
                @click="$emit('create')"
            >
                <i class="mdi mdi-plus"></i>
                Create Event
            </button>
        </div>
    </div>
</template>

<script setup>
import EventCard from "./EventCard.vue";

defineProps({
    events: { type: Array, default: () => [] },
    formatMonth: { type: Function, required: true },
    formatDay: { type: Function, required: true },
    formatDate: { type: Function, required: true },
    truncateFilename: { type: Function, required: true },
    getFilePath: { type: Function, required: true },
});

defineEmits(["select", "create"]);
</script>
