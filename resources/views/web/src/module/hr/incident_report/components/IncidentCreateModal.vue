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
                    class="w-full sm:max-w-xl max-h-[92vh] flex flex-col bg-white dark:bg-slate-900 rounded-t-2xl sm:rounded-2xl border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="create-incident-title"
                    @submit.prevent="$emit('submit')"
                >
                    <div class="flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-800 shrink-0">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-lg bg-rose-50 dark:bg-rose-900/40 flex items-center justify-center shrink-0">
                                <i class="mdi mdi-clipboard-alert-outline text-rose-600 dark:text-rose-400"></i>
                            </div>
                            <div class="min-w-0">
                                <h2 id="create-incident-title" class="text-base font-bold text-slate-900 dark:text-white">
                                    Report Incident
                                </h2>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Submit a new workplace incident report</p>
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

                    <div class="p-5 md:p-6 overflow-y-auto flex-1 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Title <span class="text-rose-500">*</span></label>
                            <input v-model="form.title" type="text" required placeholder="Brief summary of the incident" :class="inputClass" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Category</label>
                                <select v-model="form.category" :class="inputClass">
                                    <option v-for="cat in categoryOptions" :key="cat" :value="cat">{{ cat }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Severity</label>
                                <select v-model="form.severity" :class="inputClass">
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                    <option value="critical">Critical</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Location</label>
                            <input v-model="form.location" type="text" placeholder="Building, floor, or area" :class="inputClass" />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Description</label>
                            <textarea
                                v-model="form.description"
                                rows="5"
                                placeholder="What happened? Include time, people involved, and immediate actions taken."
                                :class="inputClass"
                            ></textarea>
                        </div>

                        <p class="text-xs text-slate-400 rounded-lg bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 px-3 py-2">
                            <i class="mdi mdi-information-outline mr-1"></i>
                            Static preview — submitting will close this form without saving.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2 px-5 py-4 border-t border-slate-100 dark:border-slate-800 shrink-0">
                        <button
                            type="button"
                            class="px-4 py-2 text-sm font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all"
                            @click="$emit('close')"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-5 py-2 text-sm font-bold rounded-lg bg-rose-600 hover:bg-rose-700 text-white shadow-sm transition-all active:scale-95"
                        >
                            <i class="mdi mdi-send-outline"></i>
                            Submit Report
                        </button>
                    </div>
                </form>
            </div>
        </transition>
    </Teleport>
</template>

<script setup>
defineProps({
    show: { type: Boolean, default: false },
    form: { type: Object, required: true },
    inputClass: { type: String, required: true },
    categoryOptions: { type: Array, default: () => [] },
});

defineEmits(["close", "submit"]);
</script>
