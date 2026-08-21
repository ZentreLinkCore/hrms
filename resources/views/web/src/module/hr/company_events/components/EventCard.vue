<template>
    <article
        class="group relative flex flex-col sm:flex-row gap-4 p-5 rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-white dark:bg-slate-800/90 shadow-xs hover:shadow-md hover:border-emerald-300 dark:hover:border-emerald-700/60 transition-all duration-200 cursor-pointer h-full select-none"
        @click="$emit('select', event)"
    >
        <!-- Calendar badge on the left -->
        <div class="flex sm:flex-col items-center sm:items-stretch gap-3 sm:gap-0 shrink-0 sm:w-16">
            <div class="w-16 sm:w-full rounded-2xl sm:rounded-none sm:rounded-t-2xl bg-emerald-600 dark:bg-emerald-600 text-white text-center py-1.5 px-2 text-[11px] font-black uppercase tracking-wider shadow-xs">
                {{ formatMonth(event.start_date) }}
            </div>
            <div
                class="flex-1 sm:flex-none flex items-center justify-center sm:rounded-b-2xl border sm:border-t-0 border-slate-200 dark:border-slate-700/80 bg-slate-50 dark:bg-slate-900/90 py-2 px-3 sm:py-2.5 text-2xl font-black text-slate-800 dark:text-slate-100 shadow-inner"
            >
                {{ formatDay(event.start_date) }}
            </div>
            <div class="sm:hidden ml-auto">
                <span
                    :class="[
                        'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider',
                        eventStatus.badgeClass
                    ]"
                >
                    <span :class="['w-1.5 h-1.5 rounded-full', eventStatus.dotClass]"></span>
                    {{ eventStatus.label }}
                </span>
            </div>
        </div>

        <!-- Content info -->
        <div class="min-w-0 flex-1 flex flex-col justify-between space-y-3">
            <div>
                <!-- Top row: Status Tag (desktop) & Title -->
                <div class="flex items-start justify-between gap-2 mb-1.5">
                    <h3
                        class="text-sm sm:text-base font-bold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors line-clamp-2 leading-snug"
                    >
                        {{ event.title }}
                    </h3>
                    <span
                        :class="[
                            'hidden sm:inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider shrink-0',
                            eventStatus.badgeClass
                        ]"
                    >
                        <span :class="['w-1.5 h-1.5 rounded-full', eventStatus.dotClass]"></span>
                        {{ eventStatus.label }}
                    </span>
                </div>

                <!-- Organizer & Prepared By -->
                <p v-if="event.organizer" class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5 truncate">
                    <i class="mdi mdi-account-group-outline text-sm text-slate-400 shrink-0"></i>
                    <span class="truncate">{{ event.organizer }}</span>
                </p>

                <!-- Schedule & Time metadata grid -->
                <div class="mt-2.5 space-y-1.5 text-xs text-slate-600 dark:text-slate-300">
                    <div v-if="event.start_date || event.end_date" class="flex items-center gap-1.5">
                        <i class="mdi mdi-calendar-range text-emerald-600 dark:text-emerald-400 text-sm shrink-0"></i>
                        <span class="truncate">
                            {{ event.start_date ? formatDate(event.start_date) : 'N/A' }}
                            <template v-if="event.end_date && event.end_date !== event.start_date">
                                – {{ formatDate(event.end_date) }}
                            </template>
                        </span>
                    </div>

                    <div v-if="event.formatted_time_start || event.time_start" class="flex items-center gap-1.5">
                        <i class="mdi mdi-clock-outline text-slate-400 text-sm shrink-0"></i>
                        <span class="truncate">{{ event.formatted_time_start || event.time_start }}</span>
                    </div>

                    <div v-if="event.location" class="flex items-center gap-1.5">
                        <i class="mdi mdi-map-marker-outline text-slate-400 text-sm shrink-0"></i>
                        <span class="truncate">{{ event.location }}</span>
                    </div>
                </div>
            </div>

            <!-- Footer: Attachment & View Details link -->
            <div class="pt-2.5 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between gap-2">
                <div v-if="event.file" class="min-w-0">
                    <a
                        :href="getFilePath(event.file)"
                        target="_blank"
                        rel="noopener noreferrer"
                        :download="truncateFilename(event.file)"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 text-[11px] font-bold border border-emerald-200/60 dark:border-emerald-800/40 hover:bg-emerald-100 transition-colors max-w-full truncate cursor-pointer"
                        @click.stop
                    >
                        <i class="mdi mdi-paperclip text-xs shrink-0"></i>
                        <span class="truncate">{{ truncateFilename(event.file, 18) }}</span>
                    </a>
                </div>
                <div v-else class="text-[11px] text-slate-400 italic">
                    No attachment
                </div>

                <div class="inline-flex items-center gap-0.5 text-xs font-bold text-slate-400 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors shrink-0">
                    <span>Details</span>
                    <i class="mdi mdi-chevron-right text-base transition-transform group-hover:translate-x-0.5"></i>
                </div>
            </div>
        </div>
    </article>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { CompanyEventItem } from '../types/types.company_events';

const props = defineProps<{
    event: CompanyEventItem;
    formatMonth: (dateStr: string | null | undefined) => string;
    formatDay: (dateStr: string | null | undefined) => string;
    formatDate: (dateStr: string | null | undefined) => string;
    truncateFilename: (name: string | null | undefined, max?: number) => string;
    getFilePath: (filename: string | null | undefined) => string;
}>();

defineEmits<{
    (e: 'select', event: CompanyEventItem): void;
}>();

const eventStatus = computed(() => {
    if (!props.event.start_date) {
        return {
            label: 'Scheduled',
            badgeClass: 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400',
            dotClass: 'bg-slate-400',
        };
    }

    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const eventStart = new Date(props.event.start_date);
    const eventEnd = props.event.end_date ? new Date(props.event.end_date) : eventStart;

    if (isNaN(eventStart.getTime())) {
        return {
            label: 'Scheduled',
            badgeClass: 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400',
            dotClass: 'bg-slate-400',
        };
    }

    if (eventStart <= today && today <= eventEnd) {
        return {
            label: 'Today',
            badgeClass: 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/40',
            dotClass: 'bg-amber-500 animate-pulse',
        };
    }

    if (eventStart > today) {
        return {
            label: 'Upcoming',
            badgeClass: 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/40',
            dotClass: 'bg-emerald-500',
        };
    }

    return {
        label: 'Completed',
        badgeClass: 'bg-slate-100 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 border border-slate-200/60 dark:border-slate-700/60',
        dotClass: 'bg-slate-400',
    };
});
</script>
