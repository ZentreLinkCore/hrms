<template>
    <article
        class="group flex gap-4 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 md:p-5 shadow-sm hover:shadow-md hover:border-teal-200 dark:hover:border-teal-800 transition-all duration-200 cursor-pointer h-full"
        @click="$emit('select', event)"
    >
        <!-- Calendar badge -->
        <div class="shrink-0 text-center w-14">
            <div class="rounded-t-xl bg-teal-600 text-white text-[10px] font-black uppercase tracking-wider py-1">
                {{ formatMonth(event.start_date) }}
            </div>
            <div
                class="rounded-b-xl border border-t-0 border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 py-2 text-xl font-black text-slate-900 dark:text-white"
            >
                {{ formatDay(event.start_date) }}
            </div>
        </div>

        <!-- Content -->
        <div class="min-w-0 flex-1 flex flex-col">
            <h3
                class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors line-clamp-2 leading-snug"
            >
                {{ event.title }}
            </h3>

            <p v-if="event.organizer" class="text-xs text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-1">
                <i class="mdi mdi-account-outline text-sm"></i>
                {{ event.organizer }}
            </p>

            <p v-if="event.start_date || event.end_date" class="text-xs text-slate-600 dark:text-slate-400 mt-2 flex items-start gap-1">
                <i class="mdi mdi-calendar-range text-sm text-slate-400 mt-0.5 shrink-0"></i>
                <span>
                    {{ event.start_date ? formatDate(event.start_date) : "N/A" }}
                    –
                    {{ event.end_date ? formatDate(event.end_date) : "N/A" }}
                </span>
            </p>

            <p v-if="event.location" class="text-xs text-slate-600 dark:text-slate-400 mt-1 flex items-center gap-1 truncate">
                <i class="mdi mdi-map-marker-outline text-sm text-slate-400 shrink-0"></i>
                {{ event.location }}
            </p>

            <a
                v-if="event.file"
                :href="getFilePath(event.file)"
                target="_blank"
                rel="noopener noreferrer"
                :download="event.file"
                class="inline-flex items-center gap-1 mt-auto pt-3 text-[10px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 hover:underline w-fit"
                @click.stop
            >
                <i class="mdi mdi-paperclip"></i>
                {{ truncateFilename(event.file) }}
            </a>
        </div>
    </article>
</template>

<script setup>
defineProps({
    event: { type: Object, required: true },
    formatMonth: { type: Function, required: true },
    formatDay: { type: Function, required: true },
    formatDate: { type: Function, required: true },
    truncateFilename: { type: Function, required: true },
    getFilePath: { type: Function, required: true },
});

defineEmits(["select"]);
</script>
