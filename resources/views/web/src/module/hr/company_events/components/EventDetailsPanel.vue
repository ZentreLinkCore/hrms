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
                <div
                    class="w-full sm:max-w-2xl max-h-[92vh] overflow-y-auto bg-white dark:bg-slate-900 rounded-t-2xl sm:rounded-2xl border border-slate-200 dark:border-slate-700 shadow-2xl"
                    role="dialog"
                    aria-modal="true"
                >
                    <!-- Header -->
                    <div class="sticky top-0 z-10 flex items-center justify-between gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur-sm">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
                                <i class="mdi mdi-calendar-text text-teal-600 dark:text-teal-400"></i>
                            </div>
                            <h2 class="text-base font-bold text-slate-900 dark:text-white truncate">Event Details</h2>
                        </div>
                        <button
                            type="button"
                            class="p-2 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                            @click="$emit('close')"
                        >
                            <i class="mdi mdi-close text-xl"></i>
                        </button>
                    </div>

                    <div class="p-5 md:p-6 space-y-5">
                        <!-- Title -->
                        <div class="text-center">
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Title</label>
                            <p v-if="!isEditMode" class="text-lg font-bold text-slate-900 dark:text-white">{{ view.title }}</p>
                            <input v-else v-model="editView.title" :class="inputClass" />
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Description</label>
                            <p v-if="!isEditMode" class="text-sm text-slate-600 dark:text-slate-300 whitespace-pre-wrap">{{ view.description || "N/A" }}</p>
                            <textarea v-else v-model="editView.description" rows="4" :class="inputClass"></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Time Start</label>
                                <p v-if="!isEditMode" class="text-sm text-slate-700 dark:text-slate-300">{{ view.formatted_time_start || view.time_start || "N/A" }}</p>
                                <input v-else v-model="editView.time_start" :class="inputClass" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Duration</label>
                                <p v-if="!isEditMode" class="text-sm text-slate-700 dark:text-slate-300">
                                    {{ view.start_date ? formatDate(view.start_date) : "N/A" }}
                                    to
                                    {{ view.end_date ? formatDate(view.end_date) : "N/A" }}
                                </p>
                                <div v-else class="space-y-2">
                                    <v-date-picker v-model:value="editView.start_date" value-type="format" format="YYYY-MM-DD" input-class="inline-bottom" />
                                    <v-date-picker v-model:value="editView.end_date" value-type="format" format="YYYY-MM-DD" input-class="inline-bottom" />
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Organizer</label>
                                <p v-if="!isEditMode" class="text-sm text-slate-700 dark:text-slate-300">{{ view.organizer || "N/A" }}</p>
                                <input v-else v-model="editView.organizer" :class="inputClass" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Prepared By</label>
                                <p class="text-sm text-slate-700 dark:text-slate-300">{{ view.prepared_by || "N/A" }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Location</label>
                            <p v-if="!isEditMode" class="text-sm text-slate-700 dark:text-slate-300">{{ view.location || "N/A" }}</p>
                            <input v-else v-model="editView.location" :class="inputClass" />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">File</label>
                            <a
                                v-if="!isEditMode && view.file"
                                :href="getFilePath(view.file)"
                                target="_blank"
                                rel="noopener noreferrer"
                                :download="view.file"
                                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 text-sm font-semibold border border-emerald-100 dark:border-emerald-900/30 hover:bg-emerald-100 transition-all"
                            >
                                <i class="mdi mdi-paperclip"></i>
                                {{ view.file }}
                            </a>
                            <p v-else-if="!isEditMode" class="text-sm text-slate-500">N/A</p>
                            <input
                                v-else
                                type="file"
                                class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer"
                                @change="$emit('edit-file-change', $event)"
                            />
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="sticky bottom-0 flex flex-wrap items-center justify-between gap-2 px-5 py-4 border-t border-slate-100 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur-sm">
                        <button
                            type="button"
                            class="px-4 py-2 text-sm font-semibold rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-all"
                            @click="$emit('close')"
                        >
                            Close
                        </button>

                        <div class="flex flex-wrap items-center gap-2">
                            <template v-if="!isEditMode">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white transition-all"
                                    @click="$emit('edit')"
                                >
                                    <i class="mdi mdi-pencil-outline"></i>
                                    Update
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-lg bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-900/30 hover:bg-rose-100 transition-all"
                                    @click="$emit('delete', view.id)"
                                >
                                    <i class="mdi mdi-trash-can-outline"></i>
                                    Delete
                                </button>
                            </template>
                            <template v-else>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white transition-all"
                                    @click="$emit('save')"
                                >
                                    <i class="mdi mdi-content-save-outline"></i>
                                    Save
                                </button>
                                <button
                                    type="button"
                                    class="px-4 py-2 text-sm font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all"
                                    @click="$emit('cancel-edit')"
                                >
                                    Cancel
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </transition>
    </Teleport>
</template>

<script setup>
defineProps({
    show: { type: Boolean, default: false },
    view: { type: Object, default: () => ({}) },
    editView: { type: Object, default: () => ({}) },
    isEditMode: { type: Boolean, default: false },
    inputClass: { type: String, required: true },
    formatDate: { type: Function, required: true },
    getFilePath: { type: Function, required: true },
});

defineEmits(["close", "edit", "cancel-edit", "save", "delete", "edit-file-change"]);
</script>
