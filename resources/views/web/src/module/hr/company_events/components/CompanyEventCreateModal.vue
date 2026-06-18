<template>
    <Teleport to="body">
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="show"
                class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-900/50 backdrop-blur-sm"
                @click.self="$emit('close')"
            >
                <form
                    id="create-event-form"
                    class="w-full sm:max-w-2xl max-h-[92vh] flex flex-col bg-white dark:bg-slate-900 rounded-t-2xl sm:rounded-2xl border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="create-event-title"
                    @submit.prevent="$emit('submit')"
                >
                    <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 shrink-0">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
                                <i class="mdi mdi-calendar-plus text-teal-600 dark:text-teal-400"></i>
                            </div>
                            <div class="min-w-0">
                                <h2 id="create-event-title" class="text-base font-bold text-slate-900 dark:text-white">
                                    Create Activity / Event
                                </h2>
                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                                    Schedule a new company activity or event
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="p-2 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                            aria-label="Close"
                            @click="$emit('close')"
                        >
                            <i class="mdi mdi-close text-xl"></i>
                        </button>
                    </div>

                    <div class="p-5 md:p-6 overflow-y-auto flex-1">
                        <CompanyEventCreateForm
                            :form="form"
                            :input-class="inputClass"
                            @file-change="$emit('file-change', $event)"
                        />
                    </div>

                    <div class="flex items-center justify-end gap-2 px-5 py-4 border-t border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 shrink-0">
                        <button
                            type="button"
                            class="px-4 py-2 text-sm font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all"
                            @click="$emit('close')"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-5 py-2 text-sm font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm shadow-teal-500/20 transition-all active:scale-95"
                        >
                            <i class="mdi mdi-content-save-outline"></i>
                            Save Event
                        </button>
                    </div>
                </form>
            </div>
        </transition>
    </Teleport>
</template>

<script setup>
import CompanyEventCreateForm from "./CompanyEventCreateForm.vue";

defineProps({
    show: { type: Boolean, default: false },
    form: { type: Object, required: true },
    inputClass: { type: String, required: true },
});

defineEmits(["close", "submit", "file-change"]);
</script>
