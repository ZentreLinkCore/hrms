<template>
    <div class="space-y-5">
        <!-- Title -->
        <div>
            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                Title <span class="text-rose-500">*</span>
            </label>
            <input
                v-model="form.title"
                type="text"
                :class="[
                    inputClass,
                    errors?.title ? 'border-rose-400 dark:border-rose-600 focus:border-rose-500 focus:ring-rose-500/20' : ''
                ]"
                placeholder="e.g. Annual All-Hands & Q3 Strategy Town Hall"
            />
            <p v-if="errors?.title" class="text-xs text-rose-500 dark:text-rose-400 mt-1.5 flex items-center gap-1 font-medium">
                <i class="mdi mdi-alert-circle-outline"></i>
                {{ errors.title[0] }}
            </p>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                Description
            </label>
            <textarea
                v-model="form.description"
                rows="3"
                :class="[
                    inputClass,
                    'resize-y min-h-[90px]',
                    errors?.description ? 'border-rose-400 dark:border-rose-600 focus:border-rose-500 focus:ring-rose-500/20' : ''
                ]"
                placeholder="Provide details about the agenda, guidelines, or objectives of this event..."
            ></textarea>
            <p v-if="errors?.description" class="text-xs text-rose-500 dark:text-rose-400 mt-1.5 flex items-center gap-1 font-medium">
                <i class="mdi mdi-alert-circle-outline"></i>
                {{ errors.description[0] }}
            </p>
        </div>

        <!-- Event Date Range & Time -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                    Schedule Date(s) <span class="text-rose-500">*</span>
                </label>
                <div class="w-full">
                    <v-date-picker
                        :value="dateRangeValue"
                        type="date"
                        range
                        format="YYYY-MM-DD"
                        value-type="format"
                        separator=" ~ "
                        placeholder="Select event date range"
                        @update:value="handleDateRangeChange"
                    >
                        <template #icon-calendar>
                            <i class="mdi mdi-calendar-range text-slate-400 text-base"></i>
                        </template>
                    </v-date-picker>
                </div>
                <p v-if="errors?.start_date" class="text-xs text-rose-500 dark:text-rose-400 mt-1.5 flex items-center gap-1 font-medium">
                    <i class="mdi mdi-alert-circle-outline"></i>
                    {{ errors.start_date[0] }}
                </p>
                <p v-if="errors?.end_date" class="text-xs text-rose-500 dark:text-rose-400 mt-1.5 flex items-center gap-1 font-medium">
                    <i class="mdi mdi-alert-circle-outline"></i>
                    {{ errors.end_date[0] }}
                </p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                    Time Start
                </label>
                <div class="w-full">
                    <v-date-picker
                        v-model:value="form.time_start"
                        format="hh:mm a"
                        value-type="format"
                        type="time"
                        placeholder="hh:mm a"
                    >
                        <template #icon-calendar>
                            <i class="mdi mdi-clock-outline text-slate-400 text-base"></i>
                        </template>
                    </v-date-picker>
                </div>
                <p v-if="errors?.time_start" class="text-xs text-rose-500 dark:text-rose-400 mt-1.5 flex items-center gap-1 font-medium">
                    <i class="mdi mdi-alert-circle-outline"></i>
                    {{ errors.time_start[0] }}
                </p>
            </div>
        </div>

        <!-- Organizer & Location -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                    Organizer
                </label>
                <input
                    v-model="form.organizer"
                    type="text"
                    :class="[
                        inputClass,
                        errors?.organizer ? 'border-rose-400 dark:border-rose-600 focus:border-rose-500 focus:ring-rose-500/20' : ''
                    ]"
                    placeholder="e.g. HR & People Team"
                />
                <p v-if="errors?.organizer" class="text-xs text-rose-500 dark:text-rose-400 mt-1.5 flex items-center gap-1 font-medium">
                    <i class="mdi mdi-alert-circle-outline"></i>
                    {{ errors.organizer[0] }}
                </p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                    Location / Venue
                </label>
                <input
                    v-model="form.location"
                    type="text"
                    :class="[
                        inputClass,
                        errors?.location ? 'border-rose-400 dark:border-rose-600 focus:border-rose-500 focus:ring-rose-500/20' : ''
                    ]"
                    placeholder="e.g. 5F Main Auditorium / Online Zoom Link"
                />
                <p v-if="errors?.location" class="text-xs text-rose-500 dark:text-rose-400 mt-1.5 flex items-center gap-1 font-medium">
                    <i class="mdi mdi-alert-circle-outline"></i>
                    {{ errors.location[0] }}
                </p>
            </div>
        </div>

        <!-- Attachment -->
        <div>
            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                Supporting Attachment <span class="text-[11px] font-normal text-slate-400 lowercase">(optional, max 2MB)</span>
            </label>
            <div class="border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl p-4 bg-slate-50 dark:bg-slate-900/40 hover:border-emerald-300 dark:hover:border-emerald-700 transition-colors">
                <input
                    type="file"
                    accept=".pdf,.docx,.xlsx,.csv,.xls,.jpg,.jpeg,.png"
                    class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 dark:file:bg-emerald-950/40 file:text-emerald-700 dark:file:text-emerald-300 hover:file:bg-emerald-100 cursor-pointer"
                    @change="$emit('file-change', $event)"
                />
                <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-2">
                    Accepted formats: PDF, DOCX, XLSX, CSV, XLS, JPG, PNG (Max 2MB)
                </p>
            </div>
            <p v-if="errors?.file" class="text-xs text-rose-500 dark:text-rose-400 mt-1.5 flex items-center gap-1 font-medium">
                <i class="mdi mdi-alert-circle-outline"></i>
                {{ errors.file[0] }}
            </p>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { CompanyEventForm } from '../types/types.company_events';

const props = defineProps<{
    form: CompanyEventForm;
    inputClass: string;
    errors?: Record<string, string[]>;
}>();

defineEmits<{
    (e: 'file-change', event: Event): void;
}>();

const dateRangeValue = computed(() => {
    if (props.form.start_date && props.form.end_date) {
        return [props.form.start_date, props.form.end_date];
    }
    if (props.form.start_date) {
        return [props.form.start_date, props.form.start_date];
    }
    return null;
});

function handleDateRangeChange(val: [string, string] | null | undefined) {
    if (Array.isArray(val) && val[0]) {
        props.form.start_date = val[0];
        props.form.end_date = val[1] || val[0];
    } else {
        props.form.start_date = '';
        props.form.end_date = '';
    }
}
</script>
