<template>
    <Modal
        :show="show"
        dialog-class="max-w-2xl transition-all duration-300 ease-in-out"
        @update:show="$emit('close')"
    >
        <form
            id="create-event-form"
            class="flex flex-col"
            @submit.prevent="$emit('submit')"
        >
            <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/40 flex items-center justify-center shrink-0 text-emerald-600 dark:text-emerald-400">
                        <i class="mdi mdi-calendar-plus text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <h2 id="create-event-title" class="text-base font-bold text-slate-900 dark:text-white">
                            File Company Activity / Event
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                            Schedule a new company-wide gathering, seminar, or observance
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="p-2 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                    aria-label="Close modal"
                    @click="$emit('close')"
                >
                    <i class="mdi mdi-close text-xl"></i>
                </button>
            </div>

            <div class="p-5 md:p-6 overflow-y-auto flex-1 max-h-[70vh]">
                <CompanyEventCreateForm
                    :form="form"
                    :input-class="inputClass"
                    :errors="errors"
                    @file-change="$emit('file-change', $event)"
                />
            </div>

            <div class="flex items-center justify-end gap-2 px-5 py-4 border-t border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 shrink-0">
                <button
                    type="button"
                    :disabled="isSubmitting"
                    class="px-4 py-2 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-50 transition-all cursor-pointer"
                    @click="$emit('close')"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    :disabled="isSubmitting"
                    class="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm shadow-emerald-500/20 disabled:opacity-50 disabled:pointer-events-none transition-all active:scale-[0.98] cursor-pointer"
                >
                    <i v-if="isSubmitting" class="mdi mdi-loading mdi-spin"></i>
                    <i v-else class="mdi mdi-content-save-outline"></i>
                    <span>{{ isSubmitting ? 'Saving...' : 'Save Event' }}</span>
                </button>
            </div>
        </form>
    </Modal>
</template>

<script setup lang="ts">
import Modal from '@/src/components/Modal.vue';
import CompanyEventCreateForm from './CompanyEventCreateForm.vue';
import type { CompanyEventForm } from '../types/types.company_events';

defineProps<{
    show: boolean;
    form: CompanyEventForm;
    inputClass: string;
    errors?: Record<string, string[]>;
    isSubmitting?: boolean;
}>();

defineEmits<{
    (e: 'close'): void;
    (e: 'submit'): void;
    (e: 'file-change', event: Event): void;
}>();
</script>
