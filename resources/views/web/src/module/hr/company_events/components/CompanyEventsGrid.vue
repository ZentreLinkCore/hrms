<template>
    <div>
        <!-- Cards Grid -->
        <div v-if="events && events.length > 0" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-5">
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

        <!-- Global EmptyState Component -->
        <EmptyState
            v-else
            title="No Activities or Events Found"
            description="No company events match your current filter criteria or scope. Try adjusting your filters or create a new event."
            icon="mdi-calendar-blank-outline"
            :show-action="true"
            action-text="Create Event"
            action-icon="mdi-plus"
            @action="$emit('create')"
        />
    </div>
</template>

<script setup lang="ts">
import EventCard from './EventCard.vue';
import type { CompanyEventItem } from '../types/types.company_events';

defineProps<{
    events: CompanyEventItem[];
    formatMonth: (dateStr: string | null | undefined) => string;
    formatDay: (dateStr: string | null | undefined) => string;
    formatDate: (dateStr: string | null | undefined) => string;
    truncateFilename: (name: string | null | undefined, max?: number) => string;
    getFilePath: (filename: string | null | undefined) => string;
}>();

defineEmits<{
    (e: 'select', event: CompanyEventItem): void;
    (e: 'create'): void;
}>();
</script>
