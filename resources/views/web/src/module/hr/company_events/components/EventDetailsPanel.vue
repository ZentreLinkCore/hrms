<template>
    <Modal
        :show="show"
        dialog-class="max-w-2xl transition-all duration-300 ease-in-out"
        @update:show="$emit('close')"
    >
        <div class="flex flex-col">
            <!-- Modal Header -->
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0 shadow-xs">
                        <i class="mdi text-xl" :class="isEditMode ? 'mdi-pencil-outline' : 'mdi-calendar-text'"></i>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-base font-bold text-slate-900 dark:text-white truncate">
                            {{ isEditMode ? 'Edit Activity / Event' : 'Activity / Event Details' }}
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                            {{ isEditMode ? 'Update event schedule, location, or attachments' : 'View event schedule and participants' }}
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="p-2 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                    aria-label="Close"
                    @click="$emit('close')"
                >
                    <i class="mdi mdi-close text-xl"></i>
                </button>
            </div>

            <!-- Modal Body Content -->
            <div class="p-5 md:p-6 space-y-5 overflow-y-auto flex-1 max-h-[70vh]">
                <!-- Title -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                        Title <span v-if="isEditMode" class="text-rose-500">*</span>
                    </label>
                    <p v-if="!isEditMode" class="text-lg font-bold text-slate-900 dark:text-white leading-snug">
                        {{ view.title || 'Untitled Event' }}
                    </p>
                    <div v-else>
                        <input
                            v-model="editView.title"
                            type="text"
                            :class="[
                                inputClass,
                                errors?.title ? 'border-rose-400 dark:border-rose-600 focus:ring-rose-500/20' : ''
                            ]"
                        />
                        <p v-if="errors?.title" class="text-xs text-rose-500 dark:text-rose-400 mt-1.5 flex items-center gap-1 font-medium">
                            <i class="mdi mdi-alert-circle-outline"></i>
                            {{ errors.title[0] }}
                        </p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                        Description
                    </label>
                    <p v-if="!isEditMode" class="text-sm text-slate-600 dark:text-slate-300 whitespace-pre-wrap leading-relaxed">
                        {{ view.description || 'No description provided.' }}
                    </p>
                    <div v-else>
                        <textarea
                            v-model="editView.description"
                            rows="3"
                            :class="[
                                inputClass,
                                'resize-y min-h-[80px]',
                                errors?.description ? 'border-rose-400 dark:border-rose-600 focus:ring-rose-500/20' : ''
                            ]"
                        ></textarea>
                        <p v-if="errors?.description" class="text-xs text-rose-500 dark:text-rose-400 mt-1.5 flex items-center gap-1 font-medium">
                            <i class="mdi mdi-alert-circle-outline"></i>
                            {{ errors.description[0] }}
                        </p>
                    </div>
                </div>

                <!-- Schedule & Duration (Using Range Picker) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                            Schedule Date(s) <span v-if="isEditMode" class="text-rose-500">*</span>
                        </label>
                        <div v-if="!isEditMode" class="text-sm font-semibold text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
                            <i class="mdi mdi-calendar-range text-emerald-600 dark:text-emerald-400 text-base"></i>
                            <span>
                                {{ view.start_date ? formatDate(view.start_date) : 'N/A' }}
                                <template v-if="view.end_date && view.end_date !== view.start_date">
                                    – {{ formatDate(view.end_date) }}
                                </template>
                            </span>
                        </div>
                        <div v-else class="w-full">
                            <v-date-picker
                                :value="editDateRangeValue"
                                type="date"
                                range
                                format="YYYY-MM-DD"
                                value-type="format"
                                separator=" ~ "
                                placeholder="Select event date range"
                                @update:value="handleEditDateRangeChange"
                            >
                                <template #icon-calendar>
                                    <i class="mdi mdi-calendar-range text-slate-400 text-base"></i>
                                </template>
                            </v-date-picker>
                            <p v-if="errors?.start_date" class="text-xs text-rose-500 dark:text-rose-400 mt-1 flex items-center gap-1 font-medium">
                                <i class="mdi mdi-alert-circle-outline"></i>
                                {{ errors.start_date[0] }}
                            </p>
                            <p v-if="errors?.end_date" class="text-xs text-rose-500 dark:text-rose-400 mt-1 flex items-center gap-1 font-medium">
                                <i class="mdi mdi-alert-circle-outline"></i>
                                {{ errors.end_date[0] }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                            Start Time
                        </label>
                        <div v-if="!isEditMode" class="text-sm font-semibold text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
                            <i class="mdi mdi-clock-outline text-emerald-600 dark:text-emerald-400 text-base"></i>
                            <span>{{ view.formatted_time_start || view.time_start || 'N/A' }}</span>
                        </div>
                        <div v-else>
                            <v-date-picker
                                v-model:value="editView.time_start"
                                format="hh:mm a"
                                value-type="format"
                                type="time"
                                placeholder="hh:mm a"
                            >
                                <template #icon-calendar>
                                    <i class="mdi mdi-clock-outline text-slate-400 text-base"></i>
                                </template>
                            </v-date-picker>
                            <p v-if="errors?.time_start" class="text-xs text-rose-500 dark:text-rose-400 mt-1 flex items-center gap-1 font-medium">
                                <i class="mdi mdi-alert-circle-outline"></i>
                                {{ errors.time_start[0] }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Organizer & Prepared By -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                            Organizer
                        </label>
                        <p v-if="!isEditMode" class="text-sm text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                            <i class="mdi mdi-account-group-outline text-slate-400 text-base"></i>
                            {{ view.organizer || 'N/A' }}
                        </p>
                        <div v-else>
                            <input v-model="editView.organizer" type="text" :class="inputClass" placeholder="e.g. People & Culture Team" />
                            <p v-if="errors?.organizer" class="text-xs text-rose-500 dark:text-rose-400 mt-1 flex items-center gap-1 font-medium">
                                <i class="mdi mdi-alert-circle-outline"></i>
                                {{ errors.organizer[0] }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                            Prepared / Filed By
                        </label>
                        <p class="text-sm text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                            <i class="mdi mdi-account-check-outline text-slate-400 text-base"></i>
                            {{ view.prepared_by || 'HR Admin' }}
                        </p>
                    </div>
                </div>

                <!-- Location -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                        Location / Venue
                    </label>
                    <p v-if="!isEditMode" class="text-sm text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                        <i class="mdi mdi-map-marker-outline text-slate-400 text-base"></i>
                        {{ view.location || 'N/A' }}
                    </p>
                    <div v-else>
                        <input v-model="editView.location" type="text" :class="inputClass" placeholder="e.g. 5F Main Auditorium" />
                        <p v-if="errors?.location" class="text-xs text-rose-500 dark:text-rose-400 mt-1 flex items-center gap-1 font-medium">
                            <i class="mdi mdi-alert-circle-outline"></i>
                            {{ errors.location[0] }}
                        </p>
                    </div>
                </div>

                <!-- File Attachment -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
                        Supporting Attachment
                    </label>
                    <div v-if="!isEditMode">
                        <a
                            v-if="view.file"
                            :href="getFilePath(view.file)"
                            target="_blank"
                            rel="noopener noreferrer"
                            :download="truncateFilename(view.file)"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 text-xs font-bold border border-emerald-200/60 dark:border-emerald-800/50 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition-all"
                        >
                            <i class="mdi mdi-paperclip text-base"></i>
                            <span>{{ truncateFilename(view.file, 32) }}</span>
                            <i class="mdi mdi-download text-sm ml-1 opacity-70"></i>
                        </a>
                        <p v-else class="text-xs text-slate-400 italic">No attachment uploaded.</p>
                    </div>
                    <div v-else class="space-y-2">
                        <div v-if="editView.file && typeof editView.file === 'string'" class="text-xs text-slate-500 mb-1 flex items-center gap-1.5">
                            <i class="mdi mdi-paperclip"></i>
                            Current file: <span class="font-medium text-slate-700 dark:text-slate-300">{{ truncateFilename(editView.file) }}</span>
                        </div>
                        <input
                            type="file"
                            accept=".pdf,.docx,.xlsx,.csv,.xls,.jpg,.jpeg,.png"
                            class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 dark:file:bg-emerald-950/40 file:text-emerald-700 dark:file:text-emerald-300 hover:file:bg-emerald-100 cursor-pointer"
                            @change="$emit('edit-file-change', $event)"
                        />
                        <p v-if="errors?.file" class="text-xs text-rose-500 dark:text-rose-400 mt-1 flex items-center gap-1 font-medium">
                            <i class="mdi mdi-alert-circle-outline"></i>
                            {{ errors.file[0] }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-4 border-t border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 shrink-0">
                <button
                    type="button"
                    class="px-4 py-2 text-xs font-bold rounded-xl text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all cursor-pointer"
                    @click="$emit('close')"
                >
                    Close
                </button>

                <div class="flex flex-wrap items-center gap-2">
                    <template v-if="!isEditMode">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs shadow-emerald-500/20 transition-all active:scale-[0.98] cursor-pointer"
                            @click="$emit('edit')"
                        >
                            <i class="mdi mdi-pencil-outline"></i>
                            Edit Event
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-900/40 hover:bg-rose-100 dark:hover:bg-rose-900/50 transition-all active:scale-[0.98] cursor-pointer"
                            @click="$emit('delete', view.id)"
                        >
                            <i class="mdi mdi-trash-can-outline"></i>
                            Delete
                        </button>
                    </template>
                    <template v-else>
                        <button
                            type="button"
                            :disabled="isSubmitting"
                            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs shadow-emerald-500/20 disabled:opacity-50 transition-all active:scale-[0.98] cursor-pointer"
                            @click="$emit('save')"
                        >
                            <i v-if="isSubmitting" class="mdi mdi-loading mdi-spin"></i>
                            <i v-else class="mdi mdi-content-save-outline"></i>
                            {{ isSubmitting ? 'Saving...' : 'Save Changes' }}
                        </button>
                        <button
                            type="button"
                            :disabled="isSubmitting"
                            class="px-4 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-50 transition-all cursor-pointer"
                            @click="$emit('cancel-edit')"
                        >
                            Cancel
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </Modal>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { CompanyEventItem, CompanyEventEditForm } from '../types/types.company_events';
import { truncateFilename } from '../utils/company_events.utils';

const props = defineProps<{
    show: boolean;
    view: Partial<CompanyEventItem>;
    editView: CompanyEventEditForm;
    isEditMode: boolean;
    inputClass: string;
    formatDate: (dateStr: string | null | undefined) => string;
    getFilePath: (filename: string | null | undefined) => string;
    errors?: Record<string, string[]>;
    isSubmitting?: boolean;
}>();

defineEmits<{
    (e: 'close'): void;
    (e: 'edit'): void;
    (e: 'cancel-edit'): void;
    (e: 'save'): void;
    (e: 'delete', id: number | string | undefined): void;
    (e: 'edit-file-change', event: Event): void;
}>();

const editDateRangeValue = computed(() => {
    if (props.editView.start_date && props.editView.end_date) {
        return [props.editView.start_date, props.editView.end_date];
    }
    if (props.editView.start_date) {
        return [props.editView.start_date, props.editView.start_date];
    }
    return null;
});

function handleEditDateRangeChange(val: [string, string] | null | undefined) {
    if (Array.isArray(val) && val[0]) {
        props.editView.start_date = val[0];
        props.editView.end_date = val[1] || val[0];
    } else {
        props.editView.start_date = '';
        props.editView.end_date = '';
    }
}
</script>
